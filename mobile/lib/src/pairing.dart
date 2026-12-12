import 'dart:convert';

import 'package:http/http.dart' as http;

/// Contents of the dashboard QR code: {"v":1,"api":"https://…/api/v1","token":"tf_pair_…"}
class PairingCode {
  const PairingCode({required this.apiBase, required this.token});

  final String apiBase;
  final String token;

  static PairingCode? tryParse(String raw) {
    try {
      final data = jsonDecode(raw.trim());
      if (data is! Map || data['api'] is! String || data['token'] is! String) {
        return null;
      }
      final apiBase = data['api'] as String;
      final uri = Uri.tryParse(apiBase);
      if (uri == null || !(uri.scheme == 'https' || uri.scheme == 'http')) {
        return null;
      }
      return PairingCode(apiBase: apiBase, token: data['token'] as String);
    } on FormatException {
      return null;
    }
  }
}

class PairingResult {
  const PairingResult({required this.deviceToken, required this.merchantName});

  final String deviceToken;
  final String merchantName;
}

class PairingException implements Exception {
  const PairingException(this.message, {this.isNetworkError = false});

  const PairingException.network() : this('network', isNetworkError: true);

  final String message;
  final bool isNetworkError;

  @override
  String toString() => message;
}

class PairingService {
  Future<PairingResult> pair(PairingCode code, {required String deviceName, required String appVersion}) async {
    final http.Response response;
    try {
      response = await http
          .post(
            Uri.parse('${code.apiBase.replaceAll(RegExp(r'/+$'), '')}/device/pair'),
            headers: const {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: jsonEncode({
              'pairing_token': code.token,
              'device_name': deviceName,
              'app_version': appVersion,
            }),
          )
          .timeout(const Duration(seconds: 20));
    } catch (_) {
      throw const PairingException.network();
    }

    final body = jsonDecode(response.body.isEmpty ? '{}' : response.body) as Map<String, dynamic>;

    if (response.statusCode != 201) {
      final errors = body['errors'] as Map<String, dynamic>?;
      final firstError = errors?.values.whereType<List<dynamic>>().firstOrNull?.firstOrNull;
      throw PairingException((firstError ?? body['message'] ?? 'Pairing failed (${response.statusCode})').toString());
    }

    return PairingResult(
      deviceToken: body['device_token'] as String,
      merchantName: body['merchant_name'] as String? ?? '',
    );
  }
}
