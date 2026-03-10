import 'package:dio/dio.dart';
import 'package:logger/logger.dart';
import 'package:get_storage/get_storage.dart';
import '../utils/constants.dart';

class ApiService {
  final Logger _logger = Logger();
  final Dio _dio;
  final GetStorage _storage = GetStorage();

  static final ApiService _instance = ApiService._internal();
  factory ApiService() => _instance;

  ApiService._internal()
      : _dio = Dio(
          BaseOptions(
            baseUrl: ApiConstants.baseUrl, // pastikan di constants: http://127.0.0.1:8000/api/v1
            connectTimeout: const Duration(seconds: 30),
            receiveTimeout: const Duration(seconds: 30),
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
          ),
        ) {
    _dio.interceptors.add(InterceptorsWrapper(
      onRequest: (options, handler) async {
        final token = _storage.read('auth_token');
        if (token != null) {
          options.headers['Authorization'] = 'Bearer $token';
          _logger.i('✅ Token attached: Bearer $token');
        } else {
          _logger.w('⚠️ No token found in storage');
        }
        return handler.next(options);
      },
      onResponse: (response, handler) {
        _logger.d('Response [${response.statusCode}] → ${response.data}');
        return handler.next(response);
      },
      onError: (error, handler) {
        _logger.e('❌ Error: ${error.response?.statusCode} - ${error.message}');
        if (error.response?.statusCode == 401) {
          _logger.w('⚠️ Unauthorized → clearing token');
          clearSession();
        }
        return handler.next(error);
      },
    ));
  }

  // 🔐 TOKEN HANDLING
  Future<void> saveToken(String token) async {
    await _storage.write('auth_token', token);
    _logger.i('💾 Token saved successfully');
  }

  Future<void> clearSession() async {
    await _storage.remove('auth_token');
    _logger.i('🧹 Token cleared');
  }

  // ✅ Helper
  Map<String, dynamic> _handleResponse(Response response) {
    if (response.statusCode != null &&
        response.statusCode! >= 200 &&
        response.statusCode! < 300) {
      return response.data is Map<String, dynamic>
          ? response.data
          : {'data': response.data};
    } else {
      throw Exception(response.data['message'] ?? 'Unexpected error');
    }
  }

  // ======================
  // 🔐 AUTH
  // ======================

