<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\NotificationService;

class AdminProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * List all projects with optimized queries.
     */
    public function index()
    {
        $projects = Project::with(['creator', 'members' => function($q) {
            $q->wherePivot('role', 'lead');
        }, 'cards.board'])
            ->withCount(['members', 'cards as total_cards'])
            ->orderByDesc('created_at')
            ->paginate(10)
            ->each(function ($project) {
                // Update status based on current progress
                $project->updateStatusBasedOnProgress();
                
                // Calculate progress
                $project->progress = $project->calculateProgress();
                
                // Add lead name for JSON serialization
                $lead = $project->members->where('pivot.role', 'lead')->first();
                $project->lead_name = $lead?->full_name;
            });

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show form to create a new project.
     * Admin selects a user to be the project lead.
     */
    public function create()
    {
        // Available leads = users yang bukan admin dan belum ada di project manapun
        // Get user IDs yang sudah ada di project manapun
        $usersInProjects = DB::table('project_members')
            ->pluck('user_id')
            ->toArray();
        
        $availableLeads = User::where('role', '!=', 'admin')
            ->whereNotIn('user_id', $usersInProjects) // Hanya user yang belum ada di project manapun
            ->orderBy('full_name')
            ->get();

        return view('admin.projects.create', compact('availableLeads'));
    }

    /**
     * Store a new project and assign the team lead.
     */
    public function store(Request $request)
    {
    // Hanya validasi lead
    $validated = $request->validate([
        'project_name' => ['required','string','max:255', Rule::unique('projects','project_name')],
        'description'  => 'nullable|string',
        'deadline'     => 'nullable|date|after_or_equal:today',
        'lead_id'      => 'required|exists:users,user_id',
    ]);

    DB::transaction(function() use ($validated) {
        $project = Project::create([
            'project_name' => $validated['project_name'],
            'description'  => $validated['description'],
            'status'       => 'not_started',
            'created_by'   => auth()->id(),
            'deadline'     => $validated['deadline'],
        ]);

        // Update user role to lead if not already
        $leadUser = User::find($validated['lead_id']);
        if ($leadUser && $leadUser->role !== 'lead') {
        }

        // Attach lead
        $project->members()->attach($validated['lead_id'], ['role' => 'lead','joined_at'=>now()]);
        
        // Create default boards for Kanban with status
        $defaultBoards = [
            ['board_name' => 'To Do', 'description' => 'Tasks to be done', 'status' => 'todo', 'position' => 1],
            ['board_name' => 'In Progress', 'description' => 'Tasks currently being worked on', 'status' => 'in_progress', 'position' => 2],
            ['board_name' => 'Review', 'description' => 'Tasks waiting for review', 'status' => 'review', 'position' => 3],
            ['board_name' => 'Done', 'description' => 'Complete', 'status' => 'done', 'position' => 4],
        ];
        
        foreach ($defaultBoards as $boardData) {
            $project->boards()->create($boardData);
        }
        
        // Send notification to team lead
        $notificationService = new NotificationService();
        $notificationService->memberAddedToProject($project, $leadUser, auth()->user());
    });

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully. The lead can now add members.');
    }

    /**
     * Show project details (read-only view for admin).
     */
    public function show(Project $project)
    {
        $project->load(['creator', 'members', 'cards.board']);
        
        // Update status based on current progress (in case Observer missed it)
        $project->updateStatusBasedOnProgress();
        
        $lead = $project->members->where('pivot.role', 'lead')->first();
        $project->lead_name = $lead?->full_name;
        $project->loadCount('cards as total_cards');
        
        // Calculate progress
        $project->progress = $project->calculateProgress();

        // Add card status counts for the sidebar (berdasarkan board status)
        $project->in_progress_cards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'in_progress')->count();
        $project->review_cards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'review')->count();
        $project->done_cards = $project->cards->filter(fn($c) => $c->board && $c->board->status === 'done' && $c->status === 'accept')->count();

        // Get available leads for inline editing
        // Users yang available:
        // 1. Tidak ada di project active (hanya di completed/cancelled), OR
        // 2. Current lead dari project ini
        $currentLead = $project->members->where('pivot.role', 'lead')->first();
        $availableLeads = User::where('role', '!=', 'admin')
            ->where(function ($q) use ($currentLead) {
                // User yang idle (tidak sedang bekerja)
                $q->where('current_task_status', 'idle');
                // OR current lead dari project ini (untuk keep assignment)
                if ($currentLead) {
                    $q->orWhere('user_id', $currentLead->user_id);
                }
            })
            ->orderBy('full_name')
            ->get();

        // Get available members
        $currentMemberIds = $project->members->pluck('user_id')->toArray();
        
        // Get user IDs yang sedang ada di project lain DAN punya task yang belum selesai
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
                // Card belum di-accept (masih pending atau reject)
                $q->where('cards.status', '!=', 'accept')
                  // ATAU assignment belum done
                  ->orWhere('ca.status', '!=', 'done');
            })
            ->pluck('pm.user_id')
            ->unique()
            ->toArray();
        
        $availableMembers = User::where('role', '!=', 'admin')
            ->where(function($query) use ($currentMemberIds, $usersWithActiveTasks) {
                // User yang TIDAK punya task aktif di project lain
                $query->whereNotIn('user_id', $usersWithActiveTasks)
                // ATAU user yang sudah ada di project ini
                ->orWhereIn('user_id', $currentMemberIds);
            })
            ->orderBy('full_name')
            ->get();

    return view('admin.projects.show', compact('project', 'availableLeads', 'availableMembers'));
    }

    public function getLeadNameAttribute()
    {
        return $this->leadRelation()->first()?->full_name;
    }

    /**
     * Show form to edit a project.
     * Admin can edit details and change the lead.
     */
