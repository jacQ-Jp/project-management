<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Models\HistoryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    /**
     * Display all history logs (role-based access)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Query dasar
        $query = HistoryLog::with(['user', 'project'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan role
        if (!$user->isAdmin()) {
            // Non-admin hanya bisa lihat history project yang mereka ikuti
            $projectIds = $user->projects->pluck('project_id')->toArray();

            $query->where(function ($q) use ($projectIds, $user) {
                $q->where('user_id', $user->user_id)
                    ->orWhereIn('project_id', $projectIds);
            });
        }

        // Filter action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Ambil data history
        $history_logs = $query->paginate(50);

        // Ambil daftar action untuk dropdown filter
        $actions = HistoryLog::distinct()->pluck('action');

        return view('history.index', compact('history_logs', 'actions'));
    }

    /**
     * Show detail of a single history log
     */
    public function show($id)
    {
        $history = HistoryLog::with(['user', 'project'])->findOrFail($id);
        $user = Auth::user();

        // Batasi akses
        if (!$user->isAdmin() && $history->user_id != $user->user_id) {
            abort(403, 'Unauthorized action.');
        }

        return view('history.show', compact('history'));
    }

    /**
     * Get history by project (API)
     */
    public function getProjectHistory($projectId)
    {
        $history_logs = HistoryLog::with('user')
            ->where('project_id', $projectId)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'history_logs' => $history_logs,
            ]);
        }

        return view('history.project', compact('history_logs', 'projectId'));
    }

    /**
     * Clear old history logs (admin only)
     */
    public function clear(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'days' => 'required|integer|min:30', // minimal 30 hari
        ]);

        $date = now()->subDays($request->days);
        $deleted = HistoryLog::where('created_at', '<', $date)->delete();

        return back()->with('success', "Berhasil menghapus {$deleted} history logs yang lebih dari {$request->days} hari.");
    }
}
