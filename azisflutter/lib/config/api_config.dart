import 'package:firebase_auth/firebase_auth.dart' as firebase_auth;
import 'package:shared_preferences/shared_preferences.dart';

class ApiConfig {
  // Ganti dengan IP address komputer Anda di jaringan lokal
  // atau gunakan localhost jika running di emulator Android
  static const String baseUrl = 'http://127.0.0.1:8000'; // untuk Chrome/Web
  // static const String baseUrl = 'http://10.0.2.2:8000'; // untuk Android emulator
  // static const String baseUrl = 'http://192.168.1.100:8000'; // untuk device fisik
  
  static const String apiUrl = '$baseUrl/api';
  
  static Future<Map<String, String>> getHeaders({bool requiresAuth = false}) async {
    Map<String, String> headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    
    if (requiresAuth) {
      // Get Firebase ID token from current user
      final firebase_auth.FirebaseAuth auth = firebase_auth.FirebaseAuth.instance;
      final user = auth.currentUser;
      
      if (user != null) {
        try {
          final idToken = await user.getIdToken();
          if (idToken != null) {
            headers['Authorization'] = 'Bearer $idToken';
          }
        } catch (e) {
          print('Error getting Firebase ID token: $e');
        }
      }
    }
    
    return headers;
  }
}
