@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">📋 My Tasks</h1>
            <p class="text-gray-400">Semua tugas yang di-assign ke saya</p>
        </div>
    </div>

    <!-- Active Timer Alert (jika ada) -->
    @if($activeTimer)
    <div class="bg-gradient-to-r from-blue-600/20 to-purple-600/20 border border-blue-500/30 rounded-xl p-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-600/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-blue-400 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-white font-semibold">Timer Aktif</h3>
                    <p class="text-sm text-gray-400">{{ $activeTimer->card->card_title ?? 'Unknown Task' }}</p>
                </div>
            </div>
            <div class="text-right">
                <div 
                    class="text-2xl font-bold text-blue-400 font-mono"
                    x-data="{ 
                        startTimestamp: {{ \Carbon\Carbon::parse($activeTimer->started_at)->timestamp }},
                        timer: null
                    }"
                    x-init="
                        const updateTimer = () => {
                            const nowTimestamp = Math.floor(Date.now() / 1000);
                            const diff = nowTimestamp - startTimestamp;
                            const hours = Math.floor(diff / 3600);
                            const minutes = Math.floor((diff % 3600) / 60);
                            const seconds = diff % 60;
                            $el.textContent = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                        };
                        updateTimer();
                        timer = setInterval(updateTimer, 1000);
                    "
                    x-destroy="clearInterval(timer)"
                >00:00:00</div>
                <a href="{{ route('member.cards.show', $activeTimer->card_id) }}" class="text-sm text-blue-400 hover:text-blue-300">
                    <i class="fas fa-external-link-alt mr-1"></i> Lihat Task
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Task Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($cards as $card)
        <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden hover:border-gray-600/50 transition-all duration-300 hover:shadow-xl hover:shadow-blue-500/10">
            <!-- Card Header -->
            <div class="p-6 border-b border-gray-700/50">
                <div class="flex items-start justify-between mb-3">
                    <h3 class="text-lg font-semibold text-white flex-1 line-clamp-2">
                        {{ $card->card_title }}
                    </h3>
                    
                    <!-- Priority Badge -->
                    @if($card->priority)
                    <span class="ml-2 px-2 py-1 rounded-lg text-xs font-medium
                        {{ $card->priority === 'High' ? 'bg-red-600/20 text-red-400 border border-red-500/30' : '' }}
                        {{ $card->priority === 'Medium' ? 'bg-yellow-600/20 text-yellow-400 border border-yellow-500/30' : '' }}
                        {{ $card->priority === 'Low' ? 'bg-green-600/20 text-green-400 border border-green-500/30' : '' }}
                    ">
                        {{ $card->priority }}
                    </span>
                    @endif
                </div>

                <!-- Project Info -->
                <div class="flex items-center gap-2 text-sm text-gray-400 mb-3">
                    <i class="fas fa-folder"></i>
                    <span>{{ $card->board->project->project_name ?? 'Unknown Project' }}</span>
                </div>

                <!-- Description -->
                @if($card->description)
                <p class="text-sm text-gray-400 line-clamp-2 mb-3">
                    {{ $card->description }}
                </p>
                @endif

                <!-- Status Badge -->
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-medium
                        {{ $card->status === 'Done' ? 'bg-green-600/20 text-green-400 border border-green-500/30' : '' }}
                        {{ $card->status === 'In Progress' ? 'bg-blue-600/20 text-blue-400 border border-blue-500/30' : '' }}
                        {{ $card->status === 'Review' ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : '' }}
                        {{ $card->status === 'To Do' ? 'bg-gray-600/20 text-gray-400 border border-gray-500/30' : '' }}
                    ">
                        <i class="fas fa-circle text-xs mr-1"></i>
                        {{ $card->status }}
                    </span>
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-6 space-y-4">
                <!-- Due Date -->
                @if($card->due_date)
                <div class="flex items-center gap-2 text-sm">
                    <i class="fas fa-calendar text-gray-400"></i>
                    <span class="text-gray-400">Due:</span>
                    <span class="text-white">
                        {{ \Carbon\Carbon::parse($card->due_date)->format('d M Y') }}
                    </span>
                    @if(\Carbon\Carbon::parse($card->due_date)->isPast() && $card->status !== 'Done')
                    <span class="ml-auto px-2 py-1 bg-red-600/20 text-red-400 border border-red-500/30 rounded-lg text-xs font-medium">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Overdue
                    </span>
                    @endif
                </div>
                @endif

                <!-- Time Tracking -->
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-clock text-gray-400"></i>
                        <span class="text-gray-400">Estimated:</span>
                        <span class="text-white">{{ $card->estimated_hours ?? 0 }}h</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-400">Actual:</span>
                        <span class="text-white font-semibold">{{ $card->actual_hours ?? 0 }}h</span>
                    </div>
                </div>

                <!-- Progress Bar -->
                @if($card->estimated_hours > 0)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-gray-400">Progress</span>
                        <span class="text-xs font-semibold text-gray-400">
                            {{ round(($card->actual_hours / $card->estimated_hours) * 100) }}%
                        </span>
                    </div>
                    <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                        <div 
                            class="h-full bg-gradient-to-r from-blue-500 to-purple-500 transition-all duration-500"
                            style="width: {{ min(round(($card->actual_hours / $card->estimated_hours) * 100), 100) }}%"
                        ></div>
                    </div>
                </div>
                @endif

                <!-- Subtasks Counter -->
                @if($card->subtasks && $card->subtasks->count() > 0)
                <div class="flex items-center gap-2 text-sm">
                    <i class="fas fa-tasks text-gray-400"></i>
                    <span class="text-gray-400">Subtasks:</span>
                    <span class="text-white">
                        {{ $card->subtasks->where('status', 'Done')->count() }} / {{ $card->subtasks->count() }}
                    </span>
                </div>
                @endif

                <!-- Action Button -->
                <a 
                    href="{{ route('member.cards.show', $card->card_id) }}" 
                    class="block w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white text-center rounded-lg font-medium transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/25"
                >
                    <i class="fas fa-arrow-right mr-2"></i>
                    Open Task
                </a>
            </div>
        </div>
        @empty
        <!-- Empty State -->
        <div class="col-span-full">
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-12 text-center">
                <i class="fas fa-inbox text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-400 mb-2">Belum ada tugas</h3>
                <p class="text-gray-500">Tugas yang di-assign ke Anda akan muncul di sini</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination (jika ada) -->
    @if($cards->hasPages())
    <div class="mt-6">
        {{ $cards->links() }}
    </div>
    @endif
</div>
@endsection
