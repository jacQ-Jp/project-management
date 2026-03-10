class DashboardStats {
  final int totalProjects;
  final int completedCards;
  final int totalMembers;

  DashboardStats({
    required this.totalProjects,
    required this.completedCards,
    required this.totalMembers,
  });

  factory DashboardStats.fromJson(Map<String, dynamic> json) {
    return DashboardStats(
      totalProjects: json['totalProjects'] ?? 0,
      completedCards: json['completedCards'] ?? 0,
      totalMembers: json['totalMembers'] ?? 0,
    );
  }
}
