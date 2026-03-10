<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Project;
use App\Models\Card;
use App\Models\TimeLog;
use App\Models\HistoryLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Main dashboard entry point - redirect based on role
     */
    public function index()
    {
        $user = Auth::user();

        // Admin is a global role, check it first.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Check if the user is a lead
        if ($user->role === 'lead') {
            return redirect()->route('dashboards.lead');
        }

        // Default to the member dashboard.
        return redirect()->route('dashboards.member');
    }

    /**
     * Team Lead Dashboard (REFACTORED & OPTIMIZED)
     */
    public function lead()
    {
        $user = Auth::user();

        // 1. Get projects led by the user with member counts.
        $ledProjects = Project::whereHas('projectMembers', function ($q) use ($user) {
            $q->where('user_id', $user->user_id)->where('role', 'lead');
        })->get();
        
        $projectIds = $ledProjects->pluck('project_id');
        
        // Get cards through boards relationship
        $cardQuery = Card::whereHas('board', function($q) use ($projectIds) {
            $q->whereIn('project_id', $projectIds);
        });

        $totalTasks = (clone $cardQuery)->count();
        $completedTasks = (clone $cardQuery)->where('status', 'accept')->count();

        $stats = [
            'projects_count' => $ledProjects->count(),
            'members_count' => User::whereHas('projects', fn($q) => $q->whereIn('projects.project_id', $projectIds))->distinct()->count('users.user_id'),
            'pending_submissions_count' => (clone $cardQuery)->where('status', 'pending')->count(),
            'team_productivity' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0,
        ];

        // 3. Enhance Project Data for the View (with Eager Loading)
        $ledProjects->load(['cards' => function($q) {
            $q->select('card_id', 'cards.board_id', 'cards.status');
        }]); // Eager load cards
        
        $statusMap = [
            'Not Started' => ['bg' => 'bg-gray-500/20', 'text' => 'text-gray-300'],
            'In Progress' => ['bg' => 'bg-blue-500/20', 'text' => 'text-blue-300'],
            'Completed' => ['bg' => 'bg-green-500/20', 'text' => 'text-green-300'],
            'On Hold' => ['bg' => 'bg-yellow-500/20', 'text' => 'text-yellow-300'],
            'Cancelled' => ['bg' => 'bg-red-500/20', 'text' => 'text-red-300'],
        ];
        
        $ledProjects->each(function ($project) use ($statusMap) {
            $totalCards = $project->cards->count();
            $doneCards = $project->cards->where('status', 'accept')->count();

            $project->progress = $totalCards > 0 ? round(($doneCards / $totalCards) * 100) : 0;
            $project->status_label = str_replace('_', ' ', ucwords($project->status ?? 'not_started', '_'));
            $project->status_classes = $statusMap[$project->status_label] ?? $statusMap['Not Started'];
        });

        // 4. Recent Activities (Optimized)
        $recentActivities = HistoryLog::whereIn('project_id', $projectIds)
            ->with('user:user_id,full_name') // Eager load only necessary user fields
            ->latest()
            ->take(5)
            ->get();

            return view('dashboards.lead', [
            'user' => $user,
            'projects' => $ledProjects, // 🟢 ini penting
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'totalTasks' => $totalTasks,
        ]);
    }
    

    /**
     * Member Dashboard (REFACTORED & OPTIMIZED)
     */
    public function member()
    {
        $user = Auth::user();
        $userId = $user->user_id; // FIX: Use user_id instead of id

        // 1. Get projects the user is a member of.
        $projects = $user->projects()->get();

        // 2. Get assigned cards - pivot status is in card_assignments table
        $assignedCards = $user->cards()
            ->with(['board.project'])
            ->orderBy('due_date', 'asc')
            ->get();

        // Add status classes for each card
        $statusMap = [
            'todo' => ['bg' => 'bg-gray-500/20', 'text' => 'text-gray-300'],
            'in_progress' => ['bg' => 'bg-blue-500/20', 'text' => 'text-blue-300'],
            'done' => ['bg' => 'bg-green-500/20', 'text' => 'text-green-300'],
            'pending' => ['bg' => 'bg-yellow-500/20', 'text' => 'text-yellow-300'],
            'accept' => ['bg' => 'bg-green-500/20', 'text' => 'text-green-300'],
            'reject' => ['bg' => 'bg-red-500/20', 'text' => 'text-red-300'],
        ];

        $assignedCards->each(function ($card) use ($statusMap) {
            $pivotStatus = $card->pivot->status ?? 'todo';
            $card->status_label = ucfirst(str_replace('_', ' ', $pivotStatus));
            $card->status_classes = $statusMap[$pivotStatus] ?? $statusMap['todo'];
            $card->is_overdue = $card->due_date && now()->greaterThan($card->due_date) && $pivotStatus !== 'done';
        });

        // Use pivot status from card_assignments table
        $activeTask = $assignedCards->where('pivot.status', 'in_progress')->first();
        $todoTasks = $assignedCards->where('pivot.status', 'todo');

        // 3. Statistics based on the card_assignments pivot status
        $stats = [
            'assigned_tasks' => $assignedCards->count(),
            'active_task_count' => $assignedCards->where('pivot.status', 'in_progress')->count(),
            'in_progress_tasks' => $assignedCards->where('pivot.status', 'in_progress')->count(),
            'pending_task_count' => $todoTasks->count(),
            'completed_tasks' => $assignedCards->where('pivot.status', 'done')->count(),
            'completed_task_count' => $assignedCards->where('pivot.status', 'done')->count(),
            'total_hours_logged' => round(TimeLog::where('user_id', $userId)->sum('duration_minutes') / 60, 2),
            'hours_logged_week' => round(TimeLog::where('user_id', $userId)
                ->where('started_at', '>=', now()->startOfWeek())
                ->sum('duration_minutes') / 60, 2),
        ];

        // 4. Recent Activities (related to this user)
        $recentActivities = HistoryLog::where(function ($query) use ($userId, $user) {
                $query->where('user_id', $userId)
                      ->orWhereIn('project_id', $user->projects->pluck('project_id'));
            })
            ->with('user:user_id,full_name', 'project:project_id,project_name')
            ->latest()
            ->take(5)
            ->get();
            // 5. Active timer (cek apakah user lagi tracking waktu)
            $activeTimer = TimeLog::where('user_id', $userId)
                ->whereNull('stopped_at')
                ->with([
                    'card:card_id,card_title,status,board_id',
                    'card.board.project'
                ])
                ->first();

            return view('dashboards.member', compact(
                'user',
                'projects',
                'assignedCards',
                'activeTask',
                'todoTasks',
                'stats',
                'recentActivities',
                'activeTimer' // jangan lupa ini
            ));

    }
}
