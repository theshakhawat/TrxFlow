package com.trxflow.app

import android.annotation.SuppressLint
import android.content.Intent
import android.net.Uri
import android.os.Build
import android.os.PowerManager
import android.provider.Settings
import androidx.work.WorkInfo
import androidx.work.WorkManager
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel

class MainActivity : FlutterActivity() {

    override fun configureFlutterEngine(flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)

        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, CHANNEL).setMethodCallHandler { call, result ->
            val store = TokenStore(applicationContext)

            when (call.method) {
                "savePairing" -> {
                    store.apiBase = call.argument<String>("apiBase")
                    store.deviceToken = call.argument<String>("deviceToken")
                    store.merchantName = call.argument<String>("merchantName")
                    store.lastError = null
                    SmsForegroundService.start(applicationContext)
                    HeartbeatWorker.schedule(applicationContext)
                    result.success(true)
                }
                "status" -> Thread {
                    val status = mapOf(
                        "paired" to store.isPaired,
                        "merchantName" to store.merchantName,
                        "apiBase" to store.apiBase,
                        "lastSyncAt" to store.lastSyncAt,
                        "lastError" to store.lastError,
                        "pendingUploads" to pendingUploads(),
                        "ignoringBatteryOptimizations" to isIgnoringBatteryOptimizations(),
                    )
                    runOnUiThread { result.success(status) }
                }.start()
                "setLanguage" -> {
                    AppLanguage.set(applicationContext, call.argument<String>("language") ?: "en")
                    // Re-posts the foreground notification in the new language when the bridge is running.
                    SmsForegroundService.start(applicationContext)
                    result.success(true)
                }
                "startService" -> {
                    SmsForegroundService.start(applicationContext)
                    HeartbeatWorker.schedule(applicationContext)
                    result.success(true)
                }
                "unpair" -> {
                    SmsForegroundService.stop(applicationContext)
                    HeartbeatWorker.cancel(applicationContext)
                    WorkManager.getInstance(applicationContext).cancelAllWorkByTag(SmsUploadWorker.TAG)
                    store.clear()
                    result.success(true)
                }
                "requestIgnoreBatteryOptimizations" -> {
                    requestIgnoreBatteryOptimizations()
                    result.success(true)
                }
                else -> result.notImplemented()
            }
        }
    }

    private fun pendingUploads(): Int =
        WorkManager.getInstance(applicationContext)
            .getWorkInfosByTag(SmsUploadWorker.TAG)
            .get()
            .count { it.state == WorkInfo.State.ENQUEUED || it.state == WorkInfo.State.RUNNING }

    private fun isIgnoringBatteryOptimizations(): Boolean {
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.M) return true
        return getSystemService(PowerManager::class.java).isIgnoringBatteryOptimizations(packageName)
    }

    @SuppressLint("BatteryLife") // Distributed outside Google Play; a 24/7 SMS bridge needs the exemption.
    private fun requestIgnoreBatteryOptimizations() {
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.M || isIgnoringBatteryOptimizations()) return
        startActivity(
            Intent(Settings.ACTION_REQUEST_IGNORE_BATTERY_OPTIMIZATIONS, Uri.parse("package:$packageName"))
        )
    }

    private companion object {
        const val CHANNEL = "com.trxflow.app/bridge"
    }
}
