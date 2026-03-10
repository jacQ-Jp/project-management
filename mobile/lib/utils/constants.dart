class ApiConstants {
  // Base URL - Sesuaikan dengan Laravel API
  // For Android emulator: 10.0.2.2
  // For iOS simulator: 127.0.0.1 or localhost
  // For Web: 127.0.0.1 or localhost
  // For physical device: use your computer's IP address
  
  // ✅ CHANGE THIS BASED ON YOUR ENVIRONMENT:
  // - Android Emulator: 'http://10.0.2.2:8000/api/v1'
  // - iOS Simulator/Web: 'http://127.0.0.1:8000/api/v1'
  // - Physical Device: 'http://YOUR_IP:8000/api/v1' (e.g., 'http://192.168.1.10:8000/api/v1')
  static const String baseUrl = 'http://127.0.0.1:8000/api/v1';
  
  // Auth Endpoints
  static const String login = '/login';
  static const String register = '/register';
  static const String logout = '/logout';
  static const String me = '/me';
  
  // Dashboard
  static const String dashboard = '/dashboards';

  // Project Endpoints
  static const String projects = '/projects';
  
  // Profile
  static const String profile = '/profile';
  
  // Timeout
  static const Duration timeout = Duration(seconds: 30);
  
  // Headers
  static Map<String, String> headers({String? token}) {
    final Map<String, String> map = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    
    if (token != null && token.isNotEmpty) {
      map['Authorization'] = 'Bearer $token';
    }
    
    return map;
  }
}

class StorageKeys {
  static const String token = 'auth_token';
  static const String user = 'user_data';
  static const String userId = 'user_id';
  static const String userRole = 'user_role';
  static const String userEmail = 'user_email';
  static const String userName = 'user_name';
}

class AppRoutes {
  static const String splash = '/';
  static const String login = '/login';
  static const String register = '/register';
  static const String dashboard = '/dashboard';
  static const String projectList = '/projects';
  static const String projectDetail = '/project-detail';
  static const String profile = '/profile';
}
