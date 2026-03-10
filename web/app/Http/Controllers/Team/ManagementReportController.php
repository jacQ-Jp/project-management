<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Card;
use App\Models\User;
use App\Models\TimeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManagementReportController extends Controller
{
    /**
     * Display management report dashboard
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Get filter parameters (no default dates, show all data by default)
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $projectId = $request->input('project_id');
        
        // === EXECUTIVE SUMMARY ===
        $projectsQuery = Project::query();
        $cardsQuery = Card::query();
        
        // Filter by date (only if both dates are provided and valid)
        if ($dateFrom && $dateTo) {
            $projectsQuery->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            $cardsQuery->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
        }
        
        // Role-based access
        if (!$user->isAdmin()) {
            $userProjectIds = $user->projects->pluck('project_id')->toArray();
            $projectsQuery->whereIn('project_id', $userProjectIds);
            $cardsQuery->whereHas('board.project', function($q) use ($userProjectIds) {
                $q->whereIn('projects.project_id', $userProjectIds);
            });
        }
        
        // Specific project filter
        if ($projectId) {
            $projectsQuery->where('project_id', $projectId);
            $cardsQuery->whereHas('board.project', function($q) use ($projectId) {
                $q->where('projects.project_id', $projectId);
            });
        }
        
        $executiveSummary = [
            'total_projects' => $projectsQuery->count(),
            'completed_projects' => (clone $projectsQuery)->where('status', 'completed')->count(),
            'total_tasks' => $cardsQuery->count(),
            'overdue_tasks' => (clone $cardsQuery)
                ->where('due_date', '<', now())
                ->whereHas('board', function($q) {
                    $q->where('status', '!=', 'done');
                })
                ->where('status', '!=', 'accept')
                ->count(),
            'avg_completion' => $this->calculateAvgCompletion($projectsQuery),
            'active_teams' => $this->getActiveTeamsCount($projectsQuery),
        ];
        
        // === TASK STATUS BREAKDOWN (berdasarkan board status) ===
        $taskStatusBreakdown = [
            'todo' => (clone $cardsQuery)->whereHas('board', function($q) {
                $q->where('status', 'todo');
            })->count(),
            'in_progress' => (clone $cardsQuery)->whereHas('board', function($q) {
                $q->where('status', 'in_progress');
            })->count(),
            'review' => (clone $cardsQuery)->whereHas('board', function($q) {
                $q->where('status', 'review');
            })->count(),
            'done' => (clone $cardsQuery)->whereHas('board', function($q) {
                $q->where('status', 'done');
            })->count(),
        ];
        
        // === TASK PRIORITY BREAKDOWN ===
        $taskPriorityBreakdown = [
            'low' => (clone $cardsQuery)->where('priority', 'low')->count(),
            'medium' => (clone $cardsQuery)->where('priority', 'medium')->count(),
            'high' => (clone $cardsQuery)->where('priority', 'high')->count(),
        ];
        
        // === PROJECT STATUS BREAKDOWN ===
        $projectStatusBreakdown = [
            'planning' => (clone $projectsQuery)->where('status', 'planning')->count(),
            'in_progress' => (clone $projectsQuery)->where('status', 'in_progress')->count(),
            'completed' => (clone $projectsQuery)->where('status', 'completed')->count(),
        ];
        
        $totalProjects = $projectsQuery->count();
        if ($totalProjects > 0) {
            $projectStatusBreakdown['planning_pct'] = round(($projectStatusBreakdown['planning'] / $totalProjects) * 100, 1);
            $projectStatusBreakdown['in_progress_pct'] = round(($projectStatusBreakdown['in_progress'] / $totalProjects) * 100, 1);
            $projectStatusBreakdown['completed_pct'] = round(($projectStatusBreakdown['completed'] / $totalProjects) * 100, 1);
        } else {
            $projectStatusBreakdown['planning_pct'] = 0;
            $projectStatusBreakdown['in_progress_pct'] = 0;
            $projectStatusBreakdown['completed_pct'] = 0;
        }
        
        // === PROJECT DETAILS ===
        $projectDetails = $this->getProjectDetails($projectsQuery, $dateFrom, $dateTo);
        
        // Get all projects for filter
        $allProjects = $user->isAdmin() 
            ? Project::orderBy('project_name')->get()
            : $user->projects()->orderBy('project_name')->get();
        
        // Prepare filters array for view
        $filters = [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'project_id' => $projectId,
        ];
        
        return view('reports.management.index', compact(
            'executiveSummary',
            'taskStatusBreakdown',
            'taskPriorityBreakdown',
            'projectStatusBreakdown',
            'projectDetails',
            'allProjects',
            'filters'
        ));
    }
    
    /**
     * Calculate average project completion percentage
     */
    private function calculateAvgCompletion($projectsQuery)
    {
        $projects = $projectsQuery->get();
        
        if ($projects->isEmpty()) {
            return 0;
        }
        
        $totalProgress = 0;
        foreach ($projects as $project) {
            $totalCards = Card::whereHas('board', function($q) use ($project) {
                $q->where('project_id', $project->project_id);
            })->count();
            
            if ($totalCards > 0) {
                $doneCards = Card::whereHas('board', function($q) use ($project) {
                    $q->where('project_id', $project->project_id);
                })->where('status', 'accept')->count();
                
                $totalProgress += ($doneCards / $totalCards) * 100;
            }
        }
        
        return round($totalProgress / $projects->count(), 1);
    }
    
    /**
     * Get count of active team members
     */
    private function getActiveTeamsCount($projectsQuery)
    {
        $projectIds = $projectsQuery->pluck('project_id')->toArray();
        
        return DB::table('project_members')
            ->whereIn('project_id', $projectIds)
            ->distinct('user_id')
            ->count('user_id');
    }
    
    /**
     * Get detailed project information
     */
    private function getProjectDetails($projectsQuery, $dateFrom, $dateTo)
    {
        $projects = $projectsQuery->with(['lead', 'members', 'boards.cards'])->get();
        
        $details = [];
        
        foreach ($projects as $project) {
            // Calculate progress - use 'accept' status (completed tasks)
            $totalCards = Card::whereHas('board', function($q) use ($project) {
                $q->where('project_id', $project->project_id);
            })->count();
            
            $doneCards = Card::whereHas('board', function($q) use ($project) {
                $q->where('project_id', $project->project_id);
            })->where('status', 'accept')->count();
            
            $progress = $totalCards > 0 ? round(($doneCards / $totalCards) * 100, 1) : 0;
            
            // Get team members with their stats
            $teamMembers = [];
            foreach ($project->members as $member) {
                $memberCards = Card::whereHas('board', function($q) use ($project) {
                    $q->where('project_id', $project->project_id);
                })->whereHas('assignees', function($q) use ($member) {
                    $q->where('users.user_id', $member->user_id);
                })->get();
                
                $memberTotalTasks = $memberCards->count();
                $memberDoneTasks = $memberCards->where('status', 'accept')->count();
                $memberProgress = $memberTotalTasks > 0 
                    ? round(($memberDoneTasks / $memberTotalTasks) * 100, 1) 
                    : 0;
                
                // Calculate total work hours from time logs
                // duration_minutes now stores SECONDS, not minutes
                $timeLogQuery = TimeLog::where('user_id', $member->user_id)
                    ->whereHas('card.board', function($q) use ($project) {
                        $q->where('project_id', $project->project_id);
                    })
                    ->whereNotNull('stopped_at')
                    ->whereNotNull('duration_minutes')
                    ->where('duration_minutes', '>', 0);
                
                // Apply date filter if provided
                if ($dateFrom && $dateTo) {
                    $timeLogQuery->whereBetween('started_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
                }
                
                $totalSeconds = $timeLogQuery->sum('duration_minutes');
                
                $totalHours = round($totalSeconds / 3600, 2); // Convert seconds to hours
                
                $teamMembers[] = [
                    'name' => $member->full_name ?? $member->username,
                    'email' => $member->email,
                    'role' => $member->pivot->role ?? 'member',
                    'total_tasks' => $memberTotalTasks,
                    'done_tasks' => $memberDoneTasks,
                    'progress' => $memberProgress,
                    'total_hours' => $totalHours,
                ];
            }
            
            // Calculate total project hours
            // duration_minutes now stores SECONDS, not minutes
            $timeLogQuery = TimeLog::whereHas('card.board', function($q) use ($project) {
                $q->where('project_id', $project->project_id);
            })
            ->whereNotNull('stopped_at')
            ->whereNotNull('duration_minutes')
            ->where('duration_minutes', '>', 0);
            
            // Apply date filter if provided
            if ($dateFrom && $dateTo) {
                $timeLogQuery->whereBetween('started_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            }
            
            $projectTotalSeconds = $timeLogQuery->sum('duration_minutes');
            
            $projectTotalHours = round($projectTotalSeconds / 3600, 2); // Convert seconds to hours
            
            // Get leader info from members with role 'lead'
            $leader = $project->members->where('pivot.role', 'lead')->first();
            
            // Determine status color
            $statusColor = $this->getProjectStatusColor($project, $progress);
            
            $details[] = [
                'id' => $project->project_id,
                'name' => $project->project_name,
                'status' => $project->status ?? 'planning',
                'status_display' => $this->getProjectStatusDisplay($project),
                'status_color' => $statusColor,
                'progress' => $progress,
                'description' => $project->description,
                'leader_name' => $leader ? ($leader->full_name ?? $leader->username) : 'Not assigned',
                'leader_email' => $leader ? $leader->email : '-',
                'start_date' => $project->created_at ? Carbon::parse($project->created_at)->format('d M Y') : '-',
                'end_date' => $project->deadline ? Carbon::parse($project->deadline)->format('d M Y') : '-',
                'total_hours' => $projectTotalHours,
                'total_tasks' => $totalCards,
                'done_tasks' => $doneCards,
                'team_members' => $teamMembers,
                'team_count' => count($teamMembers),
            ];
        }
        
        return $details;
    }
    
    /**
     * Get project status display with overdue check
     */
    private function getProjectStatusDisplay($project)
    {
        // Check if overdue
        if ($project->end_date && Carbon::parse($project->end_date)->isPast() && $project->status !== 'completed') {
            return 'Overdue';
        }
        
        return ucfirst($project->status ?? 'planning');
    }
    
    /**
     * Get project status color
     */
    private function getProjectStatusColor($project, $progress)
    {
        // Check overdue first
        if ($project->end_date && Carbon::parse($project->end_date)->isPast() && $project->status !== 'completed') {
            return 'red'; // Overdue
        }
        
        // Check status
        if ($project->status === 'completed' || $progress >= 100) {
            return 'green'; // Done
        }
        
        if ($project->status === 'in_progress' || $progress > 0) {
            return 'yellow'; // In Progress
        }
        
        return 'gray'; // Planning/Not Started
    }
    
    /**
     * Export report as PDF/Excel
     */
    public function export(Request $request)
    {
        // Implementation depends on export library
        return response()->json([
            'message' => 'Export functionality - implement with Laravel Excel or DomPDF'
        ]);
    }
}
