<!-- Time Tracker Component untuk Dashboard -->
<!-- Bisa disisipkan di task-list-designer.blade.php atau task-list.blade.php -->

@foreach($cards as $card)
<tr>
    <td>
        <div class="fw-bold">{{ $card->title }}</div>
        <small class="text-muted">{{ Str::limit($card->description, 40) }}</small>
    </td>
    <td>
        @if($card->board && $card->board->project)
            <small>{{ $card->board->project->name }}</small>
        @else
            <small class="text-muted">No project</small>
        @endif
    </td>
    <td>
        @php
            // Logic untuk status dengan overdue check
            $isOverdue = $card->isOverdue();
            $statusDisplay = $isOverdue ? 'Overdue' : $card->status;
            $statusIcon = $card->getStatusIcon();
            $badgeClass = $card->getStatusBadgeClass();
        @endphp
        
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
            <i class="{{ $statusIcon }}"></i>
            {{ $statusDisplay }}
        </span>
    </td>
    <td>
        @php
            $priorityColors = [
                'Low' => 'success',
                'Medium' => 'warning',
                'High' => 'danger'
            ];
            $pColor = $priorityColors[$card->priority] ?? 'secondary';
        @endphp
        <span class="badge bg-{{ $pColor }}">{{ $card->priority }}</span>
    </td>
    <td>
        @if($card->due_date)
            @php
                $dueDate = \Carbon\Carbon::parse($card->due_date);
                $daysUntil = now()->diffInDays($dueDate, false);
                $dueDateClass = $daysUntil < 0 ? 'text-danger' : ($daysUntil < 3 ? 'text-warning' : '');
            @endphp
            <small class="{{ $dueDateClass }}">
                {{ $dueDate->format('d M Y') }}
                @if($daysUntil < 0)
                    <br><span class="badge badge-sm bg-danger">{{ abs($daysUntil) }} days overdue</span>
                @elseif($daysUntil <= 3)
                    <br><span class="badge badge-sm bg-warning">{{ $daysUntil }} days left</span>
                @endif
            </small>
        @else
            <small class="text-muted">-</small>
        @endif
    </td>
    <td>
        <small class="text-muted">
            {{ $card->actual_hours ?? 0 }} / {{ $card->estimated_hours ?? 0 }} hrs
        </small>
        @if($card->estimated_hours && $card->actual_hours)
            @php
                $progress = min(100, ($card->actual_hours / $card->estimated_hours) * 100);
                $progressColor = $progress > 100 ? 'danger' : ($progress > 80 ? 'warning' : 'success');
            @endphp
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-{{ $progressColor }}" style="width: {{ $progress }}%"></div>
            </div>
        @endif
    </td>
    <td>
        @if($card->files && $card->files->count() > 0)
            <span class="badge bg-info">{{ $card->files->count() }} files</span>
        @else
            <small class="text-muted">-</small>
        @endif
    </td>
    <td>
        <div class="btn-group btn-group-sm">
            @php
                $activeLog = $card->getActiveTimer(auth()->id());
            @endphp
            
            @if($activeLog)
                <!-- Timer Active - Show Stop Button -->
                <form method="POST" action="{{ route('time-logs.stop', $activeLog->id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm" title="Stop Timer">
                        <i class="bi bi-stop-fill"></i>
                    </button>
                </form>
                
                <!-- Mark as Complete -->
                <form method="POST" action="{{ route('cards.complete', $card->id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm" title="Mark Complete">
                        <i class="bi bi-check-circle"></i>
                    </button>
                </form>
            @else
                <!-- Start Timer -->
                <form method="POST" action="{{ route('time-logs.start') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="card_id" value="{{ $card->id }}">
                    <button type="submit" class="btn btn-success btn-sm" title="Start Timer">
                        <i class="bi bi-play-fill"></i>
                    </button>
                </form>
            @endif
            
            <!-- Upload File -->
            <button type="button" class="btn btn-outline-secondary btn-sm" 
                    data-bs-toggle="modal" 
                    data-bs-target="#uploadModal{{ $card->id }}"
                    title="Upload File">
                <i class="bi bi-upload"></i>
            </button>
            
            <!-- View Details -->
            <a href="{{ route('cards.show', $card->id) }}" class="btn btn-outline-primary btn-sm" title="View Details">
                <i class="bi bi-eye"></i>
            </a>
        </div>
    </td>
</tr>
@endforeach
