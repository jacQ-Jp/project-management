@extends('layouts.app')

@section('title', 'Team Time Tracking')
@section('subtitle', 'Monitor team work hours and productivity')

@section('content')
<div class="space-y-6">
    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-blue-500/20 to-blue-600/20 border border-blue-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <div class="p-3 bg-blue-500/20 rounded-lg">
                    <i class="fas fa-clock text-blue-400 text-2xl"></i>
                </div>
            </div>
            <p class="text-gray-400 text-sm">Total Hours</p>
            <h3 class="text-3xl font-bold text-white mt-1">{{ $metrics['total_hours'] }}</h3>
        </div>

        <div class="bg-gradient-to-br from-green-500/20 to-green-600/20 border border-green-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <div class="p-3 bg-green-500/20 rounded-lg">
                    <i class="fas fa-list-check text-green-400 text-2xl"></i>
                </div>
            </div>
            <p class="text-gray-400 text-sm">Total Sessions</p>
            <h3 class="text-3xl font-bold text-white mt-1">{{ $metrics['total_sessions'] }}</h3>
        </div>

        <div class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 border border-purple-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <div class="p-3 bg-purple-500/20 rounded-lg">
                    <i class="fas fa-users text-purple-400 text-2xl"></i>
                </div>
            </div>
            <p class="text-gray-400 text-sm">Active Members</p>
            <h3 class="text-3xl font-bold text-white mt-1">{{ $metrics['active_members'] }}</h3>
        </div>

        <div class="bg-gradient-to-br from-amber-500/20 to-amber-600/20 border border-amber-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <div class="p-3 bg-amber-500/20 rounded-lg">
                    <i class="fas fa-chart-line text-amber-400 text-2xl"></i>
                </div>
            </div>
            <p class="text-gray-400 text-sm">Avg per Member</p>
            <h3 class="text-3xl font-bold text-white mt-1">{{ $metrics['avg_per_member'] }}h</h3>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Filters</h3>
        
        <form method="GET" action="{{ route('team.time-tracking.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Date From -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Date From</label>
                <input type="date"
                       name="date_from"
                       value="{{ $filters['date_from'] }}"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- Date To -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Date To</label>
                <input type="date"
                       name="date_to"
                       value="{{ $filters['date_to'] }}"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- Project Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Project</label>
                <select name="project_id" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->project_id }}" {{ ($filters['project_id'] == $project->project_id) ? 'selected' : '' }}>
                            {{ $project->project_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Member Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Member</label>
                <select name="member_id" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Members</option>
                    @foreach($members as $member)
                        <option value="{{ $member->user_id }}" {{ ($filters['member_id'] == $member->user_id) ? 'selected' : '' }}>
                            {{ $member->full_name ?? $member->username }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="md:col-span-4 flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-filter mr-2"></i> Apply Filters
                </button>
                <a href="{{ route('team.time-tracking.index') }}" class="px-6 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition-colors">
                    <i class="fas fa-redo mr-2"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Time Logs Table -->
    <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-700">
            <h3 class="text-lg font-semibold text-white">Time Logs</h3>
        </div>
        
        @if($timeLogs->isEmpty())
            <div class="p-12 text-center">
                <div class="text-gray-500 text-6xl mb-4">
                    <i class="fas fa-clock"></i>
                </div>
                <p class="text-gray-400 text-lg">No time logs found</p>
                <p class="text-gray-500 text-sm mt-2">Try adjusting your filters</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Member</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Project</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Card</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Duration</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($timeLogs as $log)
                            @php
                                // duration_minutes now stores SECONDS for accuracy
                                $totalSeconds = $log->duration_minutes;
                                $hours = floor($totalSeconds / 3600);
                                $mins = floor(($totalSeconds % 3600) / 60);
                                $secs = $totalSeconds % 60;
                            @endphp
                            <tr class="hover:bg-gray-700/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                            {{ strtoupper(substr($log->user->full_name ?? $log->user->username, 0, 1)) }}
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-white">{{ $log->user->full_name ?? $log->user->username }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-300">
                                        {{ $log->card->board->project->project_name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-300">
                                        {{ $log->card->card_title ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-400">
                                        {{ \Carbon\Carbon::parse($log->started_at)->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-400">
                                        {{ \Carbon\Carbon::parse($log->started_at)->format('H:i') }} - {{ \Carbon\Carbon::parse($log->stopped_at)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-xs font-semibold font-mono">
                                        {{ sprintf('%02d:%02d:%02d', $hours, $mins, $secs) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-400">
                                        {{ $log->description ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="p-6 border-t border-gray-700">
                {{ $timeLogs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
