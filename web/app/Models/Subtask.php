<?php

namespace App\Models;
use App\Traits\LogsActivity;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subtask extends Model
{
    use HasFactory, LogsActivity;

    // Sesuaikan dengan ERD: primary key = subtask_id
    protected $primaryKey = 'subtask_id';
    
    // Subtasks table only has created_at, not updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'card_id',
        'subtask_title',
        'description',
        'status',
        'estimated_hours',
        'actual_hours',
        'position',
    ];
    
    protected $casts = [
        'is_completed' => 'boolean',
    ];
    
    // Accessor untuk compatibility
    public function getTitleAttribute()
    {
        return $this->subtask_title;
    }
    
    public function setTitleAttribute($value)
    {
        $this->attributes['subtask_title'] = $value;
    }

    // === Relationships ===
    public function card()
    {
        return $this->belongsTo(Card::class, 'card_id', 'card_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'subtask_id', 'subtask_id')->where('comment_type', 'Subtask');
    }

    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class, 'subtask_id', 'subtask_id');
    }
}
