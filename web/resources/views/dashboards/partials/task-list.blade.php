<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Task</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Hours</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cards as $card)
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
                                $statusColors = [
                                    'Pending' => 'secondary',
                                    'Accept' => 'primary',
                                    'Reject' => 'danger',
                                    'Done' => 'success'
                                ];
                                $color = $statusColors[$card->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ $card->status }}</span>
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
                                <small>{{ \Carbon\Carbon::parse($card->due_date)->format('d M Y') }}</small>
                            @else
                                <small class="text-muted">-</small>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $card->actual_hours ?? 0 }} / {{ $card->estimated_hours ?? 0 }} hrs
                            </small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <!-- Start/Stop Timer -->
                                @php
                                    $activeLog = \App\Models\TimeLog::where('card_id', $card->id)
                                        ->where('user_id', Auth::id())
                                        ->whereNull('stopped_at')
                                        ->first();
                                @endphp
                                
                                @if($activeLog)
                                    <form method="POST" action="{{ route('time-logs.stop', $activeLog->id) }}" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Stop Timer">
                                            <i class="bi bi-stop-fill"></i>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('time-logs.start') }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="card_id" value="{{ $card->id }}">
                                        <button type="submit" class="btn btn-success btn-sm" title="Start Timer">
                                            <i class="bi bi-play-fill"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                <!-- View Details -->
                                <a href="{{ route('cards.show', $card->id) }}" class="btn btn-outline-primary btn-sm" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <p class="mt-2">No tasks found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
