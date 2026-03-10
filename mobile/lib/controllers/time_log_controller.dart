import 'package:get/get.dart';
import '../services/api_service.dart';
import '../models/time_log.dart';

class TimeLogController extends GetxController {
  final ApiService _apiService = ApiService();

  final Rx<TimeLog?> activeTimeLog = Rx<TimeLog?>(null);

  Future<void> startTimeLog(dynamic cardId) async {
    try {
      // TODO: Implement API call to start time log
      // For now, create a local time log
      final timeLog = TimeLog(
        id: DateTime.now().millisecondsSinceEpoch,
        cardId: cardId,
        userId: 1, // TODO: Get from auth
        startTime: DateTime.now(),
        endTime: null,
        duration: 0,
      );
      activeTimeLog.value = timeLog;
      Get.snackbar('Success', 'Time tracking started');
    } catch (e) {
      throw Exception('Failed to start time log: $e');
    }
  }

  Future<void> stopTimeLog() async {
    try {
      if (activeTimeLog.value == null) return;

      final endTime = DateTime.now();
      final duration = endTime.difference(activeTimeLog.value!.startTime).inSeconds;

      // TODO: Implement API call to stop time log
      activeTimeLog.value = null;
      Get.snackbar('Success', 'Time tracking stopped');
    } catch (e) {
      throw Exception('Failed to stop time log: $e');
    }
  }
}
