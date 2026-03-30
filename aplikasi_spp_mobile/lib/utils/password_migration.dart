import '../utils/password_utils.dart';

class PasswordMigration {
  // Hash password untuk siswa baru atau update password
  static String hashPasswordForStudent(String plainPassword) {
    return PasswordUtils.hashPassword(plainPassword);
  }
  
  // Contoh hash password default
  static void generateDefaultPasswords() {
    print('Password "password" -> ${hashPasswordForStudent("password")}');
    print('Password "123456" -> ${hashPasswordForStudent("123456")}');
    print('Password "siswa123" -> ${hashPasswordForStudent("siswa123")}');
  }
}