<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    use HasFactory;

    // Primary key is board_id, not id
    protected $primaryKey = 'board_id';
    public $incrementing = true;
    protected $keyType = 'int';
    
    public $timestamps = true;

    protected $fillable = [
        'project_id',
        'board_name',
        'description',
        'status',
        'position',
    ];
    
    // Board status constants
    const STATUS_TODO = 'todo';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_REVIEW = 'review';
    const STATUS_DONE = 'done';
    
    // Accessor untuk compatibility dengan kode lama yang pakai 'name'
    public function getNameAttribute()
    {
        return $this->board_name;
    }
    
    public function setNameAttribute($value)
    {
        $this->attributes['board_name'] = $value;
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    public function cards()
    {
        return $this->hasMany(Card::class, 'board_id', 'board_id')->orderBy('position');
    }
}
