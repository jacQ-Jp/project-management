<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CalendarController extends Controller
{
    /**
     * Tampilkan kalender dengan cards yang punya deadline
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = $user->role;

        // Cleanup expired sessions
        $this->cleanupSessions();

        if ($role === 'admin') {
            // Admin lihat semua cards
            $cards = Card::whereNotNull('due_date')
                ->with('board.project', 'assignees')
                ->get();
        } else {
            // Member/Lead lihat cards yang di-assign ke dia atau project yang dia terlibat
            $cards = Card::whereNotNull('due_date')
                ->where(function($query) use ($user) {
                    $query->whereHas('assignees', function($q) use ($user) {
                        $q->where('users.user_id', $user->user_id);
                    })
                    ->orWhereHas('board.project.members', function($q) use ($user) {
                        $q->where('users.user_id', $user->user_id);
                    });
                })
                ->with('board.project', 'assignees')
                ->get();
        }

        // Format untuk FullCalendar
        $events = $cards->map(function($card) {
            return [
                'id' => $card->card_id,
                'title' => $card->card_title,
                'start' => $card->due_date,
                'description' => $card->description,
                'project' => $card->board->project->project_name ?? 'N/A',
                'status' => $card->status,
                'priority' => $card->priority,
                'backgroundColor' => $this->getColorByStatus($card->status),
                'borderColor' => $this->getColorByPriority($card->priority),
            ];
        });

        return view('calendar.index', compact('events'));
    }

    /**
     * Tambah komentar di kalender untuk tanggal tertentu
     */
    public function addComment(Request $request)
    {
        $validated = $request->validate([
            'card_id' => 'required|exists:cards,card_id',
            'content' => 'required|string|max:1000',
            'comment_date' => 'required|date',
        ]);

        $comment = Comment::create([
            'card_id' => $validated['card_id'],
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'comment_type' => 'card',
            'created_at' => $validated['comment_date'],
        ]);

        return response()->json([
            'success' => true,
            'comment' => $comment->load('user')
        ]);
    }

    /**
     * Get card details untuk modal
     */
    public function getCardDetails($id)
    {
        $card = Card::with('board.project', 'assignees', 'comments.user', 'timeLogs')
            ->findOrFail($id);

        return response()->json($card);
    }

    /**
     * Cleanup expired sessions
     */
    private function cleanupSessions()
    {
        // Note: sessions table tidak ada di database ini
        // Uncomment jika sudah ada tabel sessions
        // DB::table('sessions')
        //     ->where('last_activity', '<', now()->subHours(24)->timestamp)
        //     ->delete();

        // Cleanup orphaned time logs (started tapi tidak stopped > 24 jam)
        DB::table('time_logs')
            ->whereNull('stopped_at')
            ->where('started_at', '<', now()->subHours(24))
            ->delete();

        \Log::info('Session cleanup completed');
    }

    private function getColorByStatus($status)
    {
        return match($status) {
            'pending' => '#f59e0b',
            'accept' => '#10b981',
            'reject' => '#ef4444',
            default => '#6b7280'
        };
    }

    private function getColorByPriority($priority)
    {
        return match($priority) {
            'high' => '#dc2626',
            'medium' => '#f59e0b',
            'low' => '#10b981',
            default => '#6b7280'
        };
    }
}
