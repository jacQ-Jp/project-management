<?php

namespace App\Models;
use App\Traits\LogsActivity;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, LogsActivity;

    // Using standard 'id' as primary key
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'username',
        'full_name',
        'email',
        'password',
        'role',
        'current_task_status',
        'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Constants for roles
    const ROLE_ADMIN = 'admin';
    const ROLE_LEAD = 'lead';
    // Generic member role for simplicity in policies, specific position is in 'position' field
    const ROLE_MEMBER = 'member'; 

    // Check if user is an admin
    public function isAdmin(): bool 
    { 
        return $this->role === self::ROLE_ADMIN; 
    }

    // Check if user is a lead in any project
    public function isLead(): bool
    {
        // A user is a lead if they have the 'lead' role in the project_members pivot table for any project.
        return $this->projects()->where('project_members.role', self::ROLE_LEAD)->exists();
    }

    // Generic hasRole method
    public function hasRole(string $role): bool
    {
        if ($role === self::ROLE_ADMIN) {
            return $this->isAdmin();
        }
        if ($role === self::ROLE_LEAD) {
            return $this->isLead();
        }
        // For member roles, check if role matches or if they have that role in projects
        return $this->role === $role || $this->projects()->where('project_members.role', $role)->exists();
    }

    /**
     * === Relationships ===
     */

    // Projects created by this user (e.g., an Admin creating a project)
    public function createdProjects()
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    /**
     * Projects this user is a member of.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_members', 'user_id', 'project_id', 'user_id', 'project_id')
            ->withPivot('role', 'joined_at');
    }
    
    /**
     * Projects where this user is the Team Lead.
     */
    public function leadProjects()
    {
        // Lead is determined by user.role, not pivot
        return $this->projects();
    }
    
    /**
     * Projects where this user is the Team Lead (alias).
     */
    public function projectsAsLead()
    {
        return $this->leadProjects();
    }
    
    /**
     * Cards assigned to this user.
     * The pivot table 'card_assignments' has: status, started_at, completed_at, assigned_at
     */
    public function cards()
    {
        return $this->belongsToMany(
            Card::class,
            'card_assignments',
            'user_id',   // FK pivot -> user
            'card_id',   // FK pivot -> card
            'user_id',   // PK di tabel users
            'card_id'    // PK di tabel cards (FIXED: was 'id')
        )
        ->withPivot('status', 'started_at', 'completed_at', 'assigned_at')
        ->withTimestamps();
    }

    /**
     * Alias for cards() method for better readability
     */
    public function assignedCards()
    {
        return $this->cards();
    }

    /**
     * Card assignments for this user (direct access to pivot table)
     */
    public function cardAssignments()
    {
        return $this->hasMany(CardAssignment::class, 'user_id', 'user_id');
    }

    // Time logs recorded by this user
    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class, 'user_id');
    }

    // History logs initiated by this user
    public function historyLogs()
    {
        return $this->hasMany(HistoryLog::class, 'user_id');
    }

    // Comments made by this user
    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id');
    }

    public function files()
    {
        return $this->hasMany(File::class, 'uploaded_by', 'user_id');
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return $this->username;
    }

    /**
     * Check if user is available for new assignments
     * User is available if they don't have any active cards (status pending or in progress)
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        // Check if user has any active assignments with status 'todo' or 'in_progress'
        // OR has any cards with status 'pending' (waiting for approval)
        $hasActiveAssignments = DB::table('card_assignments')
            ->join('cards', 'card_assignments.card_id', '=', 'cards.card_id')
            ->where('card_assignments.user_id', $this->user_id)
            ->where(function($query) {
                $query->whereIn('card_assignments.status', ['todo', 'in_progress'])
                      ->orWhere('cards.status', 'pending');
            })
            ->exists();

        return !$hasActiveAssignments;
    }

    /**
     * Get active cards count for this user
     * 
     * @return int
     */
    public function getActiveCardsCountAttribute(): int
    {
        return DB::table('card_assignments')
            ->join('cards', 'card_assignments.card_id', '=', 'cards.card_id')
            ->where('card_assignments.user_id', $this->user_id)
            ->where(function($query) {
                $query->whereIn('card_assignments.status', ['todo', 'in_progress'])
                      ->orWhere('cards.status', 'pending');
            })
            ->count();
    }

    /**
     * Get user's notifications
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id', 'user_id');
    }

    /**
     * Get unread notifications count
     */
    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class, 'user_id', 'user_id')
            ->whereNull('read_at');
    }
}
