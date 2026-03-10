<ul class="space-y-2">
    <li>
        <a href="{{ route('dashboards.member') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all
                  {{ request()->routeIs('dashboards.member') ? 'bg-primary-gradient text-white shadow-lg' : 'hover:bg-gray-700/50' }}">
            <i class="bi bi-grid-1x2-fill w-5"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <li>
        <a href="{{ route('member.projects') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all
                  {{ request()->routeIs('member.projects') ? 'bg-primary-gradient text-white shadow-lg' : 'hover:bg-gray-700/50' }}">
            <i class="bi bi-kanban-fill w-5"></i>
            <span>My Projects</span>
        </a>
    </li>
    <li>
        <a href="{{ route('team.time-tracking.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all
                  {{ request()->routeIs('time-logs.*') ? 'bg-primary-gradient text-white shadow-lg' : 'hover:bg-gray-700/50' }}">
            <i class="bi bi-clock-history w-5"></i>
            <span>My Time Logs</span>
        </a>
    </li>
    <li>
        <a href="{{ route('calendar.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all
                  {{ request()->routeIs('calendar.*') ? 'bg-primary-gradient text-white shadow-lg' : 'hover:bg-gray-700/50' }}">
            <i class="bi bi-calendar3 w-5"></i>
            <span>Kalender & Deadline</span>
        </a>
    </li>
    <li>
        <a href="{{ route('reports.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all
                  {{ request()->routeIs('reports.*') ? 'bg-primary-gradient text-white shadow-lg' : 'hover:bg-gray-700/50' }}">
            <i class="bi bi-graph-up w-5"></i>
            <span>Laporan</span>
        </a>
    </li>
</ul>
