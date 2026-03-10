<?php

namespace App\Http\Controllers\Member;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\File;
use App\Models\Comment;
use App\Models\HistoryLog;
use App\Models\TimeLog;
use App\Models\ActivityLog;
use App\Models\Board;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\NotificationService;

/**
 * Controller untuk Member mengelola card mereka
 */
class MemberCardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Ubah status card (assignment status)
     */
    public function updateStatus(Request $request, Card $card)
    {
        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,done',
        ]);

        $user = Auth::user();
        $newAssignmentStatus = $validated['status'];

        DB::beginTransaction();
        try {
            // cek assignee
            $isAssigned = $card->assignees()->where('users.user_id', $user->user_id)->exists();
            if (!$isAssigned) {
                return response()->json(['error' => 'Anda tidak memiliki akses ke card ini'], 403);
            }

            if ($newAssignmentStatus === 'in_progress') {
                // start timer jika belum ada
                $activeTimer = TimeLog::where('user_id', $user->user_id)
                    ->where('card_id', $card->card_id)
                    ->whereNull('stopped_at')
                    ->first();

                if (!$activeTimer) {
                    TimeLog::create([
                        'card_id' => $card->card_id,
                        'user_id' => $user->user_id,
                        'started_at' => now(),
                    ]);
                }

                $card->assignees()->updateExistingPivot($user->user_id, [
                    'status' => 'in_progress',
                    'started_at' => now(),
                ]);

                $inProgressBoard = Board::where('project_id', $card->board->project_id)
                    ->where('status', 'in_progress')
                    ->first();
                if ($inProgressBoard) {
                    $card->update(['board_id' => $inProgressBoard->board_id]);
                }

            } elseif ($newAssignmentStatus === 'done') {
                // stop timer jika ada
                $activeTimer = TimeLog::where('user_id', $user->user_id)
                    ->where('card_id', $card->card_id)
                    ->whereNull('stopped_at')
                    ->first();

                if ($activeTimer) {
                    $stoppedAt = now();
                    $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
                    $durationSeconds = abs($stoppedAt->diffInSeconds($startedAt, false));
                    $durationSeconds = max(1, $durationSeconds);

                    $activeTimer->update([
                        'stopped_at' => $stoppedAt,
                        'duration_minutes' => $durationSeconds, // stored as seconds for now
                    ]);
                }

                $card->assignees()->updateExistingPivot($user->user_id, [
                    'status' => 'done',
                    'completed_at' => now(),
                ]);

                // update card status ke pending (menunggu approval)
                $card->update(['status' => 'pending']);

                $reviewBoard = Board::where('project_id', $card->board->project_id)
                    ->where('status', 'review')
                    ->first();
                if ($reviewBoard) {
                    $card->update(['board_id' => $reviewBoard->board_id]);
                }

                // notif ke lead/admin
                $project = $card->board->project;
                $notificationService = app(NotificationService::class);
                $notificationService->taskSubmitted($card, $user, $project);

            } else {
                // todo: remove active timer and reset pivot
                $activeTimer = TimeLog::where('user_id', $user->user_id)
                    ->where('card_id', $card->card_id)
                    ->whereNull('stopped_at')
                    ->first();
                if ($activeTimer) {
                    $activeTimer->delete();
                }

                $card->assignees()->updateExistingPivot($user->user_id, [
                    'status' => 'todo',
                    'started_at' => null,
                    'completed_at' => null,
                ]);

                $todoBoard = Board::where('project_id', $card->board->project_id)
                    ->where('status', 'todo')
                    ->first();
                if ($todoBoard) {
                    $card->update(['board_id' => $todoBoard->board_id]);
                }
            }

            // history
            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $card->project_id,
                'action' => 'status_changed',
                'description' => "Status card '{$card->card_title}' diubah ke {$newAssignmentStatus}",
            ]);

            DB::commit();

            $hasActiveTimer = TimeLog::where('user_id', $user->user_id)
                ->where('card_id', $card->card_id)
                ->whereNull('stopped_at')
                ->exists();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah',
                'status' => $newAssignmentStatus,
                'has_active_timer' => $hasActiveTimer,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error updating card status: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal mengubah status: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Add comment (validated + transaction)
     */
    public function addComment(Request $request, Card $card)
    {
        $user = Auth::user();

        // cek assignee
        if (!$card->assignees()->where('users.user_id', $user->user_id)->exists()) {
            return back()->withErrors(['error' => 'Anda tidak memiliki akses ke card ini']);
        }

        $validated = $request->validate([
            'comment_text' => 'required|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $rawComment = trim($validated['comment_text']);

            // simple filter: reject comments that are only symbols / too short
            if ($rawComment === '' || preg_match('/^[\W_]+$/u', $rawComment) || mb_strlen($rawComment) < 2) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Komentar tidak boleh kosong atau hanya simbol.']);
            }

            Comment::create([
                'card_id' => $card->card_id,
                'user_id' => $user->user_id,
                'content' => $rawComment,
                'comment_type' => 'card',
            ]);

            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $card->project_id,
                'action' => 'commented',
                'description' => "Menambahkan komentar di card '{$card->card_title}'",
            ]);

            DB::commit();

            return back()->with('success', 'Komentar berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error adding comment: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal menambahkan komentar']);
        }
    }

    /**
     * Show card detail for member
     */
    public function show(Card $card)
    {
        $userId = auth()->user()->user_id;

        if (!$card->assignees()->where('users.user_id', $userId)->exists()) {
            abort(403, 'You are not assigned to this card.');
        }

        $card->load([
            'board.project',
            'assignees',
            'files',
            'comments.user',
            'timeLogs' => function($query) use ($userId) {
                $query->where('user_id', $userId);
            }
        ]);

        $activeTimer = TimeLog::where('user_id', $userId)
            ->where('card_id', $card->card_id)
            ->whereNull('stopped_at')
            ->first();

        $pausedTimer = null;
        if (!$activeTimer) {
            $pausedTimer = TimeLog::where('user_id', $userId)
                ->where('card_id', $card->card_id)
                ->where('description', 'PAUSED')
                ->whereNotNull('stopped_at')
                ->latest('stopped_at')
                ->first();
        }

        $accumulatedSeconds = 0;
        if ($activeTimer || $pausedTimer) {
            $accumulatedSeconds = TimeLog::where('user_id', $userId)
                ->where('card_id', $card->card_id)
                ->whereNotNull('stopped_at')
                ->whereNotNull('duration_minutes')
                ->where('description', '!=', 'PAUSED')
                ->sum('duration_minutes');

            if ($pausedTimer && $pausedTimer->duration_minutes) {
                $accumulatedSeconds += $pausedTimer->duration_minutes;
            }
        }

        $accumulatedSeconds = max(0, $accumulatedSeconds);

        return view('member.cards.show', [
            'card' => $card,
            'project' => $card->board->project,
            'activeTimer' => $activeTimer,
            'pausedTimer' => $pausedTimer,
            'accumulatedSeconds' => $accumulatedSeconds,
        ]);
    }

    /**
     * Submit hasil kerja (file or link)
     */
    public function submitWork(Request $request, Card $card)
    {
        $validated = $request->validate([
            'submission_type' => 'required|in:file,link',
            'submission_file' => 'required_if:submission_type,file|file|max:10240',
            'submission_link' => 'required_if:submission_type,link|url',
            'notes' => 'nullable|string',
        ]);

        $user = Auth::user();

        DB::beginTransaction();
        try {
            $isAssigned = $card->assignees()->where('users.user_id', $user->user_id)->exists();
            if (!$isAssigned) {
                return back()->withErrors(['error' => 'Anda tidak memiliki akses ke card ini']);
            }

            // stop timer if active
            $activeTimer = TimeLog::where('user_id', $user->user_id)
                ->where('card_id', $card->card_id)
                ->whereNull('stopped_at')
                ->first();

            if ($activeTimer) {
                $stoppedAt = now();
                $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
                $durationSeconds = $stoppedAt->diffInSeconds($startedAt);
                $activeTimer->update([
                    'stopped_at' => $stoppedAt,
                    'duration_minutes' => $durationSeconds,
                ]);
            }

            $card->update(['status' => 'pending']);

            $card->assignees()->updateExistingPivot($user->user_id, [
                'status' => 'done',
                'completed_at' => now(),
            ]);

            if ($validated['submission_type'] === 'file') {
                $file = $request->file('submission_file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('submissions', $filename, 'public');

                File::create([
                    'card_id' => $card->card_id,
                    'file_name' => $filename,
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'uploaded_by' => $user->user_id,
                ]);
            } else {
                Comment::create([
                    'card_id' => $card->card_id,
                    'user_id' => $user->user_id,
                    'content' => "Link: " . $validated['submission_link'],
                    'comment_type' => 'card',
                ]);
            }

            if (!empty($validated['notes'])) {
                Comment::create([
                    'card_id' => $card->card_id,
                    'user_id' => $user->user_id,
                    'content' => $validated['notes'],
                    'comment_type' => 'card',
                ]);
            }

            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $card->project_id,
                'action' => 'submitted',
                'description' => "Hasil kerja card '{$card->card_title}' telah dikirim untuk review",
            ]);

            $notificationService = new NotificationService();
            $notificationService->taskSubmitted($card, $user, $card->project);

            DB::commit();

            return redirect()->back()->with('success', 'Hasil kerja berhasil dikirim untuk review oleh Team Lead');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error submitting work: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal mengirim hasil kerja']);
        }
    }

    /**
     * Upload attachment (link)
     */
    public function uploadAttachment(Request $request, Card $card)
    {
        $user = Auth::user();

        if (!$card->assignees()->where('users.user_id', $user->user_id)->exists()) {
            return back()->withErrors(['error' => 'Anda tidak memiliki akses ke card ini']);
        }

        $validated = $request->validate([
            'link' => 'required|url',
        ]);

        DB::beginTransaction();
        try {
            $activeTimer = TimeLog::where('user_id', $user->user_id)
                ->where('card_id', $card->card_id)
                ->whereNull('stopped_at')
                ->first();

            if ($activeTimer) {
                $stoppedAt = now();
                $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
                $durationSeconds = abs($stoppedAt->diffInSeconds($startedAt, false));
                $durationSeconds = max(1, $durationSeconds);

                $activeTimer->update([
                    'stopped_at' => $stoppedAt,
                    'duration_minutes' => $durationSeconds,
                ]);
            }

            File::create([
                'card_id' => $card->card_id,
                'file_name' => 'External Link',
                'file_path' => $validated['link'],
                'file_type' => 'link',
                'uploaded_by' => $user->user_id,
            ]);

            $card->assignees()->updateExistingPivot($user->user_id, [
                'status' => 'done',
                'completed_at' => now(),
            ]);

            $card->update(['status' => 'pending']);

            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $card->board->project_id,
                'action' => 'attachment_added',
                'description' => "Menambahkan attachment dan menyelesaikan card '{$card->card_title}'",
            ]);

            DB::commit();

            return back()->with('success', 'Attachment berhasil ditambahkan dan card telah ditandai sebagai selesai');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error uploading attachment: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal mengupload attachment']);
        }
    }

    /**
     * Submit card for review (link optional)
     */
    public function submitForReview(Request $request, Card $card)
    {
        $user = Auth::user();

        if (!$card->assignees()->where('users.user_id', $user->user_id)->exists()) {
            return back()->withErrors(['error' => 'Anda tidak memiliki akses ke card ini']);
        }

        $validated = $request->validate([
            'link' => 'nullable|url',
        ]);

        DB::beginTransaction();
        try {
            $activeTimer = TimeLog::where('user_id', $user->user_id)
                ->where('card_id', $card->card_id)
                ->whereNull('stopped_at')
                ->first();

            if ($activeTimer) {
                $stoppedAt = now();
                $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
                $durationSeconds = abs($stoppedAt->diffInSeconds($startedAt, false));
                $durationSeconds = max(1, $durationSeconds);

                $activeTimer->update([
                    'stopped_at' => $stoppedAt,
                    'duration_minutes' => $durationSeconds,
                ]);
            }

            if (!empty($validated['link'])) {
                File::create([
                    'card_id' => $card->card_id,
                    'file_name' => 'External Link',
                    'file_path' => $validated['link'],
                    'file_type' => 'link',
                    'uploaded_by' => $user->user_id,
                ]);
            }

            $card->update([
                'status' => 'pending',
                'submission_status' => 'pending',
            ]);

            $card->assignees()->updateExistingPivot($user->user_id, [
                'status' => 'done',
                'completed_at' => now(),
            ]);

            $user->update([
                'current_task_status' => 'idle',
            ]);

            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $card->board->project_id,
                'action' => 'submitted',
                'description' => "Mengirimkan card '{$card->card_title}' untuk review",
            ]);

            // Notify team lead - get from project_members table
            $project = $card->board->project;
            
            // Find team lead from project_members with role 'lead'
            $teamLeadMember = DB::table('project_members')
                ->where('project_id', $project->project_id)
                ->where('role', 'lead')
                ->first();
            
            if ($teamLeadMember) {
                $teamLead = \App\Models\User::find($teamLeadMember->user_id);
                
                if ($teamLead) {
                    \App\Models\Notification::create([
                        'user_id' => $teamLead->user_id,
                        'type' => 'submission_ready',
                        'notifiable_type' => 'App\Models\Card',
                        'notifiable_id' => $card->card_id,
                        'data' => json_encode([
                            'message' => "{$user->full_name} submitted task: {$card->card_title}",
                            'card_title' => $card->card_title,
                            'submitted_by' => $user->full_name,
                            'project_name' => $project->project_name,
                            'url' => route('lead.submissions.show', $card->card_id),
                        ]),
                        'title' => 'Task Submitted for Review',
                        'message' => "{$user->full_name} submitted: {$card->card_title}",
                    ]);
                }
            }

            DB::commit();

            return back()->with('success', 'Task berhasil di-submit untuk review. Status Anda sekarang idle.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error submitting for review: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal submit task untuk review']);
        }
    }

    /**
     * Stop timer manually
     */
    public function stopTimer(Request $request, Card $card)
    {
        $user = Auth::user();

        try {
            $activeTimer = TimeLog::where('user_id', $user->user_id)
                ->where('card_id', $card->card_id)
                ->whereNull('stopped_at')
                ->first();

            if ($activeTimer) {
                $stoppedAt = now();
                $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
                $durationSeconds = $stoppedAt->diffInSeconds($startedAt);

                $activeTimer->update([
                    'stopped_at' => $stoppedAt,
                    'duration_minutes' => $durationSeconds,
                ]);

                $hours = floor($durationSeconds / 3600);
                $mins = floor(($durationSeconds % 3600) / 60);
                $secs = $durationSeconds % 60;
                $timeStr = sprintf('%02d:%02d:%02d', $hours, $mins, $secs);

                // Check if it's an AJAX request
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => "Timer dihentikan. Waktu kerja: $timeStr",
                        'duration' => $timeStr
                    ]);
                }

                return back()->with('success', "Timer dihentikan. Waktu kerja: $timeStr");
            }

            // Check if it's an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada timer aktif'
                ]);
            }

            return back()->with('info', 'Tidak ada timer aktif');
        } catch (\Exception $e) {
            \Log::error('Error stopping timer: ' . $e->getMessage());
            
            // Check if it's an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghentikan timer'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Gagal menghentikan timer']);
        }
    }

    /**
     * Pause Timer
     */
    public function pauseTimer(Request $request, Card $card)
    {
        $user = Auth::user();

        try {
            $activeTimer = TimeLog::where('user_id', $user->user_id)
                ->where('card_id', $card->card_id)
                ->whereNull('stopped_at')
                ->first();

            if ($activeTimer) {
                $pausedAt = now();
                $startedAt = \Carbon\Carbon::parse($activeTimer->started_at);
                $durationSeconds = abs($pausedAt->diffInSeconds($startedAt, false));
                $durationSeconds = max(1, $durationSeconds);

                $activeTimer->update([
                    'stopped_at' => $pausedAt,
                    'duration_minutes' => $durationSeconds,
                    'description' => 'PAUSED',
                ]);

                $hours = floor($durationSeconds / 3600);
                $mins = floor(($durationSeconds % 3600) / 60);
                $secs = $durationSeconds % 60;
                $timeStr = sprintf('%02d:%02d:%02d', $hours, $mins, $secs);

                return back()->with('success', "Timer di-pause. Waktu tercatat: $timeStr. Klik 'Resume' untuk melanjutkan.");
            }

            return back()->with('info', 'Tidak ada timer aktif');
        } catch (\Exception $e) {
            \Log::error('Error pausing timer: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal pause timer']);
        }
    }

    /**
     * Resume Timer
     */
    public function resumeTimer(Request $request, Card $card)
    {
        $user = Auth::user();

        try {
            $pausedTimer = TimeLog::where('user_id', $user->user_id)
                ->where('card_id', $card->card_id)
                ->where('description', 'PAUSED')
                ->whereNotNull('stopped_at')
                ->latest('stopped_at')
                ->first();

            if ($pausedTimer) {
                TimeLog::create([
                    'card_id' => $card->card_id,
                    'user_id' => $user->user_id,
                    'role' => 'other',
                    'started_at' => now(),
                    'description' => 'RESUMED from previous session',
                ]);

                $pausedTimer->update([
                    'description' => 'Completed session',
                ]);

                return back()->with('success', 'Timer dilanjutkan. Silakan mulai bekerja!');
            }

            return back()->with('info', 'Tidak ada timer yang di-pause');
        } catch (\Exception $e) {
            \Log::error('Error resuming timer: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal melanjutkan timer']);
        }
    }

    /**
     * Index - daftar cards assigned ke member (paginated)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $cards = Card::whereHas('assignees', function($query) use ($user) {
                $query->where('users.user_id', $user->user_id);
            })
            ->with([
                'board.project',
                'assignees',
                'subtasks',
                'timeLogs' => function($query) use ($user) {
                    $query->where('user_id', $user->user_id);
                }
            ])
            ->orderBy('due_date', 'asc')
            ->paginate(12);

        $activeTimer = TimeLog::where('user_id', $user->user_id)
            ->whereNull('stopped_at')
            ->with('card')
            ->first();

        return view('member.cards.index', compact('cards', 'activeTimer'));
    }

    /**
     * My Projects grouped view
     */
    public function myProjects(Request $request)
    {
        $user = Auth::user();

        $cards = Card::whereHas('assignees', function($query) use ($user) {
                $query->where('users.user_id', $user->user_id);
            })
            ->with([
                'board.project',
                'assignees',
                'comments.user',
                'files',
                'subtasks',
                'timeLogs' => function($query) use ($user) {
                    $query->where('user_id', $user->user_id);
                }
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $projectCards = $cards->groupBy(function($card) {
            return $card->board->project->project_id;
        });

        $projects = $projectCards->map(function($cards, $projectId) {
            $firstCard = $cards->first();
            return [
                'project' => $firstCard->board->project,
                'cards' => $cards,
                'total_cards' => $cards->count(),
                'done_cards' => $cards->where('status', 'accept')->count(),
                'in_progress_cards' => $cards->where('status', 'pending')->count(),
            ];
        });

        $activeTimer = TimeLog::where('user_id', $user->user_id)
            ->whereNull('stopped_at')
            ->with('card')
            ->first();

        return view('member.my-projects', compact('projects', 'activeTimer'));
    }

    /**
     * Subtask CRUD
     */
    public function storeSubtask(Request $request, Card $card)
    {
        $validated = $request->validate([
            'subtask_title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $subtask = $card->subtasks()->create([
            'subtask_title' => $validated['subtask_title'],
            'description' => $validated['description'] ?? null,
            'status' => 'todo',
            'position' => ($card->subtasks()->max('position') ?? 0) + 1,
        ]);

        return redirect()->back()->with('success', 'Subtask created successfully!');
    }

    public function updateSubtaskStatus(Request $request, Card $card, $subtaskId)
    {
        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,done',
        ]);

        $subtask = $card->subtasks()->findOrFail($subtaskId);
        $subtask->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Subtask status updated!');
    }

    public function destroySubtask(Card $card, $subtaskId)
    {
        $subtask = $card->subtasks()->findOrFail($subtaskId);
        $subtask->delete();

        return redirect()->back()->with('success', 'Subtask deleted successfully!');
    }
}
