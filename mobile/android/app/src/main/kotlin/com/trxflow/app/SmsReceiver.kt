package com.trxflow.app

import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.provider.Telephony

/**
 * Receives every incoming SMS, drops anything not from bKash / NAGAD / 16216,
 * re-assembles multipart messages and hands them to the persistent upload queue.
 */
class SmsReceiver : BroadcastReceiver() {
    override fun onReceive(context: Context, intent: Intent) {
        if (intent.action != Telephony.Sms.Intents.SMS_RECEIVED_ACTION) return
        if (!TokenStore(context).isPaired) return

        val parts = Telephony.Sms.Intents.getMessagesFromIntent(intent) ?: return

        parts.groupBy { it.displayOriginatingAddress ?: it.originatingAddress }
            .filterKeys { TrxFlowConfig.isAllowedSender(it) }
            .forEach { (sender, messageParts) ->
                val body = messageParts.joinToString(separator = "") { it.displayMessageBody ?: "" }
                val receivedAt = messageParts.minOf { it.timestampMillis }
                SmsUploadWorker.enqueue(context, sender!!, body, receivedAt)
            }
    }
}
