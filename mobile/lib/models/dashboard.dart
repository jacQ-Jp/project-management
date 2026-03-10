import 'user.dart';
import 'project.dart';

class Activity {
  final String displayText;
  final String? timeAgo;
  final DateTime? updatedAt;
  final String? action;
  final String? status;

  Activity({
    required this.displayText,
    this.timeAgo,
    this.updatedAt,
    this.action,
    this.status,
  });

  factory Activity.fromJson(Map<String, dynamic> json) {
    return Activity(
      displayText: json['display_text'] ?? '',
      timeAgo: json['time_ago'],
      updatedAt: json['updated_at'] != null
          ? DateTime.tryParse(json['updated_at'])
          : null,
      action: json['action'],
      status: json['status'],
    );
  }
}

class DashboardData {
  final User user;
  final DashboardStats stats;
  final List<Project>? projects;
  final List<Card>? cards; // ✅ ganti dari DashboardCard ke Card

  DashboardData({
    required this.user,
    required this.stats,
    this.projects,
    this.cards,
  });

  factory DashboardData.fromJson(Map<String, dynamic> json) {
    return DashboardData(
      user: User.fromJson(json['user'] ?? {}),
      stats: DashboardStats.fromJson(json['stats'] ?? {}),
      projects: json['projects'] != null
          ? (json['projects'] as List)
              .map((p) => Project.fromJson(p))
              .toList()
          : [],
      cards: json['cards'] != null
          ? (json['cards'] as List)
              .map((c) => Card.fromJson(c))
              .toList()
          : [],
    );
  }
}

class DashboardStats {
  // For Admin
  final int? totalProjects;
  final int? totalUsers;

  // For All Roles
  final int? totalCards;
  final int? totalTasks;
  final int? todoCards;
  final int? inProgressCards;
  final int? reviewCards;
  final int? doneCards;
  final int? todoCount;
  final int? inProgressCount;
  final int? reviewCount;
  final int? doneCount;

  // For Team Lead
  final double? overallProgress;

  // For Developer/Designer
  final double? totalEstimatedHours;
  final double? totalActualHours;

  DashboardStats({
    this.totalProjects,
    this.totalUsers,
    this.totalCards,
    this.totalTasks,
    this.todoCards,
    this.inProgressCards,
    this.reviewCards,
    this.doneCards,
    this.todoCount,
    this.inProgressCount,
    this.reviewCount,
    this.doneCount,
    this.overallProgress,
    this.totalEstimatedHours,
    this.totalActualHours,
  });

  factory DashboardStats.fromJson(Map<String, dynamic> json) {
    return DashboardStats(
      totalProjects: json['total_projects'],
      totalUsers: json['total_users'],
      totalCards: json['total_cards'] ?? json['total_tasks'],
      totalTasks: json['total_tasks'] ?? json['total_cards'],
      todoCards: json['todo_cards'] ?? json['todo_count'],
      inProgressCards: json['in_progress_cards'] ?? json['in_progress_count'],
      reviewCards: json['review_cards'] ?? json['review_count'],
      doneCards: json['done_cards'] ?? json['done_count'],
      todoCount: json['todo_count'] ?? json['todo_cards'],
      inProgressCount: json['in_progress_count'] ?? json['in_progress_cards'],
      reviewCount: json['review_count'] ?? json['review_cards'],
      doneCount: json['done_count'] ?? json['done_cards'],
      overallProgress: json['overall_progress'] != null
          ? double.tryParse(json['overall_progress'].toString())
          : null,
      totalEstimatedHours: json['total_estimated_hours'] != null
          ? double.tryParse(json['total_estimated_hours'].toString())
          : null,
      totalActualHours: json['total_actual_hours'] != null
          ? double.tryParse(json['total_actual_hours'].toString())
          : null,
    );
  }

  // Compatibility getters
  int get todo => todoCards ?? todoCount ?? 0;
  int get inProgress => inProgressCards ?? inProgressCount ?? 0;
  int get review => reviewCards ?? reviewCount ?? 0;
  int get done => doneCards ?? doneCount ?? 0;
  int get total => totalCards ?? totalTasks ?? 0;
}
