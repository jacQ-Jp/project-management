<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TimeLog;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ApiTimeLogController extends Controller
{
    /**
     * Get user's time logs
     */
    public function myLogs(Request $request)
    {
        try {
            $user = $request->user();

            $timeLogs = TimeLog::where('user_id', $user->id)
                ->with('card.board.project')
                ->orderBy('start_time', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'time_logs' => $timeLogs,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get time logs: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Start time log
     */
    public function start(Request $request)
    {
        try {
            $validated = $request->validate([
                'card_id' => 'required|exists:cards,id',
            ]);

            $user = $request->user();

            // Check if already have active time log
            $activeLog = TimeLog::where('user_id', $user->id)
                ->whereNull('end_time')
                ->exists();

            if ($activeLog) {
                return response()->json([
                    'success' => false,
                    'message' => 'You already have an active time log. Please stop it first.',
                ], 400);
            }

            $timeLog = TimeLog::create([
                'user_id' => $user->id,
                'card_id' => $validated['card_id'],
                'start_time' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Time log started',
                'time_log' => $timeLog->load('card'),
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to start time log: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Stop time log
     */
    public function stop(Request $request, TimeLog $timeLog)
    {
        try {
            $user = $request->user();

            // Check ownership
            if ($timeLog->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            // Check if already stopped
            if ($timeLog->end_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Time log already stopped',
                ], 400);
            }

            $timeLog->update([
                'end_time' => now(),
                'duration' => now()->diffInMinutes($timeLog->start_time),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Time log stopped',
                'time_log' => $timeLog->fresh()->load('card'),
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to stop time log: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get active time log
     */
    public function active(Request $request)
    {
        try {
            $user = $request->user();

            $activeLog = TimeLog::where('user_id', $user->id)
                ->whereNull('end_time')
                ->with('card.board.project')
                ->latest()
                ->first();

            return response()->json([
                'success' => true,
                'active_log' => $activeLog,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get active time log: ' . $e->getMessage(),
            ], 500);
        }
    }
}
