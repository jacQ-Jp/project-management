@extends('layouts.app')

@section('title', 'Management Report')
@section('subtitle', 'Project performance and team productivity overview')

@section('content')
<!-- ========================================
         SCREEN VIEW (Original View)
         ======================================== -->
<div class="screen-view space-y-6">
    
    <!-- Filters -->
    <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 shadow-xl no-print">
        <form method="GET" action="{{ route('admin.project-reports') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Date From -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    <i class="fas fa-calendar-alt mr-2"></i>Date From
                </label>
                <input type="date" name="date_from" value="{{ $filters['date_from'] }}"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            </div>

            <!-- Date To -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    <i class="fas fa-calendar-check mr-2"></i>Date To
                </label>
                <input type="date" name="date_to" value="{{ $filters['date_to'] }}"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            </div>

            <!-- Project Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">
                    <i class="fas fa-project-diagram mr-2"></i>Specific Project
                </label>
                <select name="project_id"
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <option value="">All Projects</option>
                    @foreach($allProjects as $proj)
                        <option value="{{ $proj->project_id }}" {{ $filters['project_id'] == $proj->project_id ? 'selected' : '' }}>
                            {{ $proj->project_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Buttons (UPDATED) -->
            <div class="flex items-end gap-2">
                <button type="submit"
                        class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center justify-center transition-all shadow-md"
                        aria-label="Apply Filters">
                    <i class="fas fa-filter"></i>
                </button>
                <a href="{{ route('admin.project-reports') }}"
                        class="w-10 h-10 bg-gray-600 hover:bg-gray-700 text-white rounded-lg flex items-center justify-center transition-all shadow-md"
                        aria-label="Cancel Filters">
                    <i class="fas fa-times"></i>
                </a>
                <button type="button" onclick="window.print()"
                        class="w-10 h-10 bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center justify-center transition-all shadow-md"
                        aria-label="Print Report">
                    <i class="fas fa-print"></i>
                </button>
            </div>
        </form>
    </div>
    
    <!-- ========================================
         1. EXECUTIVE SUMMARY
         ======================================== -->
    <div>
        <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
            <i class="fas fa-chart-line mr-3 text-blue-400"></i>Executive Summary
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <!-- Total Projects -->
            <div class="bg-gradient-to-br from-blue-600/20 to-blue-700/10 border border-blue-500/30 rounded-xl p-4 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs text-gray-400">Total Projects</p>
                    <i class="fas fa-folder text-blue-400"></i>
                </div>
                <p class="text-3xl font-bold text-white">{{ $executiveSummary['total_projects'] }}</p>
            </div>
            
            <!-- Completed Projects -->
            <div class="bg-gradient-to-br from-green-600/20 to-green-700/10 border border-green-500/30 rounded-xl p-4 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs text-gray-400">Completed</p>
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <p class="text-3xl font-bold text-white">{{ $executiveSummary['completed_projects'] }}</p>
            </div>
            
            <!-- Total Tasks -->
            <div class="bg-gradient-to-br from-purple-600/20 to-purple-700/10 border border-purple-500/30 rounded-xl p-4 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs text-gray-400">Total Tasks</p>
                    <i class="fas fa-tasks text-purple-400"></i>
                </div>
                <p class="text-3xl font-bold text-white">{{ $executiveSummary['total_tasks'] }}</p>
            </div>
            
            <!-- Overdue Tasks -->
            <div class="bg-gradient-to-br from-red-600/20 to-red-700/10 border border-red-500/30 rounded-xl p-4 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs text-gray-400">Overdue Tasks</p>
                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                </div>
                <p class="text-3xl font-bold text-white">{{ $executiveSummary['overdue_tasks'] }}</p>
            </div>
            
            <!-- Avg Completion -->
            <div class="bg-gradient-to-br from-yellow-600/20 to-yellow-700/10 border border-yellow-500/30 rounded-xl p-4 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs text-gray-400">Avg Completion</p>
                    <i class="fas fa-percentage text-yellow-400"></i>
                </div>
                <p class="text-3xl font-bold text-white">{{ $executiveSummary['avg_completion'] }}%</p>
                <!-- Progress bar for average completion -->
                <div class="mt-2 h-1 w-full bg-yellow-900/30 rounded-full overflow-hidden">
                    <div class="h-full bg-yellow-500 rounded-full" style="width: {{ $executiveSummary['avg_completion'] }}%"></div>
                </div>
            </div>
            
            <!-- Active Teams -->
            <div class="bg-gradient-to-br from-cyan-600/20 to-cyan-700/10 border border-cyan-500/30 rounded-xl p-4 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs text-gray-400">Active Teams</p>
                    <i class="fas fa-users text-cyan-400"></i>
                </div>
                <p class="text-3xl font-bold text-white">{{ $executiveSummary['active_teams'] }}</p>
            </div>
        </div>
    </div>
    
    <!-- ========================================
         2. BOARD & CARD STATUS BREAKDOWN
         ======================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Board Status -->
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 shadow-xl">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i class="fas fa-clipboard-list mr-2 text-blue-400"></i>Board Status Breakdown
            </h3>
            
            <div class="space-y-4">
                <!-- To Do -->
                <div class="group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-300 flex items-center">
                            <i class="fas fa-circle text-gray-400 mr-2 text-xs"></i>To Do
                        </span>
                        <span class="text-sm font-semibold text-white bg-gray-700/50 px-2 py-1 rounded">{{ $taskStatusBreakdown['todo'] }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-3 overflow-hidden">
                        @php
                            $total = array_sum($taskStatusBreakdown);
                            $todoPct = $total > 0 ? ($taskStatusBreakdown['todo'] / $total) * 100 : 0;
                        @endphp
                        <div class="bg-gray-400 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $todoPct }}%"></div>
                    </div>
                    <div class="text-right mt-1">
                        <span class="text-xs text-gray-400">{{ number_format($todoPct, 1) }}%</span>
                    </div>
                </div>
                
                <!-- In Progress -->
                <div class="group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-300 flex items-center">
                            <i class="fas fa-circle text-yellow-400 mr-2 text-xs"></i>In Progress
                        </span>
                        <span class="text-sm font-semibold text-white bg-yellow-700/50 px-2 py-1 rounded">{{ $taskStatusBreakdown['in_progress'] }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-3 overflow-hidden">
                        @php
                            $inProgressPct = $total > 0 ? ($taskStatusBreakdown['in_progress'] / $total) * 100 : 0;
                        @endphp
                        <div class="bg-yellow-400 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $inProgressPct }}%"></div>
                    </div>
                    <div class="text-right mt-1">
                        <span class="text-xs text-gray-400">{{ number_format($inProgressPct, 1) }}%</span>
                    </div>
                </div>
                
                <!-- Review -->
                <div class="group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-300 flex items-center">
                            <i class="fas fa-circle text-blue-400 mr-2 text-xs"></i>Review
                        </span>
                        <span class="text-sm font-semibold text-white bg-blue-700/50 px-2 py-1 rounded">{{ $taskStatusBreakdown['review'] }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-3 overflow-hidden">
                        @php
                            $reviewPct = $total > 0 ? ($taskStatusBreakdown['review'] / $total) * 100 : 0;
                        @endphp
                        <div class="bg-blue-400 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $reviewPct }}%"></div>
                    </div>
                    <div class="text-right mt-1">
                        <span class="text-xs text-gray-400">{{ number_format($reviewPct, 1) }}%</span>
                    </div>
                </div>
                
                <!-- Done -->
                <div class="group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-300 flex items-center">
                            <i class="fas fa-circle text-green-400 mr-2 text-xs"></i>Done
                        </span>
                        <span class="text-sm font-semibold text-white bg-green-700/50 px-2 py-1 rounded">{{ $taskStatusBreakdown['done'] }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-3 overflow-hidden">
                        @php
                            $donePct = $total > 0 ? ($taskStatusBreakdown['done'] / $total) * 100 : 0;
                        @endphp
                        <div class="bg-green-400 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $donePct }}%"></div>
                    </div>
                    <div class="text-right mt-1">
                        <span class="text-xs text-gray-400">{{ number_format($donePct, 1) }}%</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Card Priority -->
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 shadow-xl">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i class="fas fa-flag mr-2 text-purple-400"></i>Card Priority Breakdown
            </h3>
            
            <div class="space-y-4">
                <!-- High Priority -->
                <div class="group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-300 flex items-center">
                            <i class="fas fa-exclamation-circle text-red-400 mr-2"></i>High Priority
                        </span>
                        <span class="text-sm font-semibold text-white bg-red-700/50 px-2 py-1 rounded">{{ $taskPriorityBreakdown['high'] }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-3 overflow-hidden">
                        @php
                            $totalPriority = array_sum($taskPriorityBreakdown);
                            $highPct = $totalPriority > 0 ? ($taskPriorityBreakdown['high'] / $totalPriority) * 100 : 0;
                        @endphp
                        <div class="bg-red-400 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $highPct }}%"></div>
                    </div>
                    <div class="text-right mt-1">
                        <span class="text-xs text-gray-400">{{ number_format($highPct, 1) }}%</span>
                    </div>
                </div>
                
                <!-- Medium Priority -->
                <div class="group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-300 flex items-center">
                            <i class="fas fa-minus-circle text-yellow-400 mr-2"></i>Medium Priority
                        </span>
                        <span class="text-sm font-semibold text-white bg-yellow-700/50 px-2 py-1 rounded">{{ $taskPriorityBreakdown['medium'] }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-3 overflow-hidden">
                        @php
                            $mediumPct = $totalPriority > 0 ? ($taskPriorityBreakdown['medium'] / $totalPriority) * 100 : 0;
                        @endphp
                        <div class="bg-yellow-400 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $mediumPct }}%"></div>
                    </div>
                    <div class="text-right mt-1">
                        <span class="text-xs text-gray-400">{{ number_format($mediumPct, 1) }}%</span>
                    </div>
                </div>
                
                <!-- Low Priority -->
                <div class="group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-300 flex items-center">
                            <i class="fas fa-arrow-down text-green-400 mr-2"></i>Low Priority
                        </span>
                        <span class="text-sm font-semibold text-white bg-green-700/50 px-2 py-1 rounded">{{ $taskPriorityBreakdown['low'] }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-3 overflow-hidden">
                        @php
                            $lowPct = $totalPriority > 0 ? ($taskPriorityBreakdown['low'] / $totalPriority) * 100 : 0;
                        @endphp
                        <div class="bg-green-400 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $lowPct }}%"></div>
                    </div>
                    <div class="text-right mt-1">
                        <span class="text-xs text-gray-400">{{ number_format($lowPct, 1) }}%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ========================================
         3. PROJECT DETAILS
         ======================================== -->
    <div>
        <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
            <i class="fas fa-folder-open mr-3 text-purple-400"></i>Project Details
        </h2>
        
        <div class="space-y-6">
            @forelse($projectDetails as $project)
            <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden shadow-xl transition-all duration-300 hover:shadow-2xl">
                <!-- Project Header -->
                <div class="p-6 border-b border-gray-700 bg-gradient-to-r from-gray-800/90 to-gray-700/90">
                    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-3">
                                <h3 class="text-xl font-bold text-white flex items-center">
                                    <i class="fas fa-folder text-blue-400 mr-2"></i>{{ $project['name'] }}
                                </h3>
                                
                                @php
                                    $statusColors = [
                                        'red' => 'bg-red-500/20 text-red-400 border-red-500/30',
                                        'green' => 'bg-green-500/20 text-green-400 border-green-500/30',
                                        'yellow' => 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30',
                                        'gray' => 'bg-gray-500/20 text-gray-400 border-gray-500/30',
                                    ];
                                    $badgeClass = $statusColors[$project['status_color']] ?? $statusColors['gray'];
                                @endphp
                                
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    @if($project['status_color'] === 'red')
                                        <i class="fas fa-exclamation-triangle"></i>
                                    @elseif($project['status_color'] === 'green')
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($project['status_color'] === 'yellow')
                                        <i class="fas fa-spinner"></i>
                                    @else
                                        <i class="fas fa-circle"></i>
                                    @endif
                                    {{ $project['status_display'] }}
                                </span>
                            </div>
                            
                            @if($project['description'])
                            <p class="text-sm text-gray-400 mb-4 italic">{{ $project['description'] }}</p>
                            @endif
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                                <div class="bg-gray-700/50 p-3 rounded-lg">
                                    <p class="text-gray-400 flex items-center mb-1">
                                        <i class="fas fa-user-tie mr-2 text-blue-400"></i>Project Leader
                                    </p>
                                    <p class="text-white font-semibold">{{ $project['leader_name'] }}</p>
                                    <p class="text-gray-500 text-xs">{{ $project['leader_email'] }}</p>
                                </div>
                                <div class="bg-gray-700/50 p-3 rounded-lg">
                                    <p class="text-gray-400 flex items-center mb-1">
                                        <i class="fas fa-calendar-alt mr-2 text-green-400"></i>Duration
                                    </p>
                                    <p class="text-white font-semibold">{{ $project['start_date'] }}</p>
                                    <p class="text-gray-500 text-xs">to {{ $project['end_date'] }}</p>
                                </div>
                                <div class="bg-gray-700/50 p-3 rounded-lg">
                                    <p class="text-gray-400 flex items-center mb-1">
                                        <i class="fas fa-chart-pie mr-2 text-purple-400"></i>Progress
                                    </p>
                                    <p class="text-white font-semibold">{{ $project['progress'] }}%</p>
                                    <p class="text-gray-500 text-xs">{{ $project['done_tasks'] }}/{{ $project['total_tasks'] }} tasks</p>
                                </div>
                                <div class="bg-gray-700/50 p-3 rounded-lg">
                                    <p class="text-gray-400 flex items-center mb-1">
                                        <i class="fas fa-clock mr-2 text-yellow-400"></i>Total Hours
                                    </p>
                                    <p class="text-white font-semibold">{{ $project['total_hours'] }}h</p>
                                    <p class="text-gray-500 text-xs">{{ $project['team_count'] }} members</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Progress Circle -->
                        <div class="flex-shrink-0">
                            <div class="relative w-24 h-24">
                                <svg class="w-24 h-24 transform -rotate-90">
                                    <circle cx="48" cy="48" r="36" stroke="currentColor" stroke-width="8" fill="none" class="text-gray-700" />
                                    <circle cx="48" cy="48" r="36" stroke="currentColor" stroke-width="8" fill="none" 
                                            class="text-{{ $project['status_color'] === 'green' ? 'green' : ($project['status_color'] === 'yellow' ? 'yellow' : 'blue') }}-500"
                                            stroke-dasharray="{{ 2 * 3.14159 * 36 }}"
                                            stroke-dashoffset="{{ 2 * 3.14159 * 36 * (1 - $project['progress'] / 100) }}"
                                            stroke-linecap="round" />
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-sm font-bold text-white">{{ $project['progress'] }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Team Members -->
                @if(!empty($project['team_members']))
                <div class="p-6">
                    <h4 class="text-sm font-semibold text-gray-400 uppercase mb-4 flex items-center">
                        <i class="fas fa-users mr-2"></i>Team Members
                    </h4>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b border-gray-700 bg-gray-750">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs text-gray-400 uppercase tracking-wider">Name</th>
                                    <th class="px-4 py-3 text-left text-xs text-gray-400 uppercase tracking-wider">Role</th>
                                    <th class="px-4 py-3 text-center text-xs text-gray-400 uppercase tracking-wider">Total Tasks</th>
                                    <th class="px-4 py-3 text-center text-xs text-gray-400 uppercase tracking-wider">Progress</th>
                                    <th class="px-4 py-3 text-center text-xs text-gray-400 uppercase tracking-wider">Work Hours</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach($project['team_members'] as $member)
                                <tr class="hover:bg-gray-750 transition-colors">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 rounded-full bg-{{ $member['role'] === 'lead' ? 'blue' : ($member['role'] === 'developer' ? 'green' : 'purple') }}-500 flex items-center justify-center text-white text-xs font-bold mr-3">
                                                {{ strtoupper(substr($member['name'], 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-white">{{ $member['name'] }}</p>
                                                <p class="text-xs text-gray-400">{{ $member['email'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs px-3 py-1 rounded-full bg-{{ $member['role'] === 'lead' ? 'blue' : ($member['role'] === 'developer' ? 'green' : 'purple') }}-500/20 text-{{ $member['role'] === 'lead' ? 'blue' : ($member['role'] === 'developer' ? 'green' : 'purple') }}-400 border border-{{ $member['role'] === 'lead' ? 'blue' : ($member['role'] === 'developer' ? 'green' : 'purple') }}-500/30">
                                            {{ ucfirst($member['role']) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-sm text-white font-medium">{{ $member['done_tasks'] }}<span class="text-gray-500">/{{ $member['total_tasks'] }}</span></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 bg-gray-700 rounded-full h-2.5">
                                                <div class="bg-green-500 h-2.5 rounded-full transition-all duration-1000 ease-out" style="width: {{ $member['progress'] }}%"></div>
                                            </div>
                                            <span class="text-xs text-gray-400 w-10 text-right">{{ $member['progress'] }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-sm font-semibold text-white">{{ $member['total_hours'] }}<span class="text-gray-500 text-xs">h</span></span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-12 text-center">
                <i class="fas fa-folder-open text-5xl text-gray-600 mb-4"></i>
                <p class="text-gray-400">No projects found for selected period</p>
            </div>
            @endforelse
        </div>
    </div>
</div>


<!-- ========================================
         EXCEL-LIKE PRINT VIEW (FIXED)
         ======================================== -->
<div class="excel-report" style="display: none;">
    <!-- Report Header -->
    <div class="report-header">
        <div class="header-info">
            <h1>LAPORAN MANAJEMEN PROYEK</h1>
            <p><strong>Periode:</strong> {{ $filters['date_from'] ?? 'Awal' }} - {{ $filters['date_to'] ?? 'Sekarang' }}</p>
            <p><strong>Tanggal Cetak:</strong> {{ date('d M Y') }}</p>
        </div>
        <div class="header-logo">
            <!-- Ganti dengan URL logo Anda jika ada -->
            <!-- <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 60px;"> -->
        </div>
    </div>

    <!-- 1. Executive Summary Table -->
    <h2>Ringkasan Eksekutif</h2>
    <table class="summary-table">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Total Proyek</td><td>{{ $executiveSummary['total_projects'] }}</td></tr>
            <tr><td>Proyek Selesai</td><td>{{ $executiveSummary['completed_projects'] }}</td></tr>
            <tr><td>Total Tugas</td><td>{{ $executiveSummary['total_tasks'] }}</td></tr>
            <tr><td>Tugas Terlambat</td><td>{{ $executiveSummary['overdue_tasks'] }}</td></tr>
            <tr><td>Rata-rata Penyelesaian</td><td>{{ $executiveSummary['avg_completion'] }}%</td></tr>
            <tr><td>Tim Aktif</td><td>{{ $executiveSummary['active_teams'] }}</td></tr>
        </tbody>
    </table>

    <!-- 2. Project Details Table -->
    <h2>Detail Proyek</h2>
    <table class="details-table">
        <thead>
            <tr>
                <th>Nama Proyek</th>
                <th>Ketua Proyek</th>
                <th>Durasi</th>
                <th>Progress</th>
                <th>Total Jam</th>
                <th>Nama Anggota</th>
                <th>Peran</th>
                <th>Total Tugas</th>
                <th>Progress</th>
                <th>Jam Kerja</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projectDetails as $project)
                @php
                    $memberCount = isset($project['team_members']) ? count($project['team_members']) : 0;
                    $rowspan = ($memberCount > 0) ? $memberCount : 1;
                @endphp
                
                @if($memberCount > 0)
                    @php $firstMember = $project['team_members'][0]; @endphp
                    <!-- First row with project details and first team member -->
                    <tr>
                        <td rowspan="{{ $rowspan }}" class="project-name-cell">{{ $project['name'] }}</td>
                        <td rowspan="{{ $rowspan }}">{{ $project['leader_name'] }}</td>
                        <td rowspan="{{ $rowspan }}">{{ $project['start_date'] }} s/d {{ $project['end_date'] }}</td>
                        <td rowspan="{{ $rowspan }}">{{ $project['progress'] }}%</td>
                        <td rowspan="{{ $rowspan }}">{{ $project['total_hours'] }}</td>
                        
                        <td>{{ $firstMember['name'] }}</td>
                        <td>{{ ucfirst($firstMember['role']) }}</td>
                        <td style="text-align: center;">{{ $firstMember['done_tasks'] }} / {{ $firstMember['total_tasks'] }}</td>
                        <td style="text-align: center;">{{ $firstMember['progress'] }}%</td>
                        <td style="text-align: center;">{{ $firstMember['total_hours'] }}</td>
                    </tr>

                    <!-- Subsequent Team Member Rows -->
                    @for($i = 1; $i < $memberCount; $i++)
                        @php $member = $project['team_members'][$i]; @endphp
                        <tr>
                            <td>{{ $member['name'] }}</td>
                            <td>{{ ucfirst($member['role']) }}</td>
                            <td style="text-align: center;">{{ $member['done_tasks'] }} / {{ $member['total_tasks'] }}</td>
                            <td style="text-align: center;">{{ $member['progress'] }}%</td>
                            <td style="text-align: center;">{{ $member['total_hours'] }}</td>
                        </tr>
                    @endfor
                @else
                    <!-- Row for project with no team members -->
                    <tr>
                        <td class="project-name-cell">{{ $project['name'] }}</td>
                        <td>{{ $project['leader_name'] }}</td>
                        <td>{{ $project['start_date'] }} s/d {{ $project['end_date'] }}</td>
                        <td>{{ $project['progress'] }}%</td>
                        <td>{{ $project['total_hours'] }}</td>
                        <td colspan="5" style="text-align: center; font-style: italic;">Tidak ada anggota tim</td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; font-style: italic;">Tidak ada proyek ditemukan untuk periode yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


<!-- Print Styles - Fixed Excel-like Format -->
<style media="print">
    /* --- General Print Setup --- */
    @page {
        margin: 1.5cm;
        size: A4 landscape; /* Landscape is better for wide tables */
        @bottom-center {
            content: "Halaman " counter(page) " dari " counter(pages);
            font-size: 10pt;
            color: #555;
        }
    }
    
    body {
        font-family: 'Calibri', 'Arial', sans-serif;
        font-size: 10pt;
        line-height: 1.4;
        color: #000;
        background: #fff !important;
    }

    /* --- Hide Original Content & Show Excel Report --- */
    /* Hide the screen view */
    .screen-view {
        display: none !important;
    }
    
    /* Hide common layout elements that are not part of the report */
    nav, header, footer, aside, .navbar, .sidebar, .no-print {
        display: none !important;
    }

    /* Ensure the report container is visible */
    .excel-report {
        display: block !important;
        width: 100% !important;
    }

    /* --- Excel Report Styling --- */
    .excel-report h1, .excel-report h2 {
        margin: 20px 0 10px 0;
        padding: 0;
        font-weight: bold;
        color: #000;
        page-break-after: avoid;
    }
    .excel-report h1 { font-size: 18pt; text-align: center; }
    .excel-report h2 { font-size: 14pt; border-top: 2px solid #ccc; padding-top: 10px; }
    .print-header p { font-size: 10pt; }

    .summary-table, .details-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        page-break-inside: auto;
    }

    .summary-table th, .summary-table td,
    .details-table th, .details-table td {
        border: 1px solid #000;
        padding: 6px 8px;
        vertical-align: top;
        font-size: 9pt;
    }

    .summary-table thead th,
    .details-table thead th {
        background-color: #f2f2f2;
        font-weight: bold;
    }
    
    .details-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    
    /* Specifics for Project Table */
    .details-table {
        margin-top: 30px;
    }
    .details-table thead th {
        text-align: center;
        font-size: 9pt;
    }
    .details-table th:first-child,
    .details-table td:first-child {
        text-align: left;
        font-weight: bold;
    }
    .project-name-cell {
        font-weight: bold;
        vertical-align: middle !important;
        width: 15%;
    }
</style>

@endsection