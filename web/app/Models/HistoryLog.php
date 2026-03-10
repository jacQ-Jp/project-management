<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryLog extends Model
{
    use HasFactory;

    protected $table = 'history_logs';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'project_id',
        'action',
        'description',
    ];

    // === RELASI ===

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id')
                    ->withDefault(['full_name' => 'Unknown User']);
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id')
                    ->withDefault(['project_name' => 'Unknown Project']);
    }
}
