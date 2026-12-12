import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:permission_handler/permission_handler.dart';

import 'native_bridge.dart';
import 'pairing.dart';

final nativeBridgeProvider = Provider((ref) => NativeBridge());

final pairingServiceProvider = Provider((ref) => PairingService());

final bridgeStatusProvider = FutureProvider.autoDispose<BridgeStatus>((ref) {
  return ref.watch(nativeBridgeProvider).status();
});

/// The runtime permissions the bridge cannot work without.
const requiredPermissions = [Permission.sms, Permission.notification];

final permissionsGrantedProvider = FutureProvider.autoDispose<bool>((ref) async {
  for (final permission in requiredPermissions) {
    if (!await permission.isGranted) {
      return false;
    }
  }
  return true;
});
