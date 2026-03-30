import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/siswa_model.dart';
import '../services/api_service.dart';

class AuthProvider with ChangeNotifier {
  SiswaModel? _siswa;
  String? _token;
  bool _isLoading = false;
  String? _errorMessage;

  SiswaModel? get siswa => _siswa;
  String? get token => _token;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  bool get isLoggedIn => _token != null && _siswa != null;

  // Load token dari storage saat app dibuka
  Future<void> loadToken() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      _token = prefs.getString('token');
      
      if (_token != null) {
        // Ambil profil siswa
        final result = await ApiService.getProfile(_token!);
        if (result['success']) {
          _siswa = result['siswa'];
          notifyListeners();
        } else {
          // Token invalid, hapus
          await logout();
        }
      }
    } catch (e) {
      // Jika error (misal: tidak ada koneksi), reset state
      _token = null;
      _siswa = null;
      notifyListeners();
    }
  }

  // Login
  Future<bool> login(String username, String password) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    final result = await ApiService.login(username, password);

    _isLoading = false;

    if (result['success']) {
      _token = result['token'];
      _siswa = result['siswa'];
      
      // Simpan token ke storage
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('token', _token!);
      
      notifyListeners();
      return true;
    } else {
      _errorMessage = result['message'];
      notifyListeners();
      return false;
    }
  }

  // Logout
  Future<void> logout() async {
    if (_token != null) {
      await ApiService.logout(_token!);
    }

    _token = null;
    _siswa = null;
    _errorMessage = null;

    // Hapus token dari storage
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');

    notifyListeners();
  }

  // Clear error message
  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}