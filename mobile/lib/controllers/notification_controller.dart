import 'package:flutter/material.dart';
import 'package:get/get.dart';
import '../services/api_service.dart';
import '../services/notification_service.dart';
import 'dart:async';

class NotificationController extends GetxController {
  final ApiService _apiService = ApiService();
  final NotificationService _notificationService = NotificationService();
  final RxList<Map<String, dynamic>> notifications = <Map<String, dynamic>>[].obs;
  final RxBool isLoading = false.obs;
  final RxInt unreadCount = 0.obs;
  
  Timer? _pollingTimer;
  int _previousNotificationCount = 0;

  @override
  void onInit() {
    super.onInit();
    loadNotifications();
    _startPolling();
  }

  @override
  void onClose() {
    _pollingTimer?.cancel();
    super.onClose();
  }

  void _startPolling() {
    // Poll for new notifications every 30 seconds
    _pollingTimer = Timer.periodic(const Duration(seconds: 30), (timer) {
      _checkForNewNotifications();
    });
  }

  Future<void> _checkForNewNotifications() async {
    try {
      final response = await _apiService.getNotifications();
      
      List<Map<String, dynamic>> newNotifications = [];
      if (response['notifications'] != null) {
        newNotifications = List<Map<String, dynamic>>.from(
          response['notifications'].map((n) => Map<String, dynamic>.from(n))
        );
      } else if (response['data'] != null) {
        newNotifications = List<Map<String, dynamic>>.from(
          response['data'].map((n) => Map<String, dynamic>.from(n))
        );
      }
      
      // Check if there are new notifications
      if (newNotifications.length > _previousNotificationCount) {
        final newCount = newNotifications.length - _previousNotificationCount;
        
        // Show local notification for new notifications
        for (int i = 0; i < newCount && i < newNotifications.length; i++) {
          final notification = newNotifications[i];
          final type = notification['type'] ?? '';
          
          if (type.contains('project') || type.contains('Project')) {
            await _notificationService.showNewProjectNotification(
              projectId: notification['id'] ?? 0,
              projectName: notification['title'] ?? 'New Project',
              description: notification['message'],
            );
          } else {
            await _notificationService.showNewTaskNotification(
              taskId: notification['id'] ?? 0,
              taskTitle: notification['title'] ?? 'New Task',
              projectName: notification['message'],
            );
          }
        }
        
        notifications.value = newNotifications;
        _updateUnreadCount();
      }
      
      _previousNotificationCount = newNotifications.length;
    } catch (e) {
      // Silently fail
    }
  }

  Future<void> loadNotifications() async {
    isLoading.value = true;
    try {
      final response = await _apiService.getNotifications();
      
      if (response['notifications'] != null) {
        notifications.value = List<Map<String, dynamic>>.from(
          response['notifications'].map((n) => Map<String, dynamic>.from(n))
        );
      } else if (response['data'] != null) {
        notifications.value = List<Map<String, dynamic>>.from(
          response['data'].map((n) => Map<String, dynamic>.from(n))
        );
      }
      
      _updateUnreadCount();
    } catch (e) {
      // If API fails, show empty list
      notifications.value = [];
      _updateUnreadCount();
    } finally {
      isLoading.value = false;
    }
  }

  Future<void> markAsRead(int id) async {
    try {
      await _apiService.markNotificationAsRead(id);
      final index = notifications.indexWhere((n) => n['id'] == id);
      if (index != -1) {
        notifications[index]['read_at'] = DateTime.now().toIso8601String();
        notifications.refresh();
        _updateUnreadCount();
      }
    } catch (e) {
      // Silently update UI even if API fails
      final index = notifications.indexWhere((n) => n['id'] == id);
      if (index != -1) {
        notifications[index]['read_at'] = DateTime.now().toIso8601String();
        notifications.refresh();
        _updateUnreadCount();
      }
    }
  }

  Future<void> markAllAsRead() async {
    try {
      await _apiService.markAllNotificationsAsRead();
      for (var notification in notifications) {
        notification['read_at'] = DateTime.now().toIso8601String();
      }
      notifications.refresh();
      _updateUnreadCount();
      Get.snackbar('Success', 'All notifications marked as read',
        backgroundColor: Colors.green, colorText: Colors.white);
    } catch (e) {
      Get.snackbar('Error', 'Failed to mark all notifications as read',
        backgroundColor: Colors.red, colorText: Colors.white);
    }
  }

  Future<void> deleteNotification(int id) async {
    try {
      await _apiService.deleteNotification(id);
      notifications.removeWhere((n) => n['id'] == id);
      _updateUnreadCount();
      Get.snackbar('Success', 'Notification deleted',
        backgroundColor: Colors.green, colorText: Colors.white);
    } catch (e) {
      Get.snackbar('Error', 'Failed to delete notification',
        backgroundColor: Colors.red, colorText: Colors.white);
    }
  }

  void _updateUnreadCount() {
    unreadCount.value = notifications.where((n) => n['read_at'] == null).length;
  }

  void addNotification(Map<String, dynamic> notification) {
    notifications.insert(0, notification);
    _updateUnreadCount();
  }
}
