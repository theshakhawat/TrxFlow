import 'dart:async';

import 'package:flutter/foundation.dart';
import 'package:flutter/widgets.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:intl/intl.dart' as intl;

import 'app_localizations_bn.dart';
import 'app_localizations_en.dart';

// ignore_for_file: type=lint

/// Callers can lookup localized strings with an instance of AppLocalizations
/// returned by `AppLocalizations.of(context)`.
///
/// Applications need to include `AppLocalizations.delegate()` in their app's
/// `localizationDelegates` list, and the locales they support in the app's
/// `supportedLocales` list. For example:
///
/// ```dart
/// import 'l10n/app_localizations.dart';
///
/// return MaterialApp(
///   localizationsDelegates: AppLocalizations.localizationsDelegates,
///   supportedLocales: AppLocalizations.supportedLocales,
///   home: MyApplicationHome(),
/// );
/// ```
///
/// ## Update pubspec.yaml
///
/// Please make sure to update your pubspec.yaml to include the following
/// packages:
///
/// ```yaml
/// dependencies:
///   # Internationalization support.
///   flutter_localizations:
///     sdk: flutter
///   intl: any # Use the pinned version from flutter_localizations
///
///   # Rest of dependencies
/// ```
///
/// ## iOS Applications
///
/// iOS applications define key application metadata, including supported
/// locales, in an Info.plist file that is built into the application bundle.
/// To configure the locales supported by your app, you’ll need to edit this
/// file.
///
/// First, open your project’s ios/Runner.xcworkspace Xcode workspace file.
/// Then, in the Project Navigator, open the Info.plist file under the Runner
/// project’s Runner folder.
///
/// Next, select the Information Property List item, select Add Item from the
/// Editor menu, then select Localizations from the pop-up menu.
///
/// Select and expand the newly-created Localizations item then, for each
/// locale your application supports, add a new item and select the locale
/// you wish to add from the pop-up menu in the Value field. This list should
/// be consistent with the languages listed in the AppLocalizations.supportedLocales
/// property.
abstract class AppLocalizations {
  AppLocalizations(String locale)
      : localeName = intl.Intl.canonicalizedLocale(locale.toString());

  final String localeName;

