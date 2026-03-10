<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Board;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    /**
     * Tampilkan halaman Tugas Selesai untuk Developer/Designer
     * Menampilkan card yang sudah selesai dengan semua approval status (pending, accept, reject)
     */
    public function completed()
    {
        $user = Auth::user();

        // Ambil semua card yang assigned ke user ini dengan status pending/accept/reject
        $cards = Card::whereHas('assignees', function ($query) use ($user) {
            $query->where('users.user_id', $user->user_id);
        })
        ->whereIn('status', [Card::STATUS_PENDING, Card::STATUS_ACCEPT, Card::STATUS_REJECT])
        ->with([
            'board.project',
            'assignees',
            'comments'
        ])
        ->orderBy('updated_at', 'desc')
        ->paginate(15);

        return view('submissions.completed', compact('cards'));
    }




}
