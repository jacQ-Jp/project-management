@extends('layouts.app')

@section('title', $project->name . ' - Project Details')

@section('content')
<div class="container-fluid px-4">
    <!-- Header with Back Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                <i class="bi bi-arrow-left"></i> Back to Projects
            </a>
            <h1 class="h2 mb-0">{{ $project->name }}</h1>
        </div>
        @if(in_array(Auth::user()->role, ['admin', 'lead']))
        <div>
            <a href="{{ route('projects.kanban', $project) }}" class="btn btn-primary">
                <i class="bi bi-kanban"></i> View Kanban Board
            </a>
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> Edit Project
            </a>
        </div>
        @endif
    </div>

    <!-- Project Information Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Project Information</h5>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Description</label>
                        <p class="mb-0">{{ $project->description ?? 'No description provided' }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Status</label>
                            <p class="mb-0">
                                @if($project->status === 'planning')
                                    <span class="badge bg-secondary">Planning</span>
                                @elseif($project->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($project->status === 'on_hold')
                                    <span class="badge bg-warning">On Hold</span>
                                @else
                                    <span class="badge bg-dark">Completed</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Created At</label>
                            <p class="mb-0">{{ $project->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    @if($project->start_date || $project->end_date)
                    <div class="row">
                        @if($project->start_date)
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Start Date</label>
                            <p class="mb-0">{{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}</p>
                        </div>
                        @endif
                        @if($project->end_date)
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">End Date</label>
                            <p class="mb-0">{{ \Carbon\Carbon::parse($project->end_date)->format('d M Y') }}</p>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tasks/Cards Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tasks</h5>
                    @if(in_array(Auth::user()->role, ['admin', 'lead']))
                    <a href="{{ route('projects.kanban', $project) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg"></i> Add Task
                    </a>
                    @endif
                </div>
                <div class="card-body">
                    @if($project->cards && $project->cards->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Priority</th>
                                    <th>Assigned To</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($project->cards as $card)
                                <tr>
                                    <td>
                                        <strong>{{ $card->title }}</strong>
                                        @if($card->description)
                                        <br><small class="text-muted">{{ Str::limit($card->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($card->priority === 'High')
                                            <span class="badge bg-danger">High</span>
                                        @elseif($card->priority === 'Medium')
                                            <span class="badge bg-warning">Medium</span>
                                        @else
                                            <span class="badge bg-secondary">Low</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($card->assignments && $card->assignments->count() > 0)
                                            @foreach($card->assignments->take(3) as $assignment)
                                                <span class="badge bg-info text-dark me-1">{{ $assignment->user->name }}</span>
                                            @endforeach
                                            @if($card->assignments->count() > 3)
                                                <span class="badge bg-secondary">+{{ $card->assignments->count() - 3 }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Unassigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($card->due_date)
                                            {{ \Carbon\Carbon::parse($card->due_date)->format('d M Y') }}
                                        @else
                                            <span class="text-muted">No due date</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($card->board)
                                            <span class="badge bg-primary">{{ $card->board->name }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">No tasks yet</p>
                        @if(in_array(Auth::user()->role, ['admin', 'lead']))
                        <a href="{{ route('projects.kanban', $project) }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Create First Task
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Team Members Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Team Members</h5>
                </div>
                <div class="card-body">
                    @if($project->members && $project->members->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($project->members as $member)
                        <div class="list-group-item px-0 d-flex align-items-center">
                            <div class="avatar-circle me-3">
                                {{ strtoupper(substr($member->name, 0, 2)) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $member->name }}</div>
                                <small class="text-muted">{{ ucfirst($member->role) }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted mb-0">No team members assigned yet</p>
                    @endif
                </div>
            </div>

            <!-- Project Statistics Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Total Tasks</small>
                            <strong>{{ $project->total_cards ?? 0 }}</strong>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>To Do</small>
                            <span class="badge bg-secondary">{{ $project->todo_cards ?? 0 }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>In Progress</small>
                            <span class="badge bg-warning">{{ $project->in_progress_cards ?? 0 }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Review</small>
                            <span class="badge bg-info">{{ $project->review_cards ?? 0 }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Done</small>
                            <span class="badge bg-success">{{ $project->done_cards ?? 0 }}</span>
                        </div>
                    </div>
                    
                    @if(($project->total_cards ?? 0) > 0)
                    <div class="mt-3">
                        <small class="text-muted">Completion Rate</small>
                        <div class="progress mt-1" style="height: 20px;">
                            @php
                                $completionRate = round((($project->done_cards ?? 0) / $project->total_cards) * 100);
                            @endphp
                            <div class="progress-bar bg-success" role="progressbar" 
                                style="width: {{ $completionRate }}%"
                                aria-valuenow="{{ $completionRate }}" 
                                aria-valuemin="0" aria-valuemax="100">
                                {{ $completionRate }}%
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
