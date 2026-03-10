<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProjectMember extends Pivot
{
    use HasFactory;

    protected $table = 'project_members';
    protected $primaryKey = 'member_id';
    public $incrementing = true;

    protected $fillable = [
        'project_id',
        'user_id',
        'role',
        'joined_at',
    ];

    public $timestamps = false; // Sesuai ERD, tidak ada created_at/updated_at, hanya joined_at

    protected $casts = [
        'joined_at' => 'datetime',
    ];

    /**
     * Relasi ke Project
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
