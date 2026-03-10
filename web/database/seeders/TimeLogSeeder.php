<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TimeLog;
use Carbon\Carbon;

class TimeLogSeeder extends Seeder
{
    public function run(): void
    {
        // Time logs for completed tasks
        
        // Card 6 - Database Schema Design (User 4)
        TimeLog::create([
            'user_id' => 4,
            'card_id' => 6,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(5)->setTime(9, 0),
            'stopped_at' => Carbon::now()->subDays(5)->setTime(12, 0),
            'duration_minutes' => 180, // 3 hours in minutes
            'description' => 'Initial database schema design and planning',
        ]);

        TimeLog::create([
            'user_id' => 4,
            'card_id' => 6,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(5)->setTime(13, 0),
            'stopped_at' => Carbon::now()->subDays(5)->setTime(17, 0),
            'duration_minutes' => 240, // 4 hours
            'description' => 'Implementing migrations and relationships',
        ]);

        // Card 7 - Logo and Branding (User 7)
        TimeLog::create([
            'user_id' => 7,
            'card_id' => 7,
            'role' => 'designer',
            'started_at' => Carbon::now()->subDays(4)->setTime(9, 0),
            'stopped_at' => Carbon::now()->subDays(4)->setTime(14, 0),
            'duration_minutes' => 300, // 5 hours
            'description' => 'Logo concept sketches and initial designs',
        ]);

        TimeLog::create([
            'user_id' => 7,
            'card_id' => 7,
            'role' => 'designer',
            'started_at' => Carbon::now()->subDays(3)->setTime(9, 0),
            'stopped_at' => Carbon::now()->subDays(3)->setTime(16, 0),
            'duration_minutes' => 420, // 7 hours
            'description' => 'Final logo refinement and branding guidelines',
        ]);

        // Card 11 - User Authentication API (User 5)
        TimeLog::create([
            'user_id' => 5,
            'card_id' => 11,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(3)->setTime(10, 0),
            'stopped_at' => Carbon::now()->subDays(3)->setTime(13, 0),
            'duration_minutes' => 180, // 3 hours
            'description' => 'Setting up authentication endpoints',
        ]);

        TimeLog::create([
            'user_id' => 5,
            'card_id' => 11,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(3)->setTime(14, 0),
            'stopped_at' => Carbon::now()->subDays(3)->setTime(18, 0),
            'duration_minutes' => 240, // 4 hours
            'description' => 'Token management and security implementation',
        ]);

        TimeLog::create([
            'user_id' => 5,
            'card_id' => 11,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(2)->setTime(9, 0),
            'stopped_at' => Carbon::now()->subDays(2)->setTime(11, 0),
            'duration_minutes' => 120, // 2 hours
            'description' => 'Testing and bug fixes',
        ]);

        // Time logs for in-progress tasks

        // Card 3 - Shopping Cart (User 5)
        TimeLog::create([
            'user_id' => 5,
            'card_id' => 3,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(2)->setTime(13, 0),
            'stopped_at' => Carbon::now()->subDays(2)->setTime(17, 0),
            'duration_minutes' => 240, // 4 hours
            'description' => 'Building cart model and basic functionality',
        ]);

        TimeLog::create([
            'user_id' => 5,
            'card_id' => 3,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(1)->setTime(9, 0),
            'stopped_at' => Carbon::now()->subDays(1)->setTime(11, 0),
            'duration_minutes' => 120, // 2 hours
            'description' => 'Implementing price calculation logic',
        ]);

        // Card 4 - User Authentication (User 4)
        TimeLog::create([
            'user_id' => 4,
            'card_id' => 4,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(1)->setTime(10, 0),
            'stopped_at' => Carbon::now()->subDays(1)->setTime(13, 0),
            'duration_minutes' => 180, // 3 hours
            'description' => 'Setting up authentication scaffolding',
        ]);

        TimeLog::create([
            'user_id' => 4,
            'card_id' => 4,
            'role' => 'developer',
            'started_at' => Carbon::now()->setTime(9, 0),
            'stopped_at' => Carbon::now()->setTime(11, 0),
            'duration_minutes' => 120, // 2 hours
            'description' => 'Implementing password reset functionality',
        ]);

        // Card 9 - Task List UI (User 6)
        TimeLog::create([
            'user_id' => 6,
            'card_id' => 9,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(2)->setTime(9, 0),
            'stopped_at' => Carbon::now()->subDays(2)->setTime(13, 0),
            'duration_minutes' => 240, // 4 hours
            'description' => 'Building task list component structure',
        ]);

        TimeLog::create([
            'user_id' => 6,
            'card_id' => 9,
            'role' => 'developer',
            'started_at' => Carbon::now()->subDays(1)->setTime(14, 0),
            'stopped_at' => Carbon::now()->subDays(1)->setTime(18, 0),
            'duration_minutes' => 240, // 4 hours
            'description' => 'Implementing drag-and-drop functionality',
        ]);

        // Card 5 - Homepage Banner (User 7)
        TimeLog::create([
            'user_id' => 7,
            'card_id' => 5,
            'role' => 'designer',
            'started_at' => Carbon::now()->subDays(2)->setTime(10, 0),
            'stopped_at' => Carbon::now()->subDays(2)->setTime(13, 0),
            'duration_minutes' => 180, // 3 hours
            'description' => 'Banner design concepts',
        ]);

        TimeLog::create([
            'user_id' => 7,
            'card_id' => 5,
            'role' => 'designer',
            'started_at' => Carbon::now()->subDays(1)->setTime(9, 0),
            'stopped_at' => Carbon::now()->subDays(1)->setTime(12, 0),
            'duration_minutes' => 180, // 3 hours
            'description' => 'Final banner design and responsive versions',
        ]);

        // Card 10 - App Icon (User 8)
        TimeLog::create([
            'user_id' => 8,
            'card_id' => 10,
            'role' => 'designer',
            'started_at' => Carbon::now()->subDays(1)->setTime(10, 0),
            'stopped_at' => Carbon::now()->subDays(1)->setTime(12, 0),
            'duration_minutes' => 120, // 2 hours
            'description' => 'App icon design variations',
        ]);

        TimeLog::create([
            'user_id' => 8,
            'card_id' => 10,
            'role' => 'designer',
            'started_at' => Carbon::now()->setTime(9, 0),
            'stopped_at' => Carbon::now()->setTime(11, 0),
            'duration_minutes' => 120, // 2 hours
            'description' => 'Splash screen design',
        ]);

        // Card 13 - Dashboard Layout (User 7)
        TimeLog::create([
            'user_id' => 7,
            'card_id' => 13,
            'role' => 'designer',
            'started_at' => Carbon::now()->subDays(1)->setTime(14, 0),
            'stopped_at' => Carbon::now()->subDays(1)->setTime(16, 0),
            'duration_minutes' => 120, // 2 hours
            'description' => 'Dashboard wireframe and layout planning',
        ]);

        TimeLog::create([
            'user_id' => 7,
            'card_id' => 13,
            'role' => 'designer',
            'started_at' => Carbon::now()->setTime(10, 0),
            'stopped_at' => Carbon::now()->setTime(12, 0),
            'duration_minutes' => 120, // 2 hours
            'description' => 'Creating responsive sidebar navigation',
        ]);
    }
}
