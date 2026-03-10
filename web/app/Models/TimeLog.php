<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeLog extends Model
{
    use HasFactory;

    protected $table = 'time_logs';
    protected $primaryKey = 'log_id';
    public $timestamps = false; // Table tidak punya created_at/updated_at

    protected $fillable = [
        'card_id',
        'subtask_id',
        'user_id',
        'started_at',
        'stopped_at',
        'duration_minutes',
        'description',
        'role',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'stopped_at' => 'datetime',
    ];

    /**
     * Get the user who recorded the time log.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

     public function card()
    {
        return $this->belongsTo(Card::class, 'card_id', 'card_id');
    }

    /**
     * ===== Accessors =====
     */
     
    /**
     * Get start time (alias for started_at)
     */
    public function getStartTimeAttribute()
    {
        return $this->started_at;
    }

    // Akses total jam otomatis (biar bisa dipakai di dashboard)
    public function getHoursSpentAttribute()
    {
        return $this->duration_minutes ? round($this->duration_minutes / 60, 2) : 0;
    }
}
