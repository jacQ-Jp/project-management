<div class="space-y-1 px-3">
    <ul class="space-y-2">
        <!-- Dashboard -->
        <li>
            <a href="{{ route('dashboards.lead') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
                      {{ request()->routeIs('dashboards.lead') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
                <i class="bi bi-grid-1x2-fill w-5"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- My Projects (Lead View) -->
        <li>
            <a href="{{ route('lead.projects.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
                      {{ request()->routeIs('lead.projects.*') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
                <i class="bi bi-kanban-fill w-5"></i>
                <span>My Projects</span>
            </a>
        </li>

        <!-- Submissions -->
        <li>
            <a href="{{ route('lead.submissions.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
                      {{ request()->routeIs('lead.submissions*') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
                <i class="bi bi-inbox-fill w-5"></i>
                <span>Submissions</span>
                @php
                    $pendingCount = \App\Models\Card::where('status', \App\Models\Card::STATUS_PENDING)
                        ->whereHas('board.project.members', function ($query) {
                            $query->where('project_members.user_id', auth()->id())
                                  ->where('project_members.role', 'lead');
                        })->count();
                @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto bg-amber-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $pendingCount }}</span>
                @endif
            </a>
        </li>

        <!-- Team Time Tracking -->
        <li>
            <a href="{{ route('team.time-tracking.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
                      {{ request()->routeIs('team.time-tracking.*') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
                <i class="bi bi-stopwatch-fill w-5"></i>
                <span>Team Time Tracking</span>
            </a>
        </li>

        <!-- Kalender & Deadline -->
        <li>
            <a href="{{ route('calendar.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
                      {{ request()->routeIs('calendar.*') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
                <i class="bi bi-calendar3 w-5"></i>
                <span>Kalender & Deadline</span>
            </a>
        </li>

        <!-- Laporan -->
        <li>
            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
                      {{ request()->routeIs('reports.*') ? 'bg-primary-gradient text-white shadow-lg' : '' }}">
                <i class="bi bi-graph-up w-5"></i>
                <span>Laporan</span>
            </a>
        </li>
    </ul>
</div>
