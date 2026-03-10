import 'package:flutter/foundation.dart';
import '../models/project.dart';
import '../services/api_service.dart';

class ProjectProvider with ChangeNotifier {
  final ApiService _apiService = ApiService();
  
  List<Project> _projects = [];
  Project? _currentProject;
  bool _isLoading = false;
  String? _errorMessage;
  int _currentPage = 1;
  int _lastPage = 1;

  List<Project> get projects => _projects;
  Project? get currentProject => _currentProject;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;
  bool get hasMorePages => _currentPage < _lastPage;

  Future<void> fetchProjects({bool loadMore = false}) async {
    if (_isLoading) return;

    try {
      _isLoading = true;
      _errorMessage = null;
      
      if (!loadMore) {
        _currentPage = 1;
        _projects = [];
      }
      
      notifyListeners();

      final response = await _apiService.getProjects(page: _currentPage);
      final projectsData = response['projects']['data'] as List;
      final newProjects = projectsData.map((json) => Project.fromJson(json)).toList();
      
      if (loadMore) {
        _projects.addAll(newProjects);
      } else {
        _projects = newProjects;
      }
      
      _currentPage = response['projects']['current_page'] ?? 1;
      _lastPage = response['projects']['last_page'] ?? 1;
      
      _isLoading = false;
      notifyListeners();
    } catch (e) {
      _isLoading = false;
      _errorMessage = e.toString().replaceAll('Exception: ', '');
      notifyListeners();
    }
  }

  Future<void> loadMoreProjects() async {
    if (hasMorePages && !_isLoading) {
      _currentPage++;
      await fetchProjects(loadMore: true);
    }
  }

  Future<void> fetchProject(int id) async {
    try {
      _isLoading = true;
      _errorMessage = null;
      notifyListeners();

      final response = await _apiService.getProject(id);
      _currentProject = Project.fromJson(response['project']);
      _isLoading = false;
      notifyListeners();
    } catch (e) {
      _isLoading = false;
      _errorMessage = e.toString().replaceAll('Exception: ', '');
      notifyListeners();
    }
  }

  void clearCurrentProject() {
    _currentProject = null;
    notifyListeners();
  }

  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}
