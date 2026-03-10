<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\ProjectMember;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Project 1: E-Commerce Website (Active)
        $project1 = Project::create([
            'project_name' => 'E-Commerce Website Redesign',
            'status' => 'in_progress',
            'is_active' => 1,
            'description' => 'Complete redesign of e-commerce platform with modern UI/UX and improved performance.',
            'created_by' => 1, // admin
            'deadline' => Carbon::now()->addMonths(2),
        ]);

        // Add members to Project 1
        ProjectMember::create(['project_id' => $project1->project_id, 'user_id' => 2, 'role' => 'lead']);
        ProjectMember::create(['project_id' => $project1->project_id, 'user_id' => 4, 'role' => 'developer']);
        ProjectMember::create(['project_id' => $project1->project_id, 'user_id' => 9, 'role' => 'member']);

        // Project 2: Mobile App Development (Active)
        $project2 = Project::create([
            'project_name' => 'Task Management Mobile App',
            'status' => 'in_progress',
            'is_active' => 1,
            'description' => 'Native mobile application for task management with real-time synchronization.',
            'created_by' => 1,
            'deadline' => Carbon::now()->addMonths(3),
        ]);

        ProjectMember::create(['project_id' => $project2->project_id, 'user_id' => 3, 'role' => 'lead']);
        ProjectMember::create(['project_id' => $project2->project_id, 'user_id' => 4, 'role' => 'developer']);
        ProjectMember::create(['project_id' => $project2->project_id, 'user_id' => 10, 'role' => 'member']);

        // Project 3: Company Dashboard (Pending)
        $project3 = Project::create([
            'project_name' => 'Company Analytics Dashboard',
            'status' => 'pending',
            'is_active' => 0,
            'description' => 'Internal dashboard for analytics and reporting with data visualization.',
            'created_by' => 1,
            'deadline' => Carbon::now()->addMonths(1),
        ]);

        ProjectMember::create(['project_id' => $project3->project_id, 'user_id' => 2, 'role' => 'lead']);
        ProjectMember::create(['project_id' => $project3->project_id, 'user_id' => 3, 'role' => 'developer']);

        // Project 4: API Integration (Not Started)
        $project4 = Project::create([
            'project_name' => 'Third-Party API Integration',
            'status' => 'not_started',
            'is_active' => 0,
            'description' => 'Integration with payment gateways and shipping providers.',
            'created_by' => 1,
            'deadline' => Carbon::now()->addMonth(),
        ]);

        ProjectMember::create(['project_id' => $project4->project_id, 'user_id' => 3, 'role' => 'lead']);
        ProjectMember::create(['project_id' => $project4->project_id, 'user_id' => 4, 'role' => 'developer']);

        // Project 5: Completed Project
        $project5 = Project::create([
            'project_name' => 'Company Website Landing Page',
            'status' => 'completed',
            'is_active' => 0,
            'description' => 'Modern landing page for company website with animations.',
            'created_by' => 1,
            'deadline' => Carbon::now()->subMonth(),
        ]);

        ProjectMember::create(['project_id' => $project5->project_id, 'user_id' => 2, 'role' => 'lead']);
        ProjectMember::create(['project_id' => $project5->project_id, 'user_id' => 9, 'role' => 'member']);
        ProjectMember::create(['project_id' => $project5->project_id, 'user_id' => 10, 'role' => 'member']);
        
        // Project 6: Empty Project (No Members Yet)
        Project::create([
            'project_name' => 'Future AI Integration Project',
            'status' => 'not_started',
            'is_active' => 0,
            'description' => 'Planning phase for AI-powered features integration. Team members will be assigned soon.',
            'created_by' => 1,
            'deadline' => Carbon::now()->addMonths(4),
        ]);
        
        // Project 7: Marketing Campaign Dashboard (Empty)
        Project::create([
            'project_name' => 'Marketing Campaign Dashboard',
            'status' => 'not_started',
            'is_active' => 0,
            'description' => 'Dashboard for tracking marketing campaigns and ROI analysis.',
            'created_by' => 1,
            'deadline' => Carbon::now()->addMonths(3),
        ]);
    }
}
