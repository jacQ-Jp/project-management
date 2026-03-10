@extends('layouts.app')

@section('title', 'Member Availability')
@section('subtitle', 'Track member availability and workload')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Total Members</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['total_members'] }}</h3>
                </div>
                <div class="stat-icon bg-blue-gradient">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Available</p>
                    <h3 class="text-3xl font-bold text-green-400 mt-1">{{ $stats['available_members'] }}</h3>
                </div>
                <div class="stat-icon bg-green-gradient">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Working</p>
                    <h3 class="text-3xl font-bold text-yellow-400 mt-1">{{ $stats['working_members'] }}</h3>
                </div>
                <div class="stat-icon bg-yellow-gradient">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Avg Completion Rate</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['avg_completion_rate'] }}%</h3>
                </div>
                <div class="stat-icon bg-purple-gradient">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Members -->
    <div class="glass-card p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-white">Available Members (Ready for Assignment)</h3>
            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-600/20 text-green-400">
                {{ $availableMembers->count() }} Members Available
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($availableMembers as $member)
            <div class="p-4 bg-gray-800/50 rounded-lg border border-green-500/30 hover:border-green-500/60 transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h4 class="font-semibold text-white">{{ $member->full_name }}</h4>
                        <p class="text-xs text-gray-400">{{ $member->email }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-600/20 text-green-400">
                        <i class="bi bi-check-circle-fill"></i> Available
                    </span>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-gray-300">
                        <span>Total Tasks:</span>
                        <span class="font-semibold">{{ $member->total_tasks }}</span>
                    </div>
                    <div class="flex justify-between text-gray-300">
                        <span>Completed:</span>
                        <span class="font-semibold text-green-400">{{ $member->completed_tasks }}</span>
                    </div>
                    <div class="flex justify-between text-gray-300">
                        <span>Success Rate:</span>
                        <span class="font-semibold">{{ $member->completion_rate }}%</span>
                    </div>
                </div>

                @if($member->last_completed_at)
                <p class="text-xs text-gray-500 mt-3 pt-3 border-t border-gray-700">
                    Last completed: {{ \Carbon\Carbon::parse($member->last_completed_at)->diffForHumans() }}
                </p>
                @endif
            </div>
            @empty
            <div class="col-span-full text-center py-8 text-gray-400">
                <i class="bi bi-inbox text-4xl mb-2"></i>
                <p>All members are currently assigned to tasks</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Working Members -->
    <div class="glass-card p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-white">Working Members (Currently Assigned)</h3>
            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-600/20 text-yellow-400">
                {{ $workingMembers->count() }} Members Working
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($workingMembers as $member)
            <div class="p-4 bg-gray-800/50 rounded-lg border border-yellow-500/30 hover:border-yellow-500/60 transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h4 class="font-semibold text-white">{{ $member->full_name }}</h4>
                        <p class="text-xs text-gray-400">{{ $member->email }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-600/20 text-yellow-400">
                        <i class="bi bi-clock-history"></i> Working
                    </span>
                </div>
                
                <div class="space-y-2 text-sm mb-3">
                    <div class="flex justify-between text-gray-300">
                        <span>Active Tasks:</span>
                        <span class="font-semibold text-yellow-400">{{ $member->active_tasks }}</span>
                    </div>
                    <div class="flex justify-between text-gray-300">
                        <span>Total Tasks:</span>
                        <span class="font-semibold">{{ $member->total_tasks }}</span>
                    </div>
                    <div class="flex justify-between text-gray-300">
                        <span>Completed:</span>
                        <span class="font-semibold text-green-400">{{ $member->completed_tasks }}</span>
                    </div>
                </div>

                <!-- Current Tasks -->
                @if($member->current_tasks && count($member->current_tasks) > 0)
                <div class="pt-3 border-t border-gray-700">
                    <p class="text-xs text-gray-400 mb-2">Current tasks:</p>
                    <div class="space-y-1">
                        @foreach($member->current_tasks as $task)
                        <div class="text-xs p-2 bg-gray-900/50 rounded flex justify-between items-center">
                            <span class="text-gray-300 truncate flex-1">{{ $task->card_title }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs 
                                {{ $task->status === 'pending' ? 'bg-blue-600/20 text-blue-400' : 'bg-orange-600/20 text-orange-400' }}">
                                {{ ucfirst($task->status) }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="col-span-full text-center py-8 text-gray-400">
                <i class="bi bi-inbox text-4xl mb-2"></i>
                <p>No members are currently working on tasks</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
