import 'package:flutter/material.dart';
import 'package:get/get.dart';
import '../../controllers/dashboard_controller.dart';
import '../../controllers/auth_controller.dart';
import '../../widgets/notification_button.dart';

class DashboardScreen extends StatelessWidget {
  const DashboardScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final DashboardController dashboardController = Get.find();
    final AuthController authController = Get.find();

    return Scaffold(
      backgroundColor: Theme.of(context).colorScheme.surface,
      appBar: AppBar(
        title: const Text('Dashboard'),
        actions: [
          const NotificationButton(),
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () => dashboardController.refresh(),
          ),
        ],
      ),
      body: Obx(() {
        if (dashboardController.isLoading.value && dashboardController.dashboardData.value == null) {
          return const Center(child: CircularProgressIndicator());
        }

        if (dashboardController.errorMessage.value.isNotEmpty) {
          return Center(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.error_outline, size: 64, color: Colors.red),
                const SizedBox(height: 16),
                Text(dashboardController.errorMessage.value),
                const SizedBox(height: 16),
                ElevatedButton(
                  onPressed: () => dashboardController.refresh(),
                  child: const Text('Retry'),
                ),
              ],
            ),
          );
        }

        final data = dashboardController.dashboardData.value;
        if (data == null) {
          return const Center(child: Text('No data available'));
        }

        final stats = data.stats;

        return RefreshIndicator(
          onRefresh: () => dashboardController.refresh(),
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              // Welcome Card
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Welcome back,',
                        style: Theme.of(context).textTheme.titleMedium,
                      ),
                      const SizedBox(height: 4),
                      Obx(() => Text(
                        authController.currentUser.value?.name ?? 'User',
                        style: Theme.of(context).textTheme.headlineSmall?.copyWith(
                          fontWeight: FontWeight.bold,
                        ),
                      )),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 16),

              // Stats Grid
              Text(
                'Statistics',
                style: Theme.of(context).textTheme.titleLarge,
              ),
              const SizedBox(height: 12),
              GridView.count(
                crossAxisCount: 2,
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                mainAxisSpacing: 12,
                crossAxisSpacing: 12,
                childAspectRatio: 1.5,
                children: [
                  _buildStatCard(
                    context,
                    'To Do',
                    stats.todo.toString(),
                    Icons.pending_actions,
                    Colors.blue,
                  ),
                  _buildStatCard(
                    context,
                    'In Progress',
                    stats.inProgress.toString(),
                    Icons.loop,
                    Colors.orange,
                  ),
                  _buildStatCard(
                    context,
                    'Review',
                    stats.review.toString(),
                    Icons.rate_review,
                    Colors.purple,
                  ),
                  _buildStatCard(
                    context,
                    'Done',
                    stats.done.toString(),
                    Icons.check_circle,
                    Colors.green,
                  ),
                ],
              ),
              const SizedBox(height: 24),

              // Projects Section
              if (data.projects != null && data.projects!.isNotEmpty) ...[
                Text(
                  'Your Projects',
                  style: Theme.of(context).textTheme.titleLarge,
                ),
                const SizedBox(height: 12),
                ...data.projects!.map((project) => Card(
                  margin: const EdgeInsets.only(bottom: 8),
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: Theme.of(context).colorScheme.primaryContainer,
                      child: Icon(
                        Icons.folder,
                        color: Theme.of(context).colorScheme.primary,
                      ),
                    ),
                    title: Text(project.name),
                    subtitle: Text(project.description ?? 'No description'),
                    trailing: const Icon(Icons.chevron_right),
                    onTap: () {
                      Get.snackbar('Info', 'Project detail: ${project.name}');
                    },
                  ),
                )),
              ],
            ],
          ),
        );
      }),
    );
  }

  Widget _buildStatCard(
    BuildContext context,
    String title,
    String value,
    IconData icon,
    Color color,
  ) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Icon(icon, color: color, size: 28),
                Text(
                  value,
                  style: TextStyle(
                    fontSize: 28,
                    fontWeight: FontWeight.bold,
                    color: color,
                  ),
                ),
              ],
            ),
            Text(
              title,
              style: Theme.of(context).textTheme.bodyMedium,
            ),
          ],
        ),
      ),
    );
  }
}
