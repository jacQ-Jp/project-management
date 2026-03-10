<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Card;
use App\Models\Project;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send notification when a task is assigned to a member
     */
    public function taskAssigned(Card $card, User $member, User $assigner)
    {
        try {
            Notification::create([
                'user_id' => $member->user_id,
                'type' => 'task_assigned',
                'notifiable_type' => Card::class,
                'notifiable_id' => $card->card_id,
                'data' => json_encode([
                    'message' => "{$assigner->full_name} assigned you a new task: {$card->card_title}",
                    'task_title' => $card->card_title,
                    'assigner_name' => $assigner->full_name,
                    'project_name' => $card->board->project->project_name ?? 'Unknown Project',
                    'url' => route('member.cards.show', $card->card_id),
                ]),
                'title' => 'New Task Assigned',
                'message' => "{$assigner->full_name} assigned you: {$card->card_title}",
            ]);

            Log::info("Notification sent: Task assigned to {$member->name}");
        } catch (\Exception $e) {
            Log::error("Failed to send task assigned notification: " . $e->getMessage());
        }
    }

    /**
     * Send notification when a task is submitted for approval
     */
    public function taskSubmitted(Card $card, User $member, Project $project)
    {
        try {
            // Notify team lead
            $teamLead = $project->teamLead;
            if ($teamLead) {
                Notification::create([
                    'user_id' => $teamLead->user_id,
                    'type' => 'task_submitted',
                    'notifiable_type' => Card::class,
                    'notifiable_id' => $card->card_id,
                    'data' => json_encode([
                        'message' => "{$member->full_name} submitted task for approval: {$card->card_title}",
                        'task_title' => $card->card_title,
                        'member_name' => $member->full_name,
                        'project_name' => $project->project_name,
                        'url' => route('lead.submissions.index'),
                    ]),
                    'title' => 'Task Submitted',
                    'message' => "{$member->full_name} submitted: {$card->card_title}",
                ]);
            }

            // Notify admin
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->user_id,
                    'type' => 'task_submitted',
                    'notifiable_type' => Card::class,
                    'notifiable_id' => $card->card_id,
                    'data' => json_encode([
                        'message' => "{$member->full_name} submitted task: {$card->card_title}",
                        'task_title' => $card->card_title,
                        'member_name' => $member->full_name,
                        'project_name' => $project->project_name,
                        'url' => route('admin.projects.show', $project->project_id),
                    ]),
                    'title' => 'Task Submitted',
                    'message' => "{$member->full_name} submitted: {$card->card_title} in {$project->project_name}",
                ]);
            }

            Log::info("Notification sent: Task submitted by {$member->name}");
        } catch (\Exception $e) {
            Log::error("Failed to send task submitted notification: " . $e->getMessage());
        }
    }

    /**
     * Send notification when a task is approved
     */
    public function taskApproved(Card $card, User $approver)
    {
        try {
            // Notify all assigned members
            foreach ($card->assignees as $member) {
                Notification::create([
                    'user_id' => $member->user_id,
                    'type' => 'task_approved',
                    'notifiable_type' => Card::class,
                    'notifiable_id' => $card->card_id,
                    'data' => json_encode([
                        'message' => "{$approver->full_name} approved your task: {$card->card_title}",
                        'task_title' => $card->card_title,
                        'approver_name' => $approver->full_name,
                        'project_name' => $card->board->project->project_name ?? 'Unknown Project',
                        'url' => route('member.cards.show', $card->card_id),
                    ]),
                    'title' => 'Task Approved',
                    'message' => "{$approver->full_name} approved: {$card->card_title}",
                ]);
            }

            Log::info("Notification sent: Task approved by {$approver->full_name}");
        } catch (\Exception $e) {
            Log::error("Failed to send task approved notification: " . $e->getMessage());
        }
    }

    /**
     * Send notification when a task is rejected
     */
    public function taskRejected(Card $card, User $rejector, $reason = null)
    {
        try {
            // Notify all assigned members
            foreach ($card->assignees as $member) {
                Notification::create([
                    'user_id' => $member->user_id,
                    'type' => 'task_rejected',
                    'notifiable_type' => Card::class,
                    'notifiable_id' => $card->card_id,
                    'data' => json_encode([
                        'message' => "{$rejector->full_name} rejected your task: {$card->card_title}",
                        'task_title' => $card->card_title,
                        'rejector_name' => $rejector->full_name,
                        'reason' => $reason,
                        'project_name' => $card->board->project->project_name ?? 'Unknown Project',
                        'url' => route('member.cards.show', $card->card_id),
                    ]),
                    'title' => 'Task Rejected',
                    'message' => "{$rejector->full_name} rejected: {$card->card_title}" . ($reason ? " - {$reason}" : ''),
                ]);
            }

            Log::info("Notification sent: Task rejected by {$rejector->full_name}");
        } catch (\Exception $e) {
            Log::error("Failed to send task rejected notification: " . $e->getMessage());
        }
    }

    /**
     * Send notification when a member is added to a project
     */
    public function memberAddedToProject(Project $project, User $member, User $admin)
    {
        try {
            Notification::create([
                'user_id' => $member->user_id,
                'type' => 'project_assigned',
                'notifiable_type' => Project::class,
                'notifiable_id' => $project->project_id,
                'data' => json_encode([
                    'message' => "{$admin->full_name} added you to project: {$project->project_name}",
                    'project_name' => $project->project_name,
                    'admin_name' => $admin->full_name,
                    'url' => route('member.my-projects'),
                ]),
                'title' => 'Added to Project',
                'message' => "{$admin->full_name} added you to: {$project->project_name}",
            ]);

            Log::info("Notification sent: Member added to project");
        } catch (\Exception $e) {
            Log::error("Failed to send member added notification: " . $e->getMessage());
        }
    }

    /**
     * Send notification when a task deadline is approaching
     */
    public function deadlineApproaching(Card $card)
    {
        try {
            foreach ($card->assignees as $member) {
                Notification::create([
                    'user_id' => $member->user_id,
                    'type' => 'deadline_approaching',
                    'notifiable_type' => Card::class,
                    'notifiable_id' => $card->card_id,
                    'data' => json_encode([
                        'message' => "Task deadline approaching: {$card->card_title}",
                        'task_title' => $card->card_title,
                        'deadline' => $card->due_date,
                        'project_name' => $card->board->project->project_name ?? 'Unknown Project',
                        'url' => route('member.cards.show', $card->card_id),
                    ]),
                    'title' => 'Deadline Approaching',
                    'message' => "Deadline approaching: {$card->card_title}",
                ]);
            }

            Log::info("Notification sent: Deadline approaching for task {$card->card_title}");
        } catch (\Exception $e) {
            Log::error("Failed to send deadline notification: " . $e->getMessage());
        }
    }

    /**
     * Send notification when a task status changes
     */
    public function taskStatusChanged(Card $card, $oldStatus, $newStatus, User $changer)
    {
        try {
            // Notify all assigned members (except the one who changed it)
            foreach ($card->assignees as $member) {
                if ($member->user_id !== $changer->user_id) {
                    Notification::create([
                        'user_id' => $member->user_id,
                        'type' => 'task_status_changed',
                        'notifiable_type' => Card::class,
                        'notifiable_id' => $card->card_id,
                        'data' => json_encode([
                            'message' => "{$changer->full_name} changed task status: {$card->card_title}",
                            'task_title' => $card->card_title,
                            'old_status' => $oldStatus,
                            'new_status' => $newStatus,
                            'changer_name' => $changer->full_name,
                            'project_name' => $card->board->project->project_name ?? 'Unknown Project',
                            'url' => route('member.cards.show', $card->card_id),
                        ]),
                        'title' => 'Status Changed',
                        'message' => "{$changer->full_name} changed status to {$newStatus}",
                    ]);
                }
            }

            Log::info("Notification sent: Task status changed");
        } catch (\Exception $e) {
            Log::error("Failed to send status change notification: " . $e->getMessage());
        }
    }

    /**
     * Send notification when a comment is added to a task
     */
    public function commentAdded(Card $card, User $commenter, $comment)
    {
        try {
            // Notify all assigned members (except the commenter)
            foreach ($card->assignees as $member) {
                if ($member->user_id !== $commenter->user_id) {
                    Notification::create([
                        'user_id' => $member->user_id,
                        'type' => 'comment_added',
                        'notifiable_type' => Card::class,
                        'notifiable_id' => $card->card_id,
                        'data' => json_encode([
                            'message' => "{$commenter->full_name} commented on task: {$card->card_title}",
                            'task_title' => $card->card_title,
                            'commenter_name' => $commenter->full_name,
                            'comment' => substr($comment, 0, 100) . (strlen($comment) > 100 ? '...' : ''),
                            'project_name' => $card->board->project->project_name ?? 'Unknown Project',
                            'url' => route('member.cards.show', $card->card_id),
                        ]),
                        'title' => 'New Comment',
                        'message' => "{$commenter->full_name} commented on: {$card->card_title}",
                    ]);
                }
            }

            // Notify team lead
            $project = $card->board->project;
            if ($project && $project->teamLead && $project->teamLead->user_id !== $commenter->user_id) {
                Notification::create([
                    'user_id' => $project->teamLead->user_id,
                    'type' => 'comment_added',
                    'notifiable_type' => Card::class,
                    'notifiable_id' => $card->card_id,
                    'data' => json_encode([
                        'message' => "{$commenter->full_name} commented on task: {$card->card_title}",
                        'task_title' => $card->card_title,
                        'commenter_name' => $commenter->full_name,
                        'comment' => substr($comment, 0, 100) . (strlen($comment) > 100 ? '...' : ''),
                        'project_name' => $project->project_name,
                        'url' => route('lead.submissions.index', ['project' => $project->project_id]),
                    ]),
                    'title' => 'New Comment',
                    'message' => "{$commenter->full_name} commented on: {$card->card_title}",
                ]);
            }

            Log::info("Notification sent: Comment added");
        } catch (\Exception $e) {
            Log::error("Failed to send comment notification: " . $e->getMessage());
        }
    }
}
