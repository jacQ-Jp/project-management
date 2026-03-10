import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:get/get.dart';
import 'package:logger/logger.dart';

class NotificationService {
  static final NotificationService _instance = NotificationService._internal();
  factory NotificationService() => _instance;
  NotificationService._internal();

  final FlutterLocalNotificationsPlugin _notifications = FlutterLocalNotificationsPlugin();
  final Logger _logger = Logger();
  bool _initialized = false;

  /// Initialize notification service
  Future<void> initialize() async {
    if (_initialized) return;

    const androidSettings = AndroidInitializationSettings('@mipmap/ic_launcher');
    const iosSettings = DarwinInitializationSettings(
      requestAlertPermission: true,
      requestBadgePermission: true,
      requestSoundPermission: true,
    );

    const initSettings = InitializationSettings(
      android: androidSettings,
      iOS: iosSettings,
    );

    await _notifications.initialize(
      initSettings,
      onDidReceiveNotificationResponse: _onNotificationTapped,
    );

    _initialized = true;
    _logger.i('Notification service initialized');
  }

  /// Handle notification tap
  void _onNotificationTapped(NotificationResponse response) {
    _logger.i('Notification tapped: ${response.payload}');
    
    if (response.payload != null) {
      // Parse payload and navigate
      final parts = response.payload!.split(':');
      if (parts.length == 2) {
        final type = parts[0];
        final id = parts[1];

        if (type == 'project') {
          // Navigate to project detail
          Get.toNamed('/project-detail', arguments: {'projectId': int.parse(id)});
        } else if (type == 'card') {
          // Navigate to card/task detail
          Get.toNamed('/card-detail', arguments: {'cardId': int.parse(id)});
        }
      }
    }
  }

  /// Show notification for new task
  Future<void> showNewTaskNotification({
    required int taskId,
    required String taskTitle,
    String? projectName,
  }) async {
    if (!_initialized) await initialize();

    const androidDetails = AndroidNotificationDetails(
      'task_channel',
      'Task Notifications',
      channelDescription: 'Notifications for new tasks and updates',
      importance: Importance.high,
      priority: Priority.high,
      playSound: true,
      enableVibration: true,
    );

    const iosDetails = DarwinNotificationDetails(
      presentAlert: true,
      presentBadge: true,
      presentSound: true,
    );

    const details = NotificationDetails(
      android: androidDetails,
      iOS: iosDetails,
    );

    await _notifications.show(
      taskId,
      'New Task Assigned',
      projectName != null 
          ? '$taskTitle - $projectName'
          : taskTitle,
      details,
      payload: 'card:$taskId',
    );

    _logger.i('Notification shown for task: $taskTitle');
  }

  /// Show notification for new project
  Future<void> showNewProjectNotification({
    required int projectId,
    required String projectName,
    String? description,
  }) async {
    if (!_initialized) await initialize();

    const androidDetails = AndroidNotificationDetails(
      'project_channel',
      'Project Notifications',
      channelDescription: 'Notifications for new projects',
      importance: Importance.high,
      priority: Priority.high,
      playSound: true,
      enableVibration: true,
    );

    const iosDetails = DarwinNotificationDetails(
      presentAlert: true,
      presentBadge: true,
      presentSound: true,
    );

    const details = NotificationDetails(
      android: androidDetails,
      iOS: iosDetails,
    );

    await _notifications.show(
      projectId + 10000, // Offset to avoid collision with task IDs
      'New Project',
      description != null 
          ? '$projectName - $description'
          : projectName,
      details,
      payload: 'project:$projectId',
    );

    _logger.i('Notification shown for project: $projectName');
  }

  /// Show notification for task update
  Future<void> showTaskUpdateNotification({
    required int taskId,
    required String taskTitle,
    required String updateMessage,
  }) async {
    if (!_initialized) await initialize();

    const androidDetails = AndroidNotificationDetails(
      'task_update_channel',
      'Task Updates',
      channelDescription: 'Notifications for task status updates',
      importance: Importance.defaultImportance,
      priority: Priority.defaultPriority,
      playSound: true,
    );

    const iosDetails = DarwinNotificationDetails(
      presentAlert: true,
      presentBadge: true,
      presentSound: true,
    );

    const details = NotificationDetails(
      android: androidDetails,
      iOS: iosDetails,
    );

    await _notifications.show(
      taskId + 20000, // Offset for updates
      'Task Updated',
      '$taskTitle - $updateMessage',
      details,
      payload: 'card:$taskId',
    );

    _logger.i('Update notification shown for task: $taskTitle');
  }

  /// Cancel all notifications
  Future<void> cancelAll() async {
    await _notifications.cancelAll();
    _logger.i('All notifications cancelled');
  }

  /// Cancel specific notification
  Future<void> cancel(int id) async {
    await _notifications.cancel(id);
    _logger.i('Notification $id cancelled');
  }
}