// --------------------------
// AdminProjectController
// --------------------------

public function edit(Project $project)
{
    // Load project dengan semua relasi yang diperlukan
    $project->load(['creator', 'members']);

    // Get current lead dan members
    $currentLead = $project->members->where('pivot.role', 'lead')->first();
    $currentMembers = $project->members->where('pivot.role', '!=', 'lead');
    $currentMemberIds = $project->members->pluck('user_id')->toArray();

    // Get available leads (users yang belum ada di project lain, atau current lead)
    $availableLeads = User::where('role', '!=', 'admin')
        ->where(function($query) use ($currentLead, $project) {
            // Get user IDs yang sudah ada di project lain (bukan project ini)
            $usersInOtherProjects = DB::table('project_members')
                ->where('project_id', '!=', $project->project_id)
                ->pluck('user_id')
                ->toArray();
            
            // User yang belum ada di project lain
            $query->whereNotIn('user_id', $usersInOtherProjects);
            // ATAU current lead (biar bisa tetap dipilih)
            if ($currentLead) {
                $query->orWhere('user_id', $currentLead->user_id);
            }
        })
        ->orderBy('full_name')
        ->get();

    // Get available members
    // Get user IDs yang sedang ada di project lain DAN punya task yang belum selesai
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
            // Card belum di-accept (masih pending atau reject)
            $q->where('cards.status', '!=', 'accept')
              // ATAU assignment belum done
              ->orWhere('ca.status', '!=', 'done');
        })
        ->pluck('pm.user_id')
        ->unique()
        ->toArray();
    
    $availableMembers = User::where('role', '!=', 'admin')
        ->where(function($query) use ($currentMemberIds, $usersWithActiveTasks) {
            // User yang TIDAK punya task aktif di project lain
            $query->whereNotIn('user_id', $usersWithActiveTasks)
            // ATAU user yang sudah ada di project ini
            ->orWhereIn('user_id', $currentMemberIds);
        })
        ->orderBy('full_name')
        ->get();

    return view('admin.projects.edit', compact('project', 'availableLeads', 'availableMembers', 'currentMembers'));
}

    /**
     * Update existing project.
     */
    public function update(Request $request, Project $project)
    {
        // Validasi input
        $validated = $request->validate([
            'project_name' => ['required', 'string', 'max:255', Rule::unique('projects', 'project_name')->ignore($project->project_id, 'project_id')],
            'description' => 'nullable|string',
            'deadline' => 'required|date',
            'lead_user_id' => 'required|exists:users,user_id',
            'member_ids' => 'nullable|array',
            'member_ids.*' => 'exists:users,user_id',
        ]);

        // Update project info
        $project->update([
            'project_name' => $validated['project_name'],
            'description' => $validated['description'],
            'deadline' => $validated['deadline'],
        ]);

        // Update team lead
        $currentLead = $project->members->where('pivot.role', 'lead')->first();
        $newLeadId = $validated['lead_user_id'];

        if (!$currentLead || $currentLead->user_id !== $newLeadId) {
            // Hapus lead lama
            $project->members()->wherePivot('role', 'lead')->detach();
            
            // Jika lead baru sebelumnya adalah member, hapus dari member dulu
            $project->members()->wherePivot('role', 'member')->where('user_id', $newLeadId)->detach();
            
            // Tambah lead baru
            $project->members()->attach($newLeadId, [
                'role' => 'lead',
                'joined_at' => now()
            ]);
        }

        // Update members (anggota biasa)
        $memberIds = $validated['member_ids'] ?? [];
        
        // Hapus semua member lama (tapi jangan hapus lead)
        $project->members()->wherePivot('role', 'member')->detach();
        
        // Tambah member baru (filter lead jangan masuk ke member)
        $memberIds = array_filter($memberIds, fn($id) => $id != $newLeadId);
        
        if (!empty($memberIds)) {
            $membersData = [];
            foreach ($memberIds as $userId) {
                $membersData[$userId] = [
                    'role' => 'member',
                    'joined_at' => now()
                ];
            }
            $project->members()->attach($membersData);
        }

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Project updated successfully!');
    }

    /**
     * Add members to project (admin can add members)
     */
    public function addMembers(Request $request, Project $project)
    {
        $request->validate([
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:users,user_id',
        ]);

        foreach ($request->member_ids as $userId) {
            // Pastikan user belum jadi member di project ini
            if (!$project->members->contains('user_id', $userId)) {
                $project->members()->attach($userId, [
                    'role' => 'member',
                    'joined_at' => now()
                ]);
            }
        }

        return redirect()->back()->with('success', 'Members added successfully.');
    }

    /**
     * Remove member from project (admin can remove members)
     */
    public function removeMember(Project $project, User $user)
    {
        // Pastikan yang dihapus bukan lead
        $isLead = $project->members()
            ->wherePivot('user_id', $user->user_id)
            ->wherePivot('role', 'lead')
            ->exists();

        if ($isLead) {
            return redirect()->back()->with('error', 'Cannot remove team lead. Please assign a new lead first.');
        }

        $project->members()->detach($user->user_id);

        return redirect()->back()->with('success', 'Member removed successfully.');
    }

    /**
     * View project boards (read-only for admin monitoring)
     */
    public function viewBoards(Project $project)
    {
        // Load all boards with cards and their assignments
        $project->load([
            'boards' => function($query) {
                $query->orderBy('position');
            },
            'boards.cards' => function($query) {
                $query->orderBy('position');
            },
            'boards.cards.assignees',
            'boards.cards.creator',
            'boards.cards.files',
            'boards.cards.timeLogs.user',
            'members'
        ]);

        // Get project lead
        $lead = $project->members->where('pivot.role', 'lead')->first();
        
        // Get all members grouped by role
        $developers = $project->members->where('pivot.role', 'developer');
        $designers = $project->members->where('pivot.role', 'designer');
        $members = $project->members->whereIn('pivot.role', ['member', 'developer', 'designer']);

        return view('admin.projects.boards', compact('project', 'lead', 'developers', 'designers', 'members'));
    }

    /**
     * Delete a project and its related data.
     */
    public function destroy(Project $project)
    {
        DB::transaction(function () use ($project) {
            // Hapus semua member dulu
            $project->members()->detach();

            // Hapus logs yang terkait
            $project->historyLogs()->delete(); // pastikan ada relasi historyLogs() di model Project

            // Baru hapus project
            $project->delete();
        });

        return redirect()->route('admin.projects.index')->with('success', "Project '{$project->project_name}' has been deleted.");
    }
}