  static AppLocalizations of(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations)!;
  }

  static const LocalizationsDelegate<AppLocalizations> delegate =
      _AppLocalizationsDelegate();

  /// A list of this localizations delegate along with the default localizations
  /// delegates.
  ///
  /// Returns a list of localizations delegates containing this delegate along with
  /// GlobalMaterialLocalizations.delegates.
  ///
  /// Additional delegates can be added by appending to this list in
  /// MaterialApp. This list does not have to be used at all if a custom list
  /// of delegates is preferred or required.
  static const List<LocalizationsDelegate<dynamic>> localizationsDelegates =
      <LocalizationsDelegate<dynamic>>[
    delegate,
    ...GlobalMaterialLocalizations.delegates,
  ];

  /// A list of this localizations delegate's supported locales.
  static const List<Locale> supportedLocales = <Locale>[
    Locale('bn'),
    Locale('en')
  ];

  /// No description provided for @appTitle.
  ///
  /// In en, this message translates to:
  /// **'TrxFlow'**
  String get appTitle;

  /// No description provided for @settings.
  ///
  /// In en, this message translates to:
  /// **'Settings'**
  String get settings;

  /// No description provided for @language.
  ///
  /// In en, this message translates to:
  /// **'Language'**
  String get language;

  /// No description provided for @theme.
  ///
  /// In en, this message translates to:
  /// **'Theme'**
  String get theme;

  /// No description provided for @themeSystem.
  ///
  /// In en, this message translates to:
  /// **'System'**
  String get themeSystem;

  /// No description provided for @themeLight.
  ///
  /// In en, this message translates to:
  /// **'Light'**
  String get themeLight;

  /// No description provided for @themeDark.
  ///
  /// In en, this message translates to:
  /// **'Dark'**
  String get themeDark;

  /// No description provided for @errorGeneric.
  ///
  /// In en, this message translates to:
  /// **'Something went wrong: {message}'**
  String errorGeneric(String message);

  /// No description provided for @setupTitle.
  ///
  /// In en, this message translates to:
  /// **'TrxFlow setup'**
  String get setupTitle;

  /// No description provided for @permissionsHeading.
  ///
  /// In en, this message translates to:
  /// **'A few permissions are needed'**
  String get permissionsHeading;

  /// No description provided for @permSmsTitle.
  ///
  /// In en, this message translates to:
  /// **'SMS'**
  String get permSmsTitle;

  /// No description provided for @permSmsText.
  ///
  /// In en, this message translates to:
  /// **'Only payment SMS from bKash, NAGAD and 16216 are read. Personal messages are never sent.'**
  String get permSmsText;

  /// No description provided for @permNotificationTitle.
  ///
  /// In en, this message translates to:
  /// **'Notification'**
  String get permNotificationTitle;

  /// No description provided for @permNotificationText.
  ///
  /// In en, this message translates to:
  /// **'A persistent notification keeps the service running in the background.'**
  String get permNotificationText;

  /// No description provided for @permBatteryTitle.
  ///
  /// In en, this message translates to:
  /// **'Turn off battery optimization'**
  String get permBatteryTitle;

  /// No description provided for @permBatteryText.
  ///
  /// In en, this message translates to:
  /// **'Otherwise the phone may stop the app and payments will be missed. On Xiaomi/Oppo/Vivo also enable Autostart.'**
  String get permBatteryText;

  /// No description provided for @grantPermissions.
  ///
  /// In en, this message translates to:
  /// **'Grant permissions'**
  String get grantPermissions;

  /// No description provided for @pairTitle.
  ///
  /// In en, this message translates to:
  /// **'Connect to your dashboard'**
  String get pairTitle;

  /// No description provided for @pairInstructions.
  ///
  /// In en, this message translates to:
  /// **'In the TrxFlow dashboard go to Devices → \"Generate pairing QR\", then scan the QR code.'**
  String get pairInstructions;

  /// No description provided for @deviceName.
  ///
  /// In en, this message translates to:
  /// **'Device name'**
  String get deviceName;

  /// No description provided for @defaultDeviceName.
  ///
  /// In en, this message translates to:
  /// **'My Android phone'**
  String get defaultDeviceName;

  /// No description provided for @invalidQr.
  ///
  /// In en, this message translates to:
  /// **'This is not a valid TrxFlow QR code.'**
  String get invalidQr;

  /// No description provided for @connectionFailed.
  ///
  /// In en, this message translates to:
  /// **'Could not reach the server. Check your internet connection.'**
  String get connectionFailed;

  /// No description provided for @manualCodeTitle.
  ///
  /// In en, this message translates to:
  /// **'Can\'t scan? Paste the code'**
  String get manualCodeTitle;

  /// No description provided for @pairButton.
  ///
  /// In en, this message translates to:
  /// **'Pair'**
  String get pairButton;

  /// No description provided for @unpair.
  ///
  /// In en, this message translates to:
  /// **'Unpair'**
  String get unpair;

  /// No description provided for @unpairTitle.
  ///
  /// In en, this message translates to:
  /// **'Unpair this phone?'**
  String get unpairTitle;

  /// No description provided for @unpairText.
  ///
  /// In en, this message translates to:
  /// **'Payment SMS from this phone will no longer be synced.'**
  String get unpairText;

  /// No description provided for @cancel.
  ///
  /// In en, this message translates to:
  /// **'Cancel'**
  String get cancel;

  /// No description provided for @statusHealthy.
  ///
  /// In en, this message translates to:
  /// **'Connected and active'**
  String get statusHealthy;

  /// No description provided for @statusAttention.
  ///
  /// In en, this message translates to:
  /// **'Needs attention'**
  String get statusAttention;

  /// No description provided for @statusHealthyText.
  ///
  /// In en, this message translates to:
  /// **'Payment SMS are forwarded to {merchant} automatically.'**
  String statusHealthyText(String merchant);

  /// No description provided for @errorRevoked.
  ///
  /// In en, this message translates to:
  /// **'This device was revoked from the dashboard. Unpair and pair again.'**
  String get errorRevoked;

  /// No description provided for @errorOffline.
  ///
  /// In en, this message translates to:
  /// **'Offline — SMS will be sent automatically when the internet returns.'**
  String get errorOffline;

  /// No description provided for @errorServer.
  ///
  /// In en, this message translates to:
  /// **'Server error {code}, retrying automatically.'**
  String errorServer(String code);

  /// No description provided for @lastSync.
  ///
  /// In en, this message translates to:
  /// **'Last sync'**
  String get lastSync;

  /// No description provided for @noSmsYet.
  ///
  /// In en, this message translates to:
  /// **'No payment SMS received yet'**
  String get noSmsYet;

  /// No description provided for @uploadQueue.
  ///
  /// In en, this message translates to:
  /// **'Upload queue'**
  String get uploadQueue;

  /// No description provided for @queueEmpty.
  ///
  /// In en, this message translates to:
  /// **'All SMS uploaded'**
  String get queueEmpty;

  /// No description provided for @queuePending.
  ///
  /// In en, this message translates to:
  /// **'{count, plural, =1{1 SMS will be sent when the internet returns} other{{count} SMS will be sent when the internet returns}}'**
  String queuePending(int count);

  /// No description provided for @batteryTitle.
  ///
  /// In en, this message translates to:
  /// **'Battery optimization'**
  String get batteryTitle;

  /// No description provided for @batteryOff.
  ///
  /// In en, this message translates to:
  /// **'Disabled ✓'**
  String get batteryOff;

  /// No description provided for @batteryOn.
  ///
  /// In en, this message translates to:
  /// **'Enabled — the app may be stopped'**
  String get batteryOn;

  /// No description provided for @fix.
  ///
  /// In en, this message translates to:
  /// **'Fix'**
  String get fix;

  /// No description provided for @server.
  ///
  /// In en, this message translates to:
  /// **'Server'**
  String get server;
}

class _AppLocalizationsDelegate
    extends LocalizationsDelegate<AppLocalizations> {
  const _AppLocalizationsDelegate();

  @override
  Future<AppLocalizations> load(Locale locale) {
    return SynchronousFuture<AppLocalizations>(lookupAppLocalizations(locale));
  }

  @override
  bool isSupported(Locale locale) =>
      <String>['bn', 'en'].contains(locale.languageCode);

  @override
  bool shouldReload(_AppLocalizationsDelegate old) => false;
}

AppLocalizations lookupAppLocalizations(Locale locale) {
  // Lookup logic when only language code is specified.
  switch (locale.languageCode) {
    case 'bn':
      return AppLocalizationsBn();
    case 'en':
      return AppLocalizationsEn();
  }

  throw FlutterError(
      'AppLocalizations.delegate failed to load unsupported locale "$locale". This is likely '
      'an issue with the localizations generation tool. Please file an issue '
      'on GitHub with a reproducible sample app and the gen-l10n configuration '
      'that was used.');
}
