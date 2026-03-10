import 'package:get/get.dart';
import '../models/project.dart';
import '../services/api_service.dart';
import '../services/notification_service.dart';

class ProjectController extends GetxController {
  final ApiService _apiService = ApiService();
  final NotificationService _notificationService = NotificationService();

  // Observables
  final RxList<Project> projects = <Project>[].obs;
  final Rx<Project?> selectedProject = Rx<Project?>(null);
  final RxBool isLoading = false.obs;
  final RxBool isLoadingDetail = false.obs;
  final RxString errorMessage = ''.obs;

  // Track previous project count to detect new projects
  int _previousProjectCount = 0;

  @override
  void onInit() {
    super.onInit();
    loadProjects();
  }

  // ✅ Load all projects
  Future<void> loadProjects() async {
    isLoading.value = true;
    errorMessage.value = '';

    try {
      final response = await _apiService.getProjects();
      
      print('🔍 Projects Response: $response'); // Debug log
      
      // ✅ Handle different response structures
      final dynamic projectsList = response['projects'] ?? response['data'] ?? [];

      print('📦 Projects List Type: ${projectsList.runtimeType}'); // Debug log
      print('📦 Projects Count: ${projectsList is List ? projectsList.length : 0}'); // Debug log

      if (projectsList is List && projectsList.isNotEmpty) {
        projects.value = projectsList.map((p) {
          print('🔨 Parsing project: $p'); // Debug log
          return Project.fromJson(p as Map<String, dynamic>);
        }).toList();
        print('✅ Loaded ${projects.length} projects'); // Debug log
      } else {
        projects.value = [];
        print('⚠️ No projects found in response'); // Debug log
      }

      // ✅ Deteksi project baru
      final currentProjectCount = projects.length;
      if (_previousProjectCount > 0 && currentProjectCount > _previousProjectCount) {
        final newProjectsCount = currentProjectCount - _previousProjectCount;
        _notificationService.showNewProjectNotification(
          projectId: DateTime.now().millisecondsSinceEpoch,
          projectName: 'New Projects',
          description: 'You have $newProjectsCount new project(s) assigned',
        );
      }
      _previousProjectCount = currentProjectCount;

      isLoading.value = false;
    } catch (e, stackTrace) {
      print('❌ Error loading projects: $e'); // Debug log
      print('📍 Stack trace: $stackTrace'); // Debug log
      errorMessage.value = 'Error loading projects: $e';
      projects.value = []; // Clear projects on error
      isLoading.value = false;
    }
  }

  // ✅ Load project detail
  Future<void> loadProjectDetail(dynamic projectId) async {
    isLoadingDetail.value = true;
    errorMessage.value = '';

    try {
      final result = await _apiService.getProject(projectId);

      // ApiService.getProject() return Map<String, dynamic>
      final data = result['data'] ?? result;
      selectedProject.value = Project.fromJson(data);

      isLoadingDetail.value = false;
    } catch (e) {
      errorMessage.value = 'Error loading project detail: $e';
      isLoadingDetail.value = false;
    }
  }

  // ✅ Refresh projects
  @override
  Future<void> refresh() async {
    await loadProjects();
  }
}
