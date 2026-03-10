<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Card;
use App\Models\User;
use App\Models\TimeLog;
use App\Models\HistoryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Laporan sesuai role user yang login
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = $user->role;

        // Filter tanggal
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        if ($role === 'admin') {
            return $this->adminReport($startDate, $endDate);
        } else {
            return $this->memberReport($user, $startDate, $endDate);
        }
    }

    /**
     * Laporan untuk Admin - Global semua project dan tim
     */
    private function adminReport($startDate, $endDate)
    {
        // Total projects
        $totalProjects = Project::count();
        $activeProjects = Project::whereIn('status', ['in_progress', 'pending'])->count();
        $completedProjects = Project::where('status', 'completed')->count();

        // Total users
        $totalUsers = User::where('role', 'member')->count();

        // Total cards (semua cards, tidak peduli board)
        $totalCards = Card::count();
        $pendingCards = Card::where('status', 'pending')->count();
        $acceptedCards = Card::where('status', 'accept')->count();
        $rejectedCards = Card::where('status', 'reject')->count();

        // Time logs summary (duration_minutes sekarang menyimpan DETIK)
        $totalTimeSeconds = TimeLog::whereBetween('started_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereNotNull('stopped_at')
            ->whereNotNull('duration_minutes')
            ->where('duration_minutes', '>', 0)
            ->sum('duration_minutes'); // Ini sebenarnya detik
        
        $totalTimeSpent = max(0, ceil($totalTimeSeconds / 60)); // Convert ke menit, never negative

        // Time by role (duration_minutes = seconds)
        $timeByRole = TimeLog::whereBetween('started_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereNotNull('stopped_at')
            ->whereNotNull('duration_minutes')
            ->whereNotNull('role')
            ->where('duration_minutes', '>', 0)
            ->select('role', DB::raw('SUM(duration_minutes) as total_seconds'))
            ->groupBy('role')
            ->get()
            ->map(function($item) {
                $item->total_minutes = max(0, ceil($item->total_seconds / 60)); // Convert to minutes, never negative
                return $item;
            });

        // Top 5 active users
        $topUsers = User::where('role', 'member')
            ->withCount(['timeLogs' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('started_at', [$startDate, $endDate])
                  ->whereNotNull('stopped_at')
                  ->whereNotNull('duration_minutes');
            }])
            ->with(['timeLogs' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('started_at', [$startDate, $endDate])
                  ->whereNotNull('stopped_at')
                  ->whereNotNull('duration_minutes');
            }])
            ->get()
            ->map(function($user) {
                // duration_minutes sekarang dalam detik
                $totalSeconds = $user->timeLogs->sum('duration_minutes');
                $user->total_time = ceil($totalSeconds / 60); // Convert to minutes
                return $user;
            })
            ->sortByDesc('total_time')
            ->take(5);

        // Recent activities
        $recentActivities = HistoryLog::with('user', 'project')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        // Projects with progress (ambil semua cards dari project, tidak hanya periode)
        $projects = Project::withCount([
            'boards.cards as total_cards',
            'boards.cards as pending_cards' => function($q) {
                $q->where('status', 'pending');
            },
            'boards.cards as accepted_cards' => function($q) {
                $q->where('status', 'accept');
            },
        ])->with(['members' => function($q) {
            $q->where('project_members.role', 'lead');
        }])->get();

        return view('reports.admin', compact(
            'totalProjects', 'activeProjects', 'completedProjects',
            'totalUsers', 'totalCards', 'pendingCards', 'acceptedCards', 'rejectedCards',
            'totalTimeSpent', 'timeByRole', 'topUsers', 'recentActivities', 'projects',
            'startDate', 'endDate'
        ));
    }

    /**
     * Laporan untuk Member/Lead - Personal report
     */
    private function memberReport($user, $startDate, $endDate)
    {
        // Check if user is lead
        $isLead = DB::table('project_members')
            ->where('user_id', $user->user_id)
            ->where('project_members.role', 'lead')
            ->exists();

        // Get projects where user is involved
        $projects = Project::whereHas('members', function($q) use ($user) {
            $q->where('users.user_id', $user->user_id);
        })->with(['boards.cards' => function($q) use ($user, $isLead) {
            // If lead, show all cards in their projects
            // If member, show only cards assigned to them
            if (!$isLead) {
                $q->whereHas('assignees', function($aq) use ($user) {
                    $aq->where('users.user_id', $user->user_id);
                });
            }
        }])->get();

        // Cards for this user
        if ($isLead) {
            // Lead can see all cards in their projects
            $leadProjectIds = DB::table('project_members')
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->pluck('project_id');
            
            $myCards = Card::whereIn('project_id', $leadProjectIds)
                ->with('board.project')
                ->get();
        } else {
            // Member only sees their assigned cards
            $myCards = Card::whereHas('assignees', function($q) use ($user) {
                $q->where('users.user_id', $user->user_id);
            })->with('board.project')->get();
        }

        $totalCards = $myCards->count();
        $pendingCards = $myCards->where('status', 'pending')->count();
        $acceptedCards = $myCards->where('status', 'accept')->count();
        $rejectedCards = $myCards->where('status', 'reject')->count();

        // Time logs (duration_minutes sekarang dalam detik)
        if ($isLead) {
            // Lead sees total time from all team members in their projects
            $leadProjectIds = DB::table('project_members')
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->pluck('project_id');
            
            $cardIdsInProjects = Card::whereIn('project_id', $leadProjectIds)->pluck('card_id');
            
            $timeLogs = TimeLog::whereIn('card_id', $cardIdsInProjects)
                ->whereBetween('started_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->whereNotNull('stopped_at')
                ->whereNotNull('duration_minutes')
                ->where('duration_minutes', '>', 0)
                ->with('card')
                ->get();
        } else {
            // Member only sees their own time
            $timeLogs = TimeLog::where('user_id', $user->user_id)
                ->whereBetween('started_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->whereNotNull('stopped_at')
                ->whereNotNull('duration_minutes')
                ->where('duration_minutes', '>', 0)
                ->with('card')
                ->get();
        }

        $totalTimeSeconds = max(0, $timeLogs->sum('duration_minutes')); // Ini detik, never negative
        $totalTimeSpent = max(0, ceil($totalTimeSeconds / 60)); // Convert ke menit, never negative

        // Time by role
        $timeByRole = $timeLogs->groupBy('role')->map(function($logs) {
            $totalSeconds = max(0, $logs->sum('duration_minutes')); // Never negative
            return max(0, ceil($totalSeconds / 60)); // Convert to minutes, never negative
        });

        // If lead, get team submissions
        $teamSubmissions = [];
        if ($isLead) {
            $leadProjects = Project::whereHas('members', function($q) use ($user) {
                $q->where('users.user_id', $user->user_id)
                  ->where('project_members.role', 'lead');
            })->pluck('project_id');

            $teamSubmissions = Card::whereHas('board', function($q) use ($leadProjects) {
                $q->whereIn('project_id', $leadProjects);
            })->with('assignees', 'board.project')
              ->whereNotNull('status')
              ->orderBy('created_at', 'desc')
              ->take(10)
              ->get();
        }

        return view('reports.member', compact(
            'projects', 'myCards', 'totalCards', 'pendingCards', 'acceptedCards', 'rejectedCards',
            'timeLogs', 'totalTimeSpent', 'timeByRole', 'isLead', 'teamSubmissions',
            'startDate', 'endDate'
        ));
    }

    /**
     * Export report to PDF (optional)
     */
    public function export(Request $request)
    {
        // Implementation untuk export PDF
        // Bisa pakai package: barryvdh/laravel-dompdf
        return response()->json(['message' => 'Export feature coming soon']);
    }
}
