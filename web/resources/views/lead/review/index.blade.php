@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Review Proyek</h1>
            <p class="text-gray-600 mt-1">Review dan approve tugas dari anggota tim</p>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
    @endif

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('lead.review.index') }}" class="flex gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter Proyek</label>
                <select name="project_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Proyek</option>
                    @foreach($projects as $project)
                    <option value="{{ $project->project_id }}" {{ $selectedProjectId == $project->project_id ? 'selected' : '' }}>
                        {{ $project->project_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Filter
            </button>
        </form>
    </div>

    <!-- Cards by Project -->
    @if($cardsByProject->isEmpty())
    <div class="bg-white rounded-lg shadow-sm p-8 text-center">
        <div class="text-gray-400 text-5xl mb-4">
            <i class="fas fa-inbox"></i>
        </div>
        <p class="text-gray-600">Tidak ada card yang perlu di-review</p>
    </div>
    @else
        @foreach($cardsByProject as $projectName => $cards)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">{{ $projectName }}</h2>
            
            @foreach($cards as $card)
            <div class="border border-gray-200 rounded-lg p-4 mb-4 last:mb-0 hover:border-blue-300 transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ $card->title }}</h3>
                        @if($card->description)
                        <p class="text-sm text-gray-600 mb-2">{{ Str::limit($card->description, 100) }}</p>
                        @endif
                        
                        <div class="flex gap-3 text-sm text-gray-500">
                            <span><i class="fas fa-user"></i> {{ $card->creator->full_name ?? 'Unknown' }}</span>
                            <span><i class="fas fa-clock"></i> {{ $card->created_at->diffForHumans() }}</span>
                            @if($card->priority)
                            <span class="px-2 py-0.5 rounded text-xs font-semibold
                                {{ $card->priority == 'High' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $card->priority == 'Medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $card->priority == 'Low' ? 'bg-green-100 text-green-800' : '' }}
                            ">
                                {{ $card->priority }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2 mt-3">
                    <form action="{{ route('lead.review.accept', $card->card_id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-check mr-1"></i> Accept
                        </button>
                    </form>
                    
                    <button onclick="openRejectModal({{ $card->card_id }}, '{{ $card->title }}')" 
                            class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-times mr-1"></i> Reject
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    @endif
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold mb-4">Reject Card</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <input type="hidden" id="rejectCardId" name="card_id">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                <textarea name="reason" rows="4" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"
                          placeholder="Jelaskan mengapa card ditolak..."></textarea>
            </div>
            <div class="flex gap-2 justify-end">
                <button type="button" onclick="closeRejectModal()" 
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Reject
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRejectModal(cardId, cardTitle) {
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectModal').classList.add('flex');
    document.getElementById('rejectCardId').value = cardId;
    document.getElementById('rejectForm').action = `/lead/review/${cardId}/reject`;
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectModal').classList.remove('flex');
}
</script>
@endsection
