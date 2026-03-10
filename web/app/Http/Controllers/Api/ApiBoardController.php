<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Board;

class ApiBoardController extends Controller
{
    public function index()
    {
        $boards = Board::with('projects')->get();

        return response()->json([
            'success' => true,
            'boards' => $boards,
        ]);
    }

    public function show(Board $board)
    {
        return response()->json([
            'success' => true,
            'board' => $board->load('projects', 'cards'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $board = Board::create($validated);

        return response()->json([
            'success' => true,
            'board' => $board,
        ], 201);
    }

    public function update(Request $request, Board $board)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
        ]);

        $board->update($validated);

        return response()->json([
            'success' => true,
            'board' => $board,
        ]);
    }

    public function destroy(Board $board)
    {
        $board->delete();

        return response()->json([
            'success' => true,
            'message' => 'Board deleted successfully',
        ]);
    }
}
