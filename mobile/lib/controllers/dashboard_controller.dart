import 'package:get/get.dart';
import '../models/dashboard.dart';
import '../models/project.dart';
import '../services/api_service.dart';
import '../services/notification_service.dart';

class DashboardController extends GetxController {
  final ApiService _apiService = ApiService();
  final NotificationService _notificationService = NotificationService();

  // Observables
  final Rx<DashboardData?> dashboardData = Rx<DashboardData?>(null);
  final RxBool isLoading = false.obs;
  final RxString errorMessage = ''.obs;
  
  // Track previous task count to detect new tasks
  int _previousTaskCount = 0;

  @override
  void onInit() {
    super.onInit();
    loadDashboard();
  }

  /// Load dashboard data
  Future<void> loadDashboard() async {
    isLoading.value = true;
    errorMessage.value = '';

    try {
      final result = await _apiService.getDashboard();

      // ✅ Handle different response structures
      final dynamic dashboardDataJson = result['dashboard'] ?? result['data'] ?? result;
      
      if (dashboardDataJson != null) {
        dashboardData.value = DashboardData.fromJson(dashboardDataJson);
      } else {
        dashboardData.value = null;
        errorMessage.value = 'Dashboard data not found in response.';
      }

      // Check for new tasks and show notifications
      final currentTaskCount = dashboardData.value?.cards?.length ?? 0;
      if (_previousTaskCount > 0 && currentTaskCount > _previousTaskCount) {
        // New tasks detected
        final newTasksCount = currentTaskCount - _previousTaskCount;
        _notificationService.showTaskUpdateNotification(
          taskId: DateTime.now().millisecondsSinceEpoch,
          taskTitle: 'New Tasks',
          updateMessage: 'You have $newTasksCount new task(s) assigned',
        );
      }
      _previousTaskCount = currentTaskCount;

      isLoading.value = false;
    } catch (e) {
      errorMessage.value = 'Error loading dashboard: $e';
      isLoading.value = false;
    }
  }

  /// Refresh dashboard
  @override
  Future<void> refresh() async {
    await loadDashboard();
  }

  /// Helper getters
  List<Card> get allTasks {
    return dashboardData.value?.cards ?? [];
  }

  List<Project> get projects {
    return dashboardData.value?.projects ?? [];
  }

  DashboardStats? get stats => dashboardData.value?.stats;
}
