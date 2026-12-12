import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:trxflow/main.dart';
import 'package:trxflow/src/screens/settings_sheet.dart';
import 'package:trxflow/src/settings.dart';

Future<ProviderContainer> pumpApp(WidgetTester tester, Map<String, Object> storedPreferences) async {
  SharedPreferences.setMockInitialValues(storedPreferences);
  final preferences = await SharedPreferences.getInstance();
  final container = ProviderContainer(overrides: [sharedPreferencesProvider.overrideWithValue(preferences)]);

  await tester.pumpWidget(
    UncontrolledProviderScope(
      container: container,
      child: const TrxFlowApp(home: Scaffold(body: SettingsSheet())),
    ),
  );
  await tester.pumpAndSettle();

  return container;
}

void main() {
  testWidgets('defaults to English and the system theme', (tester) async {
    final container = await pumpApp(tester, {});

    expect(container.read(localeProvider), const Locale('en'));
    expect(container.read(themeModeProvider), ThemeMode.system);
    expect(find.text('Settings'), findsOneWidget);
  });

  testWidgets('switching to Bangla translates the UI and is remembered', (tester) async {
    await pumpApp(tester, {});

    await tester.tap(find.text('বাংলা'));
    await tester.pumpAndSettle();

    expect(find.text('সেটিংস'), findsOneWidget);
    expect((await SharedPreferences.getInstance()).getString('locale'), 'bn');
  });

  testWidgets('choosing dark mode applies the dark theme and is remembered', (tester) async {
    await pumpApp(tester, {});

    await tester.tap(find.text('Dark'));
    await tester.pumpAndSettle();

    final app = tester.widget<MaterialApp>(find.byType(MaterialApp));
    expect(app.themeMode, ThemeMode.dark);
    expect((await SharedPreferences.getInstance()).getString('theme_mode'), 'dark');
  });

  testWidgets('restores saved preferences on start', (tester) async {
    await pumpApp(tester, {'locale': 'bn', 'theme_mode': 'light'});

    expect(find.text('সেটিংস'), findsOneWidget);
    expect(tester.widget<MaterialApp>(find.byType(MaterialApp)).themeMode, ThemeMode.light);
  });
}
