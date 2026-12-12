// ignore: unused_import
import 'package:intl/intl.dart' as intl;
import 'app_localizations.dart';

// ignore_for_file: type=lint

/// The translations for English (`en`).
class AppLocalizationsEn extends AppLocalizations {
  AppLocalizationsEn([String locale = 'en']) : super(locale);

  @override
  String get appTitle => 'TrxFlow';

  @override
  String get settings => 'Settings';

  @override
  String get language => 'Language';

  @override
  String get theme => 'Theme';

  @override
  String get themeSystem => 'System';

  @override
  String get themeLight => 'Light';

  @override
  String get themeDark => 'Dark';

  @override
  String errorGeneric(String message) {
    return 'Something went wrong: $message';
  }

  @override
  String get setupTitle => 'TrxFlow setup';

  @override
  String get permissionsHeading => 'A few permissions are needed';

  @override
  String get permSmsTitle => 'SMS';

  @override
  String get permSmsText =>
      'Only payment SMS from bKash, NAGAD and 16216 are read. Personal messages are never sent.';

  @override
  String get permNotificationTitle => 'Notification';

  @override
  String get permNotificationText =>
      'A persistent notification keeps the service running in the background.';

  @override
  String get permBatteryTitle => 'Turn off battery optimization';

  @override
  String get permBatteryText =>
      'Otherwise the phone may stop the app and payments will be missed. On Xiaomi/Oppo/Vivo also enable Autostart.';

  @override
  String get grantPermissions => 'Grant permissions';

  @override
  String get pairTitle => 'Connect to your dashboard';

  @override
  String get pairInstructions =>
      'In the TrxFlow dashboard go to Devices → \"Generate pairing QR\", then scan the QR code.';

  @override
  String get deviceName => 'Device name';

  @override
  String get defaultDeviceName => 'My Android phone';

  @override
  String get invalidQr => 'This is not a valid TrxFlow QR code.';

  @override
  String get connectionFailed =>
      'Could not reach the server. Check your internet connection.';

  @override
  String get manualCodeTitle => 'Can\'t scan? Paste the code';

  @override
  String get pairButton => 'Pair';

  @override
  String get unpair => 'Unpair';

  @override
  String get unpairTitle => 'Unpair this phone?';

  @override
  String get unpairText =>
      'Payment SMS from this phone will no longer be synced.';

  @override
  String get cancel => 'Cancel';

  @override
  String get statusHealthy => 'Connected and active';

  @override
  String get statusAttention => 'Needs attention';

  @override
  String statusHealthyText(String merchant) {
    return 'Payment SMS are forwarded to $merchant automatically.';
  }

  @override
  String get errorRevoked =>
      'This device was revoked from the dashboard. Unpair and pair again.';

  @override
  String get errorOffline =>
      'Offline — SMS will be sent automatically when the internet returns.';

  @override
  String errorServer(String code) {
    return 'Server error $code, retrying automatically.';
  }

  @override
  String get lastSync => 'Last sync';

  @override
  String get noSmsYet => 'No payment SMS received yet';

  @override
  String get uploadQueue => 'Upload queue';

  @override
  String get queueEmpty => 'All SMS uploaded';

  @override
  String queuePending(int count) {
    String _temp0 = intl.Intl.pluralLogic(
      count,
      locale: localeName,
      other: '$count SMS will be sent when the internet returns',
      one: '1 SMS will be sent when the internet returns',
    );
    return '$_temp0';
  }

  @override
  String get batteryTitle => 'Battery optimization';

  @override
  String get batteryOff => 'Disabled ✓';

  @override
  String get batteryOn => 'Enabled — the app may be stopped';

  @override
  String get fix => 'Fix';

  @override
  String get server => 'Server';
}
