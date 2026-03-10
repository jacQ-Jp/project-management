@extends('layouts.app')

@section('title', 'Laporan Global - Admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white mb-2">
            <i class="fas fa-chart-bar mr-2 text-blue-400"></i> Laporan Global
        </h1>
        <p class="text-gray-400">Laporan lengkap semua project, tim, dan aktivitas</p>
    </div>

    <!-- Filter Tanggal -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6 no-print">
        <form action="{{ route('reports.index') }}" method="GET" class="flex gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-300 mb-2">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" 
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2">
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-300 mb-2">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" 
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2">
            </div>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                <i class="fas fa-filter mr-2"></i> Filter
            </button>
            <a href="{{ route('reports.index') }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                <i class="fas fa-times mr-2"></i> Cancel
            </a>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Total Projects -->
        <div class="bg-gradient-to-br from-blue-600/20 to-blue-800/20 border border-blue-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-project-diagram text-3xl text-blue-400"></i>
                <span class="text-xs text-blue-300">Total</span>
            </div>
            <div class="text-3xl font-bold text-white">{{ $totalProjects }}</div>
            <div class="text-sm text-gray-400">Projects</div>
            <div class="mt-2 text-xs text-gray-500">
                {{ $activeProjects }} active • {{ $completedProjects }} completed
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-gradient-to-br from-purple-600/20 to-purple-800/20 border border-purple-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-users text-3xl text-purple-400"></i>
                <span class="text-xs text-purple-300">Team</span>
            </div>
            <div class="text-3xl font-bold text-white">{{ $totalUsers }}</div>
            <div class="text-sm text-gray-400">Members</div>
        </div>

        <!-- Total Cards -->
        <div class="bg-gradient-to-br from-green-600/20 to-green-800/20 border border-green-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-tasks text-3xl text-green-400"></i>
                <span class="text-xs text-green-300">Tasks</span>
            </div>
            <div class="text-3xl font-bold text-white">{{ $totalCards }}</div>
            <div class="text-sm text-gray-400">Cards</div>
            <div class="mt-2 text-xs text-gray-500">
                {{ $acceptedCards }} accept • {{ $pendingCards }} pending • {{ $rejectedCards }} reject
            </div>
        </div>

        <!-- Total Time -->
        <div class="bg-gradient-to-br from-orange-600/20 to-orange-800/20 border border-orange-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-clock text-3xl text-orange-400"></i>
                <span class="text-xs text-orange-300">Time</span>
            </div>
            @php
                $hours = floor($totalTimeSpent / 60);
                $minutes = $totalTimeSpent % 60;
            @endphp
            <div class="text-3xl font-bold text-white">{{ $hours }}h {{ $minutes }}m</div>
            <div class="text-sm text-gray-400">Total Worked</div>
        </div>
    </div>

    <!-- Time by Role -->
    @if($timeByRole->count() > 0)
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">
            <i class="fas fa-chart-pie text-blue-400 mr-2"></i> Waktu Kerja per Role
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach($timeByRole as $roleData)
            @php
                $h = floor($roleData->total_minutes / 60);
                $m = $roleData->total_minutes % 60;
                $roleColor = [
                    'developer' => 'blue',
                    'designer' => 'purple',
                    'tester' => 'green',
                    'reviewer' => 'yellow',
                    'other' => 'gray'
                ][$roleData->role] ?? 'gray';
            @endphp
            <div class="bg-gray-700/30 rounded-lg p-4 text-center">
                <div class="text-{{ $roleColor }}-400 text-2xl font-bold">{{ $h }}h {{ $m }}m</div>
                <div class="text-sm text-gray-400 capitalize">{{ $roleData->role }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Top 5 Active Users -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">
            <i class="fas fa-trophy text-yellow-400 mr-2"></i> Top 5 Active Members
        </h2>
        <div class="space-y-3">
            @foreach($topUsers as $index => $topUser)
            @php
                $h = floor($topUser->total_time / 60);
                $m = $topUser->total_time % 60;
            @endphp
            <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-lg">
                <div class="flex items-center gap-3">
                    <div class="text-2xl font-bold text-gray-500">#{{ $index + 1 }}</div>
                    <div>
                        <div class="font-semibold text-white">{{ $topUser->full_name }}</div>
                        <div class="text-sm text-gray-400">@@ {{ $topUser->username }}</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-blue-400">{{ $h }}h {{ $m }}m</div>
                    <div class="text-xs text-gray-500">{{ $topUser->time_logs_count }} sessions</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Projects Progress -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">
            <i class="fas fa-project-diagram text-blue-400 mr-2"></i> Progress Projects
        </h2>
        <div class="space-y-4">
            @foreach($projects as $project)
            @php
                $total = $project->total_cards ?? 0;
                $accepted = $project->accepted_cards ?? 0;
                $progress = $total > 0 ? round(($accepted / $total) * 100) : 0;
            @endphp
            <div class="p-4 bg-gray-700/30 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <div class="font-semibold text-white">{{ $project->project_name }}</div>
                    <div class="text-sm text-gray-400">{{ $progress }}%</div>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                </div>
                <div class="mt-2 text-xs text-gray-500">
                    {{ $accepted }}/{{ $total }} cards completed
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
        <h2 class="text-xl font-semibold text-white mb-4">
            <i class="fas fa-history text-green-400 mr-2"></i> Recent Activities
        </h2>
        <div class="space-y-2">
            @forelse($recentActivities as $activity)
            <div class="p-3 bg-gray-700/30 rounded-lg flex items-start gap-3">
                <div class="text-gray-400 text-sm">
                    {{ $activity->created_at->format('M d, H:i') }}
                </div>
                <div class="flex-1">
                    <span class="text-white font-medium">{{ $activity->user->full_name ?? 'System' }}</span>
                    <span class="text-gray-400">{{ $activity->description }}</span>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">No recent activities</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
