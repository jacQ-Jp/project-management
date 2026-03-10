@extends('layouts.app')

@section('title', $project->project_name . ' - Boards')
@section('subtitle', 'Manage your project boards and tasks')

@section('content')
<div class="space-y-6">
    <!-- Project Header -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">{{ $project->project_name }}</h1>
                <p class="mt-2 opacity-90">Manage your project boards and tasks</p>
            </div>
            <div class="text-right">
                <div class="text-sm opacity-75">Total Boards</div>
                <div class="text-4xl font-bold">{{ $project->boards->count() }}</div>
            </div>
        </div>
    </div>

    <!-- Add New Card Button -->
    <div class="flex justify-end">
        <button onclick="openAddCardModal()" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all inline-flex items-center gap-2">
            <i class="fas fa-plus"></i>
            <span>Add New Card</span>
        </button>
    </div>

    <!-- Kanban Board -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($project->boards as $board)
        <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
            <!-- Board Header -->
            <div class="p-4 border-b border-gray-700 bg-gray-900">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white">{{ $board->board_name }}</h3>
                    <span class="px-3 py-1 text-sm font-bold bg-purple-600/20 text-purple-400 rounded-full">
                        {{ $board->cards->count() }} cards
                    </span>
                </div>
                @if($board->description)
                <p class="text-sm text-gray-400 mt-2">{{ $board->description }}</p>
                @endif
            </div>

            <!-- Cards List -->
            <div class="p-4 space-y-3 min-h-[400px] max-h-[600px] overflow-y-auto">
                @forelse($board->cards as $card)
                <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 hover:border-purple-500 transition-all cursor-pointer"
                     onclick="openCardDetail({{ $card->card_id }})">
                    <!-- Priority Badge -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-1 text-xs font-semibold rounded
                            @if($card->priority === 'high') bg-red-500/20 text-red-400
                            @elseif($card->priority === 'medium') bg-yellow-500/20 text-yellow-400
                            @else bg-green-500/20 text-green-400
                            @endif">
                            {{ ucfirst($card->priority) }}
                        </span>
                        
                        <!-- Status Badge -->
                        @if($card->status)
                        <span class="px-2 py-1 text-xs font-semibold rounded
                            @if($card->status === 'accept') bg-green-500/20 text-green-400
                            @elseif($card->status === 'reject') bg-red-500/20 text-red-400
                            @else bg-yellow-500/20 text-yellow-400
                            @endif">
                            {{ ucfirst($card->status) }}
                        </span>
                        @endif
                    </div>

                    <!-- Card Title -->
                    <h4 class="text-white font-semibold mb-2">{{ $card->card_title }}</h4>

                    <!-- Card Description -->
                    @if($card->description)
                    <p class="text-sm text-gray-400 mb-3 line-clamp-2">{{ $card->description }}</p>
                    @endif

                    <!-- Assigned Users -->
                    @if($card->assignees && $card->assignees->count() > 0)
                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex -space-x-2">
                            @foreach($card->assignees->take(3) as $assignee)
                            @php
                                $assigneeRole = strtolower($assignee->pivot->role ?? 'member');
                                $bgColor = $assigneeRole === 'developer' ? 'from-blue-500 to-cyan-600' : 'from-purple-500 to-pink-600';
                            @endphp
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br {{ $bgColor }} flex items-center justify-center text-white text-xs font-bold border-2 border-gray-900"
                                 title="{{ $assignee->full_name }} ({{ ucfirst($assigneeRole) }})">
                                {{ strtoupper(substr($assignee->full_name, 0, 2)) }}
                            </div>
                            @endforeach
                            @if($card->assignees->count() > 3)
                            <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-white text-xs font-bold border-2 border-gray-900">
                                +{{ $card->assignees->count() - 3 }}
                            </div>
                            @endif
                        </div>
                        <span class="text-xs text-gray-400">
                            {{ $card->assignees->pluck('full_name')->take(2)->join(', ') }}
                            @if($card->assignees->count() > 2)
                            <span class="text-gray-500">+{{ $card->assignees->count() - 2 }} more</span>
                            @endif
                        </span>
                    </div>
                    @endif

                    <!-- Card Meta -->
                    <div class="flex items-center justify-between text-xs text-gray-400">
                        <div class="flex items-center gap-3">
                            <!-- Subtasks -->
                            @if($card->subtasks && $card->subtasks->count() > 0)
                            <span class="flex items-center gap-1">
                                <i class="fas fa-tasks"></i>
                                {{ $card->subtasks->where('status', 'done')->count() }}/{{ $card->subtasks->count() }}
                            </span>
                            @endif

                            <!-- Comments Count (if exists) -->
                            @if($card->comments_count ?? 0)
                            <span class="flex items-center gap-1">
                                <i class="fas fa-comment"></i>
                                {{ $card->comments_count }}
                            </span>
                            @endif
                        </div>

                        <!-- Due Date -->
                        @if($card->due_date)
                        <span class="flex items-center gap-1 
                            @if(\Carbon\Carbon::parse($card->due_date)->isPast()) text-red-400
                            @elseif(\Carbon\Carbon::parse($card->due_date)->isToday()) text-yellow-400
                            @endif">
                            <i class="fas fa-calendar"></i>
                            {{ \Carbon\Carbon::parse($card->due_date)->format('M d') }}
                        </span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-12">
                    <div class="w-16 h-16 rounded-full bg-gray-700 flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-inbox text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-gray-400 text-sm">No cards yet</p>
                    <p class="text-gray-500 text-xs mt-1">Tasks to be done</p>
                </div>
                @endforelse
            </div>

            <!-- Add Card to This Board -->
            <div class="p-4 border-t border-gray-700">
                <button onclick="openAddCardModal('{{ $board['status'] }}')" 
                        class="w-full px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition-all text-sm">
                    <i class="fas fa-plus mr-2"></i>Add Card
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Empty State if No Boards -->
    @if($project->boards->count() === 0)
    <div class="text-center py-20">
        <div class="w-24 h-24 rounded-full bg-gray-800 flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-columns text-gray-400 text-4xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">No Boards Yet</h3>
        <p class="text-gray-400 mb-6">Create your first board to get started</p>
        <button onclick="openAddBoardModal()" 
                class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all inline-flex items-center gap-2">
            <i class="fas fa-plus"></i>
            <span>Create Board</span>
        </button>
    </div>
    @endif
