@extends('layouts.app')

@section('title', 'My Projects')

@section('content')
<div x-data="myProjects()">
    <!-- Active Timer Widget (Fixed top) -->
    @if($activeTimer)
    <div class="fixed top-20 right-6 z-50 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl shadow-2xl p-4 max-w-sm">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-2">
                <i class="fas fa-clock animate-pulse"></i>
                <span class="font-semibold">Timer Running</span>
            </div>
            <button @click="showStopTimerModal = true" class="text-xs bg-white/20 hover:bg-white/30 px-3 py-1 rounded-lg transition-all">
                <i class="fas fa-stop mr-1"></i> Stop
            </button>
        </div>
        <div class="text-sm text-gray-200 mb-1">{{ $activeTimer->card->card_title }}</div>
        <div class="text-2xl font-bold font-mono" x-text="activeTimerDisplay">00:00:00</div>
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
            
            <form action="{{ route('member.cards.stopTimer', $activeTimer->card_id) }}" method="POST">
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
                            <div class="text-2xl font-mono font-bold mt-1" x-text="activeTimerDisplay">00:00:00</div>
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
    @endif

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white mb-2">
            <i class="fas fa-tasks mr-2 text-blue-400"></i> My Projects
        </h1>
        <p class="text-gray-400">Kelola semua tugas yang assigned ke Anda</p>
    </div>

    <!-- Projects List -->
    @forelse($projects as $projectData)
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6">
        <!-- Project Header -->
        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-700">
            <div>
                <h2 class="text-xl font-bold text-white mb-1">
                    {{ $projectData['project']->project_name }}
                </h2>
                <p class="text-sm text-gray-400">
                    {{ $projectData['total_cards'] }} tasks • 
                    <span class="text-green-400">{{ $projectData['done_cards'] }} completed</span> • 
                    <span class="text-blue-400">{{ $projectData['in_progress_cards'] }} in progress</span>
                </p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-white">
                    {{ $projectData['total_cards'] > 0 ? round(($projectData['done_cards'] / $projectData['total_cards']) * 100) : 0 }}%
                </div>
                <div class="text-xs text-gray-400">Progress</div>
            </div>
        </div>

        <!-- Cards List -->
        <div class="space-y-4">
            @foreach($projectData['cards'] as $card)
            <div class="bg-gray-900/50 rounded-lg border border-gray-700 overflow-hidden hover:border-gray-600 transition-all">
                <!-- Card Header (Read-only) -->
                <div class="p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <h3 class="text-lg font-semibold text-white">{{ $card->card_title }}</h3>
                                @if($card->priority === 'High')
                                <span class="px-2 py-1 bg-red-600/20 text-red-400 border border-red-500/30 rounded text-xs">
                                    <i class="fas fa-exclamation-triangle"></i> High
                                </span>
                                @elseif($card->priority === 'Medium')
                                <span class="px-2 py-1 bg-yellow-600/20 text-yellow-400 border border-yellow-500/30 rounded text-xs">
                                    <i class="fas fa-exclamation-circle"></i> Medium
                                </span>
                                @else
                                <span class="px-2 py-1 bg-green-600/20 text-green-400 border border-green-500/30 rounded text-xs">
                                    <i class="fas fa-info-circle"></i> Low
                                </span>
                                @endif
                            </div>
                            
                            @if($card->description)
                            <p class="text-sm text-gray-400 mb-2 line-clamp-2">{{ $card->description }}</p>
                            @endif

                            <div class="flex items-center gap-4 text-xs text-gray-500">
                                <span><i class="fas fa-calendar mr-1"></i> {{ $card->created_at->format('d M Y') }}</span>
                                @if($card->due_date)
                                <span><i class="fas fa-clock mr-1"></i> Due: {{ \Carbon\Carbon::parse($card->due_date)->format('d M Y') }}</span>
                                @endif
                                <span><i class="fas fa-comment mr-1"></i> {{ $card->comments->count() }}</span>
                                <span><i class="fas fa-paperclip mr-1"></i> {{ $card->files->count() }}</span>
                                @if($card->subtasks->count() > 0)
                                <span><i class="fas fa-tasks mr-1"></i> {{ $card->subtasks->where('status', 'Done')->count() }}/{{ $card->subtasks->count() }} subtasks</span>
                                @endif
                            </div>
                        </div>

                        <!-- Status Badge & View Button -->
                        <div class="flex flex-col items-end gap-2">
                            <!-- Status Badge (Read-only) -->
                            <div class="px-3 py-2 rounded-lg border text-sm font-medium
                                @if($card->status === 'To Do') bg-gray-700/50 border-gray-600 text-gray-300
                                @elseif($card->status === 'In Progress') bg-blue-600/20 border-blue-500/30 text-blue-400
                                @else bg-green-600/20 border-green-500/30 text-green-400
                                @endif">
                                {{ $card->status }}
                            </div>

                            <!-- Timer Info -->
                            @php
                                // Sum all seconds from time logs
                                $totalSeconds = $card->timeLogs->sum('duration_minutes');
                                $hours = floor($totalSeconds / 3600);
                                $mins = floor(($totalSeconds % 3600) / 60);
                                $secs = $totalSeconds % 60;
                            @endphp
                            @if($totalSeconds > 0)
                            <div class="text-xs text-gray-400 font-mono">
                                <i class="fas fa-stopwatch mr-1"></i> {{ sprintf('%02d:%02d:%02d', $hours, $mins, $secs) }}
                            </div>
                            @endif

                            <!-- View Button -->
                            <a href="{{ route('member.cards.show', $card->card_id) }}" 
                               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i> View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-12 text-center">
        <i class="fas fa-inbox text-6xl text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-400 mb-2">No Projects Yet</h3>
        <p class="text-gray-500">You haven't been assigned to any tasks yet.</p>
    </div>
    @endforelse

</div>

<script>
function myProjects() {
    return {
        activeTimerDisplay: '00:00:00',
        activeTimerInterval: null,
        showStopTimerModal: false,

        init() {
            @if($activeTimer)
            // Use Unix timestamp to avoid timezone issues
            this.startTimerDisplay({{ \Carbon\Carbon::parse($activeTimer->started_at)->timestamp }});
            @endif
        },

        startTimerDisplay(startTimestamp) {
            // Calculate initial elapsed time
            const updateTimer = () => {
                const nowTimestamp = Math.floor(Date.now() / 1000);
                const diff = nowTimestamp - startTimestamp;
                
                const hours = Math.floor(diff / 3600);
                const minutes = Math.floor((diff % 3600) / 60);
                const seconds = diff % 60;
                
                this.activeTimerDisplay = 
                    String(hours).padStart(2, '0') + ':' + 
                    String(minutes).padStart(2, '0') + ':' + 
                    String(seconds).padStart(2, '0');
            };
            
            // Update immediately
            updateTimer();
            
            // Then update every second
            this.activeTimerInterval = setInterval(updateTimer, 1000);
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
@endsection
