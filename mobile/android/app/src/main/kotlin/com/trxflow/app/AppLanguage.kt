package com.trxflow.app

import android.content.Context

/**
 * Language chosen in the Flutter settings, kept outside the encrypted store so
 * it survives unpairing. Used for texts rendered natively (notification).
 */
object AppLanguage {
    private const val PREFS = "trxflow_settings"
    private const val KEY = "language"

    fun get(context: Context): String =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getString(KEY, "en") ?: "en"

    fun set(context: Context, language: String) {
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).edit().putString(KEY, language).apply()
    }

    fun notificationTitle(context: Context): String =
        if (get(context) == "bn") "TrxFlow চালু আছে" else "TrxFlow is running"

    fun notificationText(context: Context): String =
        if (get(context) == "bn") "bKash, Nagad ও Rocket পেমেন্ট SMS সিঙ্ক হচ্ছে" else "Syncing bKash, Nagad and Rocket payment SMS"

    fun channelName(context: Context): String =
        if (get(context) == "bn") "পেমেন্ট SMS ব্রিজ" else "Payment SMS bridge"
}
