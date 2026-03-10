<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Users table
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('username', 50);
            $table->string('password', 255);
            $table->enum('role', ['admin', 'member']);
            $table->string('full_name', 100);
            $table->string('email', 100);
            $table->rememberToken();
            $table->enum('current_task_status', ['idle', 'working'])->nullable();
            $table->timestamps();
        });

        // 2. Projects table
        Schema::create('projects', function (Blueprint $table) {
            $table->id('project_id');
            $table->string('project_name', 100);
            $table->enum('status', ['not_started', 'in_progress', 'pending', 'completed'])->default('not_started');
            $table->boolean('is_active')->default(false)->comment('Active when status is in_progress, pending, or completed');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->date('deadline')->nullable();
            $table->timestamps();
            
            $table->index('created_by');
        });

        // 3. Project Members table
        Schema::create('project_members', function (Blueprint $table) {
            $table->id('member_id');
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('role', ['admin', 'member', 'lead', 'developer', 'designer']);
            $table->timestamp('joined_at')->useCurrent();
            
            $table->index('project_id');
            $table->index('user_id');
        });

        // 4. Boards table
        Schema::create('boards', function (Blueprint $table) {
            $table->id('board_id');
            $table->unsignedBigInteger('project_id');
            $table->string('board_name', 255)->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['todo', 'in_progress', 'review', 'done'])->default('todo');
            $table->integer('position')->default(0);
            $table->timestamps();
            
            $table->index('project_id');
        });

        // 5. Cards table
        Schema::create('cards', function (Blueprint $table) {
            $table->id('card_id');
            $table->unsignedBigInteger('board_id'); // Kartu ada di board mana (To Do, In Progress, Review, Done)
            $table->string('card_title', 100);
            $table->text('description')->nullable();
            $table->integer('position')->default(0);
            $table->unsignedBigInteger('created_by');
            $table->date('due_date')->nullable();
            $table->enum('status', ['pending', 'accept', 'reject'])->default('pending'); // Status approval dari lead
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->decimal('estimated_hours', 5, 2)->nullable();
            $table->decimal('actual_hours', 5, 2)->nullable();
            $table->string('submission_link', 255)->nullable();
            $table->enum('submission_status', ['pending', 'accept', 'rejected', 'rework'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->unsignedBigInteger('project_id');
            $table->timestamps();
            
            $table->index('board_id');
            $table->index('created_by');
            $table->index('project_id');
        });

        // 6. Card Assignments table
        Schema::create('card_assignments', function (Blueprint $table) {
            $table->id('assignment_id');
            $table->unsignedBigInteger('card_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('role', ['designer', 'developer', 'member'])->default('member');
            $table->timestamp('assigned_at')->useCurrent();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->enum('status', ['todo', 'in_progress', 'done'])->default('todo');
            $table->timestamps();
            
            $table->index('card_id');
            $table->index('user_id');
        });

        // 7. Subtasks table
        Schema::create('subtasks', function (Blueprint $table) {
            $table->id('subtask_id');
            $table->unsignedBigInteger('card_id');
            $table->string('subtask_title', 100);
            $table->text('description')->nullable();
            $table->enum('status', ['todo', 'in_progress', 'done'])->default('todo');
            $table->decimal('estimated_hours', 5, 2)->nullable();
            $table->decimal('actual_hours', 5, 2)->nullable();
            $table->integer('position')->default(0);
            $table->timestamp('created_at')->useCurrent();
            
            $table->index('card_id');
        });

        // 8. Comments table
        Schema::create('comments', function (Blueprint $table) {
            $table->id('comment_id');
            $table->unsignedBigInteger('card_id')->nullable();
            $table->unsignedBigInteger('subtask_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->text('content');
            $table->enum('comment_type', ['card', 'subtask'])->nullable();
            $table->timestamp('created_at')->useCurrent();
            
            $table->index('card_id');
            $table->index('subtask_id');
            $table->index('user_id');
        });

        // 9. Files table
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('card_id');
            $table->unsignedBigInteger('uploaded_by');
            $table->string('file_name', 255);
            $table->string('file_path', 255);
            $table->string('file_type', 100);
            $table->timestamps();
            
            $table->index('card_id');
            $table->index('uploaded_by');
        });

        // 10. Notifications table
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('type', 255);
            $table->string('notifiable_type', 255)->nullable();
            $table->unsignedBigInteger('notifiable_id')->nullable();
            $table->longText('data')->nullable();
            $table->string('title', 255)->nullable();
            $table->text('message')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
        });

        // 11. Time Logs table
        Schema::create('time_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->unsignedBigInteger('card_id')->nullable();
            $table->unsignedBigInteger('subtask_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->enum('role', ['developer', 'designer', 'tester', 'reviewer', 'other'])->default('other');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('stopped_at')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->text('description')->nullable();
            
            $table->index('card_id');
            $table->index('subtask_id');
            $table->index('user_id');
        });

        // 12. History Logs table
        Schema::create('history_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('action', 255)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('project_id');
        });

        // 13. Log table
        Schema::create('log_table', function (Blueprint $table) {
            $table->id();
            $table->string('log_message', 255);
            $table->timestamp('created_at')->useCurrent();
        });

        // Add foreign key constraints
        Schema::table('projects', function (Blueprint $table) {
            $table->foreign('created_by')->references('user_id')->on('users')->onDelete('cascade');
        });

        Schema::table('project_members', function (Blueprint $table) {
            $table->foreign('project_id')->references('project_id')->on('projects')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        Schema::table('boards', function (Blueprint $table) {
            $table->foreign('project_id')->references('project_id')->on('projects')->onDelete('cascade');
        });

        Schema::table('cards', function (Blueprint $table) {
            $table->foreign('board_id')->references('board_id')->on('boards')->onDelete('cascade');
            $table->foreign('created_by')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('project_id')->references('project_id')->on('projects')->onDelete('cascade');
        });

        Schema::table('card_assignments', function (Blueprint $table) {
            $table->foreign('card_id')->references('card_id')->on('cards')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        Schema::table('subtasks', function (Blueprint $table) {
            $table->foreign('card_id')->references('card_id')->on('cards')->onDelete('cascade');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->foreign('card_id')->references('card_id')->on('cards')->onDelete('cascade');
            $table->foreign('subtask_id')->references('subtask_id')->on('subtasks')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        Schema::table('files', function (Blueprint $table) {
            $table->foreign('card_id')->references('card_id')->on('cards')->onDelete('cascade');
            $table->foreign('uploaded_by')->references('user_id')->on('users')->onDelete('cascade');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        Schema::table('time_logs', function (Blueprint $table) {
            $table->foreign('card_id')->references('card_id')->on('cards')->onDelete('cascade');
            $table->foreign('subtask_id')->references('subtask_id')->on('subtasks')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        Schema::table('history_logs', function (Blueprint $table) {
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('project_id')->references('project_id')->on('projects')->onDelete('cascade');
        });

        // 12. Sessions table - for Laravel session management
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop tables in reverse order (with foreign keys first)
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('history_logs');
        Schema::dropIfExists('time_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('files');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('subtasks');
        Schema::dropIfExists('card_assignments');
        Schema::dropIfExists('cards');
        Schema::dropIfExists('boards');
        Schema::dropIfExists('project_members');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('log_table');
        Schema::dropIfExists('users');
    }
};
