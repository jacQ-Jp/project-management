<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Subtask;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubtaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a new subtask for a card.
     */
    public function store(Request $request, Card $card)
    {
        $this->authorize('manage', $card->project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $card->subtasks()->create([
            'title' => $validated['title'],
            'position' => $card->subtasks()->max('position') + 1,
        ]);

        return back()->with('success', 'Subtask created successfully.');
    }

    /**
     * Update the specified subtask.
     */
    public function update(Request $request, Subtask $subtask)
    {
        $this->authorize('manage', $subtask->card->project);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'is_completed' => 'sometimes|boolean',
        ]);

        $subtask->update($validated);

        return back()->with('success', 'Subtask updated successfully.');
    }

    /**
     * Remove the specified subtask.
     */
    public function destroy(Subtask $subtask)
    {
        $this->authorize('manage', $subtask->card->project);

        $subtask->delete();

        return back()->with('success', 'Subtask deleted successfully.');
    }
}