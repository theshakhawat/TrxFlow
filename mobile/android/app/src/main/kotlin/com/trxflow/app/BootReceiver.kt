package com.trxflow.app

import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent

/** Restarts the bridge after a reboot or app update. */
class BootReceiver : BroadcastReceiver() {
    override fun onReceive(context: Context, intent: Intent) {
        if (!TokenStore(context).isPaired) return
        SmsForegroundService.start(context)
        HeartbeatWorker.schedule(context)
    }
}
