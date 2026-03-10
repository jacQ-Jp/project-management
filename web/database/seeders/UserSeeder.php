<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'full_name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'current_task_status' => 'idle',
        ]);

        // Members (Lead role)
        User::create([
            'username' => 'leader',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'John Leader',
            'email' => 'leader@gmail.com',
            'current_task_status' => 'idle',
        ]);

        User::create([
            'username' => 'leader2',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'Sarah Leader',
            'email' => 'leader2@gmail.com',
            'current_task_status' => 'idle',
        ]);

        // Members (Developer role)
        User::create([
            'username' => 'developer',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'Michael Developer',
            'email' => 'developer@gmail.com',
            'current_task_status' => 'idle',
        ]);

        User::create([
            'username' => 'developer2',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'David Developer',
            'email' => 'developer2@gmail.com',
            'current_task_status' => 'idle',
        ]);

        User::create([
            'username' => 'developer3',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'James Developer',
            'email' => 'developer3@gmail.com',
            'current_task_status' => 'idle',
        ]);

        // Members (Designer role)
        User::create([
            'username' => 'designer',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'Emily Designer',
            'email' => 'designer@gmail.com',
            'current_task_status' => 'idle',
        ]);

        User::create([
            'username' => 'designer2',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'Sophie Designer',
            'email' => 'designer2@gmail.com',
            'current_task_status' => 'idle',
        ]);

        // Regular Members
        User::create([
            'username' => 'member1',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'Alex Member',
            'email' => 'member1@gmail.com',
            'current_task_status' => 'idle',
        ]);

        User::create([
            'username' => 'member2',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'Chris Member',
            'email' => 'member2@gmail.com',
            'current_task_status' => 'idle',
        ]);
        
        User::create([
            'username' => 'member3',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'Taylor Member',
            'email' => 'member3@gmail.com',
            'current_task_status' => 'idle',
        ]);
        
        User::create([
            'username' => 'member4',
            'password' => Hash::make('password'),
            'role' => 'member',
            'full_name' => 'Jordan Member',
            'email' => 'member4@gmail.com',
            'current_task_status' => 'idle',
        ]);
    }
}
