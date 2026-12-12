// ignore: unused_import
import 'package:intl/intl.dart' as intl;
import 'app_localizations.dart';

// ignore_for_file: type=lint

/// The translations for Bengali Bangla (`bn`).
class AppLocalizationsBn extends AppLocalizations {
  AppLocalizationsBn([String locale = 'bn']) : super(locale);

  @override
  String get appTitle => 'TrxFlow';

  @override
  String get settings => 'সেটিংস';

  @override
  String get language => 'ভাষা';

  @override
  String get theme => 'থিম';

  @override
  String get themeSystem => 'সিস্টেম';

  @override
  String get themeLight => 'লাইট';

  @override
  String get themeDark => 'ডার্ক';

  @override
  String errorGeneric(String message) {
    return 'সমস্যা হয়েছে: $message';
  }

  @override
  String get setupTitle => 'TrxFlow সেটআপ';

  @override
  String get permissionsHeading => 'কয়েকটি অনুমতি প্রয়োজন';

  @override
  String get permSmsTitle => 'SMS';

  @override
  String get permSmsText =>
      'শুধু bKash, NAGAD ও 16216 থেকে আসা পেমেন্ট SMS পড়া হয়। ব্যক্তিগত মেসেজ কখনো পাঠানো হয় না।';

  @override
  String get permNotificationTitle => 'নোটিফিকেশন';

  @override
  String get permNotificationText =>
      'ব্যাকগ্রাউন্ডে সার্ভিস চালু রাখতে একটি স্থায়ী নোটিফিকেশন দেখানো হয়।';

  @override
  String get permBatteryTitle => 'ব্যাটারি অপটিমাইজেশন বন্ধ করুন';

  @override
  String get permBatteryText =>
      'না হলে ফোন অ্যাপটি বন্ধ করে দিতে পারে এবং পেমেন্ট মিস হবে। Xiaomi/Oppo/Vivo-তে Autostart-ও চালু করুন।';

  @override
  String get grantPermissions => 'অনুমতি দিন';

  @override
  String get pairTitle => 'ড্যাশবোর্ডের সাথে যুক্ত করুন';

  @override
  String get pairInstructions =>
      'TrxFlow ড্যাশবোর্ড → Devices → \"Generate pairing QR\" চাপুন, তারপর QR কোডটি স্ক্যান করুন।';

  @override
  String get deviceName => 'ডিভাইসের নাম';

  @override
  String get defaultDeviceName => 'আমার অ্যান্ড্রয়েড ফোন';

  @override
  String get invalidQr => 'এটি সঠিক TrxFlow QR কোড নয়।';

  @override
  String get connectionFailed =>
      'সার্ভারে সংযোগ করা যায়নি। ইন্টারনেট সংযোগ চেক করুন।';

  @override
  String get manualCodeTitle => 'স্ক্যান করা যাচ্ছে না? কোড পেস্ট করুন';

  @override
  String get pairButton => 'যুক্ত করুন';

  @override
  String get unpair => 'আনপেয়ার';

  @override
  String get unpairTitle => 'এই ফোন আনপেয়ার করবেন?';

  @override
  String get unpairText => 'এই ফোন থেকে আর কোনো পেমেন্ট SMS সিঙ্ক হবে না।';

  @override
  String get cancel => 'বাতিল';

  @override
  String get statusHealthy => 'সংযুক্ত ও সক্রিয়';

  @override
  String get statusAttention => 'মনোযোগ প্রয়োজন';

  @override
  String statusHealthyText(String merchant) {
    return 'পেমেন্ট SMS স্বয়ংক্রিয়ভাবে $merchant-এ পাঠানো হচ্ছে।';
  }

  @override
  String get errorRevoked =>
      'ড্যাশবোর্ড থেকে এই ডিভাইসটি revoke করা হয়েছে। আনপেয়ার করে আবার যুক্ত করুন।';

  @override
  String get errorOffline =>
      'অফলাইন — ইন্টারনেট ফিরলে SMS নিজে থেকেই পাঠানো হবে।';

  @override
  String errorServer(String code) {
    return 'সার্ভার সমস্যা ($code), নিজে থেকেই আবার চেষ্টা হচ্ছে।';
  }

  @override
  String get lastSync => 'শেষ সিঙ্ক';

  @override
  String get noSmsYet => 'এখনো কোনো পেমেন্ট SMS আসেনি';

  @override
  String get uploadQueue => 'আপলোড কিউ';

  @override
  String get queueEmpty => 'সব SMS পাঠানো হয়েছে';

  @override
  String queuePending(int count) {
    String _temp0 = intl.Intl.pluralLogic(
      count,
      locale: localeName,
      other: '$countটি SMS ইন্টারনেট ফিরলে পাঠানো হবে',
    );
    return '$_temp0';
  }

  @override
  String get batteryTitle => 'ব্যাটারি অপটিমাইজেশন';

  @override
  String get batteryOff => 'বন্ধ আছে ✓';

  @override
  String get batteryOn => 'চালু আছে — অ্যাপ বন্ধ হয়ে যেতে পারে';

  @override
  String get fix => 'ঠিক করুন';

  @override
  String get server => 'সার্ভার';
}
