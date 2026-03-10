import 'package:get/get.dart';
import 'package:get_storage/get_storage.dart';
import '../models/user.dart';
import '../services/api_service.dart';
import '../utils/constants.dart';

class AuthController extends GetxController {
  final ApiService _apiService = ApiService();
  final _storage = GetStorage();
  
  // Observables
  final Rx<User?> currentUser = Rx<User?>(null);
  final RxBool isLoading = false.obs;
  final RxBool isAuthenticated = false.obs;
  final RxString errorMessage = ''.obs;
  
  @override
  void onInit() {
    super.onInit();
    checkAuth();
  }
  
  // Check if user is authenticated
  Future<void> checkAuth() async {
    try {
      await loadCurrentUser();
      isAuthenticated.value = currentUser.value != null;
    } catch (e) {
      isAuthenticated.value = false;
    }
  }
  
  // Check auth status and return boolean (for splash screen)
  Future<bool> checkAuthStatus() async {
    try {
      await loadCurrentUser();
      return currentUser.value != null;
    } catch (e) {
      return false;
    }
  }
  
  // Load current user data
  Future<void> loadCurrentUser() async {
    try {
      final result = await _apiService.getMe();
      
      if (result['data'] != null) {
        currentUser.value = User.fromJson(result['data']);
        
        // Save user data to storage
        _storage.write(StorageKeys.userId, currentUser.value!.id);
        _storage.write(StorageKeys.userName, currentUser.value!.name);
        _storage.write(StorageKeys.userEmail, currentUser.value!.email);
        _storage.write(StorageKeys.userRole, currentUser.value!.role);
        isAuthenticated.value = true;
      } else {
        currentUser.value = null;
        isAuthenticated.value = false;
      }
    } catch (e) {
      print('Error loading user: $e');
      currentUser.value = null;
      isAuthenticated.value = false;
      await _apiService.clearSession();
    }
  }
  
  // Login
  Future<bool> login(String email, String password) async {
    isLoading.value = true;
    errorMessage.value = '';
    
    try {
      final result = await _apiService.login(email, password);
      
      if (result['success'] == true && result['user'] != null) {
        // Parse user dari response login
        currentUser.value = User.fromJson(result['user']);
        isAuthenticated.value = true;
        
        // Save user data to storage
        _storage.write(StorageKeys.userId, currentUser.value!.id);
        _storage.write(StorageKeys.userName, currentUser.value!.name);
        _storage.write(StorageKeys.userEmail, currentUser.value!.email);
        _storage.write(StorageKeys.userRole, currentUser.value!.role);
        
        isLoading.value = false;
        return true;
      } else {
        errorMessage.value = result['message'] ?? 'Login failed';
        isLoading.value = false;
        return false;
      }
    } catch (e) {
      errorMessage.value = 'Connection error: $e';
      isLoading.value = false;
      return false;
    }
  }
  
  // Register
  Future<bool> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    isLoading.value = true;
    errorMessage.value = '';
    
    try {
      final result = await _apiService.register(
        name: name,
        email: email,
        password: password,
        passwordConfirmation: passwordConfirmation,
      );

      if (result['user'] != null) {
        isLoading.value = false;
        // Don't automatically log in. Let the user do it.
        return true;
      } else {
        errorMessage.value = result['message'] ?? 'Registration failed';
        isLoading.value = false;
        return false;
      }
    } catch (e) {
      errorMessage.value = 'Connection error: $e';
      isLoading.value = false;
      return false;
    }
  }

  // Logout
  Future<void> logout() async {
    try {
      await _apiService.logout();
    } catch (e) {
      print('Error during logout: $e');
    } finally {
      // Clear local data regardless of server outcome
      currentUser.value = null;
      isAuthenticated.value = false;
      _storage.remove(StorageKeys.userId);
      _storage.remove(StorageKeys.userName);
      _storage.remove(StorageKeys.userEmail);
      _storage.remove(StorageKeys.userRole);
    }
  }
  
  // Helper getters
  bool get isTeamLead => currentUser.value?.isTeamLead ?? false;
  bool get isDeveloper => currentUser.value?.isDeveloper ?? false;
  bool get isDesigner => currentUser.value?.isDesigner ?? false;
  String get displayRole => currentUser.value?.displayRole ?? 'Member';
}