  Future<Map<String, dynamic>> login(String email, String password) async {
    try {
      final response = await _dio.post('/login', data: {
        'email': email,
        'password': password,
      });

      final data = _handleResponse(response);

      if (data['token'] != null) {
        await saveToken(data['token']);
      }

      return data;
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Login failed');
    }
  }

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await _dio.post('/register', data: {
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
      });
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Registration failed');
    }
  }

  Future<Map<String, dynamic>> logout() async {
    try {
      final response = await _dio.post('/logout');
      await clearSession();
      return _handleResponse(response);
    } on DioException catch (e) {
      await clearSession();
      throw Exception(e.response?.data['message'] ?? 'Logout failed');
    }
  }

  // ======================
  // 👤 PROFILE & DASHBOARD
  // ======================

  Future<Map<String, dynamic>> getMe() async {
    try {
      final response = await _dio.get('/me');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to get profile');
    }
  }

  Future<Map<String, dynamic>> getDashboard() async {
    try {
      final response = await _dio.get('/dashboards'); // ✅ singular
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to load dashboard');
    }
  }

  Future<Map<String, dynamic>> updateProfile({
    String? name,
    String? email,
    String? currentPassword,
    String? newPassword,
    String? newPasswordConfirmation,
  }) async {
    try {
      final body = <String, dynamic>{};
      if (name != null) body['name'] = name;
      if (email != null) body['email'] = email;
      if (currentPassword != null) body['current_password'] = currentPassword;
      if (newPassword != null) body['new_password'] = newPassword;
      if (newPasswordConfirmation != null) {
        body['new_password_confirmation'] = newPasswordConfirmation;
      }

      final response = await _dio.put('/profile', data: body);
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to update profile');
    }
  }

  // ======================
  // 📁 PROJECTS
  // ======================

  Future<Map<String, dynamic>> getProjects({int page = 1}) async {
    try {
      final response = await _dio.get('/projects', queryParameters: {'page': page});
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to load projects');
    }
  }

  Future<Map<String, dynamic>> getProject(dynamic id) async {
    try {
      final response = await _dio.get('/projects/$id');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to load project');
    }
  }

  Future<Map<String, dynamic>> getProjectComments(dynamic projectId) async {
    try {
      final response = await _dio.get('/projects/$projectId/comments');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to load comments');
    }
  }

  Future<Map<String, dynamic>> addProjectComment(dynamic projectId, String comment) async {
    try {
      final response = await _dio.post('/projects/$projectId/comments', data: {
        'comment': comment,
      });
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to add comment');
    }
  }

  Future<Map<String, dynamic>> getProjectAttachments(dynamic projectId) async {
    try {
      final response = await _dio.get('/projects/$projectId/attachments');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to load attachments');
    }
  }

  Future<Map<String, dynamic>> addProjectAttachment({
    required dynamic projectId,
    required String type,
    String? url,
    String? filePath,
    String? description,
  }) async {
    try {
      FormData formData = FormData.fromMap({
        'type': type,
        if (url != null) 'url': url,
        if (description != null) 'description': description,
        if (filePath != null)
          'file': await MultipartFile.fromFile(filePath),
      });

      final response = await _dio.post(
        '/projects/$projectId/attachments',
        data: formData,
      );
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to add attachment');
    }
  }

  Future<Map<String, dynamic>> markProjectAsComplete(dynamic projectId) async {
    try {
      final response = await _dio.post('/projects/$projectId/complete');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to mark project as complete');
    }
  }

  // ======================
  // ⏱️ HISTORY
  // ======================

  Future<Map<String, dynamic>> getHistory({int page = 1}) async {
    try {
      final response = await _dio.get('/history', queryParameters: {'page': page});
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to load history');
    }
  }

  // ======================
  // 🔔 NOTIFICATIONS
  // ======================

  Future<Map<String, dynamic>> getNotifications({int page = 1}) async {
    try {
      final response = await _dio.get('/notifications', queryParameters: {'page': page});
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to load notifications');
    }
  }

  Future<Map<String, dynamic>> markNotificationAsRead(dynamic id) async {
    try {
      final response = await _dio.post('/notifications/$id/mark-as-read');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to mark notification as read');
    }
  }

  Future<Map<String, dynamic>> markAllNotificationsAsRead() async {
    try {
      final response = await _dio.post('/notifications/mark-all-read');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to mark all notifications as read');
    }
  }

  Future<Map<String, dynamic>> deleteNotification(dynamic id) async {
    try {
      final response = await _dio.delete('/notifications/$id');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to delete notification');
    }
  }

  // ======================
  // 🔑 PASSWORD
  // ======================

  Future<Map<String, dynamic>> changePassword({
    required String currentPassword,
    required String newPassword,
    required String newPasswordConfirmation,
  }) async {
    try {
      final response = await _dio.post('/change-password', data: {
        'current_password': currentPassword,
        'new_password': newPassword,
        'new_password_confirmation': newPasswordConfirmation,
      });
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to change password');
    }
  }

  // ======================
  // 💬 COMMENTS
  // ======================

  Future<Map<String, dynamic>> getCardComments(dynamic cardId) async {
    try {
      final response = await _dio.get('/cards/$cardId/comments');
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to load comments');
    }
  }

  Future<Map<String, dynamic>> addCardComment(dynamic cardId, String comment) async {
    try {
      final response = await _dio.post('/cards/$cardId/comments', data: {
        'comment': comment,
      });
      return _handleResponse(response);
    } on DioException catch (e) {
      throw Exception(e.response?.data['message'] ?? 'Failed to add comment');
    }
  }
}
