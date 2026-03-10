<?php

namespace App\Observers;

use App\Models\Project;
use App\Models\Board;
use App\Models\Notification;
use App\Models\User;

class ProjectObserver
{
    /**
     * Handle the Project "created" event.
     * TIDAK auto-create boards - hanya Team Lead yang boleh membuat board
     * Send notification to team lead when project created
     */
    public function created(Project $project): void
    {
        // Kirim notifikasi ke Team Lead yang ditunjuk
        // Team Lead adalah user pertama di project_members dengan role 'lead'
        $teamLead = \DB::table('project_members')
            ->where('project_id', $project->project_id)
            ->where('role', 'lead')
            ->first();

        if ($teamLead) {
            $leadUser = User::find($teamLead->user_id);
            if ($leadUser) {
                Notification::create([
                    'user_id' => $leadUser->user_id,
                    'type' => 'assigned_as_lead',
                    'title' => 'You are assigned as Team Lead',
                    'message' => 'You have been assigned as Team Lead for project: ' . $project->name,
                    'data' => json_encode([
                        'project_id' => $project->project_id,
                        'project_name' => $project->name,
                        'assigned_by' => $project->created_by,
                    ]),
                ]);
            }
        }
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        // Boards will be auto-deleted by cascade
    }
}
