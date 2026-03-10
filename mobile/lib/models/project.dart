import 'user.dart';

class Project {
  final dynamic projectId; // Bisa int atau string
  final String name;
  final String? description;
  final String? status;
  final DateTime? startDate;
  final DateTime? endDate;
  final int? createdBy;
  final DateTime? createdAt;
  final DateTime? updatedAt;
  
  // Statistics
  final int? totalCards;
  final int? todoCards;
  final int? inProgressCards;
  final int? reviewCards;
  final int? doneCards;
  
  // Relations
  final List<ProjectMember>? members;
  final List<Board>? boards;
  final User? creator;
  
  Project({
    required this.projectId,
    required this.name,
    this.description,
    this.status,
    this.startDate,
    this.endDate,
    this.createdBy,
    this.createdAt,
    this.updatedAt,
    this.totalCards,
    this.todoCards,
    this.inProgressCards,
    this.reviewCards,
    this.doneCards,
    this.members,
    this.boards,
    this.creator,
  });
  
  factory Project.fromJson(Map<String, dynamic> json) {
    return Project(
      projectId: json['id'] ?? json['project_id'],
      name: json['name'] ?? '',
      description: json['description'],
      status: json['status'] ?? json['visibility'] ?? 'active',
      startDate: json['start_date'] != null 
          ? DateTime.tryParse(json['start_date']) 
          : null,
      endDate: json['end_date'] != null 
          ? DateTime.tryParse(json['end_date']) 
          : null,
      createdBy: json['created_by'],
      createdAt: json['created_at'] != null 
          ? DateTime.tryParse(json['created_at']) 
          : null,
      updatedAt: json['updated_at'] != null 
          ? DateTime.tryParse(json['updated_at']) 
          : null,
      totalCards: json['total_cards'],
      todoCards: json['todo_cards'],
      inProgressCards: json['in_progress_cards'],
      reviewCards: json['review_cards'],
      doneCards: json['done_cards'],
      members: json['members'] != null
          ? (json['members'] as List)
              .map((m) => ProjectMember.fromJson(m))
              .toList()
          : null,
      boards: json['boards'] != null
          ? (json['boards'] as List).map((b) => Board.fromJson(b)).toList()
          : null,
      creator: json['creator'] != null ? User.fromJson(json['creator']) : null,
    );
  }
  
  Map<String, dynamic> toJson() {
    return {
      'project_id': projectId,
      'name': name,
      'description': description,
      'status': status,
      'start_date': startDate?.toIso8601String(),
      'end_date': endDate?.toIso8601String(),
      'created_by': createdBy,
      'total_cards': totalCards,
      'todo_cards': todoCards,
      'in_progress_cards': inProgressCards,
      'review_cards': reviewCards,
      'done_cards': doneCards,
    };
  }
  
  // Calculate progress percentage
  double get progressPercentage {
    if (totalCards == null || totalCards == 0) return 0.0;
    return ((doneCards ?? 0) / totalCards!) * 100;
  }
}

class ProjectMember {
  final int userId;
  final dynamic projectId;
  final String role; // lead, developer, or designer
  final DateTime? joinedAt;
  final User? user;
  
  ProjectMember({
    required this.userId,
    required this.projectId,
    required this.role,
    this.joinedAt,
    this.user,
  });
  
  factory ProjectMember.fromJson(Map<String, dynamic> json) {
    return ProjectMember(
      userId: json['user_id'] ?? json['id'] ?? 0,
      projectId: json['project_id'],
      role: json['role'] ?? json['pivot']?['role'] ?? 'member',
      joinedAt: json['joined_at'] != null || json['pivot']?['joined_at'] != null
          ? DateTime.tryParse(json['joined_at'] ?? json['pivot']['joined_at'])
          : null,
      user: json['user'] != null ? User.fromJson(json['user']) : null,
    );
  }
}

class Board {
  final dynamic boardId;
  final dynamic projectId;
  final String name;
  final int? position;
  final List<Card>? cards;
  
  Board({
    required this.boardId,
    required this.projectId,
    required this.name,
    this.position,
    this.cards,
  });
  
  factory Board.fromJson(Map<String, dynamic> json) {
    return Board(
      boardId: json['board_id'] ?? json['id'],
      projectId: json['project_id'],
      name: json['name'] ?? '',
      position: json['position'],
      cards: json['cards'] != null
          ? (json['cards'] as List).map((c) => Card.fromJson(c)).toList()
          : null,
    );
  }
}

class Card {
  final dynamic id;
  final dynamic boardId;
  final dynamic projectId;
  final String title;
  final String? description;
  final String priority; // Low, Medium, High
  final String status; // To Do, In Progress, Review, Done
  final DateTime? dueDate;
  final double? estimatedHours;
  final double? actualHours;
  final List<User>? assignees;
  
  Card({
    required this.id,
    required this.boardId,
    required this.projectId,
    required this.title,
    this.description,
    required this.priority,
    required this.status,
    this.dueDate,
    this.estimatedHours,
    this.actualHours,
    this.assignees,
  });
  
  factory Card.fromJson(Map<String, dynamic> json) {
    return Card(
      id: json['id'] ?? json['card_id'],
      boardId: json['board_id'],
      projectId: json['project_id'],
      title: json['title'] ?? '',
      description: json['description'],
      priority: json['priority'] ?? 'Medium',
      status: json['status'] ?? 'To Do',
      dueDate: json['due_date'] != null 
          ? DateTime.tryParse(json['due_date']) 
          : null,
      estimatedHours: json['estimated_hours'] != null
          ? double.tryParse(json['estimated_hours'].toString())
          : null,
      actualHours: json['actual_hours'] != null
          ? double.tryParse(json['actual_hours'].toString())
          : null,
      assignees: json['assignees'] != null
          ? (json['assignees'] as List).map((a) => User.fromJson(a)).toList()
          : null,
    );
  }
}

