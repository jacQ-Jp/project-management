<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiDashboardController extends Controller
{
    /**
     * Get dashboard data berdasarkan role user
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            // Return data sesuai role
            switch ($user->role) {
                case 'admin':
                    return $this->adminDashboard($user);
                case 'lead':
                    return $this->teamLeadDashboard($user);
                case 'developer':
                case 'designer':
                    return $this->memberDashboard($user);
                case 'user':
                    return $this->userDashboard($user);
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid role',
                    ], 403);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get dashboard data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Admin Dashboard - Semua statistik sistem
     */
    private function adminDashboard($user)
    {
        $totalProjects = Project::count();
        $totalCards = Card::count();
        $totalUsers = User::count();

        $projects = Project::with(['members', 'boards.cards'])
            ->withCount([
                'cards as total_cards',
                'cards as todo_cards' => fn($q) => $q->where('status', 'To Do'),
                'cards as in_progress_cards' => fn($q) => $q->where('status', 'In Progress'),
                'cards as review_cards' => fn($q) => $q->where('status', 'Review'),
                'cards as done_cards' => fn($q) => $q->where('status', 'Done'),
            ])
            ->get();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'stats' => [
                'total_projects' => $totalProjects,
                'total_tasks' => $totalCards,
                'total_users' => $totalUsers,
                'todo_cards' => Card::where('status', 'To Do')->count(),
                'in_progress_cards' => Card::where('status', 'In Progress')->count(),
                'review_cards' => Card::where('status', 'Review')->count(),
                'done_cards' => Card::where('status', 'Done')->count(),
            ],
            'projects' => $projects,
        ], 200);
    }

    /**
     * Team Lead Dashboard - Proyek yang dipimpin
     */
    private function teamLeadDashboard($user)
    {
        // Ambil proyek dimana user adalah member
        $projects = Project::whereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->with(['boards.cards.assignments.user', 'members'])
            ->get();

        // Collect all cards from all projects
        $allCards = collect();
        foreach ($projects as $project) {
            foreach ($project->boards as $board) {
                foreach ($board->cards as $card) {
                    // Add project and board info to card
                    $card->project = $project;
                    $card->board = $board;
                    $allCards->push($card);
                }
            }
        }

        // Calculate stats from collected cards
        $totalCards = $allCards->count();
        $todoCards = $allCards->where('status', 'To Do')->count();
        $inProgressCards = $allCards->where('status', 'In Progress')->count();
        $reviewCards = $allCards->where('status', 'Review')->count();
        $doneCards = $allCards->where('status', 'Done')->count();

        $overallProgress = $totalCards > 0 ? round(($doneCards / $totalCards) * 100) : 0;

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'stats' => [
                'total_projects' => $projects->count(),
                'total_cards' => $totalCards,
                'todo_cards' => $todoCards,
                'in_progress_cards' => $inProgressCards,
                'review_cards' => $reviewCards,
                'done_cards' => $doneCards,
                'overall_progress' => $overallProgress,
            ],
            'cards' => $allCards->values(),
            'projects' => $projects,
        ], 200);
    }

    /**
     * Member Dashboard (Developer/Designer) - Task yang assigned
     */
    private function memberDashboard($user)
    {
        // Ambil cards yang di-assign ke user
        $cards = Card::whereHas('assignments', fn($q) => $q->where('user_id', $user->id))
            ->with(['board.project', 'assignments.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalCards = $cards->count();
        $todoCards = $cards->where('status', 'To Do')->count();
        $inProgressCards = $cards->where('status', 'In Progress')->count();
        $reviewCards = $cards->where('status', 'Review')->count();
        $doneCards = $cards->where('status', 'Done')->count();

        // Time logs
        $timeLogs = \App\Models\TimeLog::where('user_id', $user->id)
            ->with('card')
            ->orderBy('started_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'stats' => [
                'total_cards' => $totalCards,
                'todo_cards' => $todoCards,
                'in_progress_cards' => $inProgressCards,
                'review_cards' => $reviewCards,
                'done_cards' => $doneCards,
            ],
            'cards' => $cards,
            'recent_time_logs' => $timeLogs,
        ], 200);
    }

    /**
     * User Dashboard - Dashboard untuk user umum (role: user)
     * Menampilkan public projects dan statistik umum
     */
    private function userDashboard($user)
    {
        // Get public projects
        $publicProjects = Project::where('type', 'public')
            ->with(['lead:id,name,email'])
            ->withCount([
                'cards as total_cards',
                'cards as done_cards' => fn($q) => $q->where('status', 'Done'),
            ])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($project) {
                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'type' => $project->type,
                    'start_date' => $project->start_date,
                    'end_date' => $project->end_date,
                    'lead' => $project->lead ? [
                        'id' => $project->lead->id,
                        'name' => $project->lead->name,
                    ] : null,
                    'progress' => $project->total_cards > 0 
                        ? round(($project->done_cards / $project->total_cards) * 100, 1) 
                        : 0,
                    'total_cards' => $project->total_cards,
                    'done_cards' => $project->done_cards,
                ];
            });

        // General statistics
        $totalPublicProjects = Project::where('type', 'public')->count();
        $totalUsers = User::count();
        $totalCards = Card::count();

        // Recent activities (public project updates)
        $recentActivities = Card::whereHas('board.project', function ($q) {
                $q->where('type', 'public');
            })
            ->with(['board.project:id,name', 'assignees:id,name'])
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($card) {
                $action = 'updated';
                if ($card->status === 'Done') {
                    $action = 'completed';
                } elseif ($card->created_at->diffInHours() < 24) {
                    $action = 'created';
                }

                return [
                    'id' => $card->id,
                    'action' => $action,
                    'title' => $card->title,
                    'description' => $card->description,
                    'project' => [
                        'id' => $card->board->project->id,
                        'name' => $card->board->project->name,
                    ],
                    'status' => $card->status,
                    'assigned_to' => $card->assignees->map(function ($user) {
                        return [
                            'id' => $user->id,
                            'name' => $user->name,
                        ];
                    }),
                    'updated_at' => $card->updated_at->toIso8601String(),
                    'time_ago' => $card->updated_at->diffForHumans(),
                ];
            });

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'stats' => [
                'total_public_projects' => $totalPublicProjects,
                'total_users' => $totalUsers,
                'total_cards' => $totalCards,
                'total_completed_cards' => Card::where('status', 'Done')->count(),
            ],
            'public_projects' => $publicProjects,
            'recent_activities' => $recentActivities,
        ], 200);
    }
}
