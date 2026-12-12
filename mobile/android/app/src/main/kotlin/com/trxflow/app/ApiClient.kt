package com.trxflow.app

import org.json.JSONObject
import java.io.IOException
import java.net.HttpURLConnection
import java.net.URL

/** Minimal JSON client for the TrxFlow device API. Blocking: call from a worker thread. */
class ApiClient(private val apiBase: String, private val deviceToken: String) {

    data class Response(val status: Int, val body: String) {
        val isSuccessful get() = status in 200..299
    }

    @Throws(IOException::class)
    fun postSms(sender: String, message: String, receivedAtIso: String): Response =
        post("/device/sms", JSONObject()
            .put("sender", sender)
            .put("message", message)
            .put("received_at", receivedAtIso))

    @Throws(IOException::class)
    fun heartbeat(batteryLevel: Int?, appVersion: String?): Response =
        post("/device/heartbeat", JSONObject()
            .put("battery_level", batteryLevel ?: JSONObject.NULL)
            .put("app_version", appVersion ?: JSONObject.NULL))

    private fun post(path: String, json: JSONObject): Response {
        val connection = (URL(apiBase.trimEnd('/') + path).openConnection() as HttpURLConnection).apply {
            requestMethod = "POST"
            connectTimeout = 15_000
            readTimeout = 20_000
            doOutput = true
            setRequestProperty("Content-Type", "application/json")
            setRequestProperty("Accept", "application/json")
            setRequestProperty("Authorization", "Bearer $deviceToken")
        }

        try {
            connection.outputStream.use { it.write(json.toString().toByteArray(Charsets.UTF_8)) }
            val status = connection.responseCode
            val stream = if (status in 200..299) connection.inputStream else connection.errorStream
            val body = stream?.bufferedReader()?.use { it.readText() } ?: ""
            return Response(status, body)
        } finally {
            connection.disconnect()
        }
    }
}
