<?php

namespace App\Models;
use App\Traits\LogsActivity;

use App\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = ['name', 'project_id'];

    public function members()
    {
        return $this->belongsToMany(User::class, 'team_user');
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'team_id');
    }

}
