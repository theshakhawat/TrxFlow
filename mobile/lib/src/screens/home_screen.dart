import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../l10n/app_localizations.dart';
import '../providers.dart';
import 'pair_screen.dart';
import 'permissions_screen.dart';
import 'status_screen.dart';

/// Routes to the first unfinished onboarding step: permissions → pairing → status.
class HomeScreen extends ConsumerWidget {
  const HomeScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final permissions = ref.watch(permissionsGrantedProvider);
    final status = ref.watch(bridgeStatusProvider);

    return permissions.when(
      loading: () => const _Loading(),
      error: (error, _) => _Error(error),
      data: (granted) {
        if (!granted) {
          return const PermissionsScreen();
        }
        return status.when(
          loading: () => const _Loading(),
          error: (error, _) => _Error(error),
          data: (bridge) => bridge.paired ? const StatusScreen() : const PairScreen(),
        );
      },
    );
  }
}

class _Loading extends StatelessWidget {
  const _Loading();

  @override
  Widget build(BuildContext context) => const Scaffold(body: Center(child: CircularProgressIndicator()));
}

class _Error extends StatelessWidget {
  const _Error(this.error);

  final Object error;

  @override
  Widget build(BuildContext context) {
    return Scaffold(body: Center(child: Text(AppLocalizations.of(context).errorGeneric(error.toString()))));
  }
}
