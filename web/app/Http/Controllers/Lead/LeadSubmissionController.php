<?php

namespace App\Http\Controllers\Lead;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Project;
use App\Models\Comment;
use App\Models\HistoryLog;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

/**
 * Controller untuk Team Lead review submission dari member
 * - Lihat daftar submission (pending)
 * - Accept submission
 * - Reject submission dengan alasan
 */
class LeadSubmissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Daftar submission yang perlu di-review
     * Hanya card dari proyek yang dipimpin oleh user ini
     */
   public function index()
    {
        $user = Auth::user();

        // Check if user is a lead in ANY project (from project_members table)
        $isLead = DB::table('project_members')
            ->where('user_id', $user->user_id)
            ->where('role', 'lead')
            ->exists();

        if (!$isLead) {
            abort(403, 'Only team leads can access this page.');
        }

        // Ambil semua card dengan status pending dari proyek yang dipimpin oleh user ini
        // DAN assignment status member harus 'done'
        // Card -> Board -> Project -> ProjectMembers (where user is lead)
        $cards = Card::whereHas('board.project.projectMembers', function ($q) use ($user) {
                $q->where('user_id', $user->user_id)
                  ->where('role', 'lead');
            })
            ->where('status', 'pending')
            // Hanya tampilkan card yang assignment-nya sudah 'done'
            ->whereHas('assignees', function ($q) {
                $q->where('card_assignments.status', 'done');
            })
            ->with(['board.project', 'assignees', 'comments', 'files'])
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('lead.submissions.index', compact('cards'));
    }

    /**
     * Detail submission
     */
    public function show(Card $card)
    {
        $user = Auth::user();

        // Load board to get project_id
        $card->load('board');
        $projectId = $card->board->project_id;

        // Validasi: pastikan user adalah team lead dan member of this project
        $isMemberOfProject = DB::table('project_members')
            ->where('project_id', $projectId)
            ->where('user_id', $user->user_id)
            ->where('role', 'lead')
            ->exists();

        if (!$isMemberOfProject) {
            abort(403, 'You are not a member of this project.');
        }

        $card->load(['board.project', 'assignees', 'files', 'comments.user']);

        return view('lead.submissions.show', compact('card'));
    }

    /**
     * Accept submission
     */
    public function accept(Request $request, Card $card)
    {
        $user = Auth::user();

        DB::beginTransaction();
        try {
            // Load board to get project_id
            $card->load('board', 'assignees');
            $projectId = $card->board->project_id;

            // Validasi: pastikan user adalah team lead dan member of project
            $isMemberOfProject = DB::table('project_members')
                ->where('project_id', $projectId)
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->exists();

            if (!$isMemberOfProject) {
                return back()->withErrors(['error' => 'You are not a member of this project']);
            }

            // Update status - approve (use 'accept' status from database enum)
            $card->update([
                'status' => 'accept',
            ]);
            
            // PINDAHKAN CARD KE BOARD "DONE"
            $doneBoard = \App\Models\Board::where('project_id', $projectId)
                ->where('status', 'done')
                ->first();
            if ($doneBoard) {
                $card->update(['board_id' => $doneBoard->board_id]);
            }

            // KUNCI: Update assignment status ke 'done' untuk semua assignees
            // Ini membuat member tersedia untuk task baru
            foreach ($card->assignees as $assignee) {
                DB::table('card_assignments')
                    ->where('card_id', $card->card_id)
                    ->where('user_id', $assignee->user_id)
                    ->update([
                        'status' => 'done',
                        'completed_at' => now(),
                    ]);
            }

            // Tambahkan komentar approval jika ada
            if ($request->has('notes') && !empty($request->notes)) {
                Comment::create([
                    'card_id' => $card->card_id,
                    'user_id' => $user->user_id,
                    'content' => '✅ Accepted: ' . $request->notes,
                ]);
            }

            // Send notification to assignees
            $notificationService = new NotificationService();
            $notificationService->taskApproved($card, $user);
            
            // Notify admin that task is completed
            $project = $card->board->project;
            $admins = \App\Models\User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->user_id,
                    'type' => 'task_completed',
                    'notifiable_type' => Card::class,
                    'notifiable_id' => $card->card_id,
                    'data' => json_encode([
                        'message' => "Team Lead {$user->full_name} approved task: {$card->card_title} in project {$project->project_name}",
                        'task_title' => $card->card_title,
                        'lead_name' => $user->full_name,
                        'project_name' => $project->project_name,
                        'url' => route('admin.projects.show', $project->project_id),
                    ]),
                    'title' => 'Task Completed',
                    'message' => "Task completed: {$card->card_title}",
                ]);
            }

            // Log history
            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $projectId,
                'action' => 'accept',
                'description' => "Submission card '{$card->card_title}' diterima oleh Team Lead. Member sekarang tersedia untuk tugas baru.",
            ]);

            DB::commit();

            return redirect()->route('lead.submissions.index')
                ->with('success', 'Submission berhasil diterima dan member sekarang tersedia untuk tugas baru');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error accepting submission: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal menerima submission']);
        }
    }

    /**
     * Approve submission (alias untuk accept)
     */
    public function approve(Request $request, Card $card)
    {
        return $this->accept($request, $card);
    }

    /**
     * Reject submission dengan alasan
     */
    public function reject(Request $request, Card $card)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10|max:1000',
        ], [
            'rejection_reason.required' => 'Alasan reject wajib diisi',
            'rejection_reason.min' => 'Alasan reject minimal 10 karakter',
            'rejection_reason.max' => 'Alasan reject maksimal 1000 karakter',
        ]);

        $user = Auth::user();

        DB::beginTransaction();
        try {
            // Load board to get project_id
            $card->load('board');
            $projectId = $card->board->project_id;

            // Validasi: pastikan user adalah team lead dan member of project
            $isMemberOfProject = DB::table('project_members')
                ->where('project_id', $projectId)
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->exists();

            if (!$isMemberOfProject) {
                return back()->withErrors(['error' => 'You are not a member of this project']);
            }

            // Update status card kembali ke pending (agar bisa di-submit ulang)
            $card->update([
                'status' => 'pending',
            ]);
            
            // PINDAHKAN CARD KEMBALI KE BOARD "IN PROGRESS"
            $inProgressBoard = \App\Models\Board::where('project_id', $projectId)
                ->where('status', 'in_progress')
                ->first();
            if ($inProgressBoard) {
                $card->update(['board_id' => $inProgressBoard->board_id]);
            }
            
            // Update assignment status kembali ke 'in_progress' untuk semua assignees
            // Agar member bisa mengerjakan ulang task ini
            $card->load('assignees');
            foreach ($card->assignees as $assignee) {
                DB::table('card_assignments')
                    ->where('card_id', $card->card_id)
                    ->where('user_id', $assignee->user_id)
                    ->update([
                        'status' => 'in_progress',
                        'completed_at' => null,
                    ]);
            }

            // Tambahkan komentar rejection
            Comment::create([
                'card_id' => $card->card_id,
                'user_id' => $user->user_id,
                'content' => "❌ **Revisi Diperlukan**\n\n" . $validated['rejection_reason'],
            ]);

            // Send notification to assignees
            $notificationService = new NotificationService();
            $notificationService->taskRejected($card, $user, $validated['rejection_reason']);

            // Log history
            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $projectId,
                'action' => 'rejected',
                'description' => "Submission card '{$card->card_title}' ditolak dan perlu revisi",
            ]);

            DB::commit();

            return redirect()->route('lead.submissions.index')
                ->with('success', 'Submission ditolak. Member akan menerima notifikasi untuk revisi.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error rejecting submission: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal menolak submission']);
        }
    }
}
