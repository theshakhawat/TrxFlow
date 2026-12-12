import 'package:flutter_test/flutter_test.dart';
import 'package:trxflow/src/pairing.dart';

void main() {
  test('parses the dashboard QR payload', () {
    final code = PairingCode.tryParse('{"v":1,"api":"https://pay.example.com/api/v1","token":"tf_pair_abc"}');

    expect(code, isNotNull);
    expect(code!.apiBase, 'https://pay.example.com/api/v1');
    expect(code.token, 'tf_pair_abc');
  });

  test('rejects payloads that are not TrxFlow pairing codes', () {
    expect(PairingCode.tryParse('hello'), isNull);
    expect(PairingCode.tryParse('{"api":"ftp://x","token":"t"}'), isNull);
    expect(PairingCode.tryParse('{"api":"https://x"}'), isNull);
  });
}
