<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        // Notifications for User 4 (Developer)
        Notification::create([
            'user_id' => 4,
            'type' => 'task_assigned',
            'message' => 'You have been assigned to "Implement Payment Gateway"',
            'data' => json_encode(['card_id' => 2, 'card_title' => 'Implement Payment Gateway']),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(2),
        ]);

        Notification::create([
            'user_id' => 4,
            'type' => 'comment_added',
            'message' => 'John Lead commented on "User Authentication"',
            'data' => json_encode(['card_id' => 4, 'comment' => 'Don\'t forget to implement rate limiting']),
            'read_at' => Carbon::now()->subHours(3),
            'created_at' => Carbon::now()->subHours(5),
        ]);

        Notification::create([
            'user_id' => 4,
            'type' => 'task_completed',
            'message' => 'Task "Database Schema Design" has been approved',
            'data' => json_encode(['card_id' => 6, 'card_title' => 'Database Schema Design']),
            'read_at' => Carbon::now()->subDays(4),
            'created_at' => Carbon::now()->subDays(5),
        ]);

        // Notifications for User 5 (Developer)
        Notification::create([
            'user_id' => 5,
            'type' => 'task_assigned',
            'message' => 'You have been assigned to "Push Notification Setup"',
            'data' => json_encode(['card_id' => 8, 'card_title' => 'Push Notification Setup']),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(1),
        ]);

        Notification::create([
            'user_id' => 5,
            'type' => 'comment_added',
            'message' => 'John Lead commented on "Shopping Cart Feature"',
            'data' => json_encode(['card_id' => 3, 'comment' => 'Great progress!']),
            'read_at' => null,
            'created_at' => Carbon::now()->subDays(1)->setTime(16, 0),
        ]);

        Notification::create([
            'user_id' => 5,
            'type' => 'deadline_approaching',
            'message' => 'Task "Build Shopping Cart Feature" is due in 5 days',
            'data' => json_encode(['card_id' => 3, 'due_date' => Carbon::now()->addDays(5)->format('Y-m-d')]),
            'read_at' => Carbon::now()->subHours(12),
            'created_at' => Carbon::now()->subHours(15),
        ]);

        // Notifications for User 7 (Designer)
        Notification::create([
            'user_id' => 7,
            'type' => 'task_assigned',
            'message' => 'You have been assigned to "Design Product Page Mockup"',
            'data' => json_encode(['card_id' => 1, 'card_title' => 'Design Product Page Mockup']),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(3),
        ]);

        Notification::create([
            'user_id' => 7,
            'type' => 'comment_added',
            'message' => 'John Lead commented on "Homepage Banner Design"',
            'data' => json_encode(['card_id' => 5, 'comment' => 'Can you make the CTA button more prominent?']),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(3),
        ]);

        Notification::create([
            'user_id' => 7,
            'type' => 'task_completed',
            'message' => 'Task "Logo and Branding Assets" has been approved',
            'data' => json_encode(['card_id' => 7, 'card_title' => 'Logo and Branding Assets']),
            'read_at' => Carbon::now()->subDays(2),
            'created_at' => Carbon::now()->subDays(3),
        ]);

        // Notifications for User 2 (Lead)
        Notification::create([
            'user_id' => 2,
            'type' => 'submission_ready',
            'message' => 'Emily Designer submitted "Homepage Banner Design" for review',
            'data' => json_encode(['card_id' => 5, 'submitted_by' => 'Emily Designer']),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(4),
        ]);

        Notification::create([
            'user_id' => 2,
            'type' => 'task_completed',
            'message' => 'David Developer completed "Shopping Cart Feature"',
            'data' => json_encode(['card_id' => 3, 'completed_by' => 'David Developer']),
            'read_at' => Carbon::now()->subHours(1),
            'created_at' => Carbon::now()->subHours(2),
        ]);

        Notification::create([
            'user_id' => 2,
            'type' => 'project_update',
            'message' => 'Project "E-Commerce Website Redesign" is 45% complete',
            'data' => json_encode(['project_id' => 1, 'completion' => 45]),
            'read_at' => Carbon::now()->subDays(1),
            'created_at' => Carbon::now()->subDays(2),
        ]);

        // Notifications for User 3 (Lead)
        Notification::create([
            'user_id' => 3,
            'type' => 'submission_ready',
            'message' => 'Sophie Designer submitted "App Icon and Splash Screen" for review',
            'data' => json_encode(['card_id' => 10, 'submitted_by' => 'Sophie Designer']),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(2),
        ]);

        Notification::create([
            'user_id' => 3,
            'type' => 'comment_added',
            'message' => 'James Developer commented on "Task List UI Implementation"',
            'data' => json_encode(['card_id' => 9, 'comment' => 'Working perfectly on mobile!']),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(5),
        ]);

        Notification::create([
            'user_id' => 3,
            'type' => 'deadline_approaching',
            'message' => 'Project "Task Management Mobile App" deadline in 3 months',
            'data' => json_encode(['project_id' => 2, 'deadline' => Carbon::now()->addMonths(3)->format('Y-m-d')]),
            'read_at' => Carbon::now()->subDays(1),
            'created_at' => Carbon::now()->subDays(2),
        ]);

        // Notifications for User 6 (Developer)
        Notification::create([
            'user_id' => 6,
            'type' => 'task_assigned',
            'message' => 'You have been assigned to "Third-Party API Integration"',
            'data' => json_encode(['card_id' => null, 'project_id' => 4]),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(6),
        ]);

        Notification::create([
            'user_id' => 6,
            'type' => 'comment_added',
            'message' => 'Sarah Lead commented on "Task List UI Implementation"',
            'data' => json_encode(['card_id' => 9, 'comment' => 'Make sure it works on touch devices']),
            'read_at' => Carbon::now()->subHours(4),
            'created_at' => Carbon::now()->subHours(6),
        ]);

        // Notifications for User 8 (Designer)
        Notification::create([
            'user_id' => 8,
            'type' => 'task_assigned',
            'message' => 'You have been assigned to "App Icon and Splash Screen"',
            'data' => json_encode(['card_id' => 10, 'card_title' => 'App Icon and Splash Screen']),
            'read_at' => Carbon::now()->subHours(8),
            'created_at' => Carbon::now()->subDays(1),
        ]);

        Notification::create([
            'user_id' => 8,
            'type' => 'deadline_approaching',
            'message' => 'Task "App Icon and Splash Screen" is due tomorrow',
            'data' => json_encode(['card_id' => 10, 'due_date' => Carbon::now()->addDay()->format('Y-m-d')]),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(4),
        ]);

        // Notifications for User 1 (Admin)
        Notification::create([
            'user_id' => 1,
            'type' => 'project_created',
            'message' => 'New project "Company Analytics Dashboard" has been created',
            'data' => json_encode(['project_id' => 3, 'project_name' => 'Company Analytics Dashboard']),
            'read_at' => Carbon::now()->subDays(3),
            'created_at' => Carbon::now()->subDays(4),
        ]);

        Notification::create([
            'user_id' => 1,
            'type' => 'project_update',
            'message' => 'Project "Task Management Mobile App" is on track',
            'data' => json_encode(['project_id' => 2, 'status' => 'on_track']),
            'read_at' => null,
            'created_at' => Carbon::now()->subHours(12),
        ]);
    }
}
