import '../utils/password_utils.dart';

void main() {
  // Generate hash untuk password "password"
  String hash = PasswordUtils.hashPassword("password");
  
  print('=== BCRYPT HASH GENERATOR ===');
  print('Original: password');
  print('Hash: $hash');
  print('');
  print('SQL Query:');
  print("UPDATE siswa SET password = '$hash' WHERE password = 'password';");
  print('');
  print('=== UNTUK SEMUA SISWA ===');
  print("UPDATE siswa SET password = '$hash';");
}