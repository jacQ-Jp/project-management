@extends('layouts.app')

@section('title', 'Lead Dashboard')
@section('subtitle', 'Overview of your projects and team performance.')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Projects -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">My Projects</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['projects_count'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-purple-gradient">
                    <i class="bi bi-kanban-fill"></i>
                </div>
            </div>
        </div>

        <!-- Team Members -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Team Members</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['members_count'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-blue-gradient">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>

        <!-- Pending Submissions -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Pending Submissions</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['pending_submissions_count'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-amber-gradient">
                    <i class="bi bi-inbox-fill"></i>
                </div>
            </div>
        </div>

        <!-- Team Productivity -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Team Productivity</p>
                    <h3 class="text-3xl font-bold text-white mt-1">{{ $stats['team_productivity'] ?? 0 }}%</h3>
                </div>
                <div class="stat-icon bg-teal-gradient">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- My Projects List -->
    <div class="glass-card p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-white">My Projects</h3>
            <a href="{{ route('lead.projects.index') }}" class="text-sm text-primary-400 hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="py-3 px-4">Project Name</th>
                        <th class="py-3 px-4 hidden md:table-cell">Members</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Progress</th>
                        <th class="py-3 px-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300">
                    @forelse($projects as $project)
                    <tr class="border-b border-gray-700/50 hover:bg-gray-700/30">
                        <td class="py-4 px-4">
                            <div class="font-semibold">{{ $project->name }}</div>
                            <div class="text-xs text-gray-400">Due: {{ $project->due_date ? $project->due_date->format('d M Y') : 'N/A' }}</div>
                        </td>
                        <td class="py-4 px-4 hidden md:table-cell">{{ $project->members_count ?? 0 }}</td>
                        <td class="py-4 px-4">
                             <span class="px-2 py-1 text-xs rounded-full {{ $project->status_classes['bg'] ?? 'bg-gray-500/20' }} {{ $project->status_classes['text'] ?? 'text-gray-300' }}">
                                {{ $project->status_label ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="w-full bg-gray-700 rounded-full h-2.5">
                                <div class="bg-primary-gradient h-2.5 rounded-full" style="width: {{ $project->progress }}%"></div>
                            </div>
                            <span class="text-xs text-gray-400">{{ $project->progress }}%</span>
                        </td>
                        <td class="py-4 px-4">
                            <a href="{{ route('lead.projects.show', $project) }}" class="text-primary-400 hover:text-primary-300">Manage</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-400">You are not leading any projects.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="glass-card p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Recent Team Activity</h3>
        <ul class="space-y-4">
            @forelse($recentActivities as $activity)
                <li class="flex items-start gap-4">
                    <div class="stat-icon bg-gray-700 text-primary-300" style="width: 36px; height: 36px; font-size: 0.9rem;">
                        <i class="bi {{ $activity->icon }}"></i>
                    </div>
                    <div>
                        <p class="text-sm text-white">{!! $activity->description !!}</p>
                        <span class="text-xs text-gray-400">{{ $activity->created_at->diffForHumans() }}</span>
                    </div>
                </li>
            @empty
                <li class="text-center text-gray-400 py-4">No recent activity from your team.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
