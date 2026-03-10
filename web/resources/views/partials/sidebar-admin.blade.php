<div class="space-y-1 px-3">
    <!-- Dashboard -->
    <a href="{{ route('admin.dashboard') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
        <i class="bi bi-grid-1x2-fill w-5"></i>
        <span>Dashboard</span>
    </a>

    <!-- Projects -->
    <a href="{{ route('admin.projects.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.projects.*') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
        <i class="bi bi-kanban-fill w-5"></i>
        <span>Projects</span>
    </a>

    <!-- Users -->
    <a href="{{ route('admin.users.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
        <i class="bi bi-people-fill w-5"></i>
        <span>Users</span>
    </a>

    <!-- Project Reports -->
    <a href="{{ route('admin.project-reports') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.project-reports') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
        <i class="bi bi-file-earmark-check-fill w-5"></i>
        <span>Project Reports</span>
        @php
            // Logic to get count of projects with accepted submissions
            $completedProjectsCount = \App\Models\Project::where('status', 'completed')->count();
        @endphp
        @if($completedProjectsCount > 0)
            <span class="ml-auto bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $completedProjectsCount }}</span>
        @endif
    </a>
</div>
