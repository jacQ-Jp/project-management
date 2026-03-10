<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ApiProjectController extends Controller
{
    /**
     * Get all projects (filter by role)
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            // Admin: semua project
            if ($user->role === 'admin') {
                $projects = Project::with(['members', 'boards.cards'])->get();
            } 
            // Team Lead: project yang dia lead
            elseif ($user->role === 'lead') {
                $projects = Project::whereHas('members', fn($q) => $q->where('user_id', $user->id))
                    ->with(['members', 'boards.cards'])
                    ->get();
            }
            // User umum: hanya public projects
            elseif ($user->role === 'user') {
                $projects = Project::where('type', 'public')
                    ->with(['lead:id,name,email', 'boards.cards'])
                    ->withCount([
                        'cards as total_cards',
                        'cards as done_cards' => fn($q) => $q->where('status', 'Done'),
                    ])
                    ->get()
                    ->map(function ($project) {
                        return [
                            'id' => $project->id,
                            'name' => $project->name,
                            'description' => $project->description,
                            'type' => $project->type,
                            'start_date' => $project->start_date,
                            'end_date' => $project->end_date,
                            'lead' => $project->lead ? [
                                'id' => $project->lead->id,
                                'name' => $project->lead->name,
                                'email' => $project->lead->email,
                            ] : null,
                            'progress' => $project->total_cards > 0 
                                ? round(($project->done_cards / $project->total_cards) * 100, 1) 
                                : 0,
                            'total_cards' => $project->total_cards,
                            'done_cards' => $project->done_cards,
                            'created_at' => $project->created_at->toIso8601String(),
                        ];
                    });
            }
            // Developer/Designer: project dimana mereka punya task
            else {
                $projects = Project::whereHas('boards.cards.assignments', fn($q) => $q->where('user_id', $user->id))
                    ->with(['members', 'boards.cards'])
                    ->get();
            }

            return response()->json([
                'success' => true,
                'projects' => $projects,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get projects: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single project detail
     */
    public function show(Request $request, $id)
    {
        try {
            $user = $request->user();
            
            // Find project
            $project = Project::with(['lead', 'members', 'boards.cards.assignees'])->findOrFail($id);
            
            // Calculate progress
            $totalCards = 0;
            $doneCards = 0;
            
            foreach ($project->boards as $board) {
                $totalCards += $board->cards->count();
                $doneCards += $board->cards->where('status', 'Done')->count();
            }
            
            $progress = $totalCards > 0 ? round(($doneCards / $totalCards) * 100, 1) : 0;
            
            // Format boards data
            $boards = [];
            foreach ($project->boards as $board) {
                $cards = [];
                foreach ($board->cards as $card) {
                    $assignees = [];
                    foreach ($card->assignees as $assignee) {
                        $assignees[] = [
                            'id' => $assignee->id,
                            'name' => $assignee->name,
                        ];
                    }
                    
                    $cards[] = [
                        'id' => $card->id,
                        'title' => $card->title,
                        'description' => $card->description,
                        'status' => $card->status,
                        'priority' => $card->priority,
                        'due_date' => $card->due_date,
                        'assignees' => $assignees,
                    ];
                }
                
                $boards[] = [
                    'board_id' => $board->board_id,
                    'name' => $board->name,
                    'cards' => $cards,
                ];
            }
            
            // Format members
            $members = [];
            foreach ($project->members as $member) {
                $members[] = [
                    'id' => $member->id,
                    'name' => $member->name,
                    'email' => $member->email,
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $project->id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'type' => $project->type,
                    'start_date' => $project->start_date,
                    'end_date' => $project->end_date,
                    'progress' => $progress,
                    'lead' => $project->lead ? [
                        'id' => $project->lead->id,
                        'name' => $project->lead->name,
                        'email' => $project->lead->email,
                    ] : null,
                    'members' => $members,
                    'boards' => $boards,
                    'stats' => [
                        'total_cards' => $totalCards,
                        'done_cards' => $doneCards,
                    ],
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get project: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create new project (Admin & Team Lead only)
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $project = Project::create($validated);

            // Auto-add creator sebagai member
            $project->members()->attach($request->user()->id);

            return response()->json([
                'success' => true,
                'message' => 'Project created successfully',
                'project' => $project->load('members'),
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create project: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update project (Admin & Team Lead only)
     */
    public function update(Request $request, Project $project)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $project->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Project updated successfully',
                'project' => $project->fresh()->load('members'),
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update project: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete project (Admin only)
     */
    public function destroy(Project $project)
    {
        try {
            $project->delete();

            return response()->json([
                'success' => true,
                'message' => 'Project deleted successfully',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete project: ' . $e->getMessage(),
            ], 500);
        }
    }
}
