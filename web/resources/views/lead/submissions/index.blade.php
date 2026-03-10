@extends('layouts.app')

@section('title', 'Submissions')
@section('subtitle', 'Review dan approve tugas yang sudah selesai')

@section('content')
<div class="fade-in">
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

        @if(session('success'))
        <div class="glass-card p-4 mb-4 bg-green-500/10 border border-green-500/30">
            <p class="text-green-400">{{ session('success') }}</p>
        </div>
        @endif

        @if(session('error'))
        <div class="glass-card p-4 mb-4 bg-red-500/10 border border-red-500/30">
            <p class="text-red-400">{{ session('error') }}</p>
        </div>
        @endif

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

                                <!-- Files/Attachments -->
                                @if($card->files && $card->files->count() > 0)
                                    <div class="mb-3">
                                        <p class="text-xs text-gray-500 mb-2">
                                            <i class="fas fa-paperclip"></i>
                                            {{ $card->files->count() }} File terlampir
                                        </p>
                                    </div>
                                @endif

                                <!-- Updated Time -->
                                <div class="text-xs text-gray-500 mb-2">
                                    <i class="far fa-clock"></i>
                                    Disubmit {{ $card->updated_at->diffForHumans() }}
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col gap-2">
                                <a href="{{ route('lead.submissions.show', $card->card_id) }}" 
                                   class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-blue-600/20 text-blue-400 border border-blue-500/30 hover:bg-blue-600/30 transition-all text-sm whitespace-nowrap">
                                    <i class="fas fa-eye"></i>
                                    Review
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
@endsection
