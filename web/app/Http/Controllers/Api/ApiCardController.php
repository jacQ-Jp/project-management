<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ApiCardController extends Controller
{
    /**
     * Get cards (filter by user role)
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            // Admin & Team Lead: semua cards
            if (in_array($user->role, ['admin', 'lead'])) {
                $cards = Card::with(['board.project', 'assignments.user'])
                    ->orderBy('created_at', 'desc')
                    ->get();
            } 
            // Developer/Designer: hanya cards yang di-assign ke mereka
            else {
                $cards = Card::whereHas('assignments', fn($q) => $q->where('user_id', $user->id))
                    ->with(['board.project', 'assignments.user'])
                    ->orderBy('created_at', 'desc')
                    ->get();
            }

            return response()->json([
                'success' => true,
                'cards' => $cards,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get cards: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single card detail
     */
    public function show(Card $card)
    {
        try {
            $card->load(['board.project', 'assignments.user', 'comments.user']);

            return response()->json([
                'success' => true,
                'card' => $card,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get card: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create new card (Admin & Team Lead only)
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'board_id' => 'required|exists:boards,id',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'priority' => 'nullable|in:low,medium,high',
                'due_date' => 'nullable|date',
                'estimated_hours' => 'nullable|numeric|min:0',
            ]);

            $card = Card::create(array_merge($validated, [
                'status' => 'To Do',
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Card created successfully',
                'card' => $card->load(['board', 'assignments']),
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
                'message' => 'Failed to create card: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update card
     */
    public function update(Request $request, Card $card)
    {
        try {
            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'sometimes|in:To Do,In Progress,Review,Done',
                'priority' => 'nullable|in:low,medium,high',
                'due_date' => 'nullable|date',
                'estimated_hours' => 'nullable|numeric|min:0',
            ]);

            $card->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Card updated successfully',
                'card' => $card->fresh()->load(['board', 'assignments']),
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update card: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Assign card to user (Admin & Team Lead only)
     */
    public function assign(Request $request, Card $card)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);

            // Check if already assigned
            $exists = $card->assignees()->where('users.user_id', $validated['user_id'])->exists();

            if (!$exists) {
                $card->assignees()->attach($validated['user_id'], [
                    'assigned_at' => now(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Card assigned successfully',
                'card' => $card->fresh()->load('assignees'),
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign card: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Move card to different status
     */
    public function move(Request $request, Card $card)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:To Do,In Progress,Review,Done',
            ]);

            $card->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'message' => 'Card moved successfully',
                'card' => $card->fresh(),
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to move card: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Start working on card
     */
    public function start(Request $request, Card $card)
    {
        try {
            $user = $request->user();

            // Update card status to In Progress
            $card->update(['status' => 'In Progress']);

            // Start time log
            \App\Models\TimeLog::create([
                'user_id' => $user->id,
                'card_id' => $card->id,
                'start_time' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Work started on card',
                'card' => $card->fresh(),
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to start card: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Stop working on card
     */
    public function stop(Request $request, Card $card)
    {
        try {
            $user = $request->user();

            // Find active time log
            $timeLog = \App\Models\TimeLog::where('user_id', $user->id)
                ->where('card_id', $card->id)
                ->whereNull('end_time')
                ->latest()
                ->first();

            if ($timeLog) {
                $timeLog->update([
                    'end_time' => now(),
                    'duration' => now()->diffInMinutes($timeLog->start_time),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Work stopped on card',
                'card' => $card->fresh(),
                'time_log' => $timeLog,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to stop card: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Submit card for review
     */
    public function submitForReview(Card $card)
    {
        try {
            $card->update(['status' => 'Review']);

            return response()->json([
                'success' => true,
                'message' => 'Card submitted for review',
                'card' => $card->fresh(),
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit card: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete card (Admin & Team Lead only)
     */
    public function destroy(Card $card)
    {
        try {
            $card->delete();

            return response()->json([
                'success' => true,
                'message' => 'Card deleted successfully',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete card: ' . $e->getMessage(),
            ], 500);
        }
    }
}
