@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 transition-colors mb-4">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Users</span>
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Left Column: User Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- User Profile Card -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden">
                <div class="p-6 text-center">
                    <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-3xl mb-4">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-2">{{ $user->name }}</h2>
                    <p class="text-gray-400 mb-4">{{ $user->email }}</p>
                    
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-lg
                        @if($user->role === 'admin') bg-red-600/20 border border-red-500/30 text-red-400
                        @elseif($user->role === 'lead') bg-purple-600/20 border border-purple-500/30 text-purple-400
                        @elseif($user->role === 'developer') bg-blue-600/20 border border-blue-500/30 text-blue-400
                        @else bg-green-600/20 border border-green-500/30 text-green-400
                        @endif">
                        <i class="fas fa-shield-alt"></i>
                        <span>{{ ucfirst($user->role) }}</span>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-700/50 space-y-4">
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-400">User ID</span>
                        <span class="text-white font-mono">#{{ $user->id }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-400">Terdaftar</span>
                        <span class="text-white">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-400">Update Terakhir</span>
                        <span class="text-white">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="p-4 bg-gray-900/50 border-t border-gray-700/50 flex gap-2">
                    <!-- Admin can only view users (read-only) -->
                    <form 
                        id="delete-form-{{ $user->id }}" 
                        action="{{ route('admin.users.destroy', $user) }}" 
                        method="POST"
                        class="flex-1"
                    >
                        @csrf
                        @method('DELETE')
                        <button 
                            type="button"
                            onclick="confirmDelete('delete-form-{{ $user->id }}', '{{ $user->name }}')" 
                            class="w-full px-4 py-2 bg-red-600/20 text-red-400 rounded-lg hover:bg-red-600/30 border border-red-500/30 transition-all flex items-center justify-center gap-2"
                        >
                            <i class="fas fa-trash"></i>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Statistics & Tasks -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-gradient-to-br from-blue-600/20 to-blue-700/20 backdrop-blur-lg rounded-xl border border-blue-500/30 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-tasks text-blue-400 text-2xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-white mb-1">{{ $stats['total_tasks'] }}</p>
                    <p class="text-sm text-blue-300">Total Tasks</p>
                </div>

                <div class="bg-gradient-to-br from-green-600/20 to-green-700/20 backdrop-blur-lg rounded-xl border border-green-500/30 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-check-circle text-green-400 text-2xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-white mb-1">{{ $stats['completed_tasks'] }}</p>
                    <p class="text-sm text-green-300">Completed</p>
                </div>

                <div class="bg-gradient-to-br from-yellow-600/20 to-yellow-700/20 backdrop-blur-lg rounded-xl border border-yellow-500/30 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-spinner text-yellow-400 text-2xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-white mb-1">{{ $stats['in_progress_tasks'] }}</p>
                    <p class="text-sm text-yellow-300">In Progress</p>
                </div>

                <div class="bg-gradient-to-br from-purple-600/20 to-purple-700/20 backdrop-blur-lg rounded-xl border border-purple-500/30 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-clock text-purple-400 text-2xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-white mb-1">{{ $stats['pending_tasks'] }}</p>
                    <p class="text-sm text-purple-300">Pending</p>
                </div>
            </div>

            <!-- Tasks List -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden">
                <div class="p-6 border-b border-gray-700/50">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fas fa-list text-blue-400"></i>
                        Daftar Task
                    </h3>
                </div>

                <div class="p-6">
                    @if($user->cards->count() > 0)
                        <div class="space-y-4">
                            @foreach($user->cards as $card)
                            <div class="bg-gray-700/30 rounded-lg border border-gray-600/50 p-4 hover:bg-gray-700/50 transition-all">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1">
                                        <h4 class="text-white font-semibold mb-2">{{ $card->title }}</h4>
                                        
                                        @if($card->description)
                                        <p class="text-gray-400 text-sm mb-3">{{ Str::limit($card->description, 100) }}</p>
                                        @endif

                                        <div class="flex flex-wrap gap-2">
                                            <!-- Status Badge -->
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium
                                                @if($card->status === 'Done') bg-green-600/20 border border-green-500/30 text-green-400
                                                @elseif($card->status === 'In Progress') bg-yellow-600/20 border border-yellow-500/30 text-yellow-400
                                                @else bg-purple-600/20 border border-purple-500/30 text-purple-400
                                                @endif">
                                                <i class="fas fa-circle text-[8px]"></i>
                                                {{ $card->status }}
                                            </span>

                                            <!-- Priority Badge -->
                                            @if($card->priority)
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium
                                                @if($card->priority === 'High') bg-red-600/20 border border-red-500/30 text-red-400
                                                @elseif($card->priority === 'Medium') bg-orange-600/20 border border-orange-500/30 text-orange-400
                                                @else bg-blue-600/20 border border-blue-500/30 text-blue-400
                                                @endif">
                                                <i class="fas fa-flag text-[8px]"></i>
                                                {{ $card->priority }}
                                            </span>
                                            @endif

                                            <!-- Project -->
                                            @if($card->project)
                                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-gray-600/30 border border-gray-500/30 rounded-lg text-xs text-gray-300">
                                                <i class="fas fa-project-diagram text-[8px]"></i>
                                                {{ $card->project->name }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="text-right text-sm text-gray-400">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        {{ $card->created_at->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-inbox text-gray-600 text-5xl mb-4"></i>
                            <p class="text-gray-400">User ini belum memiliki task</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
