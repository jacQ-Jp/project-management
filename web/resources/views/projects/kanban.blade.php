@extends('layouts.app')

@section('title', $project->name . ' - Kanban Board')

@section('content')
<style>
    /* Kanban Board - Using Dark Theme */
    .kanban-container {
        padding: 2rem 1rem;
    }
    
    .kanban-header {
        margin-bottom: 2rem;
    }
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: all 0.2s;
        border-left: 4px solid;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .stat-card h3 {
        color: #1a1a1a;
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
    }
    
    .stat-card p {
        color: #666;
        margin: 0;
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .stat-card-total { border-left-color: #64748b; }
    .stat-card-todo { border-left-color: #6366f1; }
    .stat-card-progress { border-left-color: #3b82f6; }
    .stat-card-review { border-left-color: #f59e0b; }
    .stat-card-done { border-left-color: #10b981; }
    
    .board-column {
        background: white;
        border-radius: 16px;
        padding: 1.25rem;
        min-height: 500px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    .board-column-header {
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        border-bottom: 2px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .board-column-header h5 {
        color: #1a1a1a;
        margin: 0;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .board-column-header .badge {
        background: #e5e7eb;
        color: #374151;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .task-card {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 0.75rem;
        transition: all 0.2s;
        cursor: pointer;
    }
    
    .task-card:hover {
        background: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
        border-color: #2563eb;
    }
    
    .task-card h6 {
        color: #1a1a1a;
        margin-bottom: 0.5rem;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .task-card p {
        color: #666;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
    }
    
    .task-card small {
        color: #9ca3af;
        font-size: 0.75rem;
    }
    
    .priority-high {
        border-left: 4px solid #ef4444;
    }
    
    .priority-medium {
        border-left: 4px solid #f59e0b;
    }
    
    .priority-low {
        border-left: 4px solid #10b981;
    }
    
    .add-task-btn {
        background: #f9fafb;
        border: 2px dashed #d1d5db;
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
        color: #9ca3af;
        transition: all 0.2s;
        cursor: pointer;
        font-weight: 500;
    }
    
    .add-task-btn:hover {
        border-color: #2563eb;
        color: #2563eb;
        background: #eff6ff;
    }
    
    .btn-link {
        color: #2563eb !important;
        text-decoration: none;
        font-weight: 500;
    }
    
    .btn-link:hover {
        color: #1d4ed8 !important;
        text-decoration: underline;
    }
    
    /* Modal Light Theme - Matching Dashboard */
    .modal-dialog {
        max-width: 600px;
        margin: 1.75rem auto;
    }
    
    .modal-dialog-centered {
        display: flex;
        align-items: center;
        min-height: calc(100% - 3.5rem);
    }
    
    .modal-content {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }
    
    .modal-header {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        border-bottom: none;
        padding: 1.5rem 2rem;
    }
    
    .modal-header .modal-title {
        font-weight: 600;
        font-size: 1.25rem;
        color: white;
    }
    
    .modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.9;
    }
    
    .modal-body {
        background: white;
        padding: 2rem;
        max-height: 60vh;
        overflow-y: auto;
    }
    
    /* Fix modal scrolling on mobile */
    @media (max-height: 768px) {
        .modal-body {
            max-height: 50vh;
        }
    }
    
    .modal-footer {
        background: #f9fafb;
        padding: 1.25rem 2rem;
        border-top: 1px solid #e5e7eb;
        border-bottom-left-radius: 16px;
        border-bottom-right-radius: 16px;
        display: flex !important;
        justify-content: flex-end !important;
        gap: 0.75rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .form-control, .form-select {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0.625rem 0.875rem;
        font-size: 0.95rem;
        transition: all 0.2s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    
    /* Compact form spacing for modal */
    #addCardModal .mb-3 {
        margin-bottom: 1rem !important;
    }
    
    #addCardModal textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }
    
    .form-control, .form-select {
        background: white;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        color: #1a1a1a;
        transition: all 0.2s;
        font-size: 0.95rem;
    }
    
    .form-control:focus, .form-select:focus {
        background: white;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        color: #1a1a1a;
        outline: none;
    }
    
    .form-control::placeholder {
        color: #9ca3af;
    }
    
    .form-select option {
        background: white;
        color: #1a1a1a;
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        color: white;
        transition: all 0.2s;
        font-size: 0.95rem;
    }
    
    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    }
    
    .btn-secondary {
        background: white;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        color: #6b7280;
        transition: all 0.2s;
        font-size: 0.95rem;
    }
    
    .btn-secondary:hover {
        background: #f9fafb;
        color: #374151;
        border-color: #9ca3af;
    }
    
    /* Ensure buttons are always visible */
    .modal-footer .btn {
        min-width: 120px;
    }
    
    .modal-footer .btn i {
        font-size: 1rem;
    }
    
    .text-danger {
        color: #ef4444 !important;
    }
    
    .text-muted {
        color: #9ca3af !important;
    }
    
    small.text-muted {
        font-size: 0.75rem;
    }
    
    .badge {
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .badge-high {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .badge-medium {
        background: #fef3c7;
        color: #d97706;
    }
    
    .badge-low {
        background: #d1fae5;
        color: #059669;
    }
    
    .bi {
        font-size: 1rem;
    }
</style>

<div class="kanban-container">
    <!-- Header -->
    <div class="kanban-header">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
            <div>
                <a href="{{ route('projects.index') }}" class="btn btn-link text-decoration-none p-0 mb-2">
                    <i class="bi bi-arrow-left"></i> Back to Projects
                </a>
                <h2 class="mb-1 fw-bold" style="color: #212529;">{{ $project->name }}</h2>
                <p class="text-muted mb-0">{{ $project->description ?? 'No description' }}</p>
            </div>
            @php
            // Check if current user is team lead of this project
            $isTeamLead = $project->members()
                ->wherePivot('role', 'lead')
                ->where('project_members.user_id', Auth::id())
                ->exists();
            @endphp
            @if(Auth::user()->role === 'admin')
            <div class="badge bg-secondary px-3 py-2">
                <i class="bi bi-eye me-1"></i> Read-Only View
            </div>
            @elseif($isTeamLead)
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addBoardModal">
                    <i class="bi bi-columns"></i> Add Board
                </button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCardModal">
                    <i class="bi bi-plus-lg"></i> Add New Task
                </button>
            </div>
            @endif
        </div>
    </div>

    <!-- Project Stats -->
    @php
        // Pastikan $boards selalu ada
        $boards = $boards ?? collect();

        $totalTasks = 0;
        $todoTasks = 0;
        $inProgressTasks = 0;
        $reviewTasks = 0;
        $doneTasks = 0;

        foreach ($boards as $board) {
            $taskCount = $board->cards->count() ?? 0;
            $totalTasks += $taskCount;

            switch ($board->board_name ?? '') {
                case 'Pending':
                    $todoTasks = $taskCount;
                    break;
                case 'Accept':
                    $inProgressTasks = $taskCount;
                    break;
                case 'Reject':
                    $reviewTasks = $taskCount;
                    break;
                case 'Done':
                    $doneTasks = $taskCount;
                    break;
            }
        }

        // Total "In Progress" termasuk review
        $inProgressTotal = $inProgressTasks + $reviewTasks;
    @endphp

    <div class="row g-3 mb-4">
        <!-- Total Tasks -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card" style="border-color: #0d6efd;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Total Tasks</p>
                        <h3 class="h2 mb-0 fw-bold" style="color: #212529;">{{ $totalTasks }}</h3>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-list-task" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- To Do -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card" style="border-color: #6c757d;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">To Do</p>
                        <h3 class="h2 mb-0 fw-bold" style="color: #212529;">{{ $todoTasks }}</h3>
                    </div>
                    <div class="text-secondary">
                        <i class="bi bi-clock-history" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- In Progress -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card" style="border-color: #ffc107;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">In Progress</p>
                        <h3 class="h2 mb-0 fw-bold" style="color: #212529;">{{ $inProgressTotal }}</h3>
                    </div>
                    <div class="text-warning">
                        <i class="bi bi-lightning-charge-fill" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Done -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card" style="border-color: #198754;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Done</p>
                        <h3 class="h2 mb-0 fw-bold" style="color: #212529;">{{ $doneTasks }}</h3>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-check-circle-fill" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="row g-3">
        @foreach($boards as $board)
        <div class="col-lg-3 col-md-6">
            <div class="board-column">
                <div class="board-column-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold" style="color: #212529;">{{ $board->name }}</h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-secondary rounded-pill">{{ $board->cards->count() }}</span>
                            @if($isTeamLead)
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" onclick="editBoard({{ $board->board_id }}, '{{ $board->name }}', '{{ $board->description }}')"><i class="bi bi-pencil me-2"></i>Edit Board</a></li>
                                    @if($board->cards->count() == 0)
                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteBoard({{ $board->board_id }}, '{{ $board->name }}')"><i class="bi bi-trash me-2"></i>Delete Board</a></li>
                                    @endif
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Cards Container -->
                <div class="cards-container">
                    @forelse($board->cards as $card)
                    <div class="task-card priority-{{ strtolower($card->priority) }}" data-bs-toggle="modal" data-bs-target="#cardDetailModal{{ $card->id }}">
                        <h6 class="mb-2 fw-semibold" style="color: #212529;">{{ $card->title }}</h6>
                        
                        @if($card->description)
                        <p class="text-muted small mb-2" style="font-size: 0.85rem;">{{ Str::limit($card->description, 60) }}</p>
                        @endif

                        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mt-3">
                            <!-- Priority Badge -->
                            @if($card->priority === 'High')
                                <span class="badge bg-danger">High</span>
                            @elseif($card->priority === 'Medium')
                                <span class="badge bg-warning text-dark">Medium</span>
                            @else
                                <span class="badge bg-secondary">Low</span>
                            @endif

                            <!-- Assigned Users -->
                            @if($card->assignees && $card->assignees->count() > 0)
                            <div class="d-flex align-items-center">
                                @foreach($card->assignees->take(3) as $assignee)
                                <div class="avatar-sm" title="{{ $assignee->name }}">
                                    {{ strtoupper(substr($assignee->name, 0, 1)) }}
                                </div>
                                @endforeach
                                @if($card->assignees->count() > 3)
                                <span class="badge bg-light text-dark ms-1">+{{ $card->assignees->count() - 3 }}</span>
                                @endif
                            </div>
                            @endif
                        </div>

                        <!-- Due Date & Hours -->
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            @if($card->due_date)
                            <div class="text-muted" style="font-size: 0.75rem;">
                                <i class="bi bi-calendar3"></i>
                                {{ \Carbon\Carbon::parse($card->due_date)->format('d M') }}
                            </div>
                            @else
                            <div></div>
                            @endif

                            @if($card->estimated_hours || $card->actual_hours)
                            <div class="text-muted" style="font-size: 0.75rem;">
                                <i class="bi bi-clock"></i>
                                {{ $card->actual_hours ?? 0 }}/{{ $card->estimated_hours ?? 0 }}h
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="small mt-2">No tasks yet</p>
                    </div>
                    @endforelse

                    <!-- Add Task Button (Inside Column) - Only for Team Lead -->
                    @if($isTeamLead)
                    <button type="button" class="add-task-btn w-100" data-bs-toggle="modal" data-bs-target="#addCardModal" onclick="setDefaultBoard({{ $board->board_id }})">
                        <i class="bi bi-plus-lg"></i> Add Task
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Add Card Modal -->
<div class="modal fade" id="addCardModal" tabindex="-1" aria-labelledby="addCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCardModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Add New Task
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @php
    $firstBoardId = $boards->first()?->board_id;
@endphp

    @if($firstBoardId)
        <form method="POST" action="{{ route('cards.store', ['board' => $firstBoardId]) }}" id="addCardForm">
    @else
        <p class="text-muted">No boards available. Please create a board first.</p>
    @endif
                @csrf
                <div class="modal-body" style="padding-bottom: 1rem;">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-kanban me-1"></i>Board
                        </label>
                        <select name="board_id" class="form-select" required onchange="updateFormAction(this.value)">
                            @foreach($boards as $board)
                            <option value="{{ $board->board_id }}">{{ $board->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-card-text me-1"></i>Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" class="form-control" placeholder="Enter task title" required maxlength="255">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-text-paragraph me-1"></i>Description
                        </label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Describe the task in detail..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-flag me-1"></i>Priority <span class="text-danger">*</span>
                        </label>
                        <select name="priority" class="form-select" required>
                            <option value="Low">🟢 Low</option>
                            <option value="Medium" selected>🟡 Medium</option>
                            <option value="High">🔴 High</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="bi bi-calendar-event me-1"></i>Due Date
                            </label>
                            <input type="date" name="due_date" class="form-control" min="{{ date('Y-m-d') }}">
                            <small class="text-muted">Optional</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="bi bi-clock me-1"></i>Estimated Hours
                            </label>
                            <input type="number" name="estimated_hours" class="form-control" step="0.5" min="0" max="999" placeholder="0.0">
                            <small class="text-muted">Optional</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Create Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Board Modal -->
<div class="modal fade" id="addBoardModal" tabindex="-1" aria-labelledby="addBoardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addBoardModalLabel">
                    <i class="bi bi-columns me-2"></i>Add New Board
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('projects.boards.store', $project) }}" id="addBoardForm">
                @csrf
                <div class="modal-body" style="padding-bottom: 1rem;">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-kanban me-1"></i>Board Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" class="form-control" placeholder="Enter board name" required maxlength="255">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-text-paragraph me-1"></i>Description
                        </label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Describe the board's purpose..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Create Board
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Board Modal -->
<div class="modal fade" id="editBoardModal" tabindex="-1" aria-labelledby="editBoardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editBoardModalLabel">
                    <i class="bi bi-pencil me-2"></i>Edit Board
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="" id="editBoardForm">
                @csrf
                @method('PUT')
                <div class="modal-body" style="padding-bottom: 1rem;">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-kanban me-1"></i>Board Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" class="form-control" id="editBoardTitle" placeholder="Enter board name" required maxlength="255">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-text-paragraph me-1"></i>Description
                        </label>
                        <textarea name="description" class="form-control" id="editBoardDescription" rows="3" placeholder="Describe the board's purpose..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Update Board
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Card Detail Modals -->
@foreach($boards as $board)
    @foreach($board->cards as $card)
    <div class="modal fade" id="cardDetailModal{{ $card->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $card->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="fw-bold mb-2">Description</h6>
                            <p class="text-muted">{{ $card->description ?? 'No description provided' }}</p>

                            <hr>

                            <h6 class="fw-bold mb-3">Comments ({{ $card->comments ? $card->comments->count() : 0 }})</h6>
                            @if($card->comments && $card->comments->count() > 0)
                                @foreach($card->comments as $comment)
                                <div class="mb-3 pb-3 border-bottom">
                                    <div class="d-flex align-items-center mb-2">
                                        <strong>{{ $comment->user->name }}</strong>
                                        <small class="text-muted ms-2">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0">{{ $comment->comment }}</p>
                                </div>
                                @endforeach
                            @else
                                <p class="text-muted">No comments yet</p>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-3">Task Details</h6>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Board</small>
                                        <span class="badge bg-primary">{{ $board->name }}</span>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Priority</small>
                                        @if($card->priority === 'High')
                                            <span class="badge bg-danger">High</span>
                                        @elseif($card->priority === 'Medium')
                                            <span class="badge bg-warning text-dark">Medium</span>
                                        @else
                                            <span class="badge bg-secondary">Low</span>
                                        @endif
                                    </div>

                                    @if($card->due_date)
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Due Date</small>
                                        <span>{{ \Carbon\Carbon::parse($card->due_date)->format('d M Y') }}</span>
                                    </div>
                                    @endif

                                    @if($card->estimated_hours)
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Estimated Hours</small>
                                        <span>{{ $card->estimated_hours }}h</span>
                                    </div>
                                    @endif

                                    @if($card->assignees && $card->assignees->count() > 0)
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-2">Assigned To</small>
                                        @foreach($card->assignees as $assignee)
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="avatar-sm me-2">
                                                {{ strtoupper(substr($assignee->name, 0, 1)) }}
                                            </div>
                                            <span>{{ $assignee->name }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                            </div>

                            @if($isTeamLead)
                            <div class="mt-3">
                                <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editCardModal{{ $card->id }}" 
                                        data-bs-dismiss="modal">
                                    <i class="bi bi-pencil"></i> Edit Task
                                </button>
                                <form action="{{ route('cards.destroy', $card->card_id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="bi bi-trash"></i> Delete Task
                                    </button>
                                </form>
                            </div>
                            @elseif(Auth::user()->role === 'admin')
                            <div class="mt-3">
                                <div class="alert alert-info small mb-0">
                                    <i class="bi bi-info-circle me-1"></i> Admin memiliki akses read-only. Hanya Team Lead yang dapat mengedit task.
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endforeach

<!-- Edit Card Modals -->
@foreach($boards as $board)
    @foreach($board->cards as $card)
    <div class="modal fade" id="editCardModal{{ $card->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>Edit Task
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('cards.update', $card->card_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body" style="padding-bottom: 1rem;">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-kanban me-1"></i>Board
                            </label>
                            <select name="board_id" class="form-select" required>
                                @foreach($boards as $b)
                                <option value="{{ $b->board_id }}" {{ $card->board_id == $b->board_id ? 'selected' : '' }}>
                                    {{ $b->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-card-text me-1"></i>Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" class="form-control" value="{{ $card->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-file-text me-1"></i>Description
                            </label>
                            <textarea name="description" class="form-control" rows="4">{{ $card->description }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-flag me-1"></i>Priority <span class="text-danger">*</span>
                                </label>
                                <select name="priority" class="form-select" required>
                                    <option value="low" {{ strtolower($card->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ strtolower($card->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ strtolower($card->priority) == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-clipboard-check me-1"></i>Status
                                </label>
                                <select name="status" class="form-select">
                                    <option value="To Do" {{ $card->status == 'To Do' ? 'selected' : '' }}>To Do</option>
                                    <option value="In Progress" {{ $card->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Review" {{ $card->status == 'Review' ? 'selected' : '' }}>Review</option>
                                    <option value="Done" {{ $card->status == 'Done' ? 'selected' : '' }}>Done</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-calendar-event me-1"></i>Due Date
                                </label>
                                <input type="date" name="due_date" class="form-control" 
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ $card->due_date ? \Carbon\Carbon::parse($card->due_date)->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-clock me-1"></i>Estimated Hours
                                </label>
                                <input type="number" name="estimated_hours" class="form-control" 
                                       step="0.5" min="0" value="{{ $card->estimated_hours }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #e5e7eb; padding: 1rem 1.5rem; background-color: #f9fafb;">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Update Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
@endforeach

<script>
function updateFormAction(boardId) {
    const form = document.getElementById('addCardForm');
    // Fix: Use correct route without /projects/{id} prefix
    form.action = "{{ url('boards') }}/" + boardId + "/cards";
}

function setDefaultBoard(boardId) {
    const select = document.querySelector('#addCardModal select[name="board_id"]');
    if (select) {
        select.value = boardId;
        updateFormAction(boardId);
    }
}

// Set initial board on modal open
document.addEventListener('DOMContentLoaded', function() {
    const addCardModal = document.getElementById('addCardModal');
    if (addCardModal) {
        addCardModal.addEventListener('show.bs.modal', function () {
            const select = document.querySelector('#addCardModal select[name="board_id"]');
            if (select) {
                updateFormAction(select.value);
            }
        });
    }
});
</script>
@endsection
