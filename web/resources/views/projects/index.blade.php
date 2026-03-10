@extends('layouts.app')

@section('page-title', 'Projects')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold">Projects</h2>
                <p class="text-muted">Manage your projects</p>
            </div>
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create New Project
            </a>
            @endif
        </div>
    </div>

    <!-- Projects Grid -->
    <div class="row">
        @forelse($projects as $project)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $project->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($project->description, 100) }}</p>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">
                            <i class="bi bi-calendar"></i> 
                            {{ $project->start_date ? $project->start_date->format('d M Y') : 'No start date' }} 
                            - 
                            {{ $project->end_date ? $project->end_date->format('d M Y') : 'No deadline' }}
                        </small>
                    </div>
                    
                    @if($project->creator)
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="bi bi-person"></i> Created by: {{ $project->creator->name }}
                        </small>
                    </div>
                    @endif
                </div>
                <div class="card-footer bg-white border-top-0">
                    <div class="d-flex gap-2">
                        <a href="{{ route('projects.show', $project->project_id) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                            <i class="bi bi-eye"></i> View
                        </a>
                        @if(in_array(Auth::user()->role, ['admin', 'lead']))
                        <a href="{{ route('projects.kanban', $project->id) }}" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="bi bi-kanban"></i> Board
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-3">No projects yet</p>
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle"></i> Create Your First Project
                </a>
                @endif
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
