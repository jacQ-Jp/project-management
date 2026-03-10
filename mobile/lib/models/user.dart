class User {
  final int id;
  final String name;
  final String email;
  final String role; // admin or member
  final String? avatar;
  final String? position;
  final String? projectRole; // lead, developer, or designer (dari project_members)
  
  User({
    required this.id,
    required this.name,
    required this.email,
    required this.role,
    this.avatar,
    this.position,
    this.projectRole,
  });
  
  // From JSON (response dari API /api/me atau /api/login)
  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'] ?? 0,
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      role: json['role'] ?? 'member', // dari users.role
      avatar: json['avatar'],
      position: json['position'],
      projectRole: json['project_role'], // dari project_members.role (jika ada)
    );
  }
  
  // To JSON
  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'role': role,
      'avatar': avatar,
      'position': position,
      'project_role': projectRole,
    };
  }
  
  // Helper methods
  bool get isAdmin => role == 'admin';
  bool get isMember => role == 'member';
  bool get isTeamLead => projectRole == 'lead';
  bool get isDeveloper => projectRole == 'developer';
  bool get isDesigner => projectRole == 'designer';
  
  // Display role
  String get displayRole {
    if (isAdmin) return 'Admin';
    if (isTeamLead) return 'Team Lead';
    if (isDeveloper) return 'Developer';
    if (isDesigner) return 'Designer';
    return 'Member';
  }
  
  // Copy with
  User copyWith({
    int? id,
    String? name,
    String? email,
    String? role,
    String? avatar,
    String? position,
    String? projectRole,
  }) {
    return User(
      id: id ?? this.id,
      name: name ?? this.name,
      email: email ?? this.email,
      role: role ?? this.role,
      avatar: avatar ?? this.avatar,
      position: position ?? this.position,
      projectRole: projectRole ?? this.projectRole,
    );
  }
}
