@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('subtitle', 'Global overview of the entire system.')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- Total Users -->
        <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Total Users</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['total_users'] ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-people-fill text-blue-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Projects -->
        <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Total Projects</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['total_projects'] ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-kanban-fill text-purple-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Pending Approval</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['pending_tasks'] ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-yellow-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-hourglass-split text-yellow-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Completed Tasks -->
        <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Completed Tasks</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['completed_tasks'] ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-check-circle-fill text-green-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Productivity -->
        <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Global Productivity</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['productivity'] ?? 0 }}%</h3>
                </div>
                <div class="w-12 h-12 bg-teal-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-graph-up-arrow text-teal-400 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <div class="lg:col-span-3 bg-gray-800 rounded-lg p-4 border border-gray-700">
            <h3 class="text-lg font-semibold text-white mb-2">Project Progress</h3>
            <div class="h-56">
                <canvas id="projectProgressChart"></canvas>
            </div>
        </div>
        <div class="lg:col-span-2 bg-gray-800 rounded-lg p-4 border border-gray-700">
            <h3 class="text-lg font-semibold text-white mb-2">Tasks by Status</h3>
            <div class="h-56">
                <canvas id="taskStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Available Members & Recent Completed Tasks -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Available Members -->
        <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-white">Available Members</h3>
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-600/20 text-green-400">
                    {{ $availableMembers->count() }} Available
                </span>
            </div>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($availableMembers as $member)
                <div class="p-3 bg-gray-700/30 rounded-lg flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-white">{{ $member->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $member->email }}</p>
                        <p class="text-xs text-green-400 mt-1">
                            <i class="bi bi-check-circle-fill"></i> {{ $member->completed_tasks }} tasks completed
                        </p>
                    </div>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-600/20 text-green-400">
                        Ready
                    </span>
                </div>
                @empty
                <p class="text-center text-gray-400 py-4">All members are currently assigned</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Completed Tasks -->
        <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-white">Recent Completed Tasks</h3>
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-600/20 text-blue-400">
                    {{ $stats['completed_tasks'] }} Total
                </span>
            </div>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($recentCompletedTasks as $task)
                <div class="p-3 bg-gray-700/30 rounded-lg">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <p class="font-semibold text-white">{{ $task->card_title }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $task->board->project->project_name ?? 'N/A' }}
                            </p>
                            <div class="flex items-center gap-2 mt-2">
                                @foreach($task->assignees as $assignee)
                                <span class="px-2 py-0.5 text-xs rounded-full bg-primary-600/20 text-primary-400">
                                    {{ $assignee->full_name }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-600/20 text-green-400 whitespace-nowrap">
                            ✓ Accepted
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        Completed {{ $task->updated_at->diffForHumans() }}
                    </p>
                </div>
                @empty
                <p class="text-center text-gray-400 py-4">No completed tasks yet</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Projects -->
    <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-white">Recent Projects</h3>
            <a href="{{ route('admin.projects.index') }}" class="text-sm text-blue-400 hover:text-blue-300">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="py-3 px-4">Project Name</th>
                        <th class="py-3 px-4 hidden md:table-cell">Lead</th>
                        <th class="py-3 px-4 hidden lg:table-cell">Members</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Progress</th>
                        <th class="py-3 px-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300">
                    @forelse($recentProjects as $project)
                    <tr class="border-b border-gray-700/50">
                        <td class="py-4 px-4">
                            <div class="font-semibold">{{ $project->project_name }}</div>
                            <div class="text-xs text-gray-400">{{ $project->created_at->format('d M Y') }}</div>
                        </td>
                        <td class="py-4 px-4 hidden md:table-cell">{{ $project->lead->full_name ?? 'N/A' }}</td>
                        <td class="py-4 px-4 hidden lg:table-cell">{{ $project->members_count }}</td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $project->status_classes['bg'] }} {{ $project->status_classes['text'] }}">
                                {{ $project->status_label }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-2">
                                <div class="w-full bg-gray-700 rounded-full h-2.5">
                                    <div class="bg-blue-500 h-2.5 rounded-full" style="width: {{ $project->progress }}%"></div>
                                </div>
                                <span class="text-xs text-gray-400">{{ $project->progress }}%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <a href="{{ route('admin.projects.show', $project) }}" class="text-blue-400 hover:text-blue-300">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-gray-400">No projects found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Simple chart initialization without heavy animations
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    animation: false, // Disable animations
    scales: {
        y: {
            beginAtZero: true,
            ticks: { 
                color: '#9ca3af',
                font: {
                    size: 11
                },
                padding: 4
            },
            grid: { 
                color: 'rgba(213, 229, 255, 0.1)',
                drawBorder: false
            }
        },
        x: {
            ticks: { 
                color: '#9ca3af',
                font: {
                    size: 11
                },
                padding: 4
            },
            grid: { 
                color: 'rgba(156, 163, 175, 0.1)',
                drawBorder: false
            }
        }
    },
    plugins: {
        legend: {
            labels: { 
                color: '#d1d5db',
                font: {
                    size: 12
                },
                boxWidth: 12,
                padding: 8
            }
        },
        tooltip: {
            titleFont: {
                size: 12
            },
            bodyFont: {
                size: 11
            },
            padding: 8,
            cornerRadius: 4
        }
    }
};

