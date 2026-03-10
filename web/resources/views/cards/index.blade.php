@extends('layouts.app')

@section('page-title', 'My Tasks')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">My Tasks</h2>
            <p class="text-muted">All tasks assigned to you</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-secondary text-white">
                <div class="card-body text-center">
                    <h5 class="mb-2">Pending</h5>
                    <h2 class="fw-bold">{{ $cards->where('status', 'Pending')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body text-center">
                    <h5 class="mb-2">Accept</h5>
                    <h2 class="fw-bold">{{ $cards->where('status', 'Accept')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body text-center">
                    <h5 class="mb-2">Reject</h5>
                    <h2 class="fw-bold">{{ $cards->where('status', 'Reject')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="mb-2">Done</h5>
                    <h2 class="fw-bold">{{ $cards->where('status', 'Done')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks List -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">All Tasks</h5>
                </div>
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
                                        <small class="text-muted">{{ Str::limit($card->description, 50) }}</small>
                                    </td>
                                    <td>
                                        @if($card->board && $card->board->project)
                                            <small>{{ $card->board->project->name }}</small>
                                        @else
                                            <small class="text-muted">-</small>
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
                                        <a href="{{ route('cards.show', $card->card_id) }}" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox fs-1"></i>
                                            <p class="mt-2">No tasks assigned yet</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
