@extends('layouts.app')

@section('title', 'Submissions')
@section('subtitle', 'Review dan approve tugas yang sudah selesai')

@section('content')
<div class="fade-in">
    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div class="glass-card p-4 mb-6 border-l-4 border-red-500 bg-red-500/10">
            <div class="flex items-start gap-3">
                <i class="fas fa-exclamation-circle text-red-400 text-xl mt-1"></i>
                <div class="flex-1">
                    <h4 class="text-red-400 font-semibold mb-2">Ada kesalahan:</h4>
                    <ul class="text-red-300 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="glass-card p-6 mb-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-white">📥 Submissions - Pending Approval</h3>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-lg bg-yellow-500/20 text-yellow-300 border border-yellow-500/50 text-sm font-semibold">
                    <i class="fas fa-clock"></i>
                    {{ $cards->total() }} Pending
                </span>
            </div>
        </div>

        @if($cards->isEmpty())
            <div class="text-center py-12">
                <div class="text-6xl mb-4">✅</div>
                <p class="text-gray-400 text-lg">Tidak ada submission yang pending</p>
                <p class="text-gray-500 text-sm mt-2">Semua tugas sudah di-review</p>
            </div>
        @else
            <div class="grid gap-4">
                @foreach($cards as $card)
                    <div class="glass-card p-5 hover:scale-[1.01] transition-all duration-300">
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
                                        {{ Str::limit($card->description, 200) }}
                                    </p>
                                @endif

                                <!-- Card Meta Info -->
                                <div class="flex flex-wrap items-center gap-3 text-sm mb-4">
                                    <!-- Priority -->
                                    <span class="px-2 py-1 rounded-lg text-xs font-semibold
                                        @if($card->priority === 'high') bg-red-500/20 text-red-300 border border-red-500/50
                                        @elseif($card->priority === 'medium') bg-yellow-500/20 text-yellow-300 border border-yellow-500/50
                                        @else bg-gray-500/20 text-gray-300 border border-gray-500/50
                                        @endif">
                                        <i class="fas fa-flag"></i>
                                        {{ ucfirst($card->priority) }}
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
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-500">Dikerjakan oleh:</span>
                                            <div class="flex -space-x-2">
                                                @foreach($card->assignees as $user)
                                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br 
                                                        @if($user->role === 'developer') from-green-500 to-emerald-600
                                                        @elseif($user->role === 'designer') from-purple-500 to-pink-600
                                                        @else from-blue-500 to-cyan-600
                                                        @endif
                                                        flex items-center justify-center text-white text-xs font-bold border-2 border-gray-800"
                                                         title="{{ $user->name }} ({{ ucfirst($user->role) }})">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Updated Time -->
                                <div class="text-xs text-gray-500 mb-2">
                                    <i class="far fa-clock"></i>
                                    Disubmit {{ $card->updated_at->diffForHumans() }}
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col gap-2">
                                <a href="{{ route('member.cards.show', $card->card_id) }}" 
                                   class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-blue-600/20 text-blue-400 border border-blue-500/30 hover:bg-blue-600/30 transition-all text-sm whitespace-nowrap">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                                
                                <form action="{{ route('lead.submissions.approve', $card->card_id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            onclick="return confirm('Approve tugas ini?')"
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-green-600/20 text-green-400 border border-green-500/30 hover:bg-green-600/30 transition-all text-sm whitespace-nowrap">
                                        <i class="fas fa-check-circle"></i>
                                        Approve
                                    </button>
                                </form>

                                <button type="button"
                                        onclick="showRejectModal({{ $card->card_id }}, '{{ $card->card_title }}')"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-red-600/20 text-red-400 border border-red-500/30 hover:bg-red-600/30 transition-all text-sm whitespace-nowrap">
                                    <i class="fas fa-times-circle"></i>
                                    Reject
                                </button>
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

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="glass-card p-6 max-w-md w-full">
        <h3 class="text-xl font-bold text-white mb-4">
            <i class="fas fa-times-circle text-red-400"></i>
            Reject Submission
        </h3>
        
        <p class="text-gray-400 mb-4" id="rejectCardTitle"></p>

        <form id="rejectForm" method="POST" onsubmit="return validateRejectForm()">
            @csrf
            @method('PATCH')
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Alasan Reject <span class="text-red-400">*</span>
                </label>
                <textarea id="rejection_reason" 
                          name="rejection_reason" 
                          rows="4"
                          required
                          minlength="10"
                          class="w-full px-4 py-2 bg-gray-800/50 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                          placeholder="Berikan alasan mengapa tugas ini ditolak (minimal 10 karakter)..."></textarea>
                <p id="rejection_error" class="text-red-400 text-sm mt-1 hidden">Alasan reject harus diisi minimal 10 karakter</p>
            </div>

            <div class="flex gap-3">
                <button type="button" 
                        onclick="closeRejectModal()"
                        class="flex-1 px-4 py-2 rounded-lg bg-gray-700/50 text-gray-300 hover:bg-gray-600/50 transition-all">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-2 rounded-lg bg-red-600/20 text-red-400 border border-red-500/30 hover:bg-red-600/30 transition-all">
                    <i class="fas fa-times-circle"></i>
                    Reject
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function validateRejectForm() {
    const reason = document.getElementById('rejection_reason').value.trim();
    const errorEl = document.getElementById('rejection_error');
    
    if (reason.length < 10) {
        errorEl.classList.remove('hidden');
        document.getElementById('rejection_reason').classList.add('border-red-500');
        return false;
    }
    
    errorEl.classList.add('hidden');
    document.getElementById('rejection_reason').classList.remove('border-red-500');
    return true;
}

function showRejectModal(cardId, cardTitle) {
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');
    const titleEl = document.getElementById('rejectCardTitle');
    const reasonField = document.getElementById('rejection_reason');
    const errorEl = document.getElementById('rejection_error');
    
    // Reset form
    reasonField.value = '';
    reasonField.classList.remove('border-red-500');
    errorEl.classList.add('hidden');
    
    form.action = `/lead/submissions/${cardId}/reject`;
    titleEl.textContent = `Yakin ingin reject tugas "${cardTitle}"?`;
    modal.classList.remove('hidden');
    
    // Focus on textarea
    setTimeout(() => reasonField.focus(), 100);
}

function closeRejectModal() {
    const modal = document.getElementById('rejectModal');
    const reasonField = document.getElementById('rejection_reason');
    const errorEl = document.getElementById('rejection_error');
    
    // Reset form
    reasonField.value = '';
    reasonField.classList.remove('border-red-500');
    errorEl.classList.add('hidden');
    
    modal.classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('rejectModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRejectModal();
    }
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
