class ApiConfig {
  // IP Komputer kamu - Pastikan IP ini benar!
  static const String baseUrl = 'http://localhost:8000/api';
  
  // Endpoints
  static const String login = '$baseUrl/login'; // http://192.168.1.101:8000/api/login
  static const String logout = '$baseUrl/logout';
  static const String profile = '$baseUrl/profile';
  static const String tanggungan = '$baseUrl/tanggungan';
  static const String riwayatPembayaran = '$baseUrl/riwayat-pembayaran';
  
  // Headers
  static Map<String, String> headers({String? token}) {
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }
}