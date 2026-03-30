import 'package:flutter/material.dart';
import '../utils/password_utils.dart';

class HashGenerator extends StatelessWidget {
  const HashGenerator({super.key});

  @override
  Widget build(BuildContext context) {
    // Generate hash untuk password "password"
    String hashedPassword = PasswordUtils.hashPassword("password");
    
    return Scaffold(
      appBar: AppBar(title: const Text('Password Hash Generator')),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Original Password: password'),
            const SizedBox(height: 10),
            const Text('Bcrypt Hash:'),
            SelectableText(hashedPassword),
            const SizedBox(height: 20),
            const Text('SQL Update Query:'),
            SelectableText("UPDATE siswa SET password = '$hashedPassword' WHERE password = 'password';"),
          ],
        ),
      ),
    );
  }
}