import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/siswa_model.dart';
import '../models/tanggungan_model.dart';
import '../utils/password_utils.dart';

class ApiService {
  // Login
  static Future<Map<String, dynamic>> login(String username, String password) async {
    try {
      print('🔵 Attempting login to: ${ApiConfig.login}');
      print('🔵 Username: $username');
      
      final response = await http.post(
        Uri.parse(ApiConfig.login),
        headers: ApiConfig.headers(),
        body: jsonEncode({
          'username': username,
          'password': password,
        }),
      ).timeout(const Duration(seconds: 10));

      print('🔵 Response Status: ${response.statusCode}');
      print('🔵 Response Body: ${response.body}');

      final data = jsonDecode(response.body);

      if (response.statusCode == 200 && data['success'] == true) {
        return {
          'success': true,
          'token': data['data']['token'],
          'siswa': SiswaModel.fromJson(data['data']['siswa']),
        };
      } else {
        return {
          'success': false,
          'message': data['message'] ?? 'Login gagal',
        };
      }
    } catch (e) {
      print('🔴 Error Login: $e');
      return {
        'success': false,
        'message': 'Tidak dapat terhubung ke server. Pastikan server berjalan dan IP benar.',
      };
    }
  }

  // Get Profile
  static Future<Map<String, dynamic>> getProfile(String token) async {
    try {
      final response = await http.get(
        Uri.parse(ApiConfig.profile),
        headers: ApiConfig.headers(token: token),
      ).timeout(const Duration(seconds: 5));

      final data = jsonDecode(response.body);

      if (response.statusCode == 200 && data['success'] == true) {
        return {
          'success': true,
          'siswa': SiswaModel.fromJson(data['data']),
        };
      } else {
        return {
          'success': false,
          'message': data['message'] ?? 'Gagal mengambil profil',
        };
      }
    } catch (e) {
      return {
        'success': false,
        'message': 'Terjadi kesalahan: $e',
      };
    }
  }

  // Get Tanggungan
  static Future<Map<String, dynamic>> getTanggungan(String token) async {
    try {
      final response = await http.get(
        Uri.parse(ApiConfig.tanggungan),
        headers: ApiConfig.headers(token: token),
      );

      final data = jsonDecode(response.body);

      if (response.statusCode == 200 && data['success'] == true) {
        List<TanggunganModel> tanggunganList = (data['data']['tanggungan'] as List)
            .map((item) => TanggunganModel.fromJson(item))
            .toList();

        return {
          'success': true,
          'summary': data['data']['summary'],
          'tanggungan': tanggunganList,
        };
      } else {
        return {
          'success': false,
          'message': data['message'] ?? 'Gagal mengambil tanggungan',
        };
      }
    } catch (e) {
      return {
        'success': false,
        'message': 'Terjadi kesalahan: $e',
      };
    }
  }

  // Get Riwayat Pembayaran
  static Future<Map<String, dynamic>> getRiwayatPembayaran(String token) async {
    try {
      final response = await http.get(
        Uri.parse(ApiConfig.riwayatPembayaran),
        headers: ApiConfig.headers(token: token),
      );

      final data = jsonDecode(response.body);

      if (response.statusCode == 200 && data['success'] == true) {
        List<RiwayatPembayaranModel> riwayatList = (data['data']['riwayat'] as List)
            .map((item) => RiwayatPembayaranModel.fromJson(item))
            .toList();

        return {
          'success': true,
          'summary': data['data']['summary'],
          'riwayat': riwayatList,
        };
      } else {
        return {
          'success': false,
          'message': data['message'] ?? 'Gagal mengambil riwayat',
        };
      }
    } catch (e) {
      return {
        'success': false,
        'message': 'Terjadi kesalahan: $e',
      };
    }
  }

  // Logout
  static Future<Map<String, dynamic>> logout(String token) async {
    try {
      final response = await http.post(
        Uri.parse(ApiConfig.logout),
        headers: ApiConfig.headers(token: token),
      );

      final data = jsonDecode(response.body);

      if (response.statusCode == 200 && data['success'] == true) {
        return {
          'success': true,
          'message': data['message'],
        };
      } else {
        return {
          'success': false,
          'message': data['message'] ?? 'Logout gagal',
        };
      }
    } catch (e) {
      return {
        'success': false,
        'message': 'Terjadi kesalahan: $e',
      };
    }
  }
}