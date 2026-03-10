import 'package:get/get.dart';
import '../services/api_service.dart';

class CardController extends GetxController {
  final ApiService _apiService = ApiService();

  Future<void> updateCardStatus(dynamic cardId, String newStatus) async {
    try {
      // Assuming there's an API endpoint to update card status
      // await _apiService.updateCardStatus(cardId, newStatus);
      // For now, just simulate success
      Get.snackbar('Success', 'Card status updated to $newStatus');
    } catch (e) {
      throw Exception('Failed to update card status: $e');
    }
  }
}
