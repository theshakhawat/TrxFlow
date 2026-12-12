package com.trxflow.app

import android.content.Context
import android.content.Intent
import android.content.IntentFilter
import android.os.BatteryManager
import androidx.work.Constraints
import androidx.work.CoroutineWorker
import androidx.work.ExistingPeriodicWorkPolicy
import androidx.work.NetworkType
import androidx.work.PeriodicWorkRequestBuilder
import androidx.work.WorkManager
import androidx.work.WorkerParameters
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import java.util.concurrent.TimeUnit

/**
 * Fallback heartbeat (15 min, WorkManager minimum). The foreground service sends
 * one every minute while alive; this keeps reporting if the OS kills the service,
 * and restarts it.
 */
class HeartbeatWorker(context: Context, params: WorkerParameters) : CoroutineWorker(context, params) {

    override suspend fun doWork(): Result = withContext(Dispatchers.IO) {
        if (sendHeartbeat(applicationContext)) {
            SmsForegroundService.start(applicationContext)
            Result.success()
        } else {
            Result.retry()
        }
    }

    companion object {
        private const val UNIQUE_NAME = "heartbeat"

        fun schedule(context: Context) {
            val request = PeriodicWorkRequestBuilder<HeartbeatWorker>(15, TimeUnit.MINUTES)
                .setConstraints(Constraints.Builder().setRequiredNetworkType(NetworkType.CONNECTED).build())
                .build()
            WorkManager.getInstance(context).enqueueUniquePeriodicWork(UNIQUE_NAME, ExistingPeriodicWorkPolicy.KEEP, request)
        }

        fun cancel(context: Context) {
            WorkManager.getInstance(context).cancelUniqueWork(UNIQUE_NAME)
        }

        /** Blocking; call off the main thread. Returns true when the server accepted it. */
        fun sendHeartbeat(context: Context): Boolean {
            val store = TokenStore(context)
            val apiBase = store.apiBase ?: return false
            val token = store.deviceToken ?: return false

            return try {
                val response = ApiClient(apiBase, token).heartbeat(batteryLevel(context), appVersion(context))
                if (response.status == 401) {
                    store.lastError = "revoked"
                }
                response.isSuccessful
            } catch (exception: Exception) {
                false
            }
        }

        private fun batteryLevel(context: Context): Int? {
            val intent = context.registerReceiver(null, IntentFilter(Intent.ACTION_BATTERY_CHANGED)) ?: return null
            val level = intent.getIntExtra(BatteryManager.EXTRA_LEVEL, -1)
            val scale = intent.getIntExtra(BatteryManager.EXTRA_SCALE, -1)
            return if (level >= 0 && scale > 0) level * 100 / scale else null
        }

        private fun appVersion(context: Context): String? =
            context.packageManager.getPackageInfo(context.packageName, 0).versionName
    }
}
