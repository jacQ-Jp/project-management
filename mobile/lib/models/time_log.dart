class TimeLog {
  final int id;
  final int cardId;
  final int userId;
  final DateTime startTime;
  final DateTime? endTime;
  final int duration;

  TimeLog({
    required this.id,
    required this.cardId,
    required this.userId,
    required this.startTime,
    this.endTime,
    required this.duration,
  });

  factory TimeLog.fromJson(Map<String, dynamic> json) {
    return TimeLog(
      id: json['id'],
      cardId: json['card_id'],
      userId: json['user_id'],
      startTime: DateTime.parse(json['start_time']),
      endTime: json['end_time'] != null ? DateTime.parse(json['end_time']) : null,
      duration: json['duration'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'card_id': cardId,
      'user_id': userId,
      'start_time': startTime.toIso8601String(),
      'end_time': endTime?.toIso8601String(),
      'duration': duration,
    };
  }
}
