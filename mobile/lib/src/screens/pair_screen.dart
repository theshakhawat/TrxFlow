import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

import '../../l10n/app_localizations.dart';
import '../pairing.dart';
import '../providers.dart';
import 'settings_sheet.dart';

const appVersion = '1.0.0';

class PairScreen extends ConsumerStatefulWidget {
  const PairScreen({super.key});

  @override
  ConsumerState<PairScreen> createState() => _PairScreenState();
}

class _PairScreenState extends ConsumerState<PairScreen> {
  final _scanner = MobileScannerController(formats: const [BarcodeFormat.qrCode]);
  final _manualCode = TextEditingController();
  final _deviceName = TextEditingController();
  bool _busy = false;
  String? _error;

  @override
  void dispose() {
    _scanner.dispose();
    _manualCode.dispose();
    _deviceName.dispose();
    super.dispose();
  }

  Future<void> _pairWith(String raw) async {
    if (_busy) {
      return;
    }

    final l10n = AppLocalizations.of(context);
    final code = PairingCode.tryParse(raw);
    if (code == null) {
      setState(() => _error = l10n.invalidQr);
      return;
    }

    setState(() {
      _busy = true;
      _error = null;
    });

    try {
      final deviceName = _deviceName.text.trim();
      final result = await ref.read(pairingServiceProvider).pair(
            code,
            deviceName: deviceName.isEmpty ? l10n.defaultDeviceName : deviceName,
            appVersion: appVersion,
          );

      await ref.read(nativeBridgeProvider).savePairing(
            apiBase: code.apiBase,
            deviceToken: result.deviceToken,
            merchantName: result.merchantName,
          );

      ref.invalidate(bridgeStatusProvider);
    } on PairingException catch (exception) {
      setState(() => _error = exception.isNetworkError ? l10n.connectionFailed : exception.message);
    } finally {
      if (mounted) {
        setState(() => _busy = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);

    return Scaffold(
      appBar: AppBar(title: Text(l10n.pairTitle), actions: const [SettingsButton()]),
      body: ListView(
        padding: const EdgeInsets.all(24),
        children: [
          Text(l10n.pairInstructions),
          const SizedBox(height: 16),
          TextField(
            controller: _deviceName,
            decoration: InputDecoration(
              labelText: l10n.deviceName,
              hintText: l10n.defaultDeviceName,
              border: const OutlineInputBorder(),
            ),
          ),
          const SizedBox(height: 16),
          ClipRRect(
            borderRadius: BorderRadius.circular(16),
            child: SizedBox(
              height: 280,
              child: MobileScanner(
                controller: _scanner,
                onDetect: (capture) {
                  final value = capture.barcodes.firstOrNull?.rawValue;
                  if (value != null) {
                    _pairWith(value);
                  }
                },
              ),
            ),
          ),
          if (_busy) const Padding(padding: EdgeInsets.all(16), child: Center(child: CircularProgressIndicator())),
          if (_error != null)
            Padding(
              padding: const EdgeInsets.only(top: 16),
              child: Text(_error!, style: TextStyle(color: Theme.of(context).colorScheme.error)),
            ),
          const SizedBox(height: 24),
          ExpansionTile(
            tilePadding: EdgeInsets.zero,
            title: Text(l10n.manualCodeTitle),
            children: [
              TextField(
                controller: _manualCode,
                maxLines: 3,
                decoration: const InputDecoration(border: OutlineInputBorder(), hintText: '{"v":1,"api":"…","token":"…"}'),
              ),
              const SizedBox(height: 8),
              Align(
                alignment: Alignment.centerRight,
                child: FilledButton(onPressed: _busy ? null : () => _pairWith(_manualCode.text), child: Text(l10n.pairButton)),
              ),
            ],
          ),
        ],
      ),
    );
  }
}
