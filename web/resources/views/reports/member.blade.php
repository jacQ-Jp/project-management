@extends('layouts.app')

@section('title', 'Laporan Pribadi')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white mb-2">
            <i class="fas fa-chart-line mr-2 text-blue-400"></i> Laporan Pribadi
        </h1>
        <p class="text-gray-400">Laporan tugas dan progres Anda</p>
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
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <!-- Total Cards -->
        <div class="bg-gradient-to-br from-blue-600/20 to-blue-800/20 border border-blue-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-tasks text-3xl text-blue-400"></i>
            </div>
            <div class="text-3xl font-bold text-white">{{ $totalCards }}</div>
            <div class="text-sm text-gray-400">Total Cards</div>
        </div>

        <!-- Pending -->
        <div class="bg-gradient-to-br from-yellow-600/20 to-yellow-800/20 border border-yellow-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-clock text-3xl text-yellow-400"></i>
            </div>
            <div class="text-3xl font-bold text-white">{{ $pendingCards }}</div>
            <div class="text-sm text-gray-400">Pending</div>
        </div>

        <!-- Accepted -->
        <div class="bg-gradient-to-br from-green-600/20 to-green-800/20 border border-green-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-check-circle text-3xl text-green-400"></i>
            </div>
            <div class="text-3xl font-bold text-white">{{ $acceptedCards }}</div>
            <div class="text-sm text-gray-400">Accepted</div>
        </div>

        <!-- Total Time -->
        <div class="bg-gradient-to-br from-purple-600/20 to-purple-800/20 border border-purple-500/30 rounded-xl p-6">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-stopwatch text-3xl text-purple-400"></i>
            </div>
            @php
                $hours = floor($totalTimeSpent / 60);
                $minutes = $totalTimeSpent % 60;
            @endphp
            <div class="text-3xl font-bold text-white">{{ $hours }}h {{ $minutes }}m</div>
            <div class="text-sm text-gray-400">Time Spent</div>
        </div>
    </div>

    <!-- Time by Role -->
    @if($timeByRole->count() > 0)
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">
            <i class="fas fa-chart-pie text-blue-400 mr-2"></i> Waktu Kerja per Role
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach($timeByRole as $role => $minutes)
            @php
                $h = floor($minutes / 60);
                $m = $minutes % 60;
                $roleColor = [
                    'developer' => 'blue',
                    'designer' => 'purple',
                    'tester' => 'green',
                    'reviewer' => 'yellow',
                    'other' => 'gray'
                ][$role] ?? 'gray';
            @endphp
            <div class="bg-gray-700/30 rounded-lg p-4 text-center">
                <div class="text-{{ $roleColor }}-400 text-2xl font-bold">{{ $h }}h {{ $m }}m</div>
                <div class="text-sm text-gray-400 capitalize">{{ $role }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Time Logs Detail -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">
            <i class="fas fa-history text-green-400 mr-2"></i> Riwayat Waktu Kerja
        </h2>
        <div class="space-y-2">
            @forelse($timeLogs as $log)
            @php
                // duration_minutes now stores SECONDS for accuracy
                $totalSeconds = $log->duration_minutes;
                $h = floor($totalSeconds / 3600);
                $m = floor(($totalSeconds % 3600) / 60);
                $s = $totalSeconds % 60;
            @endphp
            <div class="p-4 bg-gray-700/30 rounded-lg flex items-center justify-between">
                <div class="flex-1">
                    <div class="font-semibold text-white">{{ $log->card->card_title ?? 'N/A' }}</div>
                    <div class="text-sm text-gray-400">
                        {{ \Carbon\Carbon::parse($log->started_at)->format('M d, Y H:i') }}
                        @if($log->role)
                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full
                            @if($log->role === 'developer') bg-blue-600/20 text-blue-400
                            @elseif($log->role === 'designer') bg-purple-600/20 text-purple-400
                            @elseif($log->role === 'tester') bg-green-600/20 text-green-400
                            @else bg-gray-600/20 text-gray-400
                            @endif">
                            {{ ucfirst($log->role) }}
                        </span>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-blue-400 font-mono">{{ sprintf('%02d:%02d:%02d', $h, $m, $s) }}</div>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">Tidak ada riwayat waktu kerja</p>
            @endforelse
        </div>
    </div>

    <!-- My Cards -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">
            <i class="fas fa-tasks text-blue-400 mr-2"></i> Tugas Saya
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($myCards as $card)
            <div class="p-4 bg-gray-700/30 rounded-lg">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="font-semibold text-white">{{ $card->card_title }}</h3>
                    <span class="px-2 py-1 text-xs rounded-full
                        @if($card->status === 'pending') bg-yellow-600/20 text-yellow-400
                        @elseif($card->status === 'accept') bg-green-600/20 text-green-400
                        @else bg-red-600/20 text-red-400
                        @endif">
                        {{ ucfirst($card->status) }}
                    </span>
                </div>
                <div class="text-sm text-gray-400 mb-2">{{ $card->board->project->project_name ?? 'N/A' }}</div>
                @if($card->due_date)
                <div class="text-xs text-gray-500">
                    <i class="fas fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($card->due_date)->format('M d, Y') }}
                </div>
                @endif
            </div>
            @empty
            <p class="text-gray-500 text-center py-4 col-span-3">Tidak ada tugas</p>
            @endforelse
        </div>
    </div>

    <!-- Team Submissions (jika user adalah lead) -->
    @if($isLead && count($teamSubmissions) > 0)
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
        <h2 class="text-xl font-semibold text-white mb-4">
            <i class="fas fa-users text-purple-400 mr-2"></i> Submission Tim
        </h2>
        <div class="space-y-3">
            @foreach($teamSubmissions as $submission)
            <div class="p-4 bg-gray-700/30 rounded-lg flex items-center justify-between">
                <div class="flex-1">
                    <div class="font-semibold text-white">{{ $submission->card_title }}</div>
                    <div class="text-sm text-gray-400">
                        {{ $submission->board->project->project_name ?? 'N/A' }} • 
                        {{ $submission->assignees->pluck('full_name')->join(', ') }}
                    </div>
                </div>
                <span class="px-3 py-1 text-sm rounded-full
                    @if($submission->status === 'pending') bg-yellow-600/20 text-yellow-400
                    @elseif($submission->status === 'accept') bg-green-600/20 text-green-400
                    @else bg-red-600/20 text-red-400
                    @endif">
                    {{ ucfirst($submission->status) }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
