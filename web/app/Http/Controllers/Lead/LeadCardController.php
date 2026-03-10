<?php

namespace App\Http\Controllers\Lead;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Board;
use App\Models\Project;
use App\Models\HistoryLog;
use Illuminate\Support\Facades\Auth;

class LeadCardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Form buat card baru
     */
    public function create(Board $board)
    {
        $user = Auth::user();

        // Validasi lead
        $isLead = DB::table('project_members')
            ->where('project_id', $board->project_id)
            ->where('user_id', $user->user_id)
            ->where('role', 'lead')
            ->exists();

        if (!$isLead) {
            abort(403, 'Anda bukan team lead dari proyek ini.');
        }

        // Ambil member non-lead
        $members = $board->project->members()
            ->wherePivot('role', '!=', 'lead')
            ->get();

        return view('lead.cards.create', compact('board', 'members'));
    }

    
    //Simpan card baru
    public function store(Request $request, Board $board)
    {
        $validated = $request->validate([
            'card_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:Low,Medium,High',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'assigned_users' => 'required|array|min:1',
            'assigned_users.*' => 'exists:users,user_id',
            'user_roles' => 'required|array',
            'user_roles.*' => 'in:developer,designer',
        ], [
            'assigned_users.required' => 'Pilih minimal satu member untuk ditugaskan',
            'user_roles.required' => 'Tentukan role untuk setiap member',
        ]);

        $user = Auth::user();

        DB::beginTransaction();
        try {
            // Validasi lead
            $isLead = DB::table('project_members')
                ->where('project_id', $board->project_id)
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->exists();

            if (!$isLead) {
                return back()->withErrors(['error' => 'Anda tidak memiliki akses untuk membuat card']);
            }

            // Buat card
            $card = Card::create([
                'board_id' => $board->board_id,
                'card_title' => $validated['card_title'],
                'description' => $validated['description'] ?? null,
                'status' => Card::STATUS_TODO,
                'priority' => $validated['priority'],
                'due_date' => $validated['due_date'] ?? null,
                'estimated_hours' => $validated['estimated_hours'] ?? null,
            ]);

            // Assign users
            foreach ($validated['assigned_users'] as $userId) {
                $memberRole = $validated['user_roles'][$userId] ?? 'developer';

                // Update role di project
                DB::table('project_members')
                    ->where('project_id', $board->project_id)
                    ->where('user_id', $userId)
                    ->update(['role' => $memberRole]);

                // Insert assignment
                DB::table('card_assignments')->insert([
                    'card_id' => $card->card_id,
                    'user_id' => $userId,
                    'assignment_status' => 'assigned',
                    'assigned_at' => now(),
                ]);
            }

            // History
            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $board->project_id,
                'model_type' => 'Card',
                'model_id' => $card->card_id,
                'action' => 'created',
                'description' => "Card '{$card->card_title}' dibuat dan ditugaskan ke " . count($validated['assigned_users']) . " member",
            ]);

            DB::commit();

            return redirect()
                ->route('lead.projects.show', $board->project_id)
                ->with('success', 'Card berhasil dibuat dan ditugaskan');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating card: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal membuat card'])->withInput();
        }
    }

    /**
     * Update card
     */
    public function update(Request $request, Card $card)
    {
        $validated = $request->validate([
            'card_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:Low,Medium,High',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'assigned_users' => 'nullable|array',
            'assigned_users.*' => 'exists:users,user_id',
            'user_roles' => 'nullable|array',
            'user_roles.*' => 'in:developer,designer',
        ]);

        $user = Auth::user();

        DB::beginTransaction();
        try {
            // Validasi lead
            $isLead = DB::table('project_members')
                ->where('project_id', $card->board->project_id)
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->exists();

            if (!$isLead) {
                return back()->withErrors(['error' => 'Anda tidak memiliki akses untuk mengubah card ini']);
            }

            // Update card
            $card->update([
                'card_title' => $validated['card_title'],
                'description' => $validated['description'] ?? null,
                'priority' => $validated['priority'],
                'due_date' => $validated['due_date'] ?? null,
                'estimated_hours' => $validated['estimated_hours'] ?? null,
            ]);

            // Update assignment
            if (!empty($validated['assigned_users'])) {
                DB::table('card_assignments')->where('card_id', $card->card_id)->delete();

                foreach ($validated['assigned_users'] as $userId) {
                    $memberRole = $validated['user_roles'][$userId] ?? 'developer';

                    DB::table('project_members')
                        ->where('project_id', $card->board->project_id)
                        ->where('user_id', $userId)
                        ->update(['role' => $memberRole]);

                    DB::table('card_assignments')->insert([
                        'card_id' => $card->card_id,
                        'user_id' => $userId,
                        'assignment_status' => 'assigned',
                        'assigned_at' => now(),
                    ]);
                }
            }

            // History
            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $card->board->project_id,
                'model_type' => 'Card',
                'model_id' => $card->card_id,
                'action' => 'updated',
                'description' => "Card '{$card->card_title}' diperbarui",
            ]);

            DB::commit();

            return back()->with('success', 'Card berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error updating card: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal mengubah card']);
        }
    }

    /**
     * Hapus card
     */
    public function destroy(Card $card)
    {
        $user = Auth::user();

        DB::beginTransaction();
        try {
            // Validasi lead
            $isLead = DB::table('project_members')
                ->where('project_id', $card->board->project_id)
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->exists();

            if (!$isLead) {
                return back()->withErrors(['error' => 'Anda tidak memiliki akses untuk menghapus card ini']);
            }

            $title = $card->card_title;

            $card->delete();

            // History
            HistoryLog::create([
                'user_id' => $user->user_id,
                'project_id' => $card->board->project_id,
                'model_type' => 'Card',
                'model_id' => $card->card_id,
                'action' => 'deleted',
                'description' => "Card '{$title}' dihapus",
            ]);

            DB::commit();

            return back()->with('success', "Card '{$title}' berhasil dihapus");
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error deleting card: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal menghapus card']);
        }
    }
}
