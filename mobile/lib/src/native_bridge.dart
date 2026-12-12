import 'package:flutter/services.dart';

/// Snapshot of the native SMS bridge.
class BridgeStatus {
  const BridgeStatus({
    required this.paired,
    required this.merchantName,
    required this.apiBase,
    required this.lastSyncAt,
    required this.lastError,
    required this.pendingUploads,
    required this.ignoringBatteryOptimizations,
  });

  factory BridgeStatus.fromMap(Map<dynamic, dynamic> map) {
    final lastSync = (map['lastSyncAt'] as num?)?.toInt() ?? 0;
    return BridgeStatus(
      paired: map['paired'] as bool? ?? false,
      merchantName: map['merchantName'] as String?,
      apiBase: map['apiBase'] as String?,
      lastSyncAt: lastSync > 0 ? DateTime.fromMillisecondsSinceEpoch(lastSync) : null,
      lastError: map['lastError'] as String?,
      pendingUploads: (map['pendingUploads'] as num?)?.toInt() ?? 0,
      ignoringBatteryOptimizations: map['ignoringBatteryOptimizations'] as bool? ?? false,
    );
  }

  final bool paired;
  final String? merchantName;
  final String? apiBase;
  final DateTime? lastSyncAt;
  final String? lastError;
  final int pendingUploads;
  final bool ignoringBatteryOptimizations;
}

/// Thin wrapper over the Kotlin MethodChannel in MainActivity.kt.
class NativeBridge {
  static const _channel = MethodChannel('com.trxflow.app/bridge');

  Future<BridgeStatus> status() async {
    final map = await _channel.invokeMethod<Map<dynamic, dynamic>>('status');
    return BridgeStatus.fromMap(map ?? const {});
  }

  Future<void> savePairing({
    required String apiBase,
    required String deviceToken,
    required String merchantName,
  }) {
    return _channel.invokeMethod('savePairing', {
      'apiBase': apiBase,
      'deviceToken': deviceToken,
      'merchantName': merchantName,
    });
  }

  Future<void> startService() => _channel.invokeMethod('startService');

  /// Language for native texts (foreground notification). Ignored where the native side is absent (tests).
  Future<void> setLanguage(String languageCode) async {
    try {
      await _channel.invokeMethod('setLanguage', {'language': languageCode});
    } on MissingPluginException {
      // Not running on Android.
    }
  }

  Future<void> unpair() => _channel.invokeMethod('unpair');

  Future<void> requestIgnoreBatteryOptimizations() =>
      _channel.invokeMethod('requestIgnoreBatteryOptimizations');
}
