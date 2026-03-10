<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\{Project, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = $request->user();

        // Jika request dari API (Flutter)
        if ($request->expectsJson() || $request->wantsJson()) {
            // Admin bisa lihat semua project
            if ($user->role === 'admin') {
                $projects = \App\Models\Project::with(['boards.cards', 'members', 'creator'])
                    ->withCount([
                        'cards as total_cards',
                        'cards as todo_cards' => function($q) { $q->where('status', 'To Do'); },
                        'cards as in_progress_cards' => function($q) { $q->where('status', 'In Progress'); },
                        'cards as review_cards' => function($q) { $q->where('status', 'Review'); },
                        'cards as done_cards' => function($q) { $q->where('status', 'Done'); }
                    ])
                    ->orderByDesc('created_at')
                    ->paginate(10); // paginate, bukan get
            } else {
                // Member hanya lihat project yang mereka ikuti
                $projects = \App\Models\Project::whereHas('members', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->with(['boards.cards', 'members', 'creator'])
                ->withCount([
                    'cards as total_cards',
                    'cards as todo_cards' => function($q) { $q->where('status', 'To Do'); },
                    'cards as in_progress_cards' => function($q) { $q->where('status', 'In Progress'); },
                    'cards as review_cards' => function($q) { $q->where('status', 'Review'); },
                    'cards as done_cards' => function($q) { $q->where('status', 'Done'); }
                ])
                ->orderByDesc('created_at')
                ->paginate(10); // paginate, bukan get
            }

            return response()->json([
                'success' => true,
                'projects' => $projects,
            ]);
        }

        // Untuk web view
        if ($user->role === 'admin') {
            $projects = Project::with('creator')
                ->orderByDesc('created_at')
                ->get(); // get(), bukan paginate
        } else {
            $projects = $user->projects()
                ->with('creator')
                ->orderByDesc('created_at')
                ->get(); // get(), bukan paginate
        }

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
        ]);

        $data['created_by'] = Auth::id();
        $data['status'] = 0; // ✅ default: 0 = pending

        $project = Project::create([
            'project_name' => $data['name'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
            'created_by' => $data['created_by'],
            'deadline' => $data['deadline'] ?? null,
        ]);

        return redirect()
            ->route('projects.show', $project->project_id)
            ->with('success', 'Project berhasil dibuat.');
    }

    public function show(Request $request, Project $project)
    {
        // Jika request dari API (Flutter)
        if ($request->expectsJson() || $request->wantsJson()) {
            $project->load([
                'boards.cards' => function($q) {
                    $q->with([
                        'assignees' => function($aq) {
                            $aq->select('users.user_id', 'users.full_name', 'users.email', 'users.role');
                        },
                        'comments' => function($cq) {
                            $cq->with(['user' => function($uq) {
                                $uq->select('user_id', 'full_name', 'email', 'role');
                            }]);
                        }
                    ]);
                },
                'members.user' => function($mq) {
                    $mq->select('users.user_id', 'users.full_name', 'users.email', 'users.role');
                },
                'creator:id,name,email,role'
            ]);

            $project->loadCount([
                'cards as total_cards',
                'cards as todo_cards' => function($q) { $q->where('status', 'To Do'); },
                'cards as in_progress_cards' => function($q) { $q->where('status', 'In Progress'); },
                'cards as review_cards' => function($q) { $q->where('status', 'Review'); },
                'cards as done_cards' => function($q) { $q->where('status', 'Done'); }
            ]);

            return response()->json([
                'success' => true,
                'project' => $project,
            ]);
        }

        // Untuk web view
        $project->load([
            'boards.cards.assignees',
            'boards.cards.comments.user',
            'members'
        ]);
        
        // Load statistics
        $project->loadCount([
            'cards as total_cards',
            'cards as todo_cards' => function($q) { $q->where('status', 'To Do'); },
            'cards as in_progress_cards' => function($q) { $q->where('status', 'In Progress'); },
            'cards as review_cards' => function($q) { $q->where('status', 'Review'); },
            'cards as done_cards' => function($q) { $q->where('status', 'Done'); }
        ]);
        
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->update($data);
        return redirect()->route('projects.show', $project->project_id)->with('success', 'Project diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project dihapus.');
    }

    public function kanban(Project $project)
    {
        $user = auth()->user();

        // ✅ Hanya Admin & Team Lead yang boleh akses Kanban
        $isTeamLead = DB::table('project_members')
        ->where('project_id', $project->project_id)
        ->where('user_id', $user->user_id ?? $user->id)
        ->where('role', 'lead')
        ->exists();

    if (!in_array($user->role, ['admin']) && !$isTeamLead) {
        abort(403, 'Only Admin and Team Lead can access Kanban board.');
    }

        // ✅ Ambil boards lengkap beserta cards-nya
        $boards = $project->boards()
            ->with([
                'cards.assignees',
                'cards.comments',
                'cards.timeLogs',
                'cards.files'
            ])
            ->orderBy('position')
            ->get();

        // ✅ Hitung total tasks per status
        $project->loadCount([
            'cards as total_tasks',
            'cards as todo_tasks' => fn($q) => $q->where('status', 'To Do'),
            'cards as in_progress_tasks' => fn($q) => $q->where('status', 'In Progress'),
            'cards as review_tasks' => fn($q) => $q->where('status', 'Review'),
            'cards as done_tasks' => fn($q) => $q->where('status', 'Done'),
        ]);

        return view('projects.kanban', compact('project', 'boards'));
    }

    // === Members (Project Admin) ===
    public function users(Project $project)
    {
        $project->load('members');
        $users = User::all();
        return view('projects.users', compact('project', 'users'));
    }

    public function attachUser(Request $request, Project $project)
    {
        $data = $request->validate(['user_id' => 'required|exists:users,id']);
        $project->members()->syncWithoutDetaching([$data['user_id']]);
        
        // Send notification to the user
        $user = \App\Models\User::find($data['user_id']);
        \App\Models\Notification::create([
            'user_id' => $user->id,
            'type' => 'project_assigned',
            'title' => 'Added to Project',
            'message' => 'You have been added to project: ' . $project->name,
            'data' => json_encode([
                'project_id' => $project->id,
                'project_name' => $project->name,
            ]),
        ]);
        
        return back()->with('success', 'User ditambahkan ke project.');
    }

    public function detachUser(Project $project, User $user)
    {
        $project->members()->detach($user->id);
        return back()->with('success', 'User dihapus dari project.');
    }

    // === Project Comments ===
    public function getComments(Request $request, Project $project)
    {
        $comments = \App\Models\ProjectComment::where('project_id', $project->id)
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'comments' => $comments,
        ]);
    }

    public function addComment(Request $request, Project $project)
    {
        $data = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = \App\Models\ProjectComment::create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'comment' => $data['comment'],
        ]);

        $comment->load('user:id,name,email');

        // Send notification to project members
        $this->notifyProjectMembers($project, $request->user(), 'added a comment');

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully',
            'comment' => $comment,
        ], 201);
    }

    private function notifyProjectMembers(Project $project, User $commenter, string $action)
    {
        // Get all project members except the commenter
        $members = $project->members()
            ->where('user_id', '!=', $commenter->id)
            ->get();

        foreach ($members as $member) {
            \App\Models\Notification::create([
                'user_id' => $member->id,
                'type' => 'project_comment',
                'title' => 'New Comment on ' . $project->name,
                'message' => $commenter->name . ' ' . $action . ' on project: ' . $project->name,
                'data' => json_encode([
                    'project_id' => $project->id,
                    'user_id' => $commenter->id,
                    'action' => $action,
                ]),
            ]);
        }
    }

    // === Project Attachments ===
    public function getAttachments(Request $request, Project $project)
    {
        $attachments = $project->attachments()
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'attachments' => $attachments,
        ]);
    }

    public function addAttachment(Request $request, Project $project)
    {
        $data = $request->validate([
            'type' => 'required|in:file,link,image',
            'url' => 'required_if:type,link|url|nullable',
            'file' => 'required_if:type,file,image|file|max:10240|nullable',
            'description' => 'nullable|string|max:500',
        ]);

        $attachment = new \App\Models\ProjectAttachment();
        $attachment->project_id = $project->id;
        $attachment->user_id = $request->user()->id;
        $attachment->type = $data['type'];
        $attachment->description = $data['description'] ?? null;

        if ($data['type'] === 'link') {
            $attachment->url = $data['url'];
        } else if (in_array($data['type'], ['file', 'image']) && $request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('project_attachments', $fileName, 'public');
            
            $attachment->file_name = $fileName;
            $attachment->file_path = $filePath;
            $attachment->url = asset('storage/' . $filePath);
        }

        $attachment->save();
        $attachment->load('user:id,name,email');

        // Notify project members
        $this->notifyProjectMembers($project, $request->user(), 'added an attachment');

        return response()->json([
            'success' => true,
            'message' => 'Attachment added successfully',
            'attachment' => $attachment,
        ], 201);
    }

    public function markProjectAsComplete(Request $request, Project $project)
    {
        // Check if user is project member
        $isMember = $project->members()->where('user_id', $request->user()->id)->exists();
        
        if (!$isMember && $request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        // Update project status
        $project->update(['status' => 'Completed']);

        // Notify all members
        $members = $project->members()->get();
        foreach ($members as $member) {
            \App\Models\Notification::create([
                'user_id' => $member->id,
                'type' => 'project_status',
                'title' => 'Project Completed',
                'message' => 'Project "' . $project->name . '" has been marked as completed',
                'data' => json_encode([
                    'project_id' => $project->id,
                    'status' => 'Completed',
                ]),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Project marked as complete',
            'project' => $project,
        ]);
    }
}
