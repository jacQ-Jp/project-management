<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CardAssignment extends Pivot
{
    use HasFactory;

    protected $table = 'card_assignments';
    protected $primaryKey = 'assignment_id';
    public $incrementing = true;

    public $timestamps = true; // Sesuai ERD, ada created_at dan updated_at

    protected $fillable = [
        'card_id',
        'user_id',
        'assigned_at',
        'status', // Sesuai ERD: 'todo', 'in_progress', 'done'
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    const STATUS_TODO = 'todo';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_DONE = 'done';

    public function card()
    {
        return $this->belongsTo(Card::class, 'card_id', 'card_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Helpers
    public function getTimeSpent()
    {
        return TimeLog::where('card_id', $this->card_id)
            ->where('user_id', $this->user_id)
            ->sum('duration_minutes');
    }

    public function isCompleted()
    {
        return $this->status === self::STATUS_DONE;
    }

    public function isInProgress()
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }
}
