<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ProjectPolicy
{
    /**
     * Tentukan siapa yang boleh membuat project (hanya admin)
     */
    public function create(User $user)
    {
        return $user->role === 'admin';
    }

    /**
     * Tentukan siapa yang boleh melihat project
     */
    public function view(User $user, Project $project)
    {
        // Admin boleh lihat semua
        if ($user->role === 'admin') return true;

        // Non-admin cuma boleh lihat kalau dia anggota
        return DB::table('project_members')
            ->where('project_id', $project->project_id)
            ->where('user_id', $user->user_id)
            ->exists();
    }

    /**
     * Tentukan siapa yang boleh update project (hanya admin)
     */
    public function update(User $user, Project $project)
    {
        return $user->role === 'admin';
    }

    /**
     * Tentukan siapa yang boleh menghapus project (hanya admin)
     */
    public function delete(User $user, Project $project)
    {
        return $user->role === 'admin';
    }

    /**
     * Tentukan siapa yang boleh manage team (hanya team lead)
     */
    public function manage(User $user, Project $project)
    {
        // Cek apakah user adalah team lead dari proyek ini
        return DB::table('project_members')
            ->where('project_id', $project->project_id)
            ->where('user_id', $user->user_id)
            ->where('role', 'lead')
            ->exists();
    }
}

