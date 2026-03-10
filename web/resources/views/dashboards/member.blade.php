@extends('layouts.app')

@section('title', 'Member Dashboard')
@section('subtitle', 'Your personal space to manage tasks and track progress.')

@section('content')
<div class="space-y-6">
    <!-- Active Timer -->
    @if($activeTimer)
    <div x-data="{ showStopTimerModal: false, timer: '00:00:00' }" 
         x-init="
            const startTimestamp = {{ strtotime($activeTimer->started_at) }};
            setInterval(() => {
                const now = Math.floor(Date.now() / 1000);
                const diff = now - startTimestamp;
                const hours = Math.floor(diff / 3600);
                const minutes = Math.floor((diff % 3600) / 60);
                const seconds = diff % 60;
                timer = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
            }, 1000);
         "
         class="bg-primary-gradient p-6 rounded-xl shadow-lg text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-80">You are currently tracking time for:</p>
                <h3 class="text-xl font-bold mt-1">{{ $activeTimer->card->card_title }}</h3>
                <p class="text-xs opacity-60">Board: {{ $activeTimer->card->board->board_name }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm opacity-80">Elapsed Time:</p>
                <h3 class="text-2xl font-bold font-mono" x-text="timer">00:00:00</h3>
                <button @click="showStopTimerModal = true" 
                        class="mt-2 px-4 py-2 bg-red-500 hover:bg-red-600 rounded-lg text-sm font-semibold transition-colors">
                    <i class="fas fa-stop mr-1"></i> Stop Timer
                </button>
            </div>
        </div>

        <!-- Stop Timer Modal -->
        <div x-show="showStopTimerModal" 
             x-cloak
             class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 backdrop-blur-sm"
             @click.self="showStopTimerModal = false">
            <div class="bg-gray-800 rounded-xl shadow-2xl border border-gray-700 max-w-md w-full mx-4 p-6">
                <h3 class="text-xl font-bold text-white mb-4">
                    <i class="fas fa-stop-circle text-red-400 mr-2"></i> Stop Timer
                </h3>
                
                <form action="{{ route('member.cards.stopTimer', $activeTimer->card->card_id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Select Your Role in This Task <span class="text-red-400">*</span>
                        </label>
                        <select name="role" required 
                                class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">-- Choose Role --</option>
                            <option value="developer">Developer</option>
                            <option value="designer">Designer</option>
                            <option value="tester">Tester</option>
                            <option value="reviewer">Reviewer</option>
                            <option value="other">Other</option>
                        </select>
                        <p class="text-xs text-gray-400 mt-1">Select the role you performed during this work session</p>
                    </div>

                    <div class="bg-blue-600/10 border border-blue-500/30 rounded-lg p-3 mb-4">
                        <div class="flex items-start gap-2">
                            <i class="fas fa-info-circle text-blue-400 mt-0.5"></i>
                            <div class="text-sm text-blue-300">
                                <strong>Elapsed Time:</strong>
                                <div class="text-2xl font-mono font-bold mt-1" x-text="timer">00:00:00</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" 
                                @click="showStopTimerModal = false"
                                class="flex-1 px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition-colors">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                            <i class="fas fa-stop mr-1"></i> Stop Timer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Assigned Tasks -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Assigned Tasks</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['assigned_tasks'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-blue-gradient">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>

        <!-- In Progress -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">In Progress</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['in_progress_tasks'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-amber-gradient">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>

        <!-- Completed Tasks -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Completed Tasks</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['completed_tasks'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-green-gradient">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>

        <!-- Total Hours Logged -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Hours Logged (This Week)</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['hours_logged_week'] ?? '0.0' }}</h3>
                </div>
                <div class="stat-icon bg-teal-gradient">
                    <i class="bi bi-clock-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- My Assigned Cards -->
    <div class="glass-card p-6">
        <h3 class="text-lg font-semibold text-white mb-4">My Open Tasks</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="py-3 px-4">Task</th>
                        <th class="py-3 px-4 hidden md:table-cell">Project</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 hidden lg:table-cell">Due Date</th>
                        <th class="py-3 px-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300">
                    @forelse($assignedCards as $card)
                    <tr class="border-b border-gray-700/50 hover:bg-gray-700/30">
                        <td class="py-4 px-4 font-semibold">{{ $card->card_title ?? $card->name ?? 'N/A' }}</td>
                        <td class="py-4 px-4 hidden md:table-cell">{{ $card->board->project->project_name ?? 'N/A' }}</td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $card->status_classes['bg'] ?? 'bg-gray-500/20' }} {{ $card->status_classes['text'] ?? 'text-gray-300' }}">
                                {{ $card->status_label ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 hidden lg:table-cell {{ ($card->is_overdue ?? false) ? 'text-red-400' : '' }}">
                            {{ $card->due_date ? $card->due_date->format('d M Y') : 'N/A' }}
                        </td>
                        <td class="py-4 px-4">
                        <a href="{{ route('member.cards.show', ['card' => $card->card_id]) }}">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-400">You have no open tasks. Great job!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($activeTimer)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const timerDisplay = document.getElementById('active-timer-display');
    const startTimestamp = {{ strtotime($activeTimer->started_at) }};

    function updateTimer() {
        const now = Math.floor(Date.now() / 1000);
        const diff = now - startTimestamp;

        const hours = Math.floor(diff / 3600);
        const minutes = Math.floor((diff % 3600) / 60);
        const seconds = diff % 60;

        timerDisplay.textContent =
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');
    }

    setInterval(updateTimer, 1000);
    updateTimer(); // initial call
});
</script>
@endif
@endpush
