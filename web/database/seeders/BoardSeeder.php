<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Board;

class BoardSeeder extends Seeder
{
    public function run(): void
    {
        // Boards for Project 1 (E-Commerce)
        Board::create([
            'project_id' => 1,
            'board_name' => 'To Do',
            'description' => 'Tasks that need to be started',
            'status' => 'todo',
            'position' => 0,
        ]);

        Board::create([
            'project_id' => 1,
            'board_name' => 'In Progress',
            'description' => 'Tasks currently being worked on',
            'status' => 'in_progress',
            'position' => 1,
        ]);

        Board::create([
            'project_id' => 1,
            'board_name' => 'Review',
            'description' => 'Tasks pending review',
            'status' => 'review',
            'position' => 2,
        ]);

        Board::create([
            'project_id' => 1,
            'board_name' => 'Done',
            'description' => 'Completed tasks',
            'status' => 'done',
            'position' => 3,
        ]);

        // Boards for Project 2 (Mobile App)
        Board::create([
            'project_id' => 2,
            'board_name' => 'To Do',
            'status' => 'todo',
            'position' => 0,
        ]);

        Board::create([
            'project_id' => 2,
            'board_name' => 'In Progress',
            'status' => 'in_progress',
            'position' => 1,
        ]);

        Board::create([
            'project_id' => 2,
            'board_name' => 'Review',
            'status' => 'review',
            'position' => 2,
        ]);

        Board::create([
            'project_id' => 2,
            'board_name' => 'Done',
            'status' => 'done',
            'position' => 3,
        ]);

        // Boards for Project 3 (Dashboard)
        Board::create([
            'project_id' => 3,
            'board_name' => 'To Do',
            'status' => 'todo',
            'position' => 0,
        ]);

        Board::create([
            'project_id' => 3,
            'board_name' => 'In Progress',
            'status' => 'in_progress',
            'position' => 1,
        ]);

        Board::create([
            'project_id' => 3,
            'board_name' => 'Review',
            'status' => 'review',
            'position' => 2,
        ]);

        Board::create([
            'project_id' => 3,
            'board_name' => 'Done',
            'status' => 'done',
            'position' => 3,
        ]);
    }
}
