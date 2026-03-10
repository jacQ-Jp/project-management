<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Card;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Admin Dashboard with REAL, OPTIMIZED data.
     */
    public function dashboard()
    {
        // 1. Main Statistics (Optimized)
        $stats = [
            'total_users' => User::count(),
            'total_projects' => Project::count(),
            'completed_tasks' => Card::where('status', 'accept')->count(), // menggunakan 'accept' karena itu status approved
            'pending_tasks' => Card::where('status', 'pending')->count(), // tugas yang menunggu approval
            'productivity' => Card::count() > 0 ? round((Card::where('status', 'accept')->count() / Card::count()) * 100) : 0,
        ];

        // 2. Chart Data (Optimized)
        $projectsForChart = Project::withCount([
            'cards as total_cards',
            'cards as done_cards' => fn($q) => $q->where('cards.status', 'accept') // accepted tasks
        ])->orderBy('project_name')->limit(10)->get();

        $projectProgress = [
            'labels' => $projectsForChart->pluck('project_name'),
            'data'   => $projectsForChart->map(fn($p) => $p->total_cards > 0 ? round(($p->done_cards / $p->total_cards) * 100) : 0),
        ];

        $statusCounts = Card::query()
            ->select('cards.status', DB::raw('count(*) as count'))
            ->groupBy('cards.status')
            ->pluck('count', 'status');

        $taskStatus = [
            'labels' => $statusCounts->keys(),
            'data' => $statusCounts->values(),
        ];

        $charts = [
            'project_progress' => $projectProgress,
            'task_status' => $taskStatus,
        ];

        // 3. Recent Projects List (Optimized with Eager Loading)
        $recentProjects = Project::with(['lead', 'members', 'cards.board'])
            ->withCount('members', 'cards')
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->each(function ($project) {
                // Hitung weighted progress berdasarkan status board
                // todo = 0%, in_progress = 25%, review = 75%, done = 100%
                $totalCards = $project->cards_count;
                $weightedProgress = 0;
                
                if ($totalCards > 0) {
                    $todoCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'todo')->count();
                    $inProgressCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'in_progress')->count();
                    $reviewCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'review')->count();
                    $doneCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'done' && $c->status === 'accept')->count();
                    
                    $weightedProgress = round((
                        ($todoCards * 0) +
                        ($inProgressCards * 25) +
                        ($reviewCards * 75) +
                        ($doneCards * 100)
                    ) / $totalCards);
                }
                
                $project->progress = $weightedProgress;

                $statusMap = [
                    'not_started' => ['bg' => 'bg-gray-500/20', 'text' => 'text-gray-300'],
                    'in_progress' => ['bg' => 'bg-blue-500/20', 'text' => 'text-blue-300'],
                    'completed' => ['bg' => 'bg-green-500/20', 'text' => 'text-green-300'],
                    'on_hold' => ['bg' => 'bg-yellow-500/20', 'text' => 'text-yellow-300'],
                    'cancelled' => ['bg' => 'bg-red-500/20', 'text' => 'text-red-300'],
                ];
                $project->status_label = str_replace('_', ' ', ucwords($project->status));
                $project->status_classes = $statusMap[$project->status] ?? $statusMap['not_started'];
            });

        // 4. Member Availability (KUNCI: tracking available members)
        // Member tersedia = tidak ada assignment yang sedang berjalan
        $availableMembers = User::where('role', '!=', 'admin')
            ->whereDoesntHave('cardAssignments', function ($q) {
                // Member yang tidak punya card dengan status in_progress atau pending
                $q->whereHas('card', function ($q2) {
                    $q2->whereIn('cards.status', ['pending']); // hanya cek pending (menunggu approval)
                })
                ->where('card_assignments.status', 'in_progress'); // assignment status in_progress
            })
            ->withCount([
                'cardAssignments as completed_tasks' => function ($q) {
                    $q->whereHas('card', function ($q2) {
                        $q2->where('cards.status', 'accept'); // tugas yang sudah di-accept
                    })->where('card_assignments.status', 'done');
                }
            ])
            ->get();

        // 5. Completed Tasks yang baru saja di-accept (untuk visibility admin)
        $recentCompletedTasks = Card::where('cards.status', 'accept')
            ->with(['board.project', 'assignees'])
            ->orderByDesc('updated_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'charts', 'recentProjects', 'availableMembers', 'recentCompletedTasks'));
    }

    /**
     * Management Reports with REAL, OPTIMIZED data.
     */
    public function reports(Request $request)
    {
        $filters = [
            'date_from' => $request->input('date_from', now()->startOfMonth()->toDateString()),
            'date_to' => $request->input('date_to', now()->endOfDay()->toDateString()),
            'project_id' => $request->input('project_id'),
        ];

        // -------------------------------
        // Base query for cards
        // -------------------------------
        $cardsQuery = Card::query()
            ->whereBetween('created_at', [$filters['date_from'], $filters['date_to']]);

        if ($filters['project_id']) {
            $cardsQuery->where('project_id', $filters['project_id']);
        }

        $totalTasks = (clone $cardsQuery)->count();
        // Completed tasks are those in 'done' board with 'accept' status
        $completedTasks = Card::whereHas('board', fn($q) => $q->where('status', 'done'))
            ->where('cards.status', 'accept')
            ->whereBetween('created_at', [$filters['date_from'], $filters['date_to']])
            ->when($filters['project_id'], fn($q) => $q->where('project_id', $filters['project_id']))
            ->count();

        // Overdue tasks - cards not in done board and past due date
        $lateTasks = Card::whereHas('board', fn($q) => $q->where('status', '!=', 'done'))
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->toDateString())
            ->when($filters['project_id'], fn($q) => $q->where('project_id', $filters['project_id']))
            ->count();

        $productivity = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        // -------------------------------
        // Project-based stats
        // -------------------------------
        $projectsQuery = Project::withCount([
            'cards as total_cards',
            'cards as done_cards' => function($q) {
                $q->whereHas('board', fn($b) => $b->where('status', 'done'))
                  ->where('cards.status', 'accept');
            }
        ]);

        if ($filters['project_id']) {
            $projectsQuery->where('project_id', $filters['project_id']);
        }

        $projects = $projectsQuery->get();

        $avgProgress = $projects->avg(fn($p) => $p->total_cards > 0 ? ($p->done_cards / $p->total_cards) * 100 : 0) ?? 0;

        // -------------------------------
        // Team Performance
        // -------------------------------
        $teamPerfQuery = User::where('role', '!=', 'admin')
            ->withCount([
                'cardAssignments as completed_tasks' => function ($q) use ($filters) {
                    $q->whereHas('card', function($cardQ) use ($filters) {
                        $cardQ->whereHas('board', fn($b) => $b->where('status', 'done'))
                              ->where('cards.status', 'accept')
                              ->whereBetween('cards.created_at', [$filters['date_from'], $filters['date_to']]);
                    });
                }
            ]);

        if ($filters['project_id']) {
            $teamPerfQuery->whereHas('projects', fn($q) => $q->where('projects.project_id', $filters['project_id']));
        }

        $teamPerf = $teamPerfQuery->having('completed_tasks', '>', 0)
            ->orderBy('completed_tasks', 'desc')
            ->get();

        // List semua project untuk filter dropdown
        $allProjects = Project::orderBy('project_name')->get();

        $dateFrom = $filters['date_from'];
        $dateTo = $filters['date_to'];

        $projectId = $filters['project_id'];

        // ========================
        // EXECUTIVE SUMMARY
        // ========================
        $executiveSummary = [
            'total_projects'     => Project::count(),
            'completed_projects' => Project::where('status', 'completed')->count(),
            'total_tasks'        => Card::count(),
            'overdue_tasks'      => $lateTasks,
            'avg_completion'     => round($avgProgress, 2),
            'active_teams'       => User::where('role', 'member')->count(),
        ];

        // ========================
        // BOARD STATUS BREAKDOWN (Cards by Board)
        // ========================
        $taskStatusBreakdown = [
            'todo'        => Card::whereHas('board', fn($q) => $q->where('status', 'todo'))
                ->whereBetween('created_at', [$filters['date_from'], $filters['date_to']])
                ->when($filters['project_id'], fn($q) => $q->where('project_id', $filters['project_id']))
                ->count(),
            'in_progress' => Card::whereHas('board', fn($q) => $q->where('status', 'in_progress'))
                ->whereBetween('created_at', [$filters['date_from'], $filters['date_to']])
                ->when($filters['project_id'], fn($q) => $q->where('project_id', $filters['project_id']))
                ->count(),
            'review'      => Card::whereHas('board', fn($q) => $q->where('status', 'review'))
                ->whereBetween('created_at', [$filters['date_from'], $filters['date_to']])
                ->when($filters['project_id'], fn($q) => $q->where('project_id', $filters['project_id']))
                ->count(),
            'done'        => Card::whereHas('board', fn($q) => $q->where('status', 'done'))
                ->whereBetween('created_at', [$filters['date_from'], $filters['date_to']])
                ->when($filters['project_id'], fn($q) => $q->where('project_id', $filters['project_id']))
                ->count(),
        ];

        // ========================
        // CARD PRIORITY BREAKDOWN
        // ========================
        $taskPriorityBreakdown = [
            'high'   => (clone $cardsQuery)->where('priority', 'high')->count(),
            'medium' => (clone $cardsQuery)->where('priority', 'medium')->count(),
            'low'    => (clone $cardsQuery)->where('priority', 'low')->count(),
        ];

        // ========================
        // PROJECT STATUS BREAKDOWN (Database values: not_started, in_progress, pending, completed)
        // ========================
        $projectStatusBreakdown = [
            'planning'        => Project::where('status', 'not_started')->count(),
            'in_progress'     => Project::where('status', 'in_progress')->count(),
            'pending'         => Project::where('status', 'pending')->count(),
            'completed'       => Project::where('status', 'completed')->count(),
        ];
        $totalProjects = array_sum($projectStatusBreakdown);
        $projectStatusBreakdown = array_merge($projectStatusBreakdown, [
            'planning_pct'    => $totalProjects ? round(($projectStatusBreakdown['planning'] / $totalProjects) * 100) : 0,
            'in_progress_pct' => $totalProjects ? round(($projectStatusBreakdown['in_progress'] / $totalProjects) * 100) : 0,
            'pending_pct'     => $totalProjects ? round(($projectStatusBreakdown['pending'] / $totalProjects) * 100) : 0,
            'completed_pct'   => $totalProjects ? round(($projectStatusBreakdown['completed'] / $totalProjects) * 100) : 0,
        ]);

        // ========================
        // 4. PROJECT DETAILS
        // ========================
        $projectDetails = Project::with(['teamLead', 'members', 'cards.board'])
            ->when($filters['project_id'], fn($q) => $q->where('project_id', $filters['project_id']))
            ->get()
            ->map(function ($project) {
                $totalCards = $project->cards->count();
                
                // Hitung weighted progress berdasarkan status board
                $weightedProgress = 0;
                if ($totalCards > 0) {
                    $todoCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'todo')->count();
                    $inProgressCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'in_progress')->count();
                    $reviewCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'review')->count();
                    $doneCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'done' && $c->status === 'accept')->count();
                    
                    $weightedProgress = round((
                        ($todoCards * 0) +
                        ($inProgressCards * 25) +
                        ($reviewCards * 75) +
                        ($doneCards * 100)
                    ) / $totalCards);
                }
                
                $doneCards = $project->cards->filter(function($c) {
                    return $c->board && $c->board->status === 'done' && $c->status === 'accept';
                })->count();
                $progress = $weightedProgress;

                // Tentukan warna status berdasarkan database values
                $statusColor = match($project->status) {
                    'completed' => 'green',
                    'in_progress' => 'yellow',
                    'pending' => 'yellow',
                    'not_started' => 'gray',
                    default => 'gray'
                };
                
                // Format status display
                $statusDisplay = match($project->status) {
                    'not_started' => 'Not Started',
                    'in_progress' => 'In Progress',
                    'pending' => 'Pending',
                    'completed' => 'Completed',
                    default => ucfirst($project->status)
                };
                
                return [
                'name'          => $project->project_name,
                'description'   => $project->description,
                'status_display'=> $statusDisplay,
                'status_color'  => $statusColor,
                'leader_name'   => $project->teamLead->full_name ?? '-',
                'leader_email'  => $project->teamLead->email ?? '-',
                'start_date'    => $project->created_at->format('Y-m-d'),
                'end_date'      => $project->deadline,
                'progress'      => $progress,
                'total_hours'   => '0h', // Calculate from time_logs if needed
                'done_tasks'    => $doneCards,
                'total_tasks'   => $totalCards,
                'team_count'    => $project->members->count(),
                'team_members'  => $project->members->map(function($m) use ($project) {
                    $memberRole = $m->pivot->role ?? 'member';
                    
                    // Jika role adalah lead, hitung berdasarkan SEMUA card di project
                    if ($memberRole === 'lead') {
                        $memberTotalCards = $project->cards->count();
                        
                        // Hitung weighted progress berdasarkan status board
                        // todo = 0%, in_progress = 25%, review = 75%, done = 100%
                        $weightedProgress = 0;
                        if ($memberTotalCards > 0) {
                            $todoCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'todo')->count();
                            $inProgressCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'in_progress')->count();
                            $reviewCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'review')->count();
                            $doneCards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'done' && $c->status === 'accept')->count();
                            
                            $weightedProgress = round((
                                ($todoCards * 0) +
                                ($inProgressCards * 25) +
                                ($reviewCards * 75) +
                                ($doneCards * 100)
                            ) / $memberTotalCards);
                        }
                        
                        $memberDoneCards = $project->cards->filter(function($c) {
                            return $c->board && $c->board->status === 'done' && $c->status === 'accept';
                        })->count();
                        
                        return [
                            'name'        => $m->full_name,
                            'email'       => $m->email,
                            'role'        => $memberRole,
                            'total_tasks' => $memberTotalCards,
                            'done_tasks'  => $memberDoneCards,
                            'progress'    => $weightedProgress,
                            'total_hours' => '0h',
                        ];
                    } else {
                        // Untuk developer/designer/member, hitung berdasarkan card yang assigned ke mereka
                        $memberCards = $project->cards->filter(function($c) use ($m) {
                            return $c->assignees->contains('user_id', $m->user_id);
                        });
                        $memberTotalCards = $memberCards->count();
                        
                        // Hitung weighted progress untuk member juga
                        $weightedProgress = 0;
                        if ($memberTotalCards > 0) {
                            $todoCards = $memberCards->filter(fn($c) => $c->board && $c->board->status === 'todo')->count();
                            $inProgressCards = $memberCards->filter(fn($c) => $c->board && $c->board->status === 'in_progress')->count();
                            $reviewCards = $memberCards->filter(fn($c) => $c->board && $c->board->status === 'review')->count();
                            $doneCards = $memberCards->filter(fn($c) => $c->board && $c->board->status === 'done' && $c->status === 'accept')->count();
                            
                            $weightedProgress = round((
                                ($todoCards * 0) +
                                ($inProgressCards * 25) +
                                ($reviewCards * 75) +
                                ($doneCards * 100)
                            ) / $memberTotalCards);
                        }
                        
                        $memberDoneCards = $memberCards->filter(function($c) {
                            return $c->board && $c->board->status === 'done' && $c->status === 'accept';
                        })->count();
                        
                        return [
                            'name'        => $m->full_name,
                            'email'       => $m->email,
                            'role'        => $memberRole,
                            'total_tasks' => $memberTotalCards,
                            'done_tasks'  => $memberDoneCards,
                            'progress'    => $weightedProgress,
                            'total_hours' => '0h',
                        ];
                    }
                })->toArray(),
            ];
        });

        return view('reports.management.index', compact(
            'projects', 'avgProgress', 'productivity', 'lateTasks', 'totalTasks', 'completedTasks',
            'teamPerf', 'allProjects', 'filters', 'dateFrom', 'dateTo', 'projectId', 'executiveSummary', 'taskStatusBreakdown', 'taskPriorityBreakdown', 'projectDetails'
        ));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update(['password' => $validated['password']]);

        return back()->with('success', 'Password updated successfully!');
    }

    /**
     * Member Availability - Track which members are available for new tasks
     */
    public function memberAvailability()
    {
        // Get all members (exclude admin)
        $allMembers = User::where('role', '!=', 'admin')->get();

        // Available Members: tidak punya assignment dengan status in_progress atau pending
        $availableMembers = User::where('role', '!=', 'admin')
            ->whereDoesntHave('cardAssignments', function ($q) {
                $q->whereIn('card_assignments.status', ['todo', 'in_progress'])
                  ->orWhereHas('card', function ($q2) {
                      $q2->where('cards.status', 'pending');
                  });
            })
            ->withCount([
                'cardAssignments as total_tasks',
                'cardAssignments as completed_tasks' => function ($q) {
                    $q->where('card_assignments.status', 'done')
                      ->whereHas('card', function ($q2) {
                          $q2->where('cards.status', 'accept');
                      });
                }
            ])
            ->get()
            ->map(function ($member) {
                $member->completion_rate = $member->total_tasks > 0 
                    ? round(($member->completed_tasks / $member->total_tasks) * 100) 
                    : 0;
                
                // Get last completed task
                $lastCompleted = DB::table('card_assignments')
                    ->join('cards', 'card_assignments.card_id', '=', 'cards.card_id')
                    ->where('card_assignments.user_id', $member->user_id)
                    ->where('card_assignments.status', 'done')
                    ->where('cards.status', 'accept')
                    ->orderBy('card_assignments.completed_at', 'desc')
                    ->first();
                
                $member->last_completed_at = $lastCompleted ? $lastCompleted->completed_at : null;
                
                return $member;
            });

        // Working Members: punya assignment yang sedang aktif
        $workingMembers = User::where('role', '!=', 'admin')
            ->whereHas('cardAssignments', function ($q) {
                $q->whereIn('status', ['todo', 'in_progress'])
                  ->orWhereHas('card', function ($q2) {
                      $q2->where('status', 'pending');
                  });
            })
            ->withCount([
                'cardAssignments as total_tasks',
                'cardAssignments as completed_tasks' => function ($q) {
                    $q->where('status', 'done')
                      ->whereHas('card', function ($q2) {
                          $q2->where('status', 'accept');
                      });
                },
                'cardAssignments as active_tasks' => function ($q) {
                    $q->whereIn('status', ['todo', 'in_progress'])
                      ->orWhereHas('card', function ($q2) {
                          $q2->where('status', 'pending');
                      });
                }
            ])
            ->get()
            ->map(function ($member) {
                // Get current tasks
                $member->current_tasks = Card::whereHas('assignees', function ($q) use ($member) {
                    $q->where('users.user_id', $member->user_id);
                })
                ->where(function ($q) {
                    $q->where('status', 'pending')
                      ->orWhereHas('assignees', function ($q2) {
                          $q2->whereIn('card_assignments.status', ['todo', 'in_progress']);
                      });
                })
                ->select('card_id', 'card_title', 'status')
                ->get();
                
                return $member;
            });

        // Statistics
        $stats = [
            'total_members' => $allMembers->count(),
            'available_members' => $availableMembers->count(),
            'working_members' => $workingMembers->count(),
            'avg_completion_rate' => $allMembers->isNotEmpty() 
                ? round($allMembers->avg(function ($member) {
                    $total = DB::table('card_assignments')
                        ->where('user_id', $member->user_id)
                        ->count();
                    $completed = DB::table('card_assignments')
                        ->join('cards', 'card_assignments.card_id', '=', 'cards.card_id')
                        ->where('card_assignments.user_id', $member->user_id)
                        ->where('card_assignments.status', 'done')
                        ->where('cards.status', 'accept')
                        ->count();
                    return $total > 0 ? ($completed / $total) * 100 : 0;
                }))
                : 0,
        ];

        return view('admin.members.availability', compact('stats', 'availableMembers', 'workingMembers'));
    }
}
