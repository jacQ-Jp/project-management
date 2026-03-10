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
                        <th>Files</th>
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
                                    'Reject' => 'Danger',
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
                            @if($card->files && $card->files->count() > 0)
                                <span class="badge bg-info">{{ $card->files->count() }} files</span>
                            @else
                                <small class="text-muted">-</small>
                            @endif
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
                    
                    <!-- Upload Modal -->
                    <div class="modal fade" id="uploadModal{{ $card->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Upload File - {{ $card->title }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('files.upload', $card->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Select File</label>
                                            <input type="file" name="file" class="form-control" required>
                                            <small class="text-muted">Max size: 10MB. Allowed: images, pdf, zip, psd, ai, figma</small>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Description (optional)</label>
                                            <textarea name="description" class="form-control" rows="2"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Upload</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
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
