@extends('layouts.app')

@section('title', $project->project_name . ' - Boards (Monitoring)')
@section('subtitle', 'Monitor project boards and tasks')

@section('content')
<div class="space-y-6">
    <!-- Project Header -->
    <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-lg border border-gray-700">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.projects.show', $project) }}" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h1 class="text-2xl font-bold text-white">{{ $project->project_name }}</h1>
                            <span class="px-3 py-1 bg-gray-700/50 text-gray-300 text-sm font-medium rounded-full flex items-center gap-1.5 border border-gray-600">
                                <i class="fas fa-eye text-xs"></i>
                                View Only
                            </span>
                        </div>
                        <p class="text-sm text-gray-400">Kanban Board</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach($project->boards as $board)
        @php
            // Calculate total time for this board
            $boardTotalMinutes = 0;
            foreach($board->cards as $card) {
                if($card->timeLogs) {
                    $boardTotalMinutes += abs($card->timeLogs->sum('duration_minutes'));
                }
            }
            $boardHours = floor($boardTotalMinutes / 60);
            $boardMinutes = $boardTotalMinutes % 60;
        @endphp
        <div class="bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl shadow-lg p-4 hover:bg-gray-800/70 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <div class="flex-1">
                    <div class="text-sm font-medium text-gray-400 mb-1">{{ $board->board_name }}</div>
                    <div class="text-3xl font-bold 
                        @if($board->status === 'todo') text-gray-400
                        @elseif($board->status === 'in_progress') text-blue-400
                        @elseif($board->status === 'review') text-yellow-400
                        @else text-green-400
                        @endif">
                        {{ $board->cards->count() }}
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg flex items-center justify-center
                    @if($board->status === 'todo') bg-gray-700/50
                    @elseif($board->status === 'in_progress') bg-blue-500/20
                    @elseif($board->status === 'review') bg-yellow-500/20
                    @else bg-green-500/20
                    @endif">
                    @if($board->status === 'todo')
                        <i class="fas fa-clipboard-list text-xl text-gray-400"></i>
                    @elseif($board->status === 'in_progress')
                        <i class="fas fa-clock text-xl text-blue-400"></i>
                    @elseif($board->status === 'review')
                        <i class="fas fa-eye text-xl text-yellow-400"></i>
                    @else
                        <i class="fas fa-check text-xl text-green-400"></i>
                    @endif
                </div>
            </div>
            
            @if($boardTotalMinutes > 0)
            <div class="pt-3 border-t border-gray-700">
                <div class="flex items-center gap-2 text-xs">
                    <i class="fas fa-clock text-blue-400"></i>
                    <span class="text-gray-400">Total Time:</span>
                    <span class="font-semibold text-blue-400">
                        @if($boardHours > 0)
                            {{ $boardHours }}h {{ $boardMinutes }}m
                        @else
                            {{ $boardMinutes }}m
                        @endif
                    </span>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <!-- Kanban Board -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($project->boards as $board)
        <div class="bg-gray-800/30 backdrop-blur-sm border border-gray-700 rounded-xl overflow-hidden">
            <!-- Board Header -->
            <div class="p-4 border-b border-gray-700 bg-gray-800/50">
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full 
                            @if($board->status === 'todo') bg-gray-400
                            @elseif($board->status === 'in_progress') bg-blue-400
                            @elseif($board->status === 'review') bg-yellow-400
                            @else bg-green-400
                            @endif"></span>
                        <h3 class="text-base font-bold text-white">{{ $board->board_name }}</h3>
                    </div>
                    <span class="px-2 py-1 text-xs font-bold bg-gray-700/50 text-gray-300 rounded-full border border-gray-600">
                        {{ $board->cards->count() }}
                    </span>
                </div>
                @if($board->description)
                <p class="text-xs text-gray-400 mt-1">{{ $board->description }}</p>
                @endif
            </div>

            <!-- Cards List -->
            <div class="p-3 space-y-2 min-h-[300px] max-h-[500px] overflow-y-auto custom-scrollbar">
                @forelse($board->cards as $card)
                <div class="bg-gray-800/80 backdrop-blur-sm border border-gray-700 rounded-lg p-3 hover:bg-gray-800 hover:border-gray-600 transition-all duration-200 hover:shadow-lg">
                    <!-- Card Header -->
                    <div class="flex items-center justify-between mb-2">
                        <!-- Priority Badge -->
                        <span class="px-2 py-0.5 text-xs font-medium rounded border
                            @if($card->priority === 'high') bg-red-500/20 text-red-400 border-red-500/30
                            @elseif($card->priority === 'medium') bg-yellow-500/20 text-yellow-400 border-yellow-500/30
                            @else bg-green-500/20 text-green-400 border-green-500/30
                            @endif">
                            {{ ucfirst($card->priority) }}
                        </span>
                        
                        <!-- Status Badge -->
                        @if($card->status)
                        <span class="px-2 py-0.5 text-xs font-medium rounded border
                            @if($card->status === 'accept') bg-green-500/20 text-green-400 border-green-500/30
                            @elseif($card->status === 'reject') bg-red-500/20 text-red-400 border-red-500/30
                            @else bg-yellow-500/20 text-yellow-400 border-yellow-500/30
                            @endif">
                            @if($card->status === 'accept')
                                <i class="fas fa-check text-xs"></i>
                            @elseif($card->status === 'reject')
                                <i class="fas fa-times text-xs"></i>
                            @else
                                <i class="fas fa-clock text-xs"></i>
                            @endif
                        </span>
                        @endif
                    </div>

                    <!-- Card Title -->
                    <h4 class="text-white font-semibold mb-1.5 text-sm line-clamp-1">{{ $card->card_title }}</h4>

                    <!-- Card Description -->
                    @if($card->description)
                    <p class="text-xs text-gray-400 mb-2 line-clamp-2">{{ $card->description }}</p>
                    @endif

                    <!-- Card Meta -->
                    <div class="space-y-1.5">
                        <!-- Assigned Users with Time Logs -->
                        @if($card->assignees && $card->assignees->count() > 0)
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <div class="flex -space-x-1.5">
                                    @foreach($card->assignees->take(3) as $assignee)
                                    @php
                                        $assigneeRole = strtolower($assignee->pivot->role ?? 'member');
                                        $bgColor = $assigneeRole === 'developer' ? 'bg-blue-500' : 
                                                   ($assigneeRole === 'designer' ? 'bg-purple-500' : 'bg-gray-500');
                                    @endphp
                                    <div class="w-6 h-6 rounded-full {{ $bgColor }} flex items-center justify-center text-white text-xs font-semibold border-2 border-gray-700"
                                         title="{{ $assignee->full_name }} ({{ ucfirst($assigneeRole) }})">
                                        {{ strtoupper(substr($assignee->full_name, 0, 1)) }}
                                    </div>
                                    @endforeach
                                    @if($card->assignees->count() > 3)
                                    <div class="w-6 h-6 rounded-full bg-gray-600 flex items-center justify-center text-gray-300 text-xs font-semibold border-2 border-gray-700">
                                        +{{ $card->assignees->count() - 3 }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Time breakdown per member -->
                            @if($card->timeLogs && $card->timeLogs->count() > 0)
                            @php
                                $assignedUserIds = $card->assignees->pluck('user_id')->toArray();
                                $relevantTimeLogs = $card->timeLogs->whereIn('user_id', $assignedUserIds);
                                $timeByUser = $relevantTimeLogs->groupBy('user_id');
                            @endphp
                            @if($timeByUser->count() > 0)
                            <div class="space-y-0.5 pl-1">
                                @foreach($card->assignees as $assignee)
                                    @php
                                        $userLogs = $timeByUser->get($assignee->user_id);
                                        if ($userLogs) {
                                            // duration_minutes actually stores SECONDS!
                                            $userSeconds = abs($userLogs->sum('duration_minutes'));
                                            $userHours = floor($userSeconds / 3600);
                                            $userMins = floor(($userSeconds % 3600) / 60);
                                            $userSecs = $userSeconds % 60;
                                        } else {
                                            $userSeconds = 0;
                                            $userHours = 0;
                                            $userMins = 0;
                                            $userSecs = 0;
                                        }
                                    @endphp
                                    @if($userSeconds > 0)
                                    <div class="flex items-center gap-1 text-xs">
                                        <span class="text-gray-500 truncate max-w-[80px]">{{ $assignee->full_name }}:</span>
                                        <span class="text-blue-400 font-medium">
                                            @if($userHours > 0){{ $userHours }}h @endif
                                            @if($userMins > 0 || $userHours > 0){{ $userMins }}m @endif
                                            @if($userSecs > 0 && $userHours == 0){{ $userSecs }}s @endif
                                        </span>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            @endif
                            @endif
                        </div>
                        @endif

                        <!-- Due Date, Attachments & Time Logs -->
                        <div class="flex items-center gap-3 text-xs text-gray-400">
                            @if($card->due_date)
                            <div class="flex items-center gap-1">
                                <i class="fas fa-calendar text-xs"></i>
                                <span>{{ \Carbon\Carbon::parse($card->due_date)->format('M d') }}</span>
                            </div>
                            @endif

                            @if($card->files && $card->files->count() > 0)
                            <div class="flex items-center gap-1">
                                <i class="fas fa-paperclip text-xs"></i>
                                <span>{{ $card->files->count() }}</span>
                            </div>
                            @endif

                            @if($card->timeLogs && $card->timeLogs->count() > 0)
                            @php
                                // Only count time logs from assigned members
                                $assignedUserIds = $card->assignees->pluck('user_id')->toArray();
                                $relevantTimeLogs = $card->timeLogs->whereIn('user_id', $assignedUserIds);
                                
                                // duration_minutes actually stores SECONDS!
                                $totalSeconds = abs($relevantTimeLogs->sum('duration_minutes'));
                                $hours = floor($totalSeconds / 3600);
                                $minutes = floor(($totalSeconds % 3600) / 60);
                                $seconds = $totalSeconds % 60;
                                
                                // Group time logs by user for tooltip
                                $timeByUser = $relevantTimeLogs->groupBy('user_id')->map(function($logs, $userId) {
                                    $userSeconds = abs($logs->sum('duration_minutes'));
                                    $user = $logs->first()->user ?? null;
                                    $userHours = floor($userSeconds / 3600);
                                    $userMins = floor(($userSeconds % 3600) / 60);
                                    $userSecs = $userSeconds % 60;
                                    
                                    $formatted = '';
                                    if ($userHours > 0) $formatted .= $userHours . 'h ';
                                    if ($userMins > 0 || $userHours > 0) $formatted .= $userMins . 'm ';
                                    if ($userSecs > 0 && $userHours == 0) $formatted .= $userSecs . 's';
                                    
                                    return [
                                        'name' => $user ? $user->full_name : 'Unknown',
                                        'seconds' => $userSeconds,
                                        'formatted' => trim($formatted)
                                    ];
                                });
                                
                                // Build tooltip text
                                $tooltipFormatted = '';
                                if ($hours > 0) $tooltipFormatted .= $hours . 'h ';
                                if ($minutes > 0 || $hours > 0) $tooltipFormatted .= $minutes . 'm ';
                                if ($seconds > 0 && $hours == 0) $tooltipFormatted .= $seconds . 's';
                                
                                $tooltipText = "Total time: " . trim($tooltipFormatted) . "\n\nBreakdown:\n";
                                foreach($timeByUser as $userData) {
                                    $tooltipText .= "- {$userData['name']}: {$userData['formatted']}\n";
                                }
                            @endphp
                            @if($totalSeconds > 0)
                            <div class="flex items-center gap-1 cursor-help" title="{{ $tooltipText }}">
                                <i class="fas fa-clock text-xs text-blue-400"></i>
                                <span class="text-blue-400 font-medium">
                                    @if($hours > 0)
                                        {{ $hours }}h {{ $minutes }}m
                                    @elseif($minutes > 0)
                                        {{ $minutes }}m
                                    @else
                                        {{ $seconds }}s
                                    @endif
                                </span>
                                <i class="fas fa-info-circle text-xs text-gray-500"></i>
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-3xl text-gray-600 mb-2"></i>
                    <p class="text-gray-500 text-xs">No tasks</p>
                </div>
                @endforelse
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
/* Custom Scrollbar - Dark Theme */
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #374151;
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #6b7280;
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}
</style>
@endsection
