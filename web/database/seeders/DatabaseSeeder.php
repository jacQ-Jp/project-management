<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Seeding database with dummy data...');
        
        $this->call([
            UserSeeder::class,
            ProjectSeeder::class,
            BoardSeeder::class,
            CardSeeder::class,
            TimeLogSeeder::class,
            CommentSeeder::class,
            NotificationSeeder::class,
        ]);
        
        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->newLine();
        $this->command->info('📝 Login Credentials:');
        $this->command->table(
            ['Role', 'Username', 'Password', 'Email'],
            [
                ['Admin', 'admin', 'password', 'admin@gmail.com'],
                ['Leader', 'leader', 'password', 'leader@gmail.com'],
                ['Developer', 'developer', 'password', 'developer@gmail.com'],
                ['Designer', 'designer', 'password', 'designer@gmail.com'],
                ['Member', 'member1', 'password', 'member1@gmail.com'],
            ]
        );
    }
}
