import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:permission_handler/permission_handler.dart';

import '../../l10n/app_localizations.dart';
import '../providers.dart';
import 'settings_sheet.dart';

class PermissionsScreen extends ConsumerWidget {
  const PermissionsScreen({super.key});

  Future<void> _grant(WidgetRef ref) async {
    final results = await requiredPermissions.request();

    if (results.values.any((status) => status.isPermanentlyDenied)) {
      await openAppSettings();
    }

    await ref.read(nativeBridgeProvider).requestIgnoreBatteryOptimizations();
    ref.invalidate(permissionsGrantedProvider);
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final l10n = AppLocalizations.of(context);

    return Scaffold(
      appBar: AppBar(title: Text(l10n.setupTitle), actions: const [SettingsButton()]),
      body: ListView(
        padding: const EdgeInsets.all(24),
        children: [
          Text(l10n.permissionsHeading, style: Theme.of(context).textTheme.headlineSmall),
          const SizedBox(height: 16),
          _Item(icon: Icons.sms_outlined, title: l10n.permSmsTitle, text: l10n.permSmsText),
          _Item(icon: Icons.notifications_outlined, title: l10n.permNotificationTitle, text: l10n.permNotificationText),
          _Item(icon: Icons.battery_charging_full_outlined, title: l10n.permBatteryTitle, text: l10n.permBatteryText),
          const SizedBox(height: 24),
          FilledButton(onPressed: () => _grant(ref), child: Text(l10n.grantPermissions)),
        ],
      ),
    );
  }
}

class _Item extends StatelessWidget {
  const _Item({required this.icon, required this.title, required this.text});

  final IconData icon;
  final String title;
  final String text;

  @override
  Widget build(BuildContext context) {
    return ListTile(
      contentPadding: EdgeInsets.zero,
      leading: Icon(icon, size: 32),
      title: Text(title),
      subtitle: Text(text),
    );
  }
}
