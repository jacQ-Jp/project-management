<?php

namespace App\Models;
use App\Traits\LogsActivity;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory, LogsActivity;

    /**
     * ===== Base Configuration =====
     */
    protected $primaryKey = 'project_id';

    protected $fillable = [
        'project_name',
        'description',
        'status', // e.g., 'Not Started', 'In Progress', 'Completed', 'On Hold', 'Cancelled'
        'is_active', // Auto-managed based on status
        'created_by', // Foreign key to users table
        'deadline',
    ];

    protected $casts = [
        'deadline'   => 'date',
        'is_active'  => 'boolean',
    ];
    
    /**
     * Boot method to auto-update is_active based on status
     */
    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($project) {
            // Auto-set is_active based on status
            $project->is_active = in_array($project->status, ['in_progress', 'pending', 'completed']);
        });
    }

    /**
     * ===== Accessors =====
     */
    
    /**
     * Get project name (alias for project_name)
     */
    public function getNameAttribute()
    {
        return $this->project_name;
    }

    /**
     * ===== Relationships =====
     */

    // The user who created the project (usually an Admin)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Boards within the project
    public function boards()
    {
        return $this->hasMany(Board::class, 'project_id');
    }

    // All cards in the project (through boards)
    public function cards()
    {
        return $this->hasManyThrough(
            Card::class,       // model tujuan
            Board::class,      // model perantara
            'project_id',      // foreign key di tabel boards yang nyambung ke projects
            'board_id',        // foreign key di tabel cards yang nyambung ke boards
            'project_id',      // local key di tabel projects
            'board_id'         // local key di tabel boards
        );
    }

    /**
     * Members of the project.
     */
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'project_members',
            'project_id',
            'user_id',
            'project_id',
            'user_id'
        )->withPivot('role', 'joined_at');
    }

    // Alias for backward compatibility
    public function members()
    {
        return $this->users();
    }

    /**
     * Direct access to project_members table
     */
    public function projectMembers()
    {
        return $this->hasMany(ProjectMember::class, 'project_id', 'project_id');
    }

    public function lead()
    {
        // Return users with 'lead' role in pivot
        return $this->users()->wherePivot('role', 'lead');
    }

    // accessor biar kamu tetap bisa pakai $project->lead
    public function getLeadAttribute()
    {
        return $this->lead()->first();
    }
    
    // Alias for lead - for better code readability
    public function teamLead()
    {
        return $this->lead();
    }
    
    public function getTeamLeadAttribute()
    {
        return $this->getLeadAttribute();
    }

    // All time logs associated with this project
    public function timeLogs()
    {
        return $this->hasManyThrough(
            TimeLog::class,
            Card::class,
            'board_id', // foreign key di cards
            'card_id',  // foreign key di time_logs
            'project_id', // local key di projects
            'card_id'   // local key di cards
        );
    }

    // All history logs for this project
    public function historyLogs()
    {
        return $this->hasMany(HistoryLog::class, 'project_id');
    }

    /**
     * Automatically update project status based on card completion
     * Uses board status to determine project status
     */
    public function updateStatusBasedOnProgress()
    {
        // Use loaded relationship if available
        if ($this->relationLoaded('cards')) {
            $cards = $this->cards;
            $totalCards = $cards->count();
            
            if ($totalCards === 0) {
                $this->status = 'not_started';
                $this->save();
                return;
            }

            $doneCards = $cards->filter(fn($c) => $c->board && $c->board->status === 'done' && $c->status === 'accept')->count();
            $inProgressCards = $cards->filter(fn($c) => $c->board && $c->board->status === 'in_progress')->count();
            $reviewCards = $cards->filter(fn($c) => $c->board && $c->board->status === 'review')->count();
        } else {
            $totalCards = $this->cards()->count();
            
            if ($totalCards === 0) {
                $this->status = 'not_started';
                $this->save();
                return;
            }

            // Count cards based on board status and card acceptance status with table prefixes
            $doneCards = $this->cards()
                ->whereHas('board', function($q) {
                    $q->where('boards.status', 'done');
                })
                ->where('cards.status', 'accept') // Card must be accepted
                ->count();
            
            $inProgressCards = $this->cards()
                ->whereHas('board', function($q) {
                    $q->where('boards.status', 'in_progress');
                })
                ->count();
            
            $reviewCards = $this->cards()
                ->whereHas('board', function($q) {
                    $q->where('boards.status', 'review');
                })
                ->count();
        }

        // Determine status based on completion
        if ($doneCards === $totalCards) {
            // All cards are done and accepted
            $this->status = 'completed';
        } elseif ($doneCards > 0 || $inProgressCards > 0 || $reviewCards > 0) {
            // Some cards are in progress or completed
            $this->status = 'in_progress';
        } else {
            // No progress yet, but has cards
            $this->status = 'pending';
        }

        $this->save();
    }

    /**
     * Calculate project progress percentage
     */
    public function calculateProgress()
    {
        // Use loaded relationship if available, otherwise query
        if ($this->relationLoaded('cards')) {
            $cards = $this->cards;
            $totalCards = $cards->count();
            
            if ($totalCards === 0) {
                return 0;
            }

            $todoCards = $cards->filter(fn($c) => $c->board && $c->board->status === 'todo')->count();
            $inProgressCards = $cards->filter(fn($c) => $c->board && $c->board->status === 'in_progress')->count();
            $reviewCards = $cards->filter(fn($c) => $c->board && $c->board->status === 'review')->count();
            $doneCards = $cards->filter(fn($c) => $c->board && $c->board->status === 'done' && $c->status === 'accept')->count();
        } else {
            $totalCards = $this->cards()->count();
            
            if ($totalCards === 0) {
                return 0;
            }

            $todoCards = $this->cards()->whereHas('board', fn($q) => $q->where('status', 'todo'))->count();
            $inProgressCards = $this->cards()->whereHas('board', fn($q) => $q->where('status', 'in_progress'))->count();
            $reviewCards = $this->cards()->whereHas('board', fn($q) => $q->where('status', 'review'))->count();
            $doneCards = $this->cards()
                ->whereHas('board', fn($q) => $q->where('status', 'done'))
                ->where('cards.status', 'accept')
                ->count();
        }
        
        $weightedProgress = (
            ($todoCards * 0) +
            ($inProgressCards * 25) +
            ($reviewCards * 75) +
            ($doneCards * 100)
        ) / $totalCards;

        return round($weightedProgress);
    }
}
