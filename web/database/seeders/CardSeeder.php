<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Card;
use App\Models\CardAssignment;
use Carbon\Carbon;

class CardSeeder extends Seeder
{
    public function run(): void
    {
        // Cards for Project 1 - E-Commerce
        
        // To Do Cards
        $card1 = Card::create([
            'board_id' => 1, // To Do
            'card_title' => 'Design Product Page Mockup',
            'description' => 'Create high-fidelity mockup for product detail page with responsive design',
            'position' => 0,
            'created_by' => 2,
            'due_date' => Carbon::now()->addDays(7),
            'status' => 'pending',
            'priority' => 'high',
            'estimated_hours' => 8,
            'project_id' => 1,
        ]);
        CardAssignment::create(['card_id' => $card1->card_id, 'user_id' => 7, 'role' => 'designer']);

        $card2 = Card::create([
            'board_id' => 1,
            'card_title' => 'Implement Payment Gateway',
            'description' => 'Integrate Stripe payment gateway with checkout process',
            'position' => 1,
            'created_by' => 2,
            'due_date' => Carbon::now()->addDays(10),
            'status' => 'pending',
            'priority' => 'high',
            'estimated_hours' => 12,
            'project_id' => 1,
        ]);
        CardAssignment::create(['card_id' => $card2->card_id, 'user_id' => 4, 'role' => 'developer']);

        // In Progress Cards
        $card3 = Card::create([
            'board_id' => 2, // In Progress
            'card_title' => 'Build Shopping Cart Feature',
            'description' => 'Implement shopping cart with add/remove items, quantity update, and price calculation',
            'position' => 0,
            'created_by' => 2,
            'due_date' => Carbon::now()->addDays(5),
            'status' => 'accept',
            'priority' => 'high',
            'estimated_hours' => 10,
            'actual_hours' => 6,
            'project_id' => 1,
        ]);
        CardAssignment::create(['card_id' => $card3->card_id, 'user_id' => 5, 'role' => 'developer', 'status' => 'in_progress']);

        $card4 = Card::create([
            'board_id' => 2,
            'card_title' => 'Create User Authentication',
            'description' => 'Implement login, register, and forgot password functionality',
            'position' => 1,
            'created_by' => 2,
            'due_date' => Carbon::now()->addDays(3),
            'status' => 'accept',
            'priority' => 'medium',
            'estimated_hours' => 8,
            'actual_hours' => 5,
            'project_id' => 1,
        ]);
        CardAssignment::create(['card_id' => $card4->card_id, 'user_id' => 4, 'role' => 'developer', 'status' => 'in_progress']);

        // Review Cards
        $card5 = Card::create([
            'board_id' => 3, // Review
            'card_title' => 'Homepage Banner Design',
            'description' => 'Responsive banner design with promotional content',
            'position' => 0,
            'created_by' => 2,
            'due_date' => Carbon::now()->addDays(2),
            'status' => 'pending',
            'priority' => 'medium',
            'estimated_hours' => 6,
            'actual_hours' => 6,
            'submission_link' => 'https://figma.com/sample-design',
            'submission_status' => 'pending',
            'project_id' => 1,
        ]);
        CardAssignment::create(['card_id' => $card5->card_id, 'user_id' => 7, 'role' => 'designer', 'status' => 'done']);

        // Done Cards
        $card6 = Card::create([
            'board_id' => 4, // Done
            'card_title' => 'Database Schema Design',
            'description' => 'Design and implement database schema for e-commerce platform',
            'position' => 0,
            'created_by' => 2,
            'due_date' => Carbon::now()->subDays(5),
            'status' => 'accept',
            'priority' => 'high',
            'estimated_hours' => 8,
            'actual_hours' => 7,
            'submission_status' => 'accept',
            'project_id' => 1,
        ]);
        CardAssignment::create(['card_id' => $card6->card_id, 'user_id' => 4, 'role' => 'developer', 'status' => 'done']);

        $card7 = Card::create([
            'board_id' => 4,
            'card_title' => 'Logo and Branding Assets',
            'description' => 'Create logo variations and branding guidelines',
            'position' => 1,
            'created_by' => 2,
            'due_date' => Carbon::now()->subDays(3),
            'status' => 'accept',
            'priority' => 'medium',
            'estimated_hours' => 10,
            'actual_hours' => 12,
            'submission_status' => 'accept',
            'project_id' => 1,
        ]);
        CardAssignment::create(['card_id' => $card7->card_id, 'user_id' => 7, 'role' => 'designer', 'status' => 'done']);

        // Cards for Project 2 - Mobile App
        
        $card8 = Card::create([
            'board_id' => 5, // To Do
            'card_title' => 'Push Notification Setup',
            'description' => 'Configure Firebase push notifications for iOS and Android',
            'position' => 0,
            'created_by' => 3,
            'due_date' => Carbon::now()->addDays(8),
            'status' => 'pending',
            'priority' => 'high',
            'estimated_hours' => 6,
            'project_id' => 2,
        ]);
        CardAssignment::create(['card_id' => $card8->card_id, 'user_id' => 5, 'role' => 'developer']);

        $card9 = Card::create([
            'board_id' => 6, // In Progress
            'card_title' => 'Task List UI Implementation',
            'description' => 'Build task list screen with drag-and-drop functionality',
            'position' => 0,
            'created_by' => 3,
            'due_date' => Carbon::now()->addDays(4),
            'status' => 'accept',
            'priority' => 'high',
            'estimated_hours' => 12,
            'actual_hours' => 8,
            'project_id' => 2,
        ]);
        CardAssignment::create(['card_id' => $card9->card_id, 'user_id' => 6, 'role' => 'developer', 'status' => 'in_progress']);

        $card10 = Card::create([
            'board_id' => 7, // Review
            'card_title' => 'App Icon and Splash Screen',
            'description' => 'Design app icon and splash screen for both platforms',
            'position' => 0,
            'created_by' => 3,
            'due_date' => Carbon::now()->addDays(1),
            'status' => 'pending',
            'priority' => 'medium',
            'estimated_hours' => 4,
            'actual_hours' => 4,
            'submission_link' => 'https://dribbble.com/sample-icon',
            'submission_status' => 'pending',
            'project_id' => 2,
        ]);
        CardAssignment::create(['card_id' => $card10->card_id, 'user_id' => 8, 'role' => 'designer', 'status' => 'done']);

        $card11 = Card::create([
            'board_id' => 8, // Done
            'card_title' => 'User Authentication API',
            'description' => 'REST API for user login, register, and token management',
            'position' => 0,
            'created_by' => 3,
            'due_date' => Carbon::now()->subDays(2),
            'status' => 'accept',
            'priority' => 'high',
            'estimated_hours' => 8,
            'actual_hours' => 9,
            'submission_status' => 'accept',
            'project_id' => 2,
        ]);
        CardAssignment::create(['card_id' => $card11->card_id, 'user_id' => 5, 'role' => 'developer', 'status' => 'done']);

        // Cards for Project 3 - Dashboard
        
        $card12 = Card::create([
            'board_id' => 9, // To Do
            'card_title' => 'Data Visualization Charts',
            'description' => 'Implement interactive charts using Chart.js',
            'position' => 0,
            'created_by' => 2,
            'due_date' => Carbon::now()->addDays(6),
            'status' => 'pending',
            'priority' => 'medium',
            'estimated_hours' => 10,
            'project_id' => 3,
        ]);
        CardAssignment::create(['card_id' => $card12->card_id, 'user_id' => 4, 'role' => 'developer']);

        $card13 = Card::create([
            'board_id' => 10, // In Progress
            'card_title' => 'Dashboard Layout Design',
            'description' => 'Create responsive dashboard layout with sidebar navigation',
            'position' => 0,
            'created_by' => 2,
            'due_date' => Carbon::now()->addDays(5),
            'status' => 'accept',
            'priority' => 'high',
            'estimated_hours' => 8,
            'actual_hours' => 4,
            'project_id' => 3,
        ]);
        CardAssignment::create(['card_id' => $card13->card_id, 'user_id' => 7, 'role' => 'designer', 'status' => 'in_progress']);
    }
}
