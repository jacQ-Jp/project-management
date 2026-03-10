import 'package:flutter/foundation.dart';
import '../models/dashboard.dart';
import '../services/api_service.dart';

class DashboardProvider with ChangeNotifier {
  final ApiService _apiService = ApiService();

  DashboardStats? _stats;
  bool _isLoading = false;
  String? _errorMessage;
  List<Activity> _recentActivities = [];

  DashboardStats? get stats => _stats;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  List<Activity> get recentActivities => _recentActivities;

  Future<void> fetchDashboard() async {
    try {
      _isLoading = true;
      _errorMessage = null;
      notifyListeners();

      final response = await _apiService.getDashboard();
      _stats = DashboardStats.fromJson(response);
      _recentActivities = []; // TODO: parse from response if available
      _isLoading = false;
      notifyListeners();
    } catch (e) {
      _isLoading = false;
      _errorMessage = e.toString().replaceAll('Exception: ', '');
      notifyListeners();
    }
  }

  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}
