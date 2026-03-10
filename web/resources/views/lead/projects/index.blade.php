@extends('layouts.app')

@section('title', 'My Projects')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">🚀 My Projects</h1>
                <p class="text-gray-400">Projects where you are the team lead</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('lead.submissions.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Review Submissions</span>
                </a>
            </div>
        </div>

        <!-- Projects Grid -->
        @if($projects->count() > 0)
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($projects as $project)
                <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 hover:border-gray-600/50 transition-all group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-white mb-2 group-hover:text-blue-400 transition-colors">{{ $project->name }}</h3>
                            @if($project->description)
                                <p class="text-gray-400 text-sm line-clamp-2">{{ $project->description }}</p>
                            @endif
                        </div>
                        <div class="flex-shrink-0 ml-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-project-diagram text-white"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Progress -->
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-400">Progress</span>
                            <span class="text-sm font-medium text-white">{{ $project->progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full transition-all duration-300" style="width: {{ $project->progress }}%"></div>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-400">{{ $project->members_count }}</div>
                            <div class="text-xs text-gray-400">Members</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-400">{{ $project->total_cards }}</div>
                            <div class="text-xs text-gray-400">Tasks</div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2">
                        <a href="{{ route('lead.projects.show', $project) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-sm">
                            <i class="fas fa-eye"></i>
                            <span>View</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

        @else
            <!-- Empty State -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-12 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-gray-600 to-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-folder-open text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">No Projects Assigned</h3>
                <p class="text-gray-400">You haven't been assigned as lead to any projects yet.</p>
            </div>
        @endif
    </div>
</div>
@endsection
