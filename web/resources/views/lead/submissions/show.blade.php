@extends('layouts.app')

@section('title', 'Review Submission')
@section('subtitle', $card->card_title)

@section('content')
<div class="fade-in">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('lead.submissions.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-600/20 text-gray-300 border border-gray-500/30 hover:bg-gray-600/30 transition-all">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Submissions
        </a>
    </div>

    <!-- Success/Error Messages -->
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

    @if($errors->any())
    <div class="glass-card p-4 mb-4 bg-red-500/10 border border-red-500/30">
        <div class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
            <div>
                <p class="text-red-400 font-semibold mb-2">Ada kesalahan:</p>
                <ul class="text-red-300 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Card Details -->
            <div class="glass-card p-6">
                <h2 class="text-xl font-semibold text-white mb-6">📋 Submission Details</h2>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Project</label>
                        <p class="text-white">{{ $card->board->project->project_name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Board</label>
                        <p class="text-white">{{ $card->board->board_name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Dikerjakan Oleh</label>
                        <div class="flex items-center gap-2 mt-2 flex-wrap">
                            @foreach($card->assignees as $user)
                                @php
                                    $memberRole = strtolower($user->pivot->role ?? 'member');
                                @endphp
                                <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-gradient-to-br 
                                    @if($memberRole === 'developer') from-green-500/20 to-emerald-600/20 border border-green-500/30
                                    @elseif($memberRole === 'designer') from-purple-500/20 to-pink-600/20 border border-purple-500/30
                                    @else from-blue-500/20 to-cyan-600/20 border border-blue-500/30
                                    @endif">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br 
                                        @if($memberRole === 'developer') from-green-500 to-emerald-600
                                        @elseif($memberRole === 'designer') from-purple-500 to-pink-600
                                        @else from-blue-500 to-cyan-600
                                        @endif
                                        flex items-center justify-center text-white text-xs font-bold">
                                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-white text-sm font-semibold">{{ $user->full_name }}</p>
                                        <p class="text-gray-400 text-xs">{{ ucfirst($memberRole) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Deskripsi</label>
                        <div class="text-white prose max-w-none">
                            {!! nl2br(e($card->description)) !!}
                        </div>
                    </div>

                    @if($card->submission_link)
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">
                            <i class="fas fa-link"></i>
                            Link Submission
                        </label>
                        <a href="{{ $card->submission_link }}" target="_blank" 
                           class="inline-flex items-center gap-2 px-4 py-3 rounded-lg bg-gradient-to-r from-blue-500/20 to-cyan-500/20 border border-blue-500/30 text-blue-400 hover:bg-blue-500/30 transition-all">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Buka Link Submission</span>
                        </a>
                    </div>
                    @endif

                    @if($card->files && $card->files->isNotEmpty())
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">
                            <i class="fas fa-paperclip"></i>
                            File Terlampir ({{ $card->files->count() }})
                        </label>
                        <div class="space-y-2">
                            @foreach($card->files as $file)
                            @php
                                $isLink = strtolower($file->file_type) === 'link';
                                $fileUrl = $isLink ? $file->file_path : Storage::url($file->file_path);
                                $buttonIcon = $isLink ? 'fa-external-link-alt' : 'fa-download';
                                $buttonText = $isLink ? 'Buka Link' : 'Unduh File';
                            @endphp
                            <a href="{{ $fileUrl }}" target="_blank" 
                               class="flex items-center justify-between gap-3 px-4 py-3 rounded-lg bg-blue-500/10 border border-blue-500/30 text-blue-400 hover:bg-blue-500/20 transition-all">
                                <div class="flex items-center gap-2">
                                    <i class="fas {{ $buttonIcon }}"></i>
                                    <span>{{ $file->file_name }}</span>
                                </div>
                                <span class="text-xs uppercase tracking-wide">{{ $buttonText }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Comments -->
            <div class="glass-card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">💬 Komentar & Catatan</h3>
                
                <!-- Add Comment Form -->
                <form method="POST" action="{{ route('projects.cards.comments.store', [$card->project_id, $card->card_id]) }}">
                    @csrf
                    <div class="mb-3">
                        <textarea name="comment_text" rows="3" 
                            class="w-full px-4 py-3 rounded-lg bg-gray-800/50 border border-gray-600 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                            placeholder="Tambahkan komentar..." required></textarea>
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 font-medium transition-all">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Komentar
                    </button>
                </form>

                @if($card->comments && $card->comments->isNotEmpty())
                <div class="border-t border-gray-700 pt-6 mt-6"></div>
                <div class="space-y-4">
                    @foreach($card->comments as $comment)
                    <div class="border-l-4 border-blue-500 pl-4 py-2">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="text-sm font-medium text-white">{{ $comment->user->full_name ?? 'Unknown User' }}</p>
                                <p class="text-xs text-gray-500">{{ optional($comment->created_at)->diffForHumans() }}</p>
                            </div>
                        </div>
                        <p class="text-gray-300 whitespace-pre-line">{{ $comment->content }}</p>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Review Actions -->
            <div class="glass-card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">✅ Review Actions</h3>

                <div class="space-y-4">
                    <!-- Approve Form -->
                    <form method="POST" action="{{ route('lead.submissions.accept', $card->card_id) }}">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Catatan Approval (Opsional)</label>
                            <textarea name="notes" rows="3" 
                                class="w-full px-3 py-2 rounded-lg bg-gray-800/50 border border-gray-600 text-white placeholder-gray-500 focus:ring-2 focus:ring-green-500 focus:border-transparent" 
                                placeholder="Tambahkan catatan approval..."></textarea>
                        </div>
                        <button type="submit" class="w-full mt-3 px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 font-medium transition-all">
                            <i class="fas fa-check mr-2"></i>Terima Submission
                        </button>
                    </form>

                    <div class="border-t border-gray-700 pt-4"></div>

                    <!-- Reject Form -->
                    <form method="POST" action="{{ route('lead.submissions.reject', $card->card_id) }}">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">
                                Alasan Penolakan <span class="text-red-400">*</span>
                            </label>
                            <textarea name="rejection_reason" rows="3" required minlength="10"
                                class="w-full px-3 py-2 rounded-lg bg-gray-800/50 border border-gray-600 text-white placeholder-gray-500 focus:ring-2 focus:ring-red-500 focus:border-transparent" 
                                placeholder="Berikan alasan penolakan (minimal 10 karakter)..."></textarea>
                        </div>
                        <button type="submit" class="w-full mt-3 px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 font-medium transition-all">
                            <i class="fas fa-times mr-2"></i>Tolak Submission
                        </button>
                    </form>
                </div>
            </div>

            <!-- Card Info -->
            <div class="glass-card p-6">
                <h3 class="text-lg font-semibold text-white mb-4">ℹ️ Informasi Card</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-400">Status:</span>
                        <span class="px-2 py-1 rounded-lg text-xs font-semibold bg-yellow-500/20 text-yellow-300 border border-yellow-500/50">
                            {{ ucfirst($card->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-400">Priority:</span>
                        <span class="px-2 py-1 rounded-lg text-xs font-semibold
                            @if($card->priority === 'high') bg-red-500/20 text-red-300 border border-red-500/50
                            @elseif($card->priority === 'medium') bg-yellow-500/20 text-yellow-300 border border-yellow-500/50
                            @else bg-gray-500/20 text-gray-300 border border-gray-500/50
                            @endif">
                            {{ ucfirst($card->priority ?? 'Normal') }}
                        </span>
                    </div>
                    @if($card->due_date)
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-400">Due Date:</span>
                        <span class="text-sm text-white font-medium">{{ $card->due_date->format('d M Y') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-400">Disubmit:</span>
                        <span class="text-sm text-white">{{ $card->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
