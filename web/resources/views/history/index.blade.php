@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="d-flex align-items-center">
                        <span class="me-3 p-3 bg-purple bg-opacity-10 rounded-circle">
                            <i class="bi bi-clock-history text-purple fs-4"></i>
                        </span>
                        <div>
                            History Aktivitas
                            <p class="text-muted mb-0 fs-6">Riwayat semua aktivitas dalam sistem</p>
                        </div>
                    </h2>
                </div>
                @if(auth()->user()->isAdmin())
                <div>
                    <button class="btn btn-outline-danger px-4 py-2 rounded-pill shadow-sm transition-all hover:shadow-md" data-bs-toggle="modal" data-bs-target="#clearHistoryModal">
                        <i class="bi bi-trash me-2"></i>Bersihkan History Lama
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm mb-4 border-0 overflow-hidden">
        <div class="card-header bg-purple bg-opacity-10 border-0 py-3">
            <h5 class="mb-0 text-purple">
                <i class="bi bi-funnel-fill me-2"></i>Filter History
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('history.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark">Action</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-tag text-purple"></i>
                        </span>
                        <select name="action" class="form-select border-start-0 text-dark">
                            <option value="">Semua Action</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                    {{ ucfirst($action) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Dari Tanggal</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-calendar-range text-purple"></i>
                        </span>
                        <input type="date" name="date_from" class="form-control border-start-0 text-dark" value="{{ request('date_from') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Sampai Tanggal</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-calendar-range-fill text-purple"></i>
                        </span>
                        <input type="date" name="date_to" class="form-control border-start-0 text-dark" value="{{ request('date_to') }}">
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-purple w-100 rounded-pill shadow-sm transition-all hover:shadow-md">
                        <i class="bi bi-funnel me-2"></i>Filter
                    </button>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <a href="{{ route('history.index') }}" class="btn btn-outline-purple w-100 rounded-pill">
                        <i class="bi bi-arrow-clockwise me-2"></i>Reset Filter
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- History Timeline -->
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-header bg-purple bg-opacity-10 border-0 py-3">
            <h5 class="mb-0 text-purple">
                <i class="bi bi-list-ul me-2"></i>Timeline Aktivitas
            </h5>
        </div>
        <div class="card-body">
            @if($history_logs->count() > 0)
                <div class="timeline position-relative">
                    <!-- Timeline Line -->
                    <div class="timeline-line position-absolute top-0 bottom-0 start-0 ms-4 bg-purple bg-opacity-10" style="width: 2px;"></div>
                    
                    @foreach($history_logs as $history)
                        <div class="timeline-item mb-4 pb-4 position-relative">
                            <div class="row">
                                <div class="col-auto">
                                    <div class="timeline-badge bg-{{ $history->action == 'created' ? 'success' : ($history->action == 'deleted' ? 'danger' : 'purple') }} shadow-sm">
                                        <i class="bi bi-{{ $history->action == 'created' ? 'plus-circle' : ($history->action == 'deleted' ? 'trash' : 'pencil-square') }}"></i>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border-0 shadow-sm mb-3 overflow-hidden transition-all hover:shadow-md">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div>
                                                    <h6 class="mb-2 d-flex flex-wrap gap-2">
                                                        <span class="badge bg-{{ $history->action == 'created' ? 'success' : ($history->action == 'deleted' ? 'danger' : 'purple') }} px-3 py-2">
                                                            <i class="bi bi-{{ $history->action == 'created' ? 'plus' : ($history->action == 'deleted' ? 'trash' : 'pencil') }} me-1"></i>
                                                            {{ ucfirst($history->action) }}
                                                        </span>
                                                        <span class="badge bg-purple px-3 py-2">
                                                            <i class="bi bi-collection me-1"></i>{{ $history->model_type }}
                                                        </span>
                                                    </h6>
                                                    <p class="mb-2 text-dark">{{ $history->description }}</p>
                                                    <div class="d-flex flex-wrap gap-3 text-muted small">
                                                        <span>
                                                            <i class="bi bi-person-circle me-1"></i>{{ $history->user->name }}
                                                        </span>
                                                        <span>
                                                            <i class="bi bi-clock me-1"></i>{{ $history->created_at->diffForHumans() }}
                                                        </span>
                                                        <span>
                                                            <i class="bi bi-calendar3 me-1"></i>{{ $history->created_at->format('d M Y H:i') }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <a href="{{ route('history.show', $history->id) }}" class="btn btn-sm btn-outline-purple rounded-pill">
                                                    <i class="bi bi-eye"></i> Detail
                                                </a>
                                            </div>
                                            
                                            @if($history->old_values || $history->new_values)
                                                <div class="mt-3">
                                                    <button class="btn btn-sm btn-link p-0 text-decoration-none d-flex align-items-center gap-1 text-purple" type="button" data-bs-toggle="collapse" data-bs-target="#changes-{{ $history->id }}">
                                                        <i class="bi bi-chevron-down transition-all" id="changes-icon-{{ $history->id }}"></i>
                                                        <span>Lihat Perubahan</span>
                                                    </button>
                                                    <div class="collapse mt-2" id="changes-{{ $history->id }}">
                                                        <div class="card card-body bg-light border-0">
                                                            <div class="row">
                                                                @if($history->old_values)
                                                                    <div class="col-md-6">
                                                                        <h6 class="text-danger mb-3">
                                                                            <i class="bi bi-arrow-left-circle me-1"></i>Nilai Lama:
                                                                        </h6>
                                                                        <div class="bg-white p-3 rounded border border-danger border-opacity-25">
                                                                            <pre class="small mb-0">{{ json_encode($history->old_values, JSON_PRETTY_PRINT) }}</pre>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($history->new_values)
                                                                    <div class="col-md-6">
                                                                        <h6 class="text-success mb-3">
                                                                            <i class="bi bi-arrow-right-circle me-1"></i>Nilai Baru:
                                                                        </h6>
                                                                        <div class="bg-white p-3 rounded border border-success border-opacity-25">
                                                                            <pre class="small mb-0">{{ json_encode($history->new_values, JSON_PRETTY_PRINT) }}</pre>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $history_logs->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-inbox display-1 text-muted opacity-50"></i>
                    </div>
                    <h5 class="mt-3 text-muted">Tidak ada history</h5>
                    <p class="text-muted">Belum ada aktivitas yang tercatat</p>
                    <a href="{{ route('history.index') }}" class="btn btn-sm btn-outline-purple mt-2">
                        <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Clear History Modal (Admin Only) -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="clearHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form method="POST" action="{{ route('history.clear') }}">
                @csrf
                @method('DELETE')
                <div class="modal-header bg-danger bg-opacity-10 border-0">
                    <h5 class="modal-title text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Bersihkan History Lama
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>
                            <strong>Peringatan!</strong> Aksi ini akan menghapus history lama secara permanen dan tidak dapat dikembalikan.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Hapus history lebih dari berapa hari?</label>
                        <div class="input-group">
                            <input type="number" name="days" class="form-control text-dark" value="90" min="30" required>
                            <span class="input-group-text">hari</span>
                        </div>
                        <small class="text-muted">Minimal 30 hari</small>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmDelete" required>
                        <label class="form-check-label" for="confirmDelete">
                            Saya mengerti bahwa tindakan ini tidak dapat dibatalkan
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light bg-opacity-50">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-danger" id="deleteButton" disabled>
                        <i class="bi bi-trash me-1"></i>Hapus History
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<style>
:root {
    --bs-purple: #6f42c1;
    --bs-purple-rgb: 111, 66, 193;
}

.bg-purple {
    background-color: var(--bs-purple) !important;
}

.text-purple {
    color: var(--bs-purple) !important;
}

.btn-purple {
    background-color: var(--bs-purple);
    border-color: var(--bs-purple);
    color: white;
}

.btn-purple:hover {
    background-color: #5a359a;
    border-color: #5a359a;
    color: white;
}

.btn-outline-purple {
    color: var(--bs-purple);
    border-color: var(--bs-purple);
}

.btn-outline-purple:hover {
    background-color: var(--bs-purple);
    border-color: var(--bs-purple);
    color: white;
}

.timeline-badge {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    z-index: 1;
    box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.4);
}

/* Animation for chevron when collapsing */
[data-bs-toggle="collapse"][aria-expanded="true"] .bi-chevron-down {
    transform: rotate(180deg);
}

/* Custom pagination styling */
.pagination .page-link {
    border-radius: 0.375rem;
    margin: 0 2px;
    border: none;
    color: var(--bs-purple);
}

.pagination .page-item.active .page-link {
    background-color: var(--bs-purple);
    border-color: var(--bs-purple);
}

/* Enable delete button only when checkbox is checked */
#confirmDelete:checked ~ #deleteButton {
    /* This is handled by JavaScript */
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle chevron icon when collapse is toggled
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-bs-target');
            const icon = document.querySelector(targetId.replace('changes-', 'changes-icon-'));
            
            if (this.getAttribute('aria-expanded') === 'true') {
                icon.classList.remove('bi-chevron-down');
                icon.classList.add('bi-chevron-up');
            } else {
                icon.classList.remove('bi-chevron-up');
                icon.classList.add('bi-chevron-down');
            }
        });
    });
    
    // Enable/disable delete button based on checkbox
    const confirmCheckbox = document.getElementById('confirmDelete');
    const deleteButton = document.getElementById('deleteButton');
    
    if (confirmCheckbox && deleteButton) {
        confirmCheckbox.addEventListener('change', function() {
            deleteButton.disabled = !this.checked;
        });
    }
});
</script>
@endsection