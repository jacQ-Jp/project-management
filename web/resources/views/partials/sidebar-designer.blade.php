<div class="space-y-1 px-3">
    <!-- Dashboard -->
    <a href="{{ route('dashboards') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboards') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-tachometer-alt w-5"></i>
        <span>Dashboard</span>
    </a>

    <!-- My Tasks -->
    <a href="{{ route('cards.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('cards.*') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-tasks w-5"></i>
        <span>My Tasks</span>
    </a>

    <!-- Projects -->
    <a href="{{ route('projects.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('projects.*') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-folder-open w-5"></i>
        <span>Projects</span>
    </a>

    <!-- Time Logs -->
    <a href="{{ route('time-logs.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('time-logs.*') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-clock w-5"></i>
        <span>Time Logs</span>
    </a>

    <!-- Kalender & Deadline -->
    <a href="{{ route('calendar.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('calendar.*') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-calendar-alt w-5"></i>
        <span>Kalender & Deadline</span>
    </a>

    <!-- Tugas Selesai -->
    <a href="{{ route('submissions.completed') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('submissions.completed') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-check-circle w-5"></i>
        <span>Tugas Selesai</span>
    </a>

    <!-- Laporan -->
    <a href="{{ route('reports.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-chart-line w-5"></i>
        <span>Laporan</span>
    </a>

    <!-- Notifications -->
    @if(Route::has('notifications.index'))
    <a href="{{ route('notifications.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('notifications.*') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-bell w-5"></i>
        <span>Notifications</span>
    </a>
    @endif

    <!-- Files -->
    @if(Route::has('files.index'))
    <a href="{{ route('files.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('files.*') ? 'bg-purple-600/20 text-purple-400 border border-purple-500/30' : 'text-gray-400' }}">
        <i class="fas fa-file-alt w-5"></i>
        <span>Files</span>
    </a>
    @endif
</div>
