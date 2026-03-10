@extends('layouts.app')

@section('title', 'Tugas Selesai')
@section('subtitle', 'Daftar tugas yang sudah selesai dikerjakan')

@section('content')
<div class="fade-in">
    <div class="glass-card p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-white">📋 Tugas Selesai</h3>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-400">Total: {{ $cards->total() }} tugas</span>
            </div>
        </div>

        <div class="grid gap-4 mb-6">
            <!-- Filter Status -->
            <div class="flex gap-2">
                <button onclick="filterByStatus('all')" 
                        class="filter-btn px-4 py-2 rounded-lg bg-gray-700/50 hover:bg-gray-600/50 text-gray-300 text-sm transition-all active"
                        data-status="all">
                    Semua
                </button>
                <button onclick="filterByStatus('pending')" 
                        class="filter-btn px-4 py-2 rounded-lg bg-gray-700/50 hover:bg-gray-600/50 text-gray-300 text-sm transition-all"
                        data-status="pending">
                    <i class="fas fa-clock text-yellow-400"></i> Pending
                </button>
                <button onclick="filterByStatus('accept')" 
                        class="filter-btn px-4 py-2 rounded-lg bg-gray-700/50 hover:bg-gray-600/50 text-gray-300 text-sm transition-all"
                        data-status="accept">
                    <i class="fas fa-check-circle text-green-400"></i> Approved
                </button>
                <button onclick="filterByStatus('reject')" 
                        class="filter-btn px-4 py-2 rounded-lg bg-gray-700/50 hover:bg-gray-600/50 text-gray-300 text-sm transition-all"
                        data-status="reject">
                    <i class="fas fa-times-circle text-red-400"></i> Rejected
                </button>
            </div>
        </div>

        @if($cards->isEmpty())
            <div class="text-center py-12">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-400 text-lg">Belum ada tugas yang selesai</p>
                <p class="text-gray-500 text-sm mt-2">Selesaikan tugas Anda untuk melihatnya di sini</p>
            </div>
        @else
            <div class="grid gap-4">
                @foreach($cards as $card)
                    <div class="glass-card p-4 hover:scale-[1.01] transition-all duration-300 card-item" 
                         data-status="{{ $card->status }}">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <!-- Card Title & Project -->
                                <div class="mb-3">
                                    <h4 class="text-lg font-semibold text-white mb-1">
                                        {{ $card->card_title }}
                                    </h4>
                                    <p class="text-sm text-gray-400">
                                        <i class="fas fa-folder text-blue-400"></i>
                                        {{ $card->board->project->project_name }} › {{ $card->board->board_name }}
                                    </p>
                                </div>

                                <!-- Description -->
                                @if($card->description)
                                    <p class="text-sm text-gray-400 mb-3 line-clamp-2">
                                        {{ Str::limit($card->description, 150) }}
                                    </p>
                                @endif

                                <!-- Card Meta Info -->
                                <div class="flex flex-wrap items-center gap-3 text-sm">
                                    <!-- Priority -->
                                    <span class="px-2 py-1 rounded-lg text-xs font-semibold
                                        @if($card->priority === 'high') bg-red-500/20 text-red-300 border border-red-500/50
                                        @elseif($card->priority === 'medium') bg-yellow-500/20 text-yellow-300 border border-yellow-500/50
                                        @else bg-gray-500/20 text-gray-300 border border-gray-500/50
                                        @endif">
                                        <i class="fas fa-flag"></i>
                                        {{ ucfirst($card->priority) }}
                                    </span>

                                    <!-- Status Badge -->
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold border
                                        @if($card->status === 'pending') bg-yellow-500/20 text-yellow-300 border-yellow-500/50
                                        @elseif($card->status === 'accept') bg-green-500/20 text-green-300 border-green-500/50
                                        @else bg-red-500/20 text-red-300 border-red-500/50
                                        @endif">
                                        @if($card->status === 'pending')
                                            <i class="fas fa-clock"></i> Menunggu Approval
                                        @elseif($card->status === 'accept')
                                            <i class="fas fa-check-circle"></i> Disetujui
                                        @else
                                            <i class="fas fa-times-circle"></i> Ditolak
                                        @endif
                                    </span>

                                    <!-- Due Date -->
                                    @if($card->due_date)
                                        <span class="text-gray-400">
                                            <i class="far fa-calendar"></i>
                                            {{ $card->due_date->format('d M Y') }}
                                        </span>
                                    @endif

                                    <!-- Assigned Members -->
                                    @if($card->assignees->count() > 0)
                                        <div class="flex -space-x-2">
                                            @foreach($card->assignees->take(3) as $user)
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold border-2 border-gray-800"
                                                     title="{{ $user->name }}">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                            @endforeach
                                            @if($card->assignees->count() > 3)
                                                <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-white text-xs font-bold border-2 border-gray-800">
                                                    +{{ $card->assignees->count() - 3 }}
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Updated Time -->
                                <div class="mt-3 text-xs text-gray-500">
                                    <i class="far fa-clock"></i>
                                    Diupdate {{ $card->updated_at->diffForHumans() }}
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div>
                                <a href="{{ route('member.cards.show', $card->card_id) }}" 
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600/20 text-blue-400 border border-blue-500/30 hover:bg-blue-600/30 transition-all">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $cards->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function filterByStatus(status) {
    // Update active button
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active', 'bg-blue-600/30', 'text-blue-400', 'border', 'border-blue-500/30');
        btn.classList.add('bg-gray-700/50', 'text-gray-300');
    });
    
    const activeBtn = document.querySelector(`[data-status="${status}"]`);
    if (activeBtn) {
        activeBtn.classList.remove('bg-gray-700/50', 'text-gray-300');
        activeBtn.classList.add('active', 'bg-blue-600/30', 'text-blue-400', 'border', 'border-blue-500/30');
    }

    // Filter cards
    document.querySelectorAll('.card-item').forEach(card => {
        if (status === 'all' || card.dataset.status === status) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.filter-btn.active {
    background: rgba(59, 130, 246, 0.2) !important;
    color: rgb(96, 165, 250) !important;
    border: 1px solid rgba(59, 130, 246, 0.3) !important;
}
</style>
@endsection
