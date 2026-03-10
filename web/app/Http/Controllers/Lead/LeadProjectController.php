<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\Card;
use App\Models\Board;
use App\Models\Subtask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

class LeadProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:lead']);
    }

    /**
     * List projects where the user is a team lead.
     */
    public function index()
    {
        $projects = Auth::user()->leadProjects()
            ->with(['members', 'boards.cards'])
            ->orderByDesc('created_at')
            ->paginate(10)
            ->each(function ($project) {
                // Calculate total cards
                $totalCards = 0;
                $doneCards = 0;
                
                foreach ($project->boards as $board) {
                    foreach ($board->cards as $card) {
                        $totalCards++;
                        // Count as done if board status is 'done' AND card status is 'accept'
                        if ($board->status === 'done' && $card->status === 'accept') {
                            $doneCards++;
                        }
                    }
                }
                
                $project->total_cards = $totalCards;
                $project->done_cards = $doneCards;
                $project->members_count = $project->members->count();
                $project->progress = $totalCards > 0 ? round(($doneCards / $totalCards) * 100) : 0;
            });

        return view('lead.projects.index', compact('projects'));
    }

    /**
     * Show project details, including members and available users to add.
     */
    public function show(Project $project)
    {
        $this->authorize('manage', $project);

        // Load project dengan relasi lengkap
        $project->load([
            'creator:user_id,full_name',
            'members' => function($query) {
                $query->orderBy('project_members.role', 'desc') // lead dulu, baru member
                      ->orderBy('full_name');
            },
            'boards' => function($query) {
                $query->with([
                    'cards' => function($q) {
                        $q->with([
                            'subtasks',
                            'assignees' => function($assign) {
                                $assign->select('users.user_id', 'users.full_name');
                            }
                        ]);
                    }
                ])->orderBy('position');
            }
        ]);
        
        // Hitung statistik - gunakan board status 'done' dan card status 'accept'
        $totalCards = 0;
        $doneCards = 0;
        
        foreach ($project->boards as $board) {
            foreach ($board->cards as $card) {
                $totalCards++;
                // Count as done if board status is 'done' AND card status is 'accept'
                if ($board->status === 'done' && $card->status === 'accept') {
                    $doneCards++;
                }
            }
        }
        
        $project->total_cards = $totalCards;
        $project->done_cards = $doneCards;
        $project->progress = $totalCards > 0 
            ? round(($doneCards / $totalCards) * 100) 
            : 0;

        // Siapkan data untuk tabel anggota
        $membersData = [];
        foreach ($project->members as $member) {
            // Ambil role dari pivot
            $memberRole = $member->pivot->role ?? 'member';
            
            // HANYA TAMPILKAN MEMBER (developer/designer), SKIP LEAD
            if (strtolower($memberRole) === 'lead') {
                continue;
            }
            
            // Ambil semua cards yang di-assign ke member ini (dari semua board)
            $assignedCards = \App\Models\Card::whereHas('assignees', function($q) use ($member) {
                    $q->where('users.user_id', $member->user_id);
                })
                ->whereHas('board', function($q) use ($project) {
                    $q->where('project_id', $project->project_id);
                })
                ->with(['board', 'assignees', 'subtasks'])
                ->get();
            
            foreach ($assignedCards as $card) {
                // Ambil board REAL dari card (bukan dari loop parent!)
                $currentBoard = $card->board;
                
                // Get all assigned members for this card
                $assignedMembers = $card->assignees->pluck('user_id')->toArray();
                
                // Jika card punya subtask, tampilkan per subtask
                if ($card->subtasks && $card->subtasks->count() > 0) {
                    foreach ($card->subtasks as $subtask) {
                        $membersData[] = [
                            'user_id' => $member->user_id,
                            'member_id' => $member->user_id,
                            'member_name' => $member->full_name,
                            'member_role' => $memberRole,
                            'board_name' => $currentBoard->board_name, // REAL board name!
                            'board_description' => $currentBoard->description,
                            'board_id' => $currentBoard->board_id, // REAL board id!
                            'card_title' => $card->card_title ?? '-',
                            'card_description' => $card->description ?? '-',
                            'card_id' => $card->card_id,
                            'priority' => ucfirst($card->priority ?? 'medium'),
                            'due_date' => $card->due_date ? $card->due_date->format('Y-m-d') : null,
                            'subtask_title' => $subtask->subtask_title,
                            'subtask_description' => $subtask->description,
                            'subtask_id' => $subtask->subtask_id,
                            'assigned_members' => $assignedMembers,
                        ];
                    }
                } else {
                    // Jika card tidak punya subtask, tampilkan card saja
                    $membersData[] = [
                        'user_id' => $member->user_id,
                        'member_id' => $member->user_id,
                        'member_name' => $member->full_name,
                        'member_role' => $memberRole,
                        'board_name' => $currentBoard->board_name, // REAL board name!
                        'board_description' => $currentBoard->description,
                        'board_id' => $currentBoard->board_id, // REAL board id!
                        'card_title' => $card->card_title ?? '-',
                        'card_description' => $card->description ?? '-',
                        'card_id' => $card->card_id,
                        'priority' => ucfirst($card->priority ?? 'medium'),
                        'due_date' => $card->due_date ? $card->due_date->format('Y-m-d') : null,
                        'subtask_title' => '-',
                        'subtask_description' => '-',
                        'assigned_members' => $assignedMembers,
                    ];
                }
            }
            
            // Jika member belum punya tugas sama sekali, tampilkan row kosong
            $memberHasTasks = collect($membersData)->contains('user_id', $member->user_id);
            if (!$memberHasTasks) {
                $membersData[] = [
                    'user_id' => $member->user_id,
                    'member_id' => $member->user_id, // untuk JavaScript
                    'member_name' => $member->full_name,
                    'member_role' => $memberRole,
                    'board_name' => '-',
                    'board_description' => '-',
                    'board_id' => null,
                    'card_title' => '-',
                    'card_description' => '-',
                    'card_id' => null,
                    'priority' => 'Medium',
                    'due_date' => null,
                    'subtask_title' => '-',
                    'subtask_description' => '-',
                    'subtask_id' => null,
                ];
            }
        }

        // Available members untuk ditambahkan
        // User yang bisa ditambahkan:
        // 1. Bukan admin
        // 2. Belum ada di project ini
        // 3. TIDAK punya task aktif di project lain (boleh punya task yang sudah selesai)
        
        $currentMemberIds = $project->members->pluck('user_id')->toArray();
        
        // Get user IDs yang punya task aktif di project lain
        $usersWithActiveTasks = DB::table('project_members as pm')
            ->join('cards', function($join) {
                $join->on('pm.project_id', '=', 'cards.project_id');
            })
            ->join('card_assignments as ca', function($join) {
                $join->on('ca.card_id', '=', 'cards.card_id')
                     ->on('ca.user_id', '=', 'pm.user_id');
            })
            ->where('pm.project_id', '!=', $project->project_id)
            ->where(function($q) {
                // Card belum di-accept ATAU assignment belum done
                $q->where('cards.status', '!=', 'accept')
                  ->orWhere('ca.status', '!=', 'done');
            })
            ->pluck('pm.user_id')
            ->unique()
            ->toArray();
        
        $availableMembers = User::where('role', '!=', 'admin')
            ->whereNotIn('user_id', $currentMemberIds) // belum ada di project ini
            ->whereNotIn('user_id', $usersWithActiveTasks) // tidak punya task aktif
            ->orderBy('full_name')
            ->get();

        return view('lead.projects.show', compact('project', 'availableMembers', 'membersData'));
    }

    /**
     * Update project details (name and description only).
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('manage', $project);

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $project->update($validated);

        return redirect()->back()->with('success', 'Project berhasil diupdate!');
    }

    /**
     * Add member with board, card, and subtask assignment.
     */
    public function addMember(Request $request, Project $project)
    {
        $this->authorize('manage', $project);

        $validated = $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,user_id',
            'role' => 'required|in:developer,designer',
            'title' => 'required|string|max:255',
            'card_description' => 'nullable|string|max:1000',
            'subtask_title' => 'nullable|string|max:255',
            'subtask_description' => 'nullable|string|max:500',
            'priority' => 'required|in:High,Medium,Low',
            'due_date' => 'nullable|date',
        ]);

        $addedCount = 0;
        
        // Loop untuk setiap user yang dipilih
        foreach ($validated['user_ids'] as $userId) {
            // Cek apakah user sudah menjadi member
            $exists = $project->members()->where('user_id', $userId)->exists();
            
            if (!$exists) {
                // Attach new member dengan role yang dipilih
                $project->members()->attach($userId, [
                    'role' => $validated['role'],
                    'joined_at' => now()
                ]);
                $addedCount++;
            }

            // Get board "To Do" (default board untuk card baru)
            $board = $project->boards()->where('status', 'todo')->first();
            
            // Jika board To Do belum ada, buat
            if (!$board) {
                $board = $project->boards()->create([
                    'board_name' => 'To Do',
                    'description' => 'Tasks to be done',
                    'status' => 'todo',
                    'position' => 0,
                ]);
            }

            // Buat card untuk user ini
            $card = $board->cards()->create([
                'card_title' => $validated['title'],
                'description' => $validated['card_description'] ?? null,
                'status' => 'pending',
                'priority' => strtolower($validated['priority']),
                'due_date' => $validated['due_date'] ?? null,
                'created_by' => Auth::user()->user_id,
                'project_id' => $project->project_id,
                'position' => $board->cards()->max('position') + 1,
            ]);

            // Assign card ke member
            $card->assignees()->attach($userId, [
                'assigned_at' => now(),
            ]);

            // Buat subtask jika ada
            if (!empty($validated['subtask_title'])) {
                $card->subtasks()->create([
                    'subtask_title' => $validated['subtask_title'],
                    'description' => $validated['subtask_description'] ?? null,
                    'status' => 'To Do',
                    'position' => 1,
                ]);
            }
            
            // Send notification to assigned member
            $notificationService = new NotificationService();
            $member = User::find($userId);
            if ($member && $card) {
                $notificationService->taskAssigned($card, $member, Auth::user());
            }
        }

        $message = $addedCount > 0 
            ? "$addedCount anggota baru ditambahkan dan tugas berhasil di-assign." 
            : "Tugas berhasil di-assign ke anggota yang dipilih.";

        return redirect()->back()->with('success', $message);
    }

    /**
     * Update member role (developer/designer).
     */
    public function updateMemberRole(Request $request, Project $project, User $user)
    {
        $this->authorize('manage', $project);

        $validated = $request->validate([
            'role' => 'required|in:developer,designer',
            'card_id' => 'nullable|exists:cards,card_id',
            'card_title' => 'required|string|max:255',
            'card_description' => 'nullable|string|max:1000',
            'priority' => 'required|in:High,Medium,Low',
            'due_date' => 'nullable|date',
        ]);

        // Update role member di pivot table
        $project->members()->updateExistingPivot($user->user_id, [
            'role' => $validated['role']
        ]);

        // Jika ada card_id, berarti kita UPDATE card yang sudah ada
        if (!empty($validated['card_id'])) {
            $card = Card::findOrFail($validated['card_id']);
            
            // Update card yang sudah ada
            $card->update([
                'card_title' => $validated['card_title'],
                'description' => $validated['card_description'] ?? null,
                'priority' => strtolower($validated['priority']),
                'due_date' => $validated['due_date'] ?? null,
                'updated_at' => now(),
            ]);
            
            // 1 card hanya untuk 1 user - sync assignment
            $card->assignees()->sync([
                $user->user_id => [
                    'assigned_at' => now(),
                    'role' => $validated['role'],
                    'status' => 'todo'
                ]
            ]);
        } else {
            // Jika tidak ada card_id, berarti BUAT card baru
            
            // Get board "To Do" (default board untuk card baru)
            $board = $project->boards()->where('status', 'todo')->first();
            
            // Jika board To Do belum ada, buat
            if (!$board) {
                $board = $project->boards()->create([
                    'board_name' => 'To Do',
                    'description' => 'Tasks to be done',
                    'status' => 'todo',
                    'position' => 0,
                ]);
            }

            // Buat card baru di board To Do
            $card = $board->cards()->create([
                'card_title' => $validated['card_title'],
                'description' => $validated['card_description'] ?? null,
                'status' => 'pending',
                'priority' => strtolower($validated['priority']),
                'due_date' => $validated['due_date'] ?? null,
                'created_by' => Auth::user()->user_id,
                'project_id' => $project->project_id,
                'position' => $board->cards()->max('position') + 1,
            ]);

            // 1 card hanya untuk 1 user - assign ke card baru
            $card->assignees()->attach($user->user_id, [
                'assigned_at' => now(),
                'role' => $validated['role'],
                'status' => 'todo'
            ]);
        }

        return redirect()->back()->with('success', 'Role dan tugas member berhasil diperbarui.');
    }

    /**
     * Remove a member from the project.
     */
    public function removeMember(Project $project, User $user)
    {
        $this->authorize('manage', $project);

        // Prevent the lead from removing themselves.
        $isLead = $project->members()
            ->where('user_id', $user->user_id)
            ->wherePivot('role', 'lead')
            ->exists();
            
        if ($isLead) {
            return redirect()->back()->withErrors(['error' => 'Team lead tidak bisa dihapus dari project.']);
        }

        $project->members()->detach($user->user_id);

        return redirect()->back()->with('success', "{$user->full_name} berhasil dihapus dari project.");
    }
    
    /**
     * Show cards that are in 'Review' status for projects led by the user.
     */
    public function submissions()
    {
        $projectIds = Auth::user()->leadProjects()->pluck('id');
        
        $submissions = Card::whereIn('project_id', $projectIds)
            ->where('status', Card::STATUS_REVIEW)
            ->with(['project:id,project_name', 'assignees:id,full_name'])
            ->latest('updated_at')
            ->paginate(20);
        
        return view('lead.submissions.index', compact('submissions'));
    }
    
    /**
     * Review a submitted card (approve or reject).
     */
    public function reviewSubmission(Request $request, Card $card)
    {
        $this->authorize('manage', $card->project);
        
        $validated = $request->validate([
            'action' => ['required', Rule::in(['accept', 'reject'])],
            'comment' => 'required_if:action,reject|nullable|string|max:1000',
        ]);
        
        if ($validated['action'] === 'accept') {
            $card->update(['status' => Card::STATUS_DONE]);
            // Optionally, add a comment confirming acceptance.
            $card->comments()->create(['user_id' => Auth::id(), 'content' => 'Submission accept.']);
            $message = 'Submission accepted and task marked as Done.';
        } else {
            $card->update(['status' => Card::STATUS_IN_PROGRESS]); // Send back to 'In Progress'
            $card->comments()->create(['user_id' => Auth::id(), 'content' => "Rework required: " . $validated['comment']]);
            $message = 'Submission rejected and sent back for rework.';
        }
        
        return redirect()->back()->with('success', $message);
    }

    /**
     * Display Kanban boards for a project.
     */
    public function boards(Project $project)
    {
        $this->authorize('manage', $project);

        // Load project with all cards and assignees
        $project->load([
            'cards' => function($query) {
                $query->with([
                    'subtasks',
                    'assignees' => function($assign) {
                        $assign->select('users.user_id', 'users.full_name');
                    }
                ])->orderBy('position');
            },
            'members' => function($query) {
                $query->select('users.user_id', 'users.full_name', 'project_members.role');
            }
        ]);

        return view('lead.projects.boards', compact('project'));
    }
}
