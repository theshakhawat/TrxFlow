package com.trxflow.app

import android.content.Context
import androidx.work.BackoffPolicy
import androidx.work.Constraints
import androidx.work.CoroutineWorker
import androidx.work.ExistingWorkPolicy
import androidx.work.NetworkType
import androidx.work.OneTimeWorkRequestBuilder
import androidx.work.WorkManager
import androidx.work.WorkerParameters
import androidx.work.workDataOf
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale
import java.util.TimeZone
import java.util.concurrent.TimeUnit

/**
 * One queued SMS upload. WorkManager persists the request on disk, so messages
 * survive app kills, reboots and offline periods, and are retried with backoff.
 */
class SmsUploadWorker(context: Context, params: WorkerParameters) : CoroutineWorker(context, params) {

    override suspend fun doWork(): Result = withContext(Dispatchers.IO) {
        val store = TokenStore(applicationContext)
        val apiBase = store.apiBase ?: return@withContext Result.failure()
        val token = store.deviceToken ?: return@withContext Result.failure()

        val sender = inputData.getString(KEY_SENDER) ?: return@withContext Result.failure()
        val message = inputData.getString(KEY_MESSAGE) ?: return@withContext Result.failure()
        val receivedAt = inputData.getLong(KEY_RECEIVED_AT, System.currentTimeMillis())

        try {
            val response = ApiClient(apiBase, token).postSms(sender, message, isoTimestamp(receivedAt))

            when {
                response.isSuccessful -> {
                    store.lastSyncAt = System.currentTimeMillis()
                    store.lastError = null
                    Result.success()
                }
                response.status == 401 -> {
                    store.lastError = "revoked"
                    Result.failure()
                }
                response.status == 422 -> Result.success() // permanently rejected; retrying will not help
                else -> {
                    store.lastError = "server:${response.status}"
                    Result.retry()
                }
            }
        } catch (exception: Exception) {
            store.lastError = "offline"
            Result.retry()
        }
    }

    companion object {
        const val TAG = "sms-upload"
        private const val KEY_SENDER = "sender"
        private const val KEY_MESSAGE = "message"
        private const val KEY_RECEIVED_AT = "received_at"

        fun enqueue(context: Context, sender: String, message: String, receivedAtMillis: Long) {
            val request = OneTimeWorkRequestBuilder<SmsUploadWorker>()
                .setInputData(workDataOf(KEY_SENDER to sender, KEY_MESSAGE to message, KEY_RECEIVED_AT to receivedAtMillis))
                .setConstraints(Constraints.Builder().setRequiredNetworkType(NetworkType.CONNECTED).build())
                .setBackoffCriteria(BackoffPolicy.EXPONENTIAL, 30, TimeUnit.SECONDS)
                .addTag(TAG)
                .build()

            val uniqueName = "sms-" + (sender + receivedAtMillis + message).hashCode()
            WorkManager.getInstance(context).enqueueUniqueWork(uniqueName, ExistingWorkPolicy.KEEP, request)
        }

        fun isoTimestamp(millis: Long): String =
            SimpleDateFormat("yyyy-MM-dd'T'HH:mm:ssXXX", Locale.US)
                .apply { timeZone = TimeZone.getDefault() }
                .format(Date(millis))
    }
}
