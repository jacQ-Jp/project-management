<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\{Card, Project, Board, User, Comment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Policy authorization will be handled in each method for more context.
    }

    /**
     * Store a new card in a project.
     */
    public function store(Request $request, Project $project)
    {
        $this->authorize('manage', $project); // Only users who can manage the project (lead) can add cards.

        $validated = $request->validate([
            'board_status' => ['required', Rule::in('todo', 'in_progress', 'review', 'done')],
            'card_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => ['required', Rule::in('low', 'medium', 'high')],
            'due_date' => 'nullable|date|after_or_equal:today',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,user_id',
        ]);

        // Get or create default board for this project (we still need board_id for relational integrity)
        $board = $project->boards()->firstOrCreate(
            ['board_name' => 'Default Board'],
            [
                'description' => 'Default board for all cards',
                'position' => 0
            ]
        );
        
        $card = Card::create([
            'board_id' => $board->board_id,
            'project_id' => $project->project_id,
            'card_title' => $validated['card_title'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'] ?? null,
            'board_status' => $validated['board_status'], // Status untuk tracking progress di board
            'status' => 'pending', // Status untuk approval
            'created_by' => Auth::id(),
            'position' => Card::where('project_id', $project->project_id)->max('position') + 1,
        ]);

        // Assign users to the card if provided
        if (!empty($validated['user_ids'])) {
            foreach ($validated['user_ids'] as $userId) {
                // Get user's role from project members
                $member = $project->members()->where('user_id', $userId)->first();
                $role = $member ? $member->pivot->role : 'member';
                
                $card->assignees()->attach($userId, [
                    'role' => $role,
                    'assigned_at' => now(),
                    'status' => 'todo',
                ]);
                
                // Send notification to assigned member
                $assignedUser = User::find($userId);
                if ($assignedUser) {
                    app(\App\Services\NotificationService::class)->taskAssigned($card, $assignedUser, Auth::user());
                }
            }
        }

        return back()->with('success', 'Card created and assigned successfully.');
    }

    /**
     * Update the specified card.
     */
    public function update(Request $request, Card $card)
    {
        $this->authorize('manage', $card->project);

        $validated = $request->validate([
            'card_title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'priority' => ['sometimes', 'required', Rule::in(Card::PRIORITY_LOW, Card::PRIORITY_MEDIUM, Card::PRIORITY_HIGH)],
            'due_date' => 'nullable|date|after_or_equal:today',
        ]);

        $card->update($validated);

        return back()->with('success', 'Card updated successfully.');
    }

    /**
     * Delete the specified card.
     */
    public function destroy(Card $card)
    {
        $this->authorize('manage', $card->project);
        
        $card->delete();

        return back()->with('success', 'Card deleted successfully.');
    }

    /**
     * Assign a user to the card.
     */
    public function assign(Request $request, Card $card)
    {
        $this->authorize('update', $card->project);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Sync without detaching to avoid assigning the same user multiple times.
        $card->assignees()->syncWithoutDetaching([$validated['user_id'] => ['assigned_at' => now()]]);

        return back()->with('success', 'User assigned successfully.');
    }

    /**
     * Unassign a user from the card.
     */
    public function unassign(Request $request, Card $card)
    {
        $this->authorize('update', $card->project);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $card->assignees()->detach($validated['user_id']);

        return back()->with('success', 'User unassigned successfully.');
    }

    /**
     * Move a card to a different board and update its order.
     */
    public function move(Request $request, Card $card)
    {
        $this->authorize('manage', $card->project);

        $validated = $request->validate([
            'board_id' => 'required|exists:boards,id',
            'position' => 'required|integer|min:0',
        ]);

        $newBoard = Board::findOrFail($validated['board_id']);

        // Update card's board and status
        $card->board_id = $newBoard->id;
        $card->status = $newBoard->card_title; // Status reflects the new board's name
        $card->position = $validated['position'];
        $card->save();
        
        // Here you might want to re-order other cards in the old and new boards.
        // This is a simplified version. A full implementation would involve
        // shifting the 'position' of other cards.

        return response()->json(['message' => 'Card moved successfully.']);
    }

    /**
     * Add a comment to a card.
     */
    public function storeComment(Request $request, Project $project, Card $card)
{
    $this->authorize('view', $project);

    $validated = $request->validate([
        'content' => 'required|string|max:2000',
    ]);

    $card->comments()->create([
        'user_id' => Auth::id(),
        'content' => $validated['content'],
    ]);

    return back()->with('success', 'Comment added.');
}

    /**
     * Start timer untuk card (member mulai kerja)
     */
    public function startTimer(Request $request, $cardId)
    {
        $card = Card::findOrFail($cardId);
        $user = Auth::user();

        // Cek apakah user di-assign ke card ini
        $isAssigned = \DB::table('card_assignments')
            ->where('card_id', $cardId)
            ->where('user_id', $user->user_id)
            ->exists();

        if (!$isAssigned) {
            return back()->with('error', 'You are not assigned to this card.');
        }

        // Cek apakah sudah ada timer yang aktif
        $activeTimer = \App\Models\TimeLog::where('card_id', $cardId)
            ->where('user_id', $user->user_id)
            ->whereNull('stopped_at')
            ->first();

        if ($activeTimer) {
            return back()->with('error', 'Timer already running for this card.');
        }

        // Start timer
        \App\Models\TimeLog::create([
            'card_id' => $cardId,
            'user_id' => $user->user_id,
            'started_at' => now(),
        ]);

        // Update assignment status ke in_progress
        \DB::table('card_assignments')
            ->where('card_id', $cardId)
            ->where('user_id', $user->user_id)
            ->update([
                'status' => 'in_progress',
                'started_at' => now()
            ]);

        return back()->with('success', 'Timer started! You are now working on this task.');
    }

    /**
     * Stop timer untuk card (member berhenti kerja sementara)
     */
    public function stopTimer(Request $request, $cardId)
    {
        $card = Card::findOrFail($cardId);
        $user = Auth::user();

        // Cari active timer
        $activeTimer = \App\Models\TimeLog::where('card_id', $cardId)
            ->where('user_id', $user->user_id)
            ->whereNull('stopped_at')
            ->first();

        if (!$activeTimer) {
            return back()->with('error', 'No active timer found for this card.');
        }

        // Stop timer dan hitung durasi
        $stoppedAt = now();
        $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
        $durationSeconds = $stoppedAt->diffInSeconds($startedAt);
        $durationMinutes = max(1, ceil($durationSeconds / 60)); // Round up, minimum 1 minute
        
        $activeTimer->update([
            'stopped_at' => $stoppedAt,
            'duration_minutes' => $durationMinutes
        ]);

        return back()->with('success', 'Timer stopped. Total time: ' . $activeTimer->duration_minutes . ' minutes.');
    }

    /**
     * Submit card (member submit pekerjaan untuk review)
     */
    public function submitCard(Request $request, $cardId)
    {
        $validated = $request->validate([
            'submission_link' => 'nullable|url',
            'submission_note' => 'nullable|string|max:1000',
        ]);

        $card = Card::findOrFail($cardId);
        $user = Auth::user();

        // Cek apakah user di-assign ke card ini
        $isAssigned = \DB::table('card_assignments')
            ->where('card_id', $cardId)
            ->where('user_id', $user->user_id)
            ->exists();

        if (!$isAssigned) {
            return back()->with('error', 'You are not assigned to this card.');
        }

        // Stop timer jika masih aktif
        $activeTimer = \App\Models\TimeLog::where('card_id', $cardId)
            ->where('user_id', $user->user_id)
            ->whereNull('stopped_at')
            ->first();

        if ($activeTimer) {
            $stoppedAt = now();
            $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
            $durationSeconds = $stoppedAt->diffInSeconds($startedAt);
            $durationMinutes = max(1, ceil($durationSeconds / 60)); // Round up, minimum 1 minute
            
            $activeTimer->update([
                'stopped_at' => $stoppedAt,
                'duration_minutes' => $durationMinutes,
                'description' => $validated['submission_note'] ?? 'Task completed'
            ]);
        }

        // Update assignment status ke done
        \DB::table('card_assignments')
            ->where('card_id', $cardId)
            ->where('user_id', $user->user_id)
            ->update([
                'status' => 'done',
                'completed_at' => now()
            ]);

        // Update card status ke pending (menunggu review dari lead)
        $card->update([
            'status' => 'pending',
            'description' => ($card->description ?? '') . "\n\nSubmission Link: " . ($validated['submission_link'] ?? '-')
        ]);

        // Log ke history
        \DB::table('history_logs')->insert([
            'user_id' => $user->user_id,
            'project_id' => $card->board->project_id,
            'action' => 'submitted',
            'description' => $user->full_name . ' submitted card: ' . $card->card_title,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Task submitted for review! Timer stopped automatically.');
    }

    /**
     * Review card (team lead approve/reject)
     */
    public function reviewCard(Request $request, $cardId)
    {
        $validated = $request->validate([
            'status' => 'required|in:accept,reject',
            'review_note' => 'nullable|string|max:1000',
        ]);

        $card = Card::findOrFail($cardId);
        $user = Auth::user();

        // Cek apakah user adalah lead di project ini
        $isLead = \DB::table('project_members')
            ->where('project_id', $card->board->project_id)
            ->where('user_id', $user->user_id)
            ->where('role', 'lead')
            ->exists();

        if (!$isLead) {
            return back()->with('error', 'Only team lead can review cards.');
        }

        // Update card status
        $card->update(['status' => $validated['status']]);

        // Add comment dengan review note
        if ($validated['review_note']) {
            $card->comments()->create([
                'user_id' => $user->user_id,
                'content' => '**Review**: ' . $validated['review_note'],
                'comment_type' => 'card'
            ]);
        }

        // Log ke history
        \DB::table('history_logs')->insert([
            'user_id' => $user->user_id,
            'project_id' => $card->board->project_id,
            'action' => $validated['status'] === 'accept' ? 'accept' : 'rejected',
            'description' => $user->full_name . ' ' . $validated['status'] . 'ed card: ' . $card->card_title,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Card ' . $validated['status'] . 'ed successfully!');
    }

    /**
     * Upload attachment (file atau link) ke card
     */
    public function uploadAttachment(Request $request, Card $card)
    {
        $user = Auth::user();

        // Validasi apakah user adalah assignee
        $isAssigned = $card->assignees()->where('users.user_id', $user->user_id)->exists();
        if (!$isAssigned) {
            return back()->with('error', 'You are not assigned to this card.');
        }

        $validated = $request->validate([
            'attachment_type' => 'required|in:file,link',
            'file' => 'required_if:attachment_type,file|file|max:10240', // max 10MB
            'link' => 'required_if:attachment_type,link|url',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            if ($validated['attachment_type'] === 'file') {
                // Upload file
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('attachments/cards/' . $card->card_id, $filename, 'public');

                $card->files()->create([
                    'user_id' => $user->user_id,
                    'file_name' => $filename,
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'uploaded_at' => now(),
                ]);

                $message = 'File uploaded successfully!';
            } else {
                // Simpan link sebagai file dengan type 'link'
                $card->files()->create([
                    'user_id' => $user->user_id,
                    'file_name' => 'Link: ' . ($validated['description'] ?? 'Attachment'),
                    'file_path' => $validated['link'],
                    'file_size' => 0,
                    'uploaded_at' => now(),
                ]);

                $message = 'Link added successfully!';
            }

            // Log ke history
            \DB::table('history_logs')->insert([
                'user_id' => $user->user_id,
                'project_id' => $card->board->project_id,
                'model_type' => 'Card',
                'model_id' => $card->card_id,
                'action' => 'file_uploaded',
                'description' => $user->full_name . ' uploaded an attachment to card: ' . $card->card_title,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => $message]);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error uploading attachment: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to upload attachment'], 500);
            }
            
            return back()->with('error', 'Failed to upload attachment');
        }
    }

    /**
     * Update status card dengan auto timer
     */
    public function updateStatus(Request $request, Card $card)
    {
        $user = Auth::user();

        // Validasi apakah user adalah assignee
        $isAssigned = $card->assignees()->where('users.user_id', $user->user_id)->exists();
        if (!$isAssigned) {
            return back()->with('error', 'You are not assigned to this card.');
        }

        $validated = $request->validate([
            'status' => 'required|in:To Do,In Progress,Done',
        ]);

        $oldStatus = $card->status;
        $newStatus = $validated['status'];

        \DB::beginTransaction();
        try {
            // Auto timer logic
            if ($newStatus === 'In Progress' && $oldStatus !== 'In Progress') {
                // Start timer saat status berubah ke In Progress
                $existingTimer = \App\Models\TimeLog::where('card_id', $card->card_id)
                    ->where('user_id', $user->user_id)
                    ->whereNull('stopped_at')
                    ->first();

                if (!$existingTimer) {
                    \App\Models\TimeLog::create([
                        'card_id' => $card->card_id,
                        'user_id' => $user->user_id,
                        'started_at' => now(),
                        'description' => 'Auto-started when status changed to In Progress',
                    ]);
                }
            } elseif ($newStatus === 'Done' && $oldStatus === 'In Progress') {
                // Stop timer saat status berubah ke Done
                $activeTimer = \App\Models\TimeLog::where('card_id', $card->card_id)
                    ->where('user_id', $user->user_id)
                    ->whereNull('stopped_at')
                    ->first();

                if ($activeTimer) {
                    $stoppedAt = now();
                    $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
                    $durationSeconds = $stoppedAt->diffInSeconds($startedAt);
                    $durationMinutes = max(1, ceil($durationSeconds / 60)); // Round up, minimum 1 minute
                    
                    $activeTimer->update([
                        'stopped_at' => $stoppedAt,
                        'duration_minutes' => $durationMinutes,
                    ]);
                }
            }

            // Update status card
            $card->update(['status' => $newStatus]);

            // Log ke history
            \DB::table('history_logs')->insert([
                'user_id' => $user->user_id,
                'project_id' => $card->board->project_id,
                'model_type' => 'Card',
                'model_id' => $card->card_id,
                'action' => 'status_changed',
                'description' => "{$user->full_name} changed card status from {$oldStatus} to {$newStatus}",
                'created_at' => now(),
                'updated_at' => now()
            ]);

            \DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status updated successfully!',
                    'status' => $newStatus,
                ]);
            }

            return back()->with('success', 'Status updated successfully!');
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error updating status: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to update status'], 500);
            }
            
            return back()->with('error', 'Failed to update status');
        }
    }
}