</div>

<!-- Add Card Modal -->
<div id="addCardModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-gray-800 rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto border border-gray-700">
        <div class="p-6 border-b border-gray-700">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-white">Add New Card</h3>
                <button onclick="closeAddCardModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <form action="{{ route('projects.cards.store', $project->project_id) }}" method="POST" class="p-6 space-y-4">
            @csrf
            
            <input type="hidden" name="board_status" id="modal_board_status" value="todo">

            <!-- Board Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Board Status</label>
                <select name="board_status" id="board_status_select" class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white">
                    <option value="todo">To Do</option>
                    <option value="in_progress">In Progress</option>
                    <option value="review">Review</option>
                    <option value="done">Done</option>
                </select>
            </div>

            <!-- Card Title -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Card Title *</label>
                <input type="text" name="card_title" required 
                       class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-purple-500">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                <textarea name="description" rows="3" 
                          class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-purple-500"></textarea>
            </div>

            <!-- Priority -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Priority *</label>
                <select name="priority" required class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>

            <!-- Due Date -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Due Date</label>
                <input type="date" name="due_date" 
                       min="{{ date('Y-m-d') }}"
                       class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:border-purple-500">
            </div>

            <!-- Assign to Members (Developer/Designer only) -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Assign to Members (Developer/Designer)</label>
                <div class="space-y-2 max-h-40 overflow-y-auto">
                    @php
                        $developersDesigners = $project->members->filter(function($member) {
                            $role = strtolower($member->pivot->role ?? '');
                            return in_array($role, ['developer', 'designer']);
                        });
                    @endphp
                    @forelse($developersDesigners as $member)
                    <label class="flex items-center gap-3 p-3 bg-gray-900 rounded-lg hover:bg-gray-700 cursor-pointer">
                        <input type="checkbox" name="user_ids[]" value="{{ $member->user_id }}" 
                               class="w-4 h-4 text-purple-600 bg-gray-800 border-gray-600 rounded focus:ring-purple-500">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full 
                                @if(strtolower($member->pivot->role ?? '') === 'developer') bg-gradient-to-br from-blue-500 to-cyan-600
                                @else bg-gradient-to-br from-purple-500 to-pink-600
                                @endif 
                                flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr($member->full_name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-white text-sm">{{ $member->full_name }}</p>
                                <p class="text-gray-400 text-xs">{{ ucfirst($member->pivot->role) }}</p>
                            </div>
                        </div>
                    </label>
                    @empty
                    <p class="text-gray-400 text-sm text-center py-4">No developers or designers assigned to this project yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center gap-3 pt-4">
                <button type="submit" 
                        class="flex-1 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all">
                    <i class="fas fa-plus mr-2"></i>Create Card
                </button>
                <button type="button" onclick="closeAddCardModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition-all">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openAddCardModal(boardStatus = 'todo') {
    document.getElementById('addCardModal').classList.remove('hidden');
    if (boardStatus) {
        document.getElementById('modal_board_status').value = boardStatus;
        document.getElementById('board_status_select').value = boardStatus;
    }
}

function closeAddCardModal() {
    document.getElementById('addCardModal').classList.add('hidden');
}

function openCardDetail(cardId) {
    window.location.href = `/lead/cards/${cardId}`;
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddCardModal();
    }
});

// Close modal on outside click
document.getElementById('addCardModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddCardModal();
    }
});
</script>
@endpush
@endsection
