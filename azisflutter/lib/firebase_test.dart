import 'package:flutter/material.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:firebase_auth/firebase_auth.dart';
import 'firebase_options.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  
  try {
    await Firebase.initializeApp(
      options: DefaultFirebaseOptions.currentPlatform,
    );
    print('✅ Firebase initialized successfully!');
    print('📱 Firebase App Name: ${Firebase.app().name}');
    print('🔧 Firebase Options: ${Firebase.app().options.projectId}');
  } catch (e) {
    print('❌ Firebase initialization failed: $e');
  }
  
  runApp(const FirebaseTestApp());
}

class FirebaseTestApp extends StatelessWidget {
  const FirebaseTestApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Firebase Test',
      home: const FirebaseTestScreen(),
    );
  }
}

class FirebaseTestScreen extends StatefulWidget {
  const FirebaseTestScreen({super.key});

  @override
  State<FirebaseTestScreen> createState() => _FirebaseTestScreenState();
}

class _FirebaseTestScreenState extends State<FirebaseTestScreen> {
  String _status = 'Testing Firebase...';
  bool _isLoading = false;

  @override
  void initState() {
    super.initState();
    _testFirebase();
  }

  Future<void> _testFirebase() async {
    setState(() {
      _status = 'Testing Firebase Connection...';
      _isLoading = true;
    });

    try {
      // Test 1: Check Firebase initialization
      final app = Firebase.app();
      setState(() {
        _status = '✅ Firebase App: ${app.name}\n'
            '📱 Project ID: ${app.options.projectId}\n'
            '🌐 API Key: ${app.options.apiKey.substring(0, 10)}...\n\n'
            'Testing Auth...';
      });

      await Future.delayed(const Duration(seconds: 1));

      // Test 2: Try creating a test user
      final auth = FirebaseAuth.instance;
      final testEmail = 'test${DateTime.now().millisecondsSinceEpoch}@test.com';
      final testPassword = 'TestPassword123!';

      setState(() {
        _status += '\n\nCreating test user: $testEmail';
      });

      final userCredential = await auth.createUserWithEmailAndPassword(
        email: testEmail,
        password: testPassword,
      );

      if (userCredential.user != null) {
        setState(() {
          _status += '\n✅ SUCCESS! User created in Firebase!';
          _status += '\n\n🎉 User UID: ${userCredential.user!.uid}';
          _status += '\n📧 Email: ${userCredential.user!.email}';
          _status += '\n\n✅ Firebase Authentication is working!';
          _status += '\n\nCheck Firebase Console → Authentication';
        });

        // Clean up: delete test user
        await Future.delayed(const Duration(seconds: 2));
        await userCredential.user!.delete();
        setState(() {
          _status += '\n\n🗑️ Test user deleted (cleanup)';
        });
      }
    } catch (e) {
      setState(() {
        _status = '❌ ERROR:\n$e\n\n';
        if (e.toString().contains('network')) {
          _status += '🔧 Possible network/firewall issue\n';
          _status += 'Try disabling antivirus/firewall temporarily';
        } else if (e.toString().contains('API key')) {
          _status += '🔧 Firebase config issue\n';
          _status += 'Check firebase_options.dart';
        }
      });
    } finally {
      setState(() {
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Firebase Connection Test'),
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (_isLoading)
              const LinearProgressIndicator(),
            const SizedBox(height: 20),
            Expanded(
              child: SingleChildScrollView(
                child: Text(
                  _status,
                  style: const TextStyle(
                    fontFamily: 'monospace',
                    fontSize: 14,
                  ),
                ),
              ),
            ),
            const SizedBox(height: 20),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _isLoading ? null : _testFirebase,
                child: const Text('Test Again'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
