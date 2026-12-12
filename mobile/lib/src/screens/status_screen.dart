import 'dart:async';

import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:intl/intl.dart';

import '../../l10n/app_localizations.dart';
import '../native_bridge.dart';
import '../providers.dart';
import 'settings_sheet.dart';

class StatusScreen extends ConsumerStatefulWidget {
  const StatusScreen({super.key});

  @override
  ConsumerState<StatusScreen> createState() => _StatusScreenState();
}

class _StatusScreenState extends ConsumerState<StatusScreen> with WidgetsBindingObserver {
  Timer? _refreshTimer;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    ref.read(nativeBridgeProvider).startService();
    _refreshTimer = Timer.periodic(const Duration(seconds: 10), (_) => ref.invalidate(bridgeStatusProvider));
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    _refreshTimer?.cancel();
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.resumed) {
      ref.invalidate(bridgeStatusProvider);
    }
  }

  Future<void> _confirmUnpair() async {
    final l10n = AppLocalizations.of(context);
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: Text(l10n.unpairTitle),
        content: Text(l10n.unpairText),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context, false), child: Text(l10n.cancel)),
          FilledButton(onPressed: () => Navigator.pop(context, true), child: Text(l10n.unpair)),
        ],
      ),
    );

    if (confirmed == true) {
      await ref.read(nativeBridgeProvider).unpair();
      ref.invalidate(bridgeStatusProvider);
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);
    final status = ref.watch(bridgeStatusProvider).valueOrNull;

    return Scaffold(
      appBar: AppBar(
        title: Text(l10n.appTitle),
        actions: [
          const SettingsButton(),
          IconButton(onPressed: _confirmUnpair, icon: const Icon(Icons.link_off), tooltip: l10n.unpair),
        ],
      ),
      body: status == null
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: () async => ref.invalidate(bridgeStatusProvider),
              child: ListView(padding: const EdgeInsets.all(24), children: _content(context, l10n, status)),
            ),
    );
  }

  /// Native code stores error codes ("revoked", "offline", "server:503") so they can be shown in the user's language.
  String _errorText(AppLocalizations l10n, String code) {
    if (code == 'revoked') {
      return l10n.errorRevoked;
    }
    if (code == 'offline') {
      return l10n.errorOffline;
    }
    if (code.startsWith('server:')) {
      return l10n.errorServer(code.substring('server:'.length));
    }
    return code;
  }

  List<Widget> _content(BuildContext context, AppLocalizations l10n, BridgeStatus status) {
    final healthy = status.lastError == null;
    final colors = Theme.of(context).colorScheme;
    final localeName = Localizations.localeOf(context).toLanguageTag();

    return [
      Card(
        color: healthy ? colors.primaryContainer : colors.errorContainer,
        child: ListTile(
          leading: Icon(healthy ? Icons.check_circle : Icons.warning_amber, size: 36),
          title: Text(healthy ? l10n.statusHealthy : l10n.statusAttention),
          subtitle: Text(healthy ? l10n.statusHealthyText(status.merchantName ?? 'TrxFlow') : _errorText(l10n, status.lastError!)),
        ),
      ),
      const SizedBox(height: 16),
      ListTile(
        leading: const Icon(Icons.sync),
        title: Text(l10n.lastSync),
        subtitle: Text(
          status.lastSyncAt == null ? l10n.noSmsYet : DateFormat.yMMMd(localeName).add_jm().format(status.lastSyncAt!.toLocal()),
        ),
      ),
      ListTile(
        leading: const Icon(Icons.outbox_outlined),
        title: Text(l10n.uploadQueue),
        subtitle: Text(status.pendingUploads == 0 ? l10n.queueEmpty : l10n.queuePending(status.pendingUploads)),
      ),
      ListTile(
        leading: Icon(status.ignoringBatteryOptimizations ? Icons.battery_full : Icons.battery_alert),
        title: Text(l10n.batteryTitle),
        subtitle: Text(status.ignoringBatteryOptimizations ? l10n.batteryOff : l10n.batteryOn),
        trailing: status.ignoringBatteryOptimizations
            ? null
            : TextButton(
                onPressed: () => ref.read(nativeBridgeProvider).requestIgnoreBatteryOptimizations(),
                child: Text(l10n.fix),
              ),
      ),
      ListTile(
        leading: const Icon(Icons.dns_outlined),
        title: Text(l10n.server),
        subtitle: Text(status.apiBase ?? ''),
      ),
    ];
  }
}
