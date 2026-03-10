@extends('layouts.app')

@section('title', 'Card: ' . $card->card_title)
@section('subtitle', 'Admin Monitoring - Read Only')

@section('content')
<div class="space-y-6">
    <!-- Back Button & Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.projects.boards', $project) }}" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg transition-colors inline-flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Boards</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-white">{{ $card->card_title }}</h1>
                <p class="text-sm text-gray-400 mt-1">
                    <i class="fas fa-eye text-xs"></i> Monitoring Mode (Read-Only)
                </p>
            </div>
        </div>
        
        <!-- Status Badges -->
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 text-sm font-semibold rounded
                @if($card->priority === 'high') bg-red-500/20 text-red-400
                @elseif($card->priority === 'medium') bg-yellow-500/20 text-yellow-400
                @else bg-green-500/20 text-green-400
                @endif">
                <i class="fas fa-flag text-xs"></i> {{ ucfirst($card->priority) }} Priority
            </span>
            
            <span class="px-3 py-1.5 text-sm font-semibold rounded
                @if($card->status === 'accept') bg-green-500/20 text-green-400
                @elseif($card->status === 'reject') bg-red-500/20 text-red-400
                @else bg-yellow-500/20 text-yellow-400
                @endif">
                @if($card->status === 'accept')
                    <i class="fas fa-check-circle text-xs"></i> Accepted
                @elseif($card->status === 'reject')
                    <i class="fas fa-times-circle text-xs"></i> Rejected
                @else
                    <i class="fas fa-clock text-xs"></i> Pending
                @endif
            </span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Card Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Card Info -->
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
                <h2 class="text-lg font-bold text-white mb-4">Card Information</h2>
                
                <div class="space-y-4">
                    <!-- Description -->
                    <div>
                        <label class="text-sm text-gray-400 block mb-2">Description</label>
                        <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-white">
                            {{ $card->description ?: 'No description provided' }}
                        </div>
                    </div>

                    <!-- Board & Status -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm text-gray-400 block mb-2">Board</label>
                            <div class="bg-gray-900 border border-gray-700 rounded-lg p-3 text-white flex items-center gap-2">
                                @if($card->board->status === 'todo')
                                    <i class="fas fa-clipboard-list text-gray-400"></i>
                                @elseif($card->board->status === 'in_progress')
                                    <i class="fas fa-spinner text-blue-400"></i>
                                @elseif($card->board->status === 'review')
                                    <i class="fas fa-eye text-yellow-400"></i>
                                @else
                                    <i class="fas fa-check-circle text-green-400"></i>
                                @endif
                                <span>{{ $card->board->board_name }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="text-sm text-gray-400 block mb-2">Due Date</label>
                            <div class="bg-gray-900 border border-gray-700 rounded-lg p-3 text-white flex items-center gap-2">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <span>{{ $card->due_date ? \Carbon\Carbon::parse($card->due_date)->format('M d, Y') : 'Not set' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Created By -->
                    <div>
                        <label class="text-sm text-gray-400 block mb-2">Created By</label>
                        <div class="bg-gray-900 border border-gray-700 rounded-lg p-3 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-orange-600 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($card->creator->full_name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="text-white font-semibold">{{ $card->creator->full_name }}</div>
                                <div class="text-xs text-gray-400">{{ $card->created_at->format('M d, Y H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assigned Members -->
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
                <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-users"></i>
                    Assigned Members
                </h2>
                
                @if($card->assignees && $card->assignees->count() > 0)
                <div class="space-y-3">
                    @foreach($card->assignees as $assignee)
                    @php
                        $assigneeRole = strtolower($assignee->pivot->role ?? 'member');
                        $bgColor = $assigneeRole === 'developer' ? 'from-blue-500 to-cyan-600' : 
                                   ($assigneeRole === 'designer' ? 'from-purple-500 to-pink-600' : 'from-gray-500 to-gray-600');
                        $assignment = $assignee->pivot;
                    @endphp
                    <div class="bg-gray-900 border border-gray-700 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br {{ $bgColor }} flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($assignee->full_name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="text-white font-semibold">{{ $assignee->full_name }}</div>
                                    <div class="text-xs text-gray-400">{{ ucfirst($assigneeRole) }}</div>
                                </div>
                            </div>
                            
                            <!-- Assignment Status -->
                            <span class="px-3 py-1.5 text-xs font-semibold rounded
                                @if($assignment->status === 'done') bg-green-500/20 text-green-400
                                @elseif($assignment->status === 'in_progress') bg-blue-500/20 text-blue-400
                                @else bg-gray-500/20 text-gray-400
                                @endif">
                                @if($assignment->status === 'done')
                                    <i class="fas fa-check-circle"></i> Completed
                                @elseif($assignment->status === 'in_progress')
                                    <i class="fas fa-spinner"></i> In Progress
                                @else
                                    <i class="fas fa-clock"></i> To Do
                                @endif
                            </span>
                        </div>
                        
                        <!-- Time Info -->
                        @if($assignment->started_at || $assignment->completed_at)
                        <div class="mt-3 pt-3 border-t border-gray-700 grid grid-cols-2 gap-3 text-xs">
                            @if($assignment->started_at)
                            <div>
                                <span class="text-gray-400">Started:</span>
                                <span class="text-white ml-1">{{ \Carbon\Carbon::parse($assignment->started_at)->format('M d, H:i') }}</span>
                            </div>
                            @endif
                            @if($assignment->completed_at)
                            <div>
                                <span class="text-gray-400">Completed:</span>
                                <span class="text-white ml-1">{{ \Carbon\Carbon::parse($assignment->completed_at)->format('M d, H:i') }}</span>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-user-slash text-4xl text-gray-600 mb-3"></i>
                    <p class="text-gray-400">No members assigned to this card</p>
                </div>
                @endif
            </div>

            <!-- Attachments -->
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
                <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-paperclip"></i>
                    Attachments ({{ $card->files->count() }})
                </h2>
                
                @if($card->files && $card->files->count() > 0)
                <div class="space-y-3">
                    @foreach($card->files as $file)
                    <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 hover:border-gray-600 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-blue-600/20 flex items-center justify-center flex-shrink-0">
                                    @if($file->file_type === 'link')
                                        <i class="fas fa-link text-blue-400"></i>
                                    @elseif(in_array($file->file_type, ['jpg', 'jpeg', 'png', 'gif']))
                                        <i class="fas fa-image text-blue-400"></i>
                                    @elseif($file->file_type === 'pdf')
                                        <i class="fas fa-file-pdf text-red-400"></i>
                                    @else
                                        <i class="fas fa-file text-blue-400"></i>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-white font-semibold truncate">{{ $file->file_name }}</div>
                                    <div class="text-xs text-gray-400 mt-1">
                                        Uploaded by {{ $file->uploader->full_name ?? 'Unknown' }} • 
                                        {{ $file->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                            
                            @if($file->file_type === 'link')
                            <a href="{{ $file->file_path }}" target="_blank" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-sm inline-flex items-center gap-2">
                                <i class="fas fa-external-link-alt text-xs"></i>
                                <span>Open</span>
                            </a>
                            @else
                            <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-sm inline-flex items-center gap-2">
                                <i class="fas fa-download text-xs"></i>
                                <span>Download</span>
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-paperclip text-4xl text-gray-600 mb-3"></i>
                    <p class="text-gray-400">No attachments</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column - Metadata & Activity -->
        <div class="space-y-6">
            <!-- Card Stats -->
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
                <h2 class="text-lg font-bold text-white mb-4">Statistics</h2>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400 text-sm">Assigned Members</span>
                        <span class="text-white font-semibold">{{ $card->assignees->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400 text-sm">Attachments</span>
                        <span class="text-white font-semibold">{{ $card->files->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400 text-sm">Comments</span>
                        <span class="text-white font-semibold">{{ $card->comments->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400 text-sm">Time Logs</span>
                        <span class="text-white font-semibold">{{ $card->timeLogs->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Time Tracking -->
            @if($card->timeLogs && $card->timeLogs->count() > 0)
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
                <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-clock"></i>
                    Time Logs
                </h2>
                
                <div class="space-y-3 max-h-64 overflow-y-auto custom-scrollbar">
                    @foreach($card->timeLogs->sortByDesc('started_at') as $log)
                    <div class="bg-gray-900 border border-gray-700 rounded-lg p-3">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr($log->user->full_name, 0, 1)) }}
                            </div>
                            <div class="text-white text-sm font-semibold">{{ $log->user->full_name }}</div>
                        </div>
                        <div class="text-xs text-gray-400 space-y-1">
                            @if($log->started_at)
                            <div>Started: {{ \Carbon\Carbon::parse($log->started_at)->format('M d, H:i') }}</div>
                            @endif
                            @if($log->stopped_at)
                            <div>Stopped: {{ \Carbon\Carbon::parse($log->stopped_at)->format('M d, H:i') }}</div>
                            @endif
                            @if($log->duration_minutes)
                            <div class="text-blue-400 font-semibold">
                                Duration: {{ abs($log->duration_minutes) }} minutes
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Submission Info -->
            @if($card->submission_link)
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
                <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i>
                    Submission
                </h2>
                
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-400 block mb-2">Submission Link</label>
                        <a href="{{ $card->submission_link }}" target="_blank" 
                           class="block bg-gray-900 border border-gray-700 rounded-lg p-3 text-blue-400 hover:text-blue-300 transition-colors break-all">
                            {{ Str::limit($card->submission_link, 50) }}
                            <i class="fas fa-external-link-alt text-xs ml-2"></i>
                        </a>
                    </div>
                    
                    <div>
                        <label class="text-xs text-gray-400 block mb-2">Status</label>
                        <span class="inline-block px-3 py-1.5 text-sm font-semibold rounded
                            @if($card->submission_status === 'accept') bg-green-500/20 text-green-400
                            @elseif($card->submission_status === 'rejected') bg-red-500/20 text-red-400
                            @else bg-yellow-500/20 text-yellow-400
                            @endif">
                            {{ ucfirst($card->submission_status) }}
                        </span>
                    </div>
                    
                    @if($card->rejection_reason)
                    <div>
                        <label class="text-xs text-gray-400 block mb-2">Rejection Reason</label>
                        <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-3 text-red-400 text-sm">
                            {{ $card->rejection_reason }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}
</style>
@endsection
