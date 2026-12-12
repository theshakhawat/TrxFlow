package com.trxflow.app

object TrxFlowConfig {
    /** Only SMS from these senders ever leave the phone. Private messages are ignored. */
    val ALLOWED_SENDERS = setOf("bkash", "nagad", "16216")

    const val HEARTBEAT_INTERVAL_MS = 60_000L
    const val NOTIFICATION_CHANNEL_ID = "trxflow_bridge"
    const val NOTIFICATION_ID = 1001

    fun isAllowedSender(sender: String?): Boolean =
        sender != null && ALLOWED_SENDERS.contains(sender.trim().lowercase())
}
