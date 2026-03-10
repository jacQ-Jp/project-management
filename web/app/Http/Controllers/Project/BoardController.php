<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\Project;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a new board for a project.
     */
    public function store(Request $request, Project $project)
    {
        $this->authorize('manage', $project); // Only leads can create boards.

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $project->boards()->create([
            'title' => $validated['title'],
            'position' => $project->boards()->max('position') + 1,
        ]);

        return back()->with('success', 'Board created successfully.');
    }

    /**
     * Show the Kanban board for a specific project.
     */
    public function showProjectBoard(Project $project)
    {
        $this->authorize('view', $project); // Check if the user can view the project.

        // Eager load relationships for performance
        $project->load([
            'boards' => fn($query) => $query->orderBy('position'),
            'boards.cards' => fn($query) => $query->orderBy('position'),
            'boards.cards.assignees:id,full_name,username',
            'members:user_id,full_name,username' // For the assignment dropdown
        ]);

        $availableMembers = $project->members;

        return view('projects.kanban', compact('project', 'availableMembers'));
    }

    /**
     * Update the order of boards in a project.
     */
    public function updateOrder(Request $request, Project $project)
    {
        $this->authorize('manage', $project);

        $validated = $request->validate([
            'board_ids' => 'required|array',
            'board_ids.*' => 'exists:boards,id',
        ]);

        foreach ($validated['board_ids'] as $index => $boardId) {
            Board::where('id', $boardId)->where('project_id', $project->id)->update(['position' => $index]);
        }

        return response()->json(['message' => 'Board order updated successfully.']);
    }

    /**
     * Update the details of a board.
     */
    public function update(Request $request, Board $board)
    {
        $this->authorize('manage', $board->project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $board->update($validated);

        return back()->with('success', 'Board updated successfully.');
    }

    /**
     * Delete a board from a project.
     */
    public function destroy(Board $board)
    {
        $this->authorize('manage', $board->project);

        // Be careful: This will also delete all cards in the board if cascading deletes are set up.
        // You might want to move cards to a default board first.
        if ($board->cards()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete a board that contains cards. Please move the cards first.']);
        }

        $board->delete();

        return back()->with('success', 'Board deleted successfully.');
    }
}
