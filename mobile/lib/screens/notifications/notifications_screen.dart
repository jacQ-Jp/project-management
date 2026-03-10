import 'package:flutter/material.dart';
import 'package:get/get.dart';
import '../../controllers/notification_controller.dart';
import 'package:intl/intl.dart';

class NotificationsScreen extends StatelessWidget {
  const NotificationsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final NotificationController controller = Get.put(NotificationController());

    return Scaffold(
      backgroundColor: const Color(0xFF1A1D2E),
      appBar: AppBar(
        title: const Text('Notifications'),
        backgroundColor: Colors.transparent,
        elevation: 0,
        actions: [
          Obx(() => controller.notifications.isNotEmpty
              ? TextButton.icon(
                  onPressed: () => controller.markAllAsRead(),
                  icon: const Icon(Icons.done_all, size: 18),
                  label: const Text('Mark all read'),
                  style: TextButton.styleFrom(
                    foregroundColor: Colors.blue,
                  ),
                )
              : const SizedBox()),
        ],
      ),
      body: Obx(() {
        if (controller.isLoading.value && controller.notifications.isEmpty) {
          return const Center(child: CircularProgressIndicator());
        }

        if (controller.notifications.isEmpty) {
          return Center(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(
                  Icons.notifications_off_outlined,
                  size: 80,
                  color: Colors.white.withValues(alpha: 0.3),
                ),
                const SizedBox(height: 16),
                Text(
                  'No notifications yet',
                  style: TextStyle(
                    color: Colors.white.withValues(alpha: 0.5),
                    fontSize: 16,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  'You\'ll see notifications here when there\'s activity',
                  style: TextStyle(
                    color: Colors.white.withValues(alpha: 0.3),
                    fontSize: 12,
                  ),
                  textAlign: TextAlign.center,
                ),
              ],
            ),
          );
        }

        return RefreshIndicator(
          onRefresh: () => controller.loadNotifications(),
          child: ListView.builder(
            padding: const EdgeInsets.all(16),
            itemCount: controller.notifications.length,
            itemBuilder: (context, index) {
              final notification = controller.notifications[index];
              return _buildNotificationCard(notification, controller);
            },
          ),
        );
      }),
    );
  }

  Widget _buildNotificationCard(
    Map<String, dynamic> notification,
    NotificationController controller,
  ) {
    final bool isRead = notification['read_at'] != null;
    final String type = notification['type'] ?? 'info';
    final String title = notification['title'] ?? notification['data']?['title'] ?? 'Notification';
    final String message = notification['message'] ?? notification['data']?['message'] ?? '';
    final dynamic createdAt = notification['created_at'];

    IconData icon;
    Color iconColor;

    switch (type) {
      case 'task':
        icon = Icons.task_alt;
        iconColor = Colors.blue;
        break;
      case 'project':
        icon = Icons.folder;
        iconColor = Colors.purple;
        break;
      case 'comment':
        icon = Icons.comment;
        iconColor = Colors.green;
        break;
      case 'mention':
        icon = Icons.alternate_email;
        iconColor = Colors.orange;
        break;
      case 'status':
        icon = Icons.update;
        iconColor = Colors.cyan;
        break;
      default:
        icon = Icons.notifications;
        iconColor = Colors.grey;
    }

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: isRead 
            ? const Color(0xFF252838) 
            : const Color(0xFF2D3348),
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: isRead 
              ? Colors.white.withValues(alpha: 0.1) 
              : Colors.blue.withValues(alpha: 0.3),
        ),
      ),
      child: ListTile(
        contentPadding: const EdgeInsets.all(16),
        leading: Container(
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: iconColor.withValues(alpha: 0.2),
            borderRadius: BorderRadius.circular(12),
          ),
          child: Icon(icon, color: iconColor, size: 24),
        ),
        title: Row(
          children: [
            Expanded(
              child: Text(
                title,
                style: TextStyle(
                  color: Colors.white,
                  fontWeight: isRead ? FontWeight.normal : FontWeight.bold,
                  fontSize: 15,
                ),
              ),
            ),
            if (!isRead)
              Container(
                width: 8,
                height: 8,
                decoration: const BoxDecoration(
                  color: Colors.blue,
                  shape: BoxShape.circle,
                ),
              ),
          ],
        ),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const SizedBox(height: 8),
            Text(
              message,
              style: const TextStyle(
                color: Colors.white70,
                fontSize: 13,
              ),
            ),
            const SizedBox(height: 8),
            Row(
              children: [
                Icon(
                  Icons.access_time,
                  size: 12,
                  color: Colors.white.withValues(alpha: 0.5),
                ),
                const SizedBox(width: 4),
                Text(
                  _formatDate(createdAt),
                  style: TextStyle(
                    color: Colors.white.withValues(alpha: 0.5),
                    fontSize: 11,
                  ),
                ),
              ],
            ),
          ],
        ),
        trailing: PopupMenuButton<String>(
          icon: const Icon(Icons.more_vert, color: Colors.white54),
          onSelected: (value) {
            if (value == 'mark_read') {
              controller.markAsRead(notification['id']);
            } else if (value == 'delete') {
              controller.deleteNotification(notification['id']);
            }
          },
          itemBuilder: (context) => [
            if (!isRead)
              const PopupMenuItem(
                value: 'mark_read',
                child: Row(
                  children: [
                    Icon(Icons.mark_email_read, size: 18),
                    SizedBox(width: 8),
                    Text('Mark as read'),
                  ],
                ),
              ),
            const PopupMenuItem(
              value: 'delete',
              child: Row(
                children: [
                  Icon(Icons.delete, size: 18, color: Colors.red),
                  SizedBox(width: 8),
                  Text('Delete', style: TextStyle(color: Colors.red)),
                ],
              ),
            ),
          ],
        ),
        onTap: () async {
          // Mark as read without navigation error
          if (!isRead) {
            try {
              await controller.markAsRead(notification['id']);
            } catch (e) {
              // Silently fail if mark as read fails
            }
          }
          
          // Navigate to related screen based on notification data
          if (notification['data'] != null) {
            final data = notification['data'] as Map<String, dynamic>;
            if (data['project_id'] != null) {
              // Close notifications screen first
              Get.back();
              // Then navigate to project detail
              await Future.delayed(const Duration(milliseconds: 100));
              Get.toNamed('/project-detail', arguments: {'projectId': data['project_id']});
            } else if (data['card_id'] != null) {
              Get.back();
              await Future.delayed(const Duration(milliseconds: 100));
              Get.toNamed('/task-detail', arguments: {'cardId': data['card_id']});
            }
          }
        },
      ),
    );
  }

  String _formatDate(dynamic date) {
    if (date == null) return '';
    try {
      final DateTime dateTime = date is DateTime ? date : DateTime.parse(date);
      final now = DateTime.now();
      final difference = now.difference(dateTime);

      if (difference.inDays > 7) {
        return DateFormat('MMM dd, yyyy').format(dateTime);
      } else if (difference.inDays > 0) {
        return '${difference.inDays}d ago';
      } else if (difference.inHours > 0) {
        return '${difference.inHours}h ago';
      } else if (difference.inMinutes > 0) {
        return '${difference.inMinutes}m ago';
      } else {
        return 'Just now';
      }
    } catch (e) {
      return '';
    }
  }
}
