<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

/**
 * Admin User Controller
 * Admin dapat melihat, menambah, dan menghapus user
 */
class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    /**
     * Tampilkan daftar semua user (READ ONLY)
     * Admin selalu di atas
     */
    public function index(Request $request)
    {
        // Get all users with their current task status, admin first
        $users = User::orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('full_name')
            ->get()
            ->map(function($user) {
                // Check if user has any active tasks (in_progress or pending)
                $hasActiveTasks = $user->cardAssignments()
                    ->where(function($q) {
                        $q->whereIn('card_assignments.status', ['todo', 'in_progress'])
                          ->orWhereHas('card', function($q2) {
                              $q2->where('cards.status', 'pending');
                          });
                    })
                    ->exists();
                
                $user->current_task_status = $hasActiveTasks ? 'working' : 'available';
                return $user;
            });

        // Prepare data for Alpine.js to avoid closure in blade
        $usersForJson = $users->map(function($u) {
            return [
                'user_id' => $u->user_id,
                'full_name' => $u->full_name,
                'username' => $u->username,
                'email' => $u->email,
                'role' => $u->role,
                'current_task_status' => $u->current_task_status ?? 'available',
                'created_at' => $u->created_at ? $u->created_at->toDateTimeString() : null
            ];
        })->values();

        return view('admin.users.index', compact('users', 'usersForJson'));
    }

    /**
     * Tampilkan detail user (READ ONLY & OPTIMIZED)
     */
    public function show(User $user)
    {
        // Eager load relationships for efficiency
        $user->load([
            'projects' => fn($q) => $q->withPivot('role', 'joined_at')->latest('project_members.joined_at'),
            'cards' => fn($q) => $q->with('board.project')->latest(),
            'timeLogs' => fn($q) => $q->latest()->limit(10),
            'roles' // Eager load roles
        ]);

        // Calculate stats from loaded relationships
        $stats = [
            'total_tasks' => $user->cards->count(),
            'completed_tasks' => $user->cards->where('status', 'Done')->count(),
            'in_progress_tasks' => $user->cards->where('status', 'In Progress')->count(),
            'pending_tasks' => $user->cards->whereIn('status', ['To Do', 'Ready'])->count(),
            'total_projects' => $user->projects->count(),
            'lead_projects' => $user->projects->where('pivot.role', 'lead')->count(),
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }
    
    /**
     * Show form to create new user
     */
    public function create()
    {
        return view('admin.users.create');
    }
    
    /**
     * Store new user (as member only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);
        
        DB::beginTransaction();
        try {
            User::create([
                'username' => $validated['username'],
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'member', // Always create as member
                'current_task_status' => 'idle',
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Member berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating user: ' . $e->getMessage());
            return back()->withInput()
                ->withErrors(['error' => 'Gagal menambahkan member']);
        }
    }
    
    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        // Cek apakah user ini adalah admin yang sedang login
        if ($user->user_id === auth()->id()) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun Anda sendiri']);
        }
        
        // Cek apakah user masih memiliki task aktif
        $hasActiveTasks = $user->cardAssignments()
            ->whereIn('card_assignments.status', ['todo', 'in_progress'])
            ->exists();
        
        if ($hasActiveTasks) {
            return back()->withErrors(['error' => 'User masih memiliki task aktif. Selesaikan atau reassign task terlebih dahulu.']);
        }
        
        DB::beginTransaction();
        try {
            $userName = $user->full_name;
            $user->delete();
            
            DB::commit();
            
            return redirect()->route('admin.users.index')
                ->with('success', "User {$userName} berhasil dihapus");
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error deleting user: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal menghapus user']);
        }
    }
}

