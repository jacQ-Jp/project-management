@extends('layouts.app')

@section('title', 'Time Logs')
@section('subtitle', 'Track your working time')

@section('content')
<div class="space-y-6">
    
    <!-- Active Timer Card -->
    @if($activeTimer)
    <div class="bg-gradient-to-br from-green-600/20 to-green-700/10 border border-green-500/30 rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-green-500/20 flex items-center justify-center">
                    <i class="fas fa-stopwatch text-3xl text-green-400 animate-pulse"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white mb-1">Timer Active</h3>
                    <p class="text-2xl font-mono font-bold text-green-400 realtime-timer">
                        00:00:00
                    </p>
                    <p class="text-sm text-gray-300 mt-1">
                        {{ $activeTimer->card->title ?? 'Unknown Task' }}
                    </p>
                    <p class="text-xs text-gray-400">
                        Started: {{ $activeTimer->started_at->format('H:i:s') }}
                    </p>
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <form action="{{ route('time-logs.stop', $activeTimer) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-all">
                        <i class="fas fa-stop mr-2"></i>Stop Timer
                    </button>
                </form>
                @if($activeTimer->card_id)
                <form action="{{ route('cards.complete', $activeTimer->card_id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-all">
                        <i class="fas fa-check mr-2"></i>Mark Complete
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Today's Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-blue-500/20 flex items-center justify-center">
                    <i class="fas fa-clock text-2xl text-blue-400"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Today's Time</p>
                    <p class="text-2xl font-bold text-white">{{ floor($totalToday / 60) }}h {{ $totalToday % 60 }}m</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-purple-500/20 flex items-center justify-center">
                    <i class="fas fa-list text-2xl text-purple-400"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Sessions</p>
                    <p class="text-2xl font-bold text-white">{{ $timeLogs->total() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-green-500/20 flex items-center justify-center">
                    <i class="fas fa-check-circle text-2xl text-green-400"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Status</p>
                    <p class="text-lg font-bold text-white">
                        @if($activeTimer)
                            <span class="text-green-400">Working</span>
                        @else
                            <span class="text-gray-400">Idle</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Time Logs Table -->
    <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-700">
            <h3 class="text-xl font-bold text-white">Time Log History</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-900">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Task</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Project</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Started</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Stopped</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Duration</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($timeLogs as $log)
                    <tr class="hover:bg-gray-700/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-white">
                                {{ $log->card->title ?? 'Unknown Task' }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-400">
                                {{ $log->card->board->project->name ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-400">
                                {{ $log->started_at->format('M d, Y H:i') }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-400">
                                @if($log->stopped_at)
                                    {{ $log->stopped_at->format('M d, Y H:i') }}
                                @else
                                    <span class="text-green-400">Running...</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-white font-mono">
                                @if($log->stopped_at && $log->duration_minutes)
                                    @php
                                        // duration_minutes now stores SECONDS for accuracy
                                        $totalSeconds = $log->duration_minutes;
                                        $hours = floor($totalSeconds / 3600);
                                        $mins = floor(($totalSeconds % 3600) / 60);
                                        $secs = $totalSeconds % 60;
                                    @endphp
                                    {{ sprintf('%02d:%02d:%02d', $hours, $mins, $secs) }}
                                @else
                                    <span class="text-green-400">In Progress</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($log->stopped_at)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-400">
                                    Completed
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 animate-pulse">
                                    Active
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <i class="fas fa-clock text-5xl text-gray-600"></i>
                                <p class="text-gray-400">No time logs found</p>
                                <p class="text-sm text-gray-500">Start tracking your time on tasks to see them here</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($timeLogs->hasPages())
        <div class="p-6 border-t border-gray-700">
            {{ $timeLogs->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Realtime Timer Script -->
@if($activeTimer)
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get started timestamp (Unix timestamp)
    const startTimestamp = {{ strtotime($activeTimer->started_at) }};
    
    // Update timer every second
    const timerInterval = setInterval(function() {
        const now = Math.floor(Date.now() / 1000);
        const diff = now - startTimestamp;
        
        // Calculate hours, minutes, seconds
        const hours = Math.floor(diff / 3600);
        const minutes = Math.floor((diff % 3600) / 60);
        const seconds = diff % 60;
        
        // Format display
        const hoursStr = String(hours).padStart(2, '0');
        const minutesStr = String(minutes).padStart(2, '0');
        const secondsStr = String(seconds).padStart(2, '0');
        
        // Update DOM if element exists
        const timerDisplay = document.querySelector('.realtime-timer');
        if (timerDisplay) {
            timerDisplay.textContent = `${hoursStr}:${minutesStr}:${secondsStr}`;
        }
        
        // Update in title bar (optional)
        document.title = `⏱️ ${hoursStr}:${minutesStr}:${secondsStr} - Time Tracker`;
    }, 1000);
    
    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        clearInterval(timerInterval);
    });
});
</script>
@endif

@endsection
