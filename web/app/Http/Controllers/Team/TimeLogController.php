<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Models\TimeLog;
use App\Models\Card;
use App\Models\CardAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TimeLogController extends Controller
{
    /**
     * Start time tracking for a card
     * Logika: Ubah status card ke "In Progress" dan mulai timer
     */
    public function start(Request $request)
    {
        $request->validate([
            'card_id' => 'required|exists:cards,id',
        ]);

        $user = Auth::user();
        $card = Card::findOrFail($request->card_id);

        // Check if user already has an active time log (any card)
        $activeLog = TimeLog::where('user_id', $user->id)
            ->whereNull('stopped_at')
            ->first();

        if ($activeLog) {
            return back()->with('error', 'You already have an active timer running. Please stop it first.');
        }

        // Create new time log
        $timeLog = TimeLog::create([
            'card_id' => $card->id,
            'user_id' => $user->id,
            'started_at' => now(),
            'description' => $request->description ?? null,
        ]);

        // Update card status to 'In Progress' if not already
        if ($card->status !== 'In Progress') {
            $card->update(['status' => 'In Progress']);
        }

        // Update card assignment status to 'in_progress' if exists
        $assignment = CardAssignment::where('card_id', $card->id)
            ->where('user_id', $user->id)
            ->first();
            
        if ($assignment && $assignment->status !== 'in_progress') {
            $assignment->update([
                'status' => 'in_progress',
                'started_at' => now(),
            ]);
        }

        return back()->with('success', 'Timer started for: ' . $card->title);
    }

    /**
     * Stop time tracking for a card
     * Logika: Hitung duration, update card status jika semua assignment selesai
     */
    public function stop(TimeLog $timeLog)
    {
        $user = Auth::user();

        // Check if this time log belongs to the current user
        if ($timeLog->user_id !== $user->id) {
            return back()->with('error', 'Unauthorized action.');
        }

        // Check if timer is still running
        if ($timeLog->stopped_at) {
            return back()->with('error', 'This timer has already been stopped.');
        }

        // Calculate duration in minutes
        $startedAt = Carbon::parse($timeLog->started_at);
        $stoppedAt = now();
        $durationMinutes = $startedAt->diffInMinutes($stoppedAt);

        // Update time log
        $timeLog->update([
            'stopped_at' => $stoppedAt,
            'duration_minutes' => $durationMinutes,
        ]);

        // Update card actual hours
        $card = $timeLog->card;
        $totalMinutes = $card->timeLogs()->sum('duration_minutes');
        $totalHours = round($totalMinutes / 60, 2);
        $card->update(['actual_hours' => $totalHours]);

        // Update assignment status to 'completed' if user marks it done
        // (Optional: bisa ditambahkan checkbox/button untuk mark as completed)
        
        // Check if card should be marked as Done
        // Logika: Jika semua assignment completed, ubah card ke Done
        $allAssignmentsCompleted = $card->assignees()
            ->wherePivot('status', '!=', 'done')
            ->count() === 0;
            
        if ($allAssignmentsCompleted && $card->assignees()->count() > 0) {
            $card->update(['status' => 'Done']);
        }

        return back()->with('success', 'Timer stopped. Duration: ' . $durationMinutes . ' minutes');
    }

    /**
     * Get all time logs for the current user
     */
    public function myLogs(Request $request)
    {
        $user = Auth::user();
        
        $timeLogs = TimeLog::where('user_id', $user->id)
            ->with('card.board.project')
            ->orderBy('started_at', 'desc')
            ->paginate(20);

        return view('time-logs.index', compact('timeLogs'));
    }

    /**
     * Display a listing of time logs
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get time logs with card and project relationships
        $timeLogs = TimeLog::with(['card.board.project', 'user'])
            ->where('user_id', $user->id)
            ->orderBy('started_at', 'desc')
            ->paginate(20);
        
        // Calculate total time logged today
        $todayLogs = TimeLog::where('user_id', $user->id)
            ->whereDate('started_at', today())
            ->whereNotNull('stopped_at')
            ->get();
        
        $totalToday = $todayLogs->sum(function($log) {
            return $log->started_at->diffInMinutes($log->stopped_at);
        });
        
        // Get active timer if any
        $activeTimer = TimeLog::where('user_id', $user->id)
            ->whereNull('stopped_at')
            ->with('card.board.project')
            ->first();
        
        return view('time-logs.index', compact('timeLogs', 'totalToday', 'activeTimer'));
    }
    
    /**
     * Mark task as completed (stop timer dan ubah status)
     */
    public function complete(Request $request, $cardId)
    {
        $user = Auth::user();
        $card = Card::findOrFail($cardId);
        
        // Stop active timer jika ada
        $activeLog = TimeLog::where('user_id', $user->id)
            ->where('card_id', $card->id)
            ->whereNull('stopped_at')
            ->first();
            
        if ($activeLog) {
            $startedAt = Carbon::parse($activeLog->started_at);
            $stoppedAt = now();
            $durationMinutes = $startedAt->diffInMinutes($stoppedAt);
            
            $activeLog->update([
                'stopped_at' => $stoppedAt,
                'duration_minutes' => $durationMinutes,
            ]);
        }
        
        // Update assignment status to completed
        $assignment = CardAssignment::where('card_id', $card->id)
            ->where('user_id', $user->id)
            ->first();
            
        if ($assignment) {
            $assignment->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        }
        
        // Update card total hours
        $totalMinutes = $card->timeLogs()->sum('duration_minutes');
        $totalHours = round($totalMinutes / 60, 2);
        $card->update(['actual_hours' => $totalHours]);
        
        // Check if all assignments completed -> mark card as Done
        $allCompleted = $card->assignees()
            ->wherePivot('status', '!=', 'done')
            ->count() === 0;
            
        if ($allCompleted && $card->assignees()->count() > 0) {
            $card->update(['status' => 'Done']);
        }
        
        return back()->with('success', 'Task marked as completed!');
    }
    
    /**
     * Get active timer info (for realtime display)
     */
    public function getActiveTimer()
    {
        $user = Auth::user();
        
        $activeLog = TimeLog::where('user_id', $user->id)
            ->whereNull('stopped_at')
            ->with('card.board.project')
            ->first();
            
        if (!$activeLog) {
            return response()->json(['active' => false]);
        }
        
        $startedAt = Carbon::parse($activeLog->started_at);
        $currentDuration = $startedAt->diffInSeconds(now());
        
        return response()->json([
            'active' => true,
            'card_id' => $activeLog->card_id,
            'title' => $activeLog->card->title,
            'project_name' => $activeLog->card->board->project->name ?? 'Unknown',
            'started_at' => $activeLog->started_at->toIso8601String(),
            'duration_seconds' => $currentDuration,
            'duration_formatted' => gmdate('H:i:s', $currentDuration),
        ]);
    }
}
