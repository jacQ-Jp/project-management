<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Card;
use App\Models\Project;
use App\Models\HistoryLog;

class LeadReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Halaman Review Proyek untuk Team Lead
     * Menampilkan semua card yang statusnya "Review" dari proyek yang dipimpin
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Pastikan user adalah team lead
        $leadProjectIds = DB::table('project_members')
            ->where('user_id', $user->user_id)
            ->where('role', 'lead')
            ->pluck('project_id')
            ->toArray();
        
        if (empty($leadProjectIds)) {
            abort(403, 'Anda bukan Team Lead di proyek manapun.');
        }
        
        // Get projects yang dipimpin
        $projects = Project::whereIn('project_id', $leadProjectIds)->get();
        
        // Filter by project if selected
        $selectedProjectId = $request->input('project_id');
        
        // Get cards yang statusnya "Review" dari proyek yang dipimpin
        $query = Card::with(['board.project', 'assignments.user', 'creator'])
            ->whereHas('board', function($q) use ($leadProjectIds) {
                $q->whereIn('project_id', $leadProjectIds);
            })
            ->where('status', 'Review');
        
        if ($selectedProjectId) {
            $query->whereHas('board', function($q) use ($selectedProjectId) {
                $q->where('project_id', $selectedProjectId);
            });
        }
        
        $reviewCards = $query->orderBy('created_at', 'desc')->get();
        
        // Group cards by project
        $cardsByProject = $reviewCards->groupBy(function($card) {
            return $card->board->project->project_name;
        });
        
        return view('lead.review.index', compact('cardsByProject', 'projects', 'selectedProjectId'));
    }
    
    /**
     * Accept card (approve task)
     */
    public function accept(Request $request, $cardId)
    {
        $user = Auth::user();
        $card = Card::findOrFail($cardId);
        
        // Verify user adalah lead dari proyek ini
        $isLead = DB::table('project_members')
            ->where('user_id', $user->user_id)
            ->where('project_id', $card->board->project_id)
            ->where('role', 'lead')
            ->exists();
        
        if (!$isLead) {
            return back()->with('error', 'Anda tidak memiliki akses untuk review card ini.');
        }
        
        // Update status card menjadi "Done"
        $card->update(['status' => 'Done']);
        
        // Log activity
        HistoryLog::create([
            'user_id' => $user->user_id,
            'project_id' => $card->board->project_id,
            'action' => 'accept',
            'model_type' => 'App\\Models\\Card',
            'model_id' => $card->card_id,
            'description' => "{$user->full_name} menyetujui card: {$card->title}"
        ]);
        
        return back()->with('success', "Card '{$card->title}' telah disetujui.");
    }
    
    /**
     * Reject card
     */
    public function reject(Request $request, $cardId)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);
        
        $user = Auth::user();
        $card = Card::findOrFail($cardId);
        
        // Verify user adalah lead dari proyek ini
        $isLead = DB::table('project_members')
            ->where('user_id', $user->user_id)
            ->where('project_id', $card->board->project_id)
            ->where('role', 'lead')
            ->exists();
        
        if (!$isLead) {
            return back()->with('error', 'Anda tidak memiliki akses untuk review card ini.');
        }
        
        // Update status card kembali ke "In Progress"
        $card->update(['status' => 'In Progress']);
        
        // Log activity dengan alasan rejection
        HistoryLog::create([
            'user_id' => $user->user_id,
            'project_id' => $card->board->project_id,
            'action' => 'rejected',
            'model_type' => 'App\\Models\\Card',
            'model_id' => $card->card_id,
            'description' => "{$user->full_name} menolak card: {$card->title}. Alasan: {$request->reason}"
        ]);
        
        return back()->with('success', "Card '{$card->title}' telah ditolak dan dikembalikan ke In Progress.");
    }
}
