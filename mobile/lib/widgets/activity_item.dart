import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../models/dashboard.dart';
import '../utils/theme.dart';

class ActivityItem extends StatelessWidget {
  final Activity activity;

  const ActivityItem({
    super.key,
    required this.activity,
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.only(bottom: 8),
      child: ListTile(
        leading: Container(
          padding: const EdgeInsets.all(8),
          decoration: BoxDecoration(
            color: _getActivityColor().withValues(alpha: 0.1),
            borderRadius: BorderRadius.circular(8),
          ),
          child: Icon(
            _getActivityIcon(),
            color: _getActivityColor(),
            size: 20,
          ),
        ),
        title: Text(
          activity.displayText,
          style: const TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.w500,
          ),
          maxLines: 2,
          overflow: TextOverflow.ellipsis,
        ),
        subtitle: Text(
          activity.timeAgo ?? _formatDate(activity.updatedAt ?? DateTime.now()),
          style: TextStyle(
            fontSize: 12,
            color: AppTheme.textSecondary,
          ),
        ),
      ),
    );
  }

  IconData _getActivityIcon() {
    final action = activity.action?.toLowerCase() ?? '';
    final text = activity.displayText.toLowerCase();
    
    if (action.contains('completed') || text.contains('completed')) {
      return Icons.check_circle;
    } else if (action.contains('created') || text.contains('created')) {
      return Icons.add_circle;
    } else if (text.contains('card') || text.contains('task')) {
      return Icons.assignment;
    } else if (text.contains('board')) {
      return Icons.view_kanban;
    } else if (text.contains('project')) {
      return Icons.folder;
    } else if (text.contains('comment')) {
      return Icons.comment;
    }
    return Icons.notifications;
  }

  Color _getActivityColor() {
    final action = activity.action?.toLowerCase() ?? '';
    final status = activity.status?.toLowerCase() ?? '';
    final text = activity.displayText.toLowerCase();
    
    if (action.contains('completed') || status == 'done' || text.contains('completed')) {
      return Colors.green;
    } else if (action.contains('created') || text.contains('created')) {
      return Colors.blue;
    } else if (action.contains('deleted') || text.contains('deleted')) {
      return Colors.red;
    } else if (action.contains('updated') || text.contains('updated')) {
      return Colors.orange;
    } else if (status == 'in progress') {
      return Colors.purple;
    }
    return Colors.grey;
  }

  String _formatDate(DateTime date) {
    final now = DateTime.now();
    final difference = now.difference(date);

    if (difference.inMinutes < 1) {
      return 'Baru saja';
    } else if (difference.inHours < 1) {
      return '${difference.inMinutes} menit yang lalu';
    } else if (difference.inDays < 1) {
      return '${difference.inHours} jam yang lalu';
    } else if (difference.inDays < 7) {
      return '${difference.inDays} hari yang lalu';
    } else {
      return DateFormat('dd MMM yyyy').format(date);
    }
  }
}