// Project Progress Chart
const projectProgressChart = document.getElementById('projectProgressChart');
if (projectProgressChart) {
    new Chart(projectProgressChart, {
        type: 'bar',
        data: {
            labels: @json($charts['project_progress']['labels'] ?? []),
            datasets: [{
                label: 'Progress %',
                data: @json($charts['project_progress']['data'] ?? []),
                backgroundColor: 'rgba(59, 130, 246, 0.6)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1,
                borderRadius: 4,
                barThickness: 20, // Medium bar thickness
                maxBarThickness: 25
            }]
        },
        options: { 
            ...chartOptions, 
            plugins: { 
                legend: { 
                    display: false 
                } 
            },
            layout: {
                padding: {
                    top: 10,
                    bottom: 10,
                    left: 10,
                    right: 10
                }
            }
        }
    });
}

// Task Status Chart
const taskStatusChart = document.getElementById('taskStatusChart');
if (taskStatusChart) {
    // Get labels and data from server
    const labels = @json($charts['task_status']['labels'] ?? []);
    const data = @json($charts['task_status']['data'] ?? []);
    
    // Create color mapping based on labels
    const backgroundColors = [];
    const borderColors = [];
    
    labels.forEach(label => {
        const lowerLabel = label.toLowerCase();
        if (lowerLabel.includes('pending')) {
            backgroundColors.push('rgba(234, 179, 8, 0.6)'); // Yellow for pending
            borderColors.push('#eab308');
        } else if (lowerLabel.includes('accept') || lowerLabel.includes('completed') || lowerLabel.includes('done')) {
            backgroundColors.push('rgba(34, 197, 94, 0.6)'); // Green for accept/completed/done
            borderColors.push('#22c55e');
        } else if (lowerLabel.includes('reject') || lowerLabel.includes('failed') || lowerLabel.includes('cancel')) {
            backgroundColors.push('rgba(239, 68, 68, 0.6)'); // Red for reject/failed/cancel
            borderColors.push('#ef4444');
        } else {
            backgroundColors.push('rgba(107, 114, 128, 0.6)'); // Gray for other statuses
            borderColors.push('#6b7280');
        }
    });
    
    new Chart(taskStatusChart, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: backgroundColors,
                borderColor: borderColors,
                borderWidth: 1,
                cutout: '50%', // Make doughnut thicker (smaller cutout)
                radius: '95%'  // Make chart larger
            }]
        },
        options: { 
            ...chartOptions, 
            plugins: { 
                legend: { 
                    position: 'right',
                    labels: {
                        boxWidth: 12,
                        padding: 10,
                        font: {
                            size: 11
                        },
                        generateLabels: function(chart) {
                            const data = chart.data;
                            if (data.labels.length && data.datasets.length) {
                                return data.labels.map(function(label, i) {
                                    const meta = chart.getDatasetMeta(0);
                                    const style = meta.controller.getStyle(i);
                                    
                                    return {
                                        text: label,
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        strokeStyle: data.datasets[0].borderColor[i],
                                        lineWidth: style.borderWidth,
                                        hidden: isNaN(data.datasets[0].data[i]) || meta.data[i].hidden,
                                        index: i
                                    };
                                });
                            }
                            return [];
                        }
                    }
                } 
            },
            layout: {
                padding: {
                    top: 10,
                    bottom: 10,
                    left: 10,
                    right: 10
                }
            }
        }
    });
}
</script>
@endpush