<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;
use Carbon\Carbon;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        // Comments on Card 3 - Shopping Cart
        Comment::create([
            'card_id' => 3,
            'user_id' => 2, // Lead
            'content' => 'Great progress! Make sure to handle edge cases for quantity limits.',
            'created_at' => Carbon::now()->subDays(1)->setTime(15, 30),
        ]);

        Comment::create([
            'card_id' => 3,
            'user_id' => 5, // Developer
            'content' => 'Will do! I\'m also adding validation for stock availability.',
            'created_at' => Carbon::now()->subDays(1)->setTime(16, 0),
        ]);

        // Comments on Card 4 - User Authentication
        Comment::create([
            'card_id' => 4,
            'user_id' => 2,
            'content' => 'Don\'t forget to implement rate limiting for login attempts.',
            'created_at' => Carbon::now()->subHours(5),
        ]);

        Comment::create([
            'card_id' => 4,
            'user_id' => 4,
            'content' => 'Already implemented! Using Laravel\'s built-in throttle middleware.',
            'created_at' => Carbon::now()->subHours(4),
        ]);

        // Comments on Card 5 - Homepage Banner (Review)
        Comment::create([
            'card_id' => 5,
            'user_id' => 2,
            'content' => 'The design looks good! Can you make the CTA button more prominent?',
            'created_at' => Carbon::now()->subHours(3),
        ]);

        Comment::create([
            'card_id' => 5,
            'user_id' => 7,
            'content' => 'Sure! I\'ll increase the size and add a subtle animation.',
            'created_at' => Carbon::now()->subHours(2),
        ]);

        // Comments on Card 6 - Database Schema (Completed)
        Comment::create([
            'card_id' => 6,
            'user_id' => 2,
            'content' => 'Excellent work on the schema! The relationships are well structured.',
            'created_at' => Carbon::now()->subDays(5)->setTime(18, 0),
        ]);

        Comment::create([
            'card_id' => 6,
            'user_id' => 4,
            'content' => 'Thank you! I\'ve also added proper indexes for performance.',
            'created_at' => Carbon::now()->subDays(5)->setTime(18, 30),
        ]);

        Comment::create([
            'card_id' => 6,
            'user_id' => 1, // Admin
            'content' => 'Great job team! This foundation will serve us well.',
            'created_at' => Carbon::now()->subDays(5)->setTime(19, 0),
        ]);

        // Comments on Card 9 - Task List UI
        Comment::create([
            'card_id' => 9,
            'user_id' => 3, // Lead
            'content' => 'The drag-and-drop is working smoothly. Make sure it works on touch devices too.',
            'created_at' => Carbon::now()->subHours(6),
        ]);

        Comment::create([
            'card_id' => 9,
            'user_id' => 6,
            'content' => 'I\'ve tested on iOS and Android. Working perfectly!',
            'created_at' => Carbon::now()->subHours(5),
        ]);

        Comment::create([
            'card_id' => 9,
            'user_id' => 8, // Designer
            'content' => 'The animations look great! Love the smooth transitions.',
            'created_at' => Carbon::now()->subHours(4),
        ]);

        // Comments on Card 10 - App Icon (Review)
        Comment::create([
            'card_id' => 10,
            'user_id' => 3,
            'content' => 'The icon looks professional. Could you provide versions for different platforms?',
            'created_at' => Carbon::now()->subHours(2),
        ]);

        Comment::create([
            'card_id' => 10,
            'user_id' => 8,
            'content' => 'I\'ve included iOS, Android, and web versions with all required sizes.',
            'created_at' => Carbon::now()->subHours(1),
        ]);

        // Comments on Card 11 - User Authentication API (Completed)
        Comment::create([
            'card_id' => 11,
            'user_id' => 3,
            'content' => 'API is working flawlessly! Great documentation too.',
            'created_at' => Carbon::now()->subDays(2)->setTime(17, 0),
        ]);

        Comment::create([
            'card_id' => 11,
            'user_id' => 5,
            'content' => 'Thanks! I\'ve also added Swagger documentation for easier integration.',
            'created_at' => Carbon::now()->subDays(2)->setTime(17, 30),
        ]);

        // Comments on Card 13 - Dashboard Layout
        Comment::create([
            'card_id' => 13,
            'user_id' => 2,
            'content' => 'The sidebar looks clean. Consider adding a collapsed state for more screen space.',
            'created_at' => Carbon::now()->subHours(3),
        ]);

        Comment::create([
            'card_id' => 13,
            'user_id' => 7,
            'content' => 'Good idea! I\'ll add a toggle button and animation for the collapse.',
            'created_at' => Carbon::now()->subHours(2),
        ]);

        Comment::create([
            'card_id' => 13,
            'user_id' => 4,
            'content' => 'Looking forward to implementing this! The design is very intuitive.',
            'created_at' => Carbon::now()->subHours(1),
        ]);
    }
}
