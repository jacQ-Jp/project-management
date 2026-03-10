<?php

namespace App\Models;
use App\Models\File;
use App\Traits\LogsActivity;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory, LogsActivity;

    protected $primaryKey = 'card_id';

    protected $fillable = [
        'board_id',
        'project_id',
        'card_title',
        'description',
        'position',
        'created_by',
        'status', // 'pending', 'accept', 'reject' - approval status dari lead
        'priority', // 'low', 'medium', 'high' - from database enum
        'due_date',
        'estimated_hours',
        'actual_hours',
        'submission_link',
        'submission_status',
        'rejection_reason',
    ];

    protected $casts = [
        'due_date' => 'date',
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
    ];

    // === Constants for Statuses and Priorities (matching database enum values) ===
    // Database status enum: 'pending', 'accept', 'reject' - untuk approval dari lead
    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPT = 'accept';
    const STATUS_REJECT = 'reject';

    // Database priority enum: 'low', 'medium', 'high'
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';

    // card_assignments.status enum: 'todo', 'in_progress', 'done'
    const ASSIGNMENT_TODO = 'todo';
    const ASSIGNMENT_IN_PROGRESS = 'in_progress';
    const ASSIGNMENT_DONE = 'done';

    /**
     * ===== Accessors for backward compatibility =====
     */
    public function getTitleAttribute()
    {
        return $this->card_title;
    }

    public function setTitleAttribute($value)
    {
        $this->attributes['card_title'] = $value;
    }

    public function getProjectIdAttribute()
    {
        return $this->board ? $this->board->project_id : null;
    }

    /**
     * ===== Relationships =====
     */

    public function project()
    {
        // Card belongs to Board, Board belongs to Project
        return $this->hasOneThrough(
            Project::class,
            Board::class,
            'board_id', // Foreign key on boards table (card.board_id)
            'project_id', // Foreign key on projects table (board.project_id)
            'board_id', // Local key on cards table
            'project_id' // Local key on boards table
        );
    }

    /**
     * Users assigned to this card via card_assignments table.
     * The pivot table 'card_assignments' has: role, status, started_at, completed_at, assigned_at
     */
    public function assignees()
    {
        return $this->belongsToMany(User::class, 'card_assignments', 'card_id', 'user_id')
            ->withPivot('role', 'status', 'started_at', 'completed_at', 'assigned_at')
            ->withTimestamps();
    }
    
    /**
     * Alias for assignees() for backward compatibility
     */
    public function users()
    {
        return $this->assignees();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function board()
    {
        return $this->belongsTo(Board::class, 'board_id', 'board_id');
    }

    public function files()
    {
        return $this->hasMany(File::class, 'card_id', 'card_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'card_id', 'card_id');
    }

    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class, 'card_id', 'card_id');
    }

    public function subtasks()
    {
        return $this->hasMany(Subtask::class, 'card_id');
    }

    /**
     * ===== Accessors & Mutators =====
     */
    
    /**
     * Get card name (alias for title)
     */
    public function getNameAttribute()
    {
        return $this->card_title;
    }
    
    /**
     * Get status label with proper formatting
     */
    public function getStatusLabelAttribute()
    {
        return $this->status;
    }
    
    /**
     * Get status classes for UI
     */
    public function getStatusClassesAttribute()
    {
        $classes = match($this->status) {
            'To Do' => ['bg' => 'bg-gray-600/20', 'text' => 'text-gray-400'],
            'In Progress' => ['bg' => 'bg-blue-600/20', 'text' => 'text-blue-400'],
            'Review' => ['bg' => 'bg-yellow-600/20', 'text' => 'text-yellow-400'],
            'Done' => ['bg' => 'bg-green-600/20', 'text' => 'text-green-400'],
            default => ['bg' => 'bg-gray-600/20', 'text' => 'text-gray-400'],
        };
        
        return $classes;
    }
    
    /**
     * Check if card is overdue
     */
    public function getIsOverdueAttribute()
    {
        return $this->due_date && now()->isAfter($this->due_date) && $this->status !== 'Done';
    }

    /**
     * ===== Scopes =====
     */
    
    /**
     * Scope to load card with complete relations (board and project)
     */
    public function scopeWithComplete($query)
    {
        return $query->with([
            'board:board_id,board_name,project_id',
            'board.project:project_id,project_name',
            'assignees:user_id,full_name,username',
            'creator:user_id,full_name,username'
        ]);
    }

    /**
     * ===== Helper Methods =====
     */

    public function getPriorityClass()
    {
        return match ($this->priority) {
            self::PRIORITY_HIGH => 'border-danger',
            self::PRIORITY_MEDIUM => 'border-warning',
            self::PRIORITY_LOW => 'border-info',
            default => 'border-secondary',
        };
    }

    public function getStatusClass()
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-warning',
            self::STATUS_ACCEPT => 'bg-success',
            self::STATUS_REJECT => 'bg-danger',
            default => 'bg-light',
        };
    }

    public function getApprovalStatusClass()
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-yellow-500/20 border-yellow-500/50 text-yellow-300',
            self::STATUS_ACCEPT => 'bg-green-500/20 border-green-500/50 text-green-300',
            self::STATUS_REJECT => 'bg-red-500/20 border-red-500/50 text-red-300',
            default => 'bg-gray-500/20 border-gray-500/50 text-gray-300',
        };
    }

    /**
     * Start timer untuk user
     */
    public function startTimer($userId)
    {
        // Stop any existing active timer for this user on this card
        TimeLog::where('card_id', $this->card_id)
            ->where('user_id', $userId)
            ->whereNull('stopped_at')
            ->update(['stopped_at' => now()]);

        // Create new timer
        TimeLog::create([
            'card_id' => $this->card_id,
            'user_id' => $userId,
            'started_at' => now(),
        ]);
    }

    /**
     * Stop timer untuk user
     */
    public function stopTimer($userId)
    {
        $activeTimer = TimeLog::where('card_id', $this->card_id)
            ->where('user_id', $userId)
            ->whereNull('stopped_at')
            ->first();

        if ($activeTimer) {
            $stoppedAt = now();
            $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
            $durationMinutes = $stoppedAt->diffInMinutes($startedAt);
            
            // Set minimum 1 minute if duration is less than 1 minute
            $durationMinutes = max(1, $durationMinutes);
            
            $activeTimer->update([
                'stopped_at' => $stoppedAt,
                'duration_minutes' => $durationMinutes,
            ]);
        }
    }

    /**
     * Get active timer untuk user
     */
    public function getActiveTimerForUser($userId)
    {
        return TimeLog::where('card_id', $this->card_id)
            ->where('user_id', $userId)
            ->whereNull('stopped_at')
            ->first();
    }
}
