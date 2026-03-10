<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Team;

class AdminTeamController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    /**
     * Display a listing of all team members
     */
    public function index()
    {
        $users = User::with(['projects', 'cards'])
            ->withCount([
                'cards as active_tasks' => function($q) {
                    $q->whereIn('cards.status', ['To Do', 'In Progress', 'Review']);
                },
                'cards as completed_tasks' => function($q) {
                    $q->where('cards.status', 'Done');
                }
            ])
            ->get();

        $stats = [
            'total_members' => $users->count(),
            'admins' => $users->where('role', 'admin')->count(),
            'leads' => $users->where('role', 'lead')->count(),
            'developers' => $users->where('role', 'developer')->count(),
            'designers' => $users->where('role', 'designer')->count(),
        ];

        return view('admin.team.index', compact('users', 'stats'));
    }

    /**
     * Show the form for creating a new team member
     */
    public function create()
    {
        return view('admin.team.create');
    }

    /**
     * Store a newly created team member
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,lead,developer,designer',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);

        return redirect()
            ->route('admin.users')
            ->with('success', 'Team member added successfully!');
    }

    /**
     * Display the specified team member
     */
    public function show(User $user)
    {
        $user->load([
            'cards.project',
            'projects'
        ]);

        $stats = [
            'total_tasks' => $user->cards->count(),
            'completed_tasks' => $user->cards->where('status', 'Done')->count(),
            'active_tasks' => $user->cards->whereIn('status', ['In Progress', 'Review'])->count(),
            'pending_tasks' => $user->cards->where('status', 'To Do')->count(),
        ];

        return view('admin.team.show', compact('user', 'stats'));
    }

    /**
     * Show the form for editing the specified team member
     */
    public function edit(User $user)
    {
        return view('admin.team.edit', compact('user'));
    }

    /**
     * Update the specified team member
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,lead,developer,designer',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users')
            ->with('success', 'Team member updated successfully!');
    }

    /**
     * Remove the specified team member
     */
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users')
                ->with('error', 'You cannot delete yourself!');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users')
            ->with('success', "Team member '{$userName}' has been removed.");
    }

    /**
     * Assign team member to project
     */
    public function assignToProject(Request $request, User $user)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
        ]);

        $project = Project::findOrFail($validated['project_id']);
        
        // Add user to project team (if using project_user pivot table)
        $project->users()->syncWithoutDetaching([$user->id]);

        return redirect()
            ->back()
            ->with('success', "{$user->name} has been assigned to {$project->name}!");
    }

    /**
     * Remove team member from project
     */
    public function removeFromProject(Request $request, User $user)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $project->users()->detach($user->id);

        return redirect()
            ->back()
            ->with('success', "{$user->name} has been removed from {$project->name}!");
    }
}
