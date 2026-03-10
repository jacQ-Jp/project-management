@extends('layouts.app')

@section('title', $card->card_title)

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Floating Timer Widget (jika ada active atau paused timer) -->
    @if($activeTimer)
    <div 
        x-data="{ 
            // Get start time as timestamp directly from PHP to avoid timezone issues
            startTimeMs: {{ strtotime($activeTimer->started_at) * 1000 }},
            accumulatedSeconds: {{ $accumulatedSeconds ?? 0 }},
            timer: '00:00:00',
            elapsedSeconds: 0,
            updateTimer() {
                // Get current timestamp
                const nowMs = Date.now();
                
                // Calculate difference in seconds from current session start
                const currentSessionSeconds = Math.max(0, Math.floor((nowMs - this.startTimeMs) / 1000));
                
                // Total = accumulated from previous sessions + current session
                this.elapsedSeconds = this.accumulatedSeconds + currentSessionSeconds;
                
                const hours = Math.floor(this.elapsedSeconds / 3600);
                const minutes = Math.floor((this.elapsedSeconds % 3600) / 60);
                const seconds = this.elapsedSeconds % 60;
                
                this.timer = String(hours).padStart(2, '0') + ':' + 
                            String(minutes).padStart(2, '0') + ':' + 
                            String(seconds).padStart(2, '0');
            }
        }" 
        x-init="
            updateTimer(); 
            setInterval(() => updateTimer(), 1000);
        "
        class="fixed top-20 right-6 z-50 bg-gradient-to-br from-blue-600 to-purple-600 text-white px-6 py-4 rounded-xl shadow-2xl border border-white/20 backdrop-blur-lg"
    >
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                <div class="text-xs opacity-80">⏱️ Time Tracking</div>
            </div>
            <div class="text-3xl font-bold font-mono tracking-wider" x-text="timer">00:00:00</div>
            <div class="flex gap-2">
                <form action="{{ route('member.cards.pauseTimer', $card->card_id) }}" method="POST" class="inline">
                    @csrf
                    <button 
                        type="submit"
                        class="px-4 py-2 bg-yellow-600/80 hover:bg-yellow-600 rounded-lg text-sm font-medium transition-colors backdrop-blur-sm"
                        title="Pause timer"
                    >
                        <i class="fas fa-pause mr-1"></i> Pause
                    </button>
                </form>
                <form action="{{ route('member.cards.stopTimer', $card->card_id) }}" method="POST" class="inline">
                    @csrf
                    <button 
                        type="submit"
                        class="px-4 py-2 bg-red-600/80 hover:bg-red-600 rounded-lg text-sm font-medium transition-colors backdrop-blur-sm"
                        onclick="return confirm('Stop timer? Elapsed time: ' + this.closest('[x-data]').__x.$data.timer)"
                    >
                        <i class="fas fa-stop mr-1"></i> Stop
                    </button>
                </form>
            </div>
        </div>
    </div>
    @elseif($pausedTimer)
    <div 
        x-data="{ 
            // Show total accumulated time (all completed sessions + paused session)
            totalSeconds: {{ $accumulatedSeconds }},
            timer: '00:00:00',
            updateTimer() {
                // Display the accumulated time (static, not running)
                const totalSecs = Math.max(0, this.totalSeconds);
                const hours = Math.floor(totalSecs / 3600);
                const minutes = Math.floor((totalSecs % 3600) / 60);
                const seconds = totalSecs % 60;
                
                this.timer = String(hours).padStart(2, '0') + ':' + 
                            String(minutes).padStart(2, '0') + ':' + 
                            String(seconds).padStart(2, '0');
            }
        }" 
        x-init="updateTimer()"
        class="fixed top-20 right-6 z-50 bg-gradient-to-br from-gray-700 to-gray-800 text-white px-6 py-4 rounded-xl shadow-2xl border border-gray-600/50 backdrop-blur-lg"
    >
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                <div class="text-xs opacity-80">⏸️ Timer Paused</div>
            </div>
            <div class="text-3xl font-bold font-mono tracking-wider" x-text="timer">00:00:00</div>
            <div class="flex gap-2">
                <form action="{{ route('member.cards.resumeTimer', $card->card_id) }}" method="POST" class="inline">
                    @csrf
                    <button 
                        type="submit"
                        class="px-4 py-2 bg-green-600/80 hover:bg-green-600 rounded-lg text-sm font-medium transition-colors backdrop-blur-sm"
                        title="Resume timer"
                    >
                        <i class="fas fa-play mr-1"></i> Resume
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('member.projects') }}" class="p-2 hover:bg-gray-700/50 rounded-lg transition-colors" title="Back to My Projects">
                <i class="fas fa-arrow-left text-gray-400"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-white">{{ $card->card_title }}</h1>
                <p class="text-gray-400 mt-1">
                    in <span class="text-blue-400">{{ $card->board->board_name ?? 'N/A' }}</span> • 
                    <span class="text-purple-400">{{ $project->project_name ?? 'N/A' }}</span>
                </p>
            </div>
        </div>
        
        <!-- Status Badge -->
        <div>
            @php
                $statusColors = [
                    'To Do' => 'bg-gray-600/20 text-gray-400 border-gray-500/30',
                    'In Progress' => 'bg-yellow-600/20 text-yellow-400 border-yellow-500/30',
                    'Done' => 'bg-green-600/20 text-green-400 border-green-500/30',
                ];
                $statusIcons = [
                    'To Do' => 'fas fa-circle',
                    'In Progress' => 'fas fa-spinner',
                    'Done' => 'fas fa-check-circle',
                ];
            @endphp
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium border {{ $statusColors[$card->status] ?? '' }}">
                <i class="{{ $statusIcons[$card->status] ?? 'fas fa-circle' }}"></i>
                {{ $card->status }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Description -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-align-left text-blue-400"></i>
                    Description
                </h2>
                <div class="text-gray-300 whitespace-pre-wrap">
                    {{ $card->description ?: 'No description provided.' }}
                </div>
            </div>

            <!-- Subtasks -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6" x-data="{ showAddSubtask: false }">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i class="fas fa-tasks text-blue-400"></i>
                        Subtasks
                        <span class="text-sm text-gray-400">({{ $card->subtasks->count() }})</span>
                    </h2>
                    <button @click="showAddSubtask = !showAddSubtask" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center gap-2">
                        <i class="fas fa-plus"></i>
                        <span>Add Subtask</span>
                    </button>
                </div>

                <!-- Add Subtask Form -->
                <div x-show="showAddSubtask" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     class="mb-4 bg-gray-700/30 border border-gray-600 rounded-lg p-4">
                    <form action="{{ route('member.cards.subtasks.store', $card->card_id) }}" method="POST">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Subtask Title</label>
                                <input type="text" name="subtask_title" required
                                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500"
                                       placeholder="Enter subtask title...">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Description (Optional)</label>
                                <textarea name="description" rows="2"
                                          class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500"
                                          placeholder="Enter subtask description..."></textarea>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                                    <i class="fas fa-check mr-1"></i> Create
                                </button>
                                <button type="button" @click="showAddSubtask = false" 
                                        class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                                    <i class="fas fa-times mr-1"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Subtasks List -->
                @if($card->subtasks && $card->subtasks->count() > 0)
                <div class="space-y-2">
                    @foreach($card->subtasks as $subtask)
                    <div class="bg-gray-700/30 border border-gray-600 rounded-lg p-4 flex items-center justify-between">
                        <div class="flex items-start gap-3 flex-1">
                            <div class="mt-1">
                                @if($subtask->status === 'done')
                                <i class="fas fa-check-circle text-green-400 text-xl"></i>
                                @elseif($subtask->status === 'in_progress')
                                <i class="fas fa-spinner text-blue-400 text-xl"></i>
                                @else
                                <i class="far fa-circle text-gray-400 text-xl"></i>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="text-white font-medium {{ $subtask->status === 'done' ? 'line-through text-gray-400' : '' }}">
                                    {{ $subtask->subtask_title }}
                                </h3>
                                @if($subtask->description)
                                <p class="text-gray-400 text-sm mt-1">{{ $subtask->description }}</p>
                                @endif
                                <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                                    <span class="px-2 py-1 rounded 
                                        {{ $subtask->status === 'done' ? 'bg-green-500/20 text-green-400' : '' }}
                                        {{ $subtask->status === 'in_progress' ? 'bg-blue-500/20 text-blue-400' : '' }}
                                        {{ $subtask->status === 'todo' ? 'bg-gray-500/20 text-gray-400' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $subtask->status)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            @if($subtask->status !== 'done')
                            <form action="{{ route('member.cards.subtasks.update-status', [$card->card_id, $subtask->subtask_id]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $subtask->status === 'todo' ? 'in_progress' : 'done' }}">
                                <button type="submit" class="px-3 py-1 {{ $subtask->status === 'todo' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-green-600 hover:bg-green-700' }} text-white rounded transition-colors text-sm">
                                    <i class="fas {{ $subtask->status === 'todo' ? 'fa-play' : 'fa-check' }} mr-1"></i>
                                    {{ $subtask->status === 'todo' ? 'Start' : 'Complete' }}
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('member.cards.subtasks.destroy', [$card->card_id, $subtask->subtask_id]) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this subtask?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded transition-colors text-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-tasks text-4xl mb-2 opacity-30"></i>
                    <p>No subtasks yet. Click "Add Subtask" to create one.</p>
                </div>
                @endif
            </div>

            <!-- Attachments -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 relative overflow-visible" style="z-index: 30;" x-data="{ showUpload: false }">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i class="fas fa-paperclip text-green-400"></i>
                        Attachments
                    </h2>
                    @if($card->status !== 'Done')
                    <button 
                        @click="showUpload = !showUpload"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors"
                    >
                        <i class="fas fa-plus mr-2"></i>Add Attachment
                    </button>
                    @endif
                </div>

                <!-- Upload Form - Link Only -->
                <div x-show="showUpload" 
                     x-cloak 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-2"
                     class="mb-6 p-5 bg-gray-700 border-2 border-gray-600 rounded-lg shadow-2xl" 
                     style="z-index: 40; position: relative;">
                    <form action="{{ route('member.cards.uploadAttachment', $card->card_id) }}" method="POST">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">
                                    <i class="fas fa-link mr-2"></i>Link Attachment (GitHub, Drive, Figma, etc.)
                                </label>
                                <input 
                                    type="url" 
                                    name="link"
                                    placeholder="https://github.com/username/repo or https://drive.google.com/..."
                                    required
                                    class="w-full px-4 py-2 bg-gray-600 border border-gray-500 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50"
                                >
                                <p class="mt-2 text-xs text-gray-400">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Paste a link to your work (GitHub repo, Google Drive, Figma, etc.)
                                </p>
                            </div>
                            <div class="flex gap-2 pt-2">
                                <button type="submit" class="flex-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors shadow-md hover:shadow-lg">
                                    <i class="fas fa-plus mr-2"></i>Add Link
                                </button>
                                <button type="button" @click="showUpload = false" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-lg transition-colors shadow-md">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Attachments List -->
                @if($card->files && $card->files->count() > 0)
                <div class="space-y-2">
                    @foreach($card->files as $file)
                    <div class="flex items-center justify-between p-3 bg-gray-700/30 rounded-lg hover:bg-gray-700/50 transition-colors">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <i class="fas fa-file text-blue-400 text-xl"></i>
                            <div class="flex-1 min-w-0">
                                <a href="{{ $file->file_path }}" target="_blank" class="text-blue-400 hover:underline block truncate">
                                    {{ $file->file_name }}
                                </a>
                                <div class="text-xs text-gray-500">
                                    {{ $file->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        <a href="{{ $file->file_path }}" target="_blank" class="p-2 text-gray-400 hover:text-white transition-colors">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-paperclip text-4xl mb-3 opacity-50"></i>
                    <p>No attachments yet</p>
                </div>
                @endif
                
                <!-- Submit for Review Button -->
                @if($card->status !== 'Done')
                <div class="mt-6 p-4 bg-green-600/10 border-2 border-green-500/30 rounded-lg">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-400 text-3xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-white mb-2">Ready to Submit?</h3>
                            <p class="text-gray-300 text-sm mb-4">
                                Submit tugas ini untuk direview oleh Team Lead. Link attachment bersifat opsional.
                            </p>
                            <form action="{{ route('member.cards.submitForReview', $card->card_id) }}" method="POST" class="space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Link (Optional)</label>
                                    <input 
                                        type="url" 
                                        name="link" 
                                        placeholder="https://... (optional)"
                                        class="w-full px-4 py-2 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500"
                                    >
                                </div>
                                <button type="submit" 
                                        class="w-full px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white rounded-lg font-semibold transition-all transform hover:scale-105 shadow-lg hover:shadow-green-500/50 flex items-center justify-center gap-2">
                                    <i class="fas fa-paper-plane"></i>
                                    Submit for Review
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Comments -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 relative" style="z-index: 10;">
                <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-comments text-yellow-400"></i>
                    Comments
                </h2>

                <!-- Add Comment Form -->
                <form action="{{ route('member.cards.addComment', $card->card_id) }}" method="POST" class="mb-6 relative z-10">
                    @csrf
                    <textarea 
                        name="comment_text"
                        rows="3"
                        placeholder="Write a comment..."
                        class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 resize-none"
                        required
                    ></textarea>
                    <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                        <i class="fas fa-paper-plane mr-2"></i>Post Comment
                    </button>
                </form>

                <!-- Comments List -->
                @if($card->comments && $card->comments->count() > 0)
                <div class="space-y-4">
                    @foreach($card->comments->sortByDesc('created_at') as $comment)
                    <div class="flex gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-semibold flex-shrink-0">
                            {{ strtoupper(substr($comment->user->full_name ?? $comment->user->username, 0, 2)) }}
                        </div>
                        <div class="flex-1">
                            <div class="bg-gray-700/30 rounded-lg p-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="font-semibold text-white">{{ $comment->user->full_name ?? $comment->user->username }}</span>
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-300">{{ $comment->content }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-comments text-4xl mb-3 opacity-50"></i>
                    <p>No comments yet. Be the first to comment!</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Actions -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h3 class="font-semibold text-white mb-4">Actions</h3>
                
                <!-- Change Status -->
                <div x-data="statusManager()" class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Change Status</label>
                        @php
                            // Get current assignment status for this user
                            $currentAssignment = $card->assignees->where('user_id', auth()->id())->first();
                            $currentStatus = $currentAssignment ? $currentAssignment->pivot->status : 'todo';
                        @endphp
                        <select 
                            x-model="status"
                            @change="updateStatus()"
                            class="w-full px-4 py-2 bg-gray-700/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500"
                            :disabled="loading"
                        >
                            <option value="todo">To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="done">Done</option>
                        </select>
                        <p class="text-xs text-gray-400 mt-1" x-text="statusMessage"></p>
                        <div x-show="loading" class="text-xs text-blue-400 mt-1">
                            <i class="fas fa-spinner fa-spin"></i> Updating...
                        </div>
                        <div x-show="error" class="text-xs text-red-400 mt-1" x-text="error"></div>
                    </div>
                </div>

                <script>
                function statusManager() {
                    return {
                        status: '{{ $currentStatus }}',
                        loading: false,
                        error: '',
                        statusMessage: '',
                        
                        init() {
                            this.updateStatusMessage();
                        },
                        
                        updateStatusMessage() {
                            switch(this.status) {
                                case 'in_progress':
                                    this.statusMessage = '⏱️ Timer is running';
                                    break;
                                case 'done':
                                    this.statusMessage = '✅ Completed - Waiting for approval';
                                    break;
                                default:
                                    this.statusMessage = '📋 Not started';
                            }
                        },
                        
                        async updateStatus() {
                            this.loading = true;
                            this.error = '';
                            
                            try {
                                const response = await fetch('{{ route('member.cards.updateStatus', $card->card_id) }}', {
                                    method: 'PATCH',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        status: this.status
                                    })
                                });
                                
                                const data = await response.json();
                                
                                if (data.success) {
                                    this.updateStatusMessage();
                                    
                                    // Show success message
                                    const successDiv = document.createElement('div');
                                    successDiv.className = 'fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                                    successDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>' + data.message;
                                    document.body.appendChild(successDiv);
                                    
                                    setTimeout(() => {
                                        successDiv.remove();
                                        // Reload page to update timer widget and other UI elements
                                        window.location.reload();
                                    }, 1500);
                                } else {
                                    this.error = data.error || 'Failed to update status';
                                }
                            } catch (err) {
                                this.error = 'Network error. Please try again.';
                                console.error('Error updating status:', err);
                            } finally {
                                this.loading = false;
                            }
                        }
                    }
                }
                </script>
            </div>

            <!-- Details -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h3 class="font-semibold text-white mb-4">Details</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <div class="text-gray-400 mb-1">Priority</div>
                        @php
                            $priorityColors = [
                                'Low' => 'bg-green-600/20 text-green-400',
                                'Medium' => 'bg-yellow-600/20 text-yellow-400',
                                'High' => 'bg-red-600/20 text-red-400',
                            ];
                        @endphp
                        <span class="inline-block px-0 py-1 rounded-full {{ $priorityColors[$card->priority] ?? '' }}">
                            {{ $card->priority }}
                        </span>
                    </div>
                    
                    <div>
                        <div class="text-gray-400 mb-1">Due Date</div>
                        <div class="text-white">
                            {{ $card->due_date ? \Carbon\Carbon::parse($card->due_date)->format('M d, Y') : 'No due date' }}
                        </div>
                    </div>
                    
                    <div>
                        <div class="text-gray-400 mb-1">Estimated Hours</div>
                        <div class="text-white">{{ $card->estimated_hours ?? 0 }}h</div>
                    </div>
                    
                    <div>
                        <div class="text-gray-400 mb-1">Actual Hours</div>
                        <div class="text-white">{{ $card->actual_hours ?? 0 }}h</div>
                    </div>
                    
                    <div>
                        <div class="text-gray-400 mb-1">Created</div>
                        <div class="text-white">{{ $card->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Time Logs -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h3 class="font-semibold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-clock text-blue-400"></i>
                    Time Logs
                </h3>
                
                @php
                    // Filter only valid time logs (completed with positive duration)
                    $validTimeLogs = $card->timeLogs->filter(function($log) {
                        return $log->stopped_at && $log->duration_minutes > 0;
                    });
                    
                    // Get current user assignment status
                    $currentAssignment = $card->assignees->where('user_id', auth()->id())->first();
                    $assignmentStatus = $currentAssignment ? $currentAssignment->pivot->status : 'todo';
                @endphp
                
                <div class="space-y-2">
                    @if($validTimeLogs->count() > 0)
                        @foreach($validTimeLogs as $log)
                        @php
                            // duration_minutes stores SECONDS for accuracy
                            $totalSeconds = max(0, $log->duration_minutes);
                            $hours = floor($totalSeconds / 3600);
                            $mins = floor(($totalSeconds % 3600) / 60);
                            $secs = $totalSeconds % 60;
                        @endphp
                        <div class="p-3 bg-gray-700/30 rounded-lg hover:bg-gray-700/50 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-stopwatch text-blue-400"></i>
                                    <span class="text-white font-bold font-mono text-lg">
                                        {{ sprintf('%02d:%02d:%02d', $hours, $mins, $secs) }}
                                    </span>
                                    @if($log->role)
                                    <span class="px-2 py-0.5 text-xs rounded-full
                                        @if($log->role === 'developer') bg-blue-600/20 text-blue-400 border border-blue-500/30
                                        @elseif($log->role === 'designer') bg-purple-600/20 text-purple-400 border border-purple-500/30
                                        @elseif($log->role === 'tester') bg-green-600/20 text-green-400 border border-green-500/30
                                        @elseif($log->role === 'reviewer') bg-yellow-600/20 text-yellow-400 border border-yellow-500/30
                                        @else bg-gray-600/20 text-gray-400 border border-gray-500/30
                                        @endif">
                                        <i class="fas fa-user-tag mr-1"></i>{{ ucfirst($log->role) }}
                                    </span>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ \Carbon\Carbon::parse($log->started_at)->format('M d, H:i') }}
                                </span>
                            </div>
                            <div class="text-xs text-gray-400 space-y-1">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-play text-green-400"></i>
                                    <span>Started: {{ \Carbon\Carbon::parse($log->started_at)->format('H:i:s') }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-stop text-red-400"></i>
                                    <span>Stopped: {{ \Carbon\Carbon::parse($log->stopped_at)->format('H:i:s') }}</span>
                                </div>
                            </div>
                            @if($log->description)
                            <p class="text-sm text-gray-400 mt-2 pl-4 border-l-2 border-gray-600">{{ $log->description }}</p>
                            @endif
                        </div>
                        @endforeach
                        
                        <div class="pt-3 mt-3 border-t-2 border-gray-700/50">
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-600/10 to-purple-600/10 rounded-lg border border-blue-500/30">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-clock text-blue-400 text-lg"></i>
                                    <span class="text-gray-300 font-medium">Total Waktu Kerja:</span>
                                </div>
                                @php
                                    // Sum all seconds from time logs
                                    $totalSeconds = $validTimeLogs->sum('duration_minutes');
                                    $totalHours = floor($totalSeconds / 3600);
                                    $totalMins = floor(($totalSeconds % 3600) / 60);
                                    $totalSecs = $totalSeconds % 60;
                                @endphp
                                <div class="text-right">
                                    <div class="text-white font-bold font-mono text-xl">
                                        {{ sprintf('%02d:%02d:%02d', $totalHours, $totalMins, $totalSecs) }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ $totalHours }}h {{ $totalMins }}m {{ $totalSecs }}s
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-gray-500">
                                <i class="fas fa-clock text-4xl opacity-30 mb-3"></i>
                                <p class="text-sm mb-2">Belum ada time log yang tercatat</p>
                                @if($activeTimer)
                                <div class="mt-4 p-3 bg-blue-500/10 border border-blue-500/30 rounded-lg inline-block">
                                    <p class="text-blue-400 text-sm">
                                        <i class="fas fa-circle-notch fa-spin mr-2"></i>
                                        Timer sedang berjalan...
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        Ubah status ke "Done" untuk mencatat waktu kerja
                                    </p>
                                </div>
                                @elseif($assignmentStatus === 'done')
                                <div class="mt-4 p-3 bg-green-500/10 border border-green-500/30 rounded-lg inline-block">
                                    <p class="text-green-400 text-sm">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        Task selesai tanpa time log
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        Timer tidak dijalankan saat mengerjakan task ini
                                    </p>
                                </div>
                                @else
                                <p class="text-xs text-gray-500 mt-2">
                                    Ubah status ke "In Progress" untuk memulai timer
                                </p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
[x-cloak] { display: none !important; }
</style>
@endsection
