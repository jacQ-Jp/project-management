<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Models\TimeLog;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamTimeTrackingController extends Controller
{
    /**
     * Display team time tracking dashboard (REFACTORED & OPTIMIZED)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $filters = [
            'date_from' => $request->input('date_from', now()->startOfMonth()->format('Y-m-d')),
            'date_to' => $request->input('date_to', now()->endOfDay()->format('Y-m-d')),
            'project_id' => $request->input('project_id'),
            'member_id' => $request->input('member_id'),
        ];
        
        $query = TimeLog::with(['user:user_id,username,full_name', 'card.board.project:project_id,project_name'])
            ->whereNotNull('stopped_at')
            ->whereBetween('started_at', [$filters['date_from'], $filters['date_to']]);
        
        if ($filters['project_id']) {
            $query->whereHas('card.board', fn($q) => $q->where('project_id', $filters['project_id']));
        }
        
        if ($filters['member_id']) {
            $query->where('user_id', $filters['member_id']);
        }
        
        // Non-admins can only see data from projects they are part of.
        if (!$user->hasRole('admin')) {
            $userProjectIds = $user->projects()->pluck('projects.project_id');
            $query->whereHas('card.board', fn($q) => $q->whereIn('project_id', $userProjectIds));
        }
        
        $paginatedLogs = (clone $query)->latest('started_at')->paginate(20);
        
        // Calculate metrics from the unpaginated query
        $allLogsForMetrics = (clone $query)->get();
        
        $totalMinutes = $allLogsForMetrics->sum('duration_minutes');
        $totalHours = round($totalMinutes / 60, 1);
        $totalSessions = $allLogsForMetrics->count();
        $activeMembersCount = $allLogsForMetrics->pluck('user_id')->unique()->count();
        
        $metrics = [
            'total_hours' => $totalHours,
            'total_sessions' => $totalSessions,
            'active_members' => $activeMembersCount,
            'avg_per_member' => $activeMembersCount > 0 ? round($totalHours / $activeMembersCount, 1) : 0,
        ];
        
        // Get projects and members for filter dropdowns
        if ($user->hasRole('admin')) {
            $projects = Project::orderBy('project_name')->get();
            $members = User::where('role', 'member')->orderBy('username')->get();
        } else {
            $projects = $user->projects()->orderBy('project_name')->get();
            $projectIds = $projects->pluck('project_id');
            $members = User::whereHas('projects', fn($q) => $q->whereIn('projects.project_id', $projectIds))->orderBy('username')->get();
        }
        
        return view('team.time-tracking.index', [
            'timeLogs' => $paginatedLogs,
            'metrics' => $metrics,
            'projects' => $projects,
            'members' => $members,
            'filters' => $filters,
        ]);
    }
    
    /**
     * Export time tracking data (Placeholder)
     */
    public function export(Request $request)
    {
        // This functionality can be built out using a library like Laravel Excel.
        // The query logic would be similar to the index method without pagination.
        
        return response()->json([
            'message' => 'Export functionality is not yet implemented.'
        ], 501);
    }
}
