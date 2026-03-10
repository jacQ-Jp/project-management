@extends('layouts.app')

@section('title', 'Detail Project - ' . $project->project_name)

@section('content')
<div class="container mx-auto px-4 py-6 max-w-7xl">
    <!-- Header & Breadcrumb -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 transition-colors">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Daftar Projects</span>
            </a>
            
            <!-- View Boards Button -->
            <a href="{{ route('admin.projects.boards', $project) }}" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white rounded-lg transition-all inline-flex items-center gap-2 shadow-lg">
                <i class="fas fa-columns"></i>
                <span>View Boards & Cards</span>
            </a>
        </div>
        <h1 class="text-3xl font-bold text-white mb-2">
            <i class="fas fa-project-diagram mr-2"></i>{{ $project->project_name }}
        </h1>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-lg text-green-300 flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="mb-6 p-4 bg-blue-500/20 border border-blue-500/50 rounded-lg text-blue-300 flex items-center gap-3">
            <i class="fas fa-info-circle text-xl"></i>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-lg">
            <div class="flex items-center gap-2 text-red-300 mb-2">
                <i class="fas fa-exclamation-circle text-xl"></i>
                <span class="font-semibold">Terjadi kesalahan:</span>
            </div>
            <ul class="list-disc list-inside text-red-300 ml-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Project Info Card -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-400"></i>
                    Informasi Project
                </h2>

                <div class="space-y-4">
                    <!-- Project Name -->
                    <div>
                        <label class="text-gray-400 text-sm">Nama Project</label>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-white flex-1">{{ $project->project_name }}</span>
                        </div>
                    </div>

                    <div>
                        <label class="text-gray-400 text-sm">Deskripsi</label>
                        <p class="text-white mt-1">{{ $project->description ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-gray-400 text-sm">Status</label>
                            <div class="mt-1">
                                @php
                                    $statusColors = [
                                        'not_started' => 'bg-gray-500/20 text-gray-300 border-gray-500/50',
                                        'in_progress' => 'bg-blue-500/20 text-blue-300 border-blue-500/50',
                                        'pending' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500/50',
                                        'completed' => 'bg-green-500/20 text-green-300 border-green-500/50',
                                    ];
                                    $statusLabels = [
                                        'not_started' => 'Not Started',
                                        'in_progress' => 'In Progress',
                                        'pending' => 'Pending',
                                        'completed' => 'Completed',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm border {{ $statusColors[$project->status] ?? 'bg-gray-500/20 text-gray-300 border-gray-500/50' }}">
                                    {{ $statusLabels[$project->status] ?? ucfirst(str_replace('_', ' ', $project->status)) }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <label class="text-gray-400 text-sm">Deadline</label>
                            <p class="text-white mt-1">
                                @if($project->deadline)
                                    <i class="fas fa-calendar-alt mr-2 text-gray-400"></i>
                                    {{ \Carbon\Carbon::parse($project->deadline)->format('d M Y') }}
                                @else
                                    <span class="text-gray-500">Tidak ada deadline</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div>
                        <label class="text-gray-400 text-sm">Dibuat Oleh</label>
                        <p class="text-white mt-1">
                            <i class="fas fa-user mr-2 text-gray-400"></i>
                            {{ $project->creator->full_name ?? $project->creator->name ?? 'Unknown' }}
                        </p>
                    </div>

                    <!-- Team Lead -->
                    <div>
                        <label class="text-gray-400 text-sm">Team Lead</label>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-white flex-1">
                                <i class="fas fa-user-tie mr-2 text-gray-400"></i>
                                {{ $project->lead_name ?? 'No lead assigned' }}
                            </span>
                        </div>
                        <div id="lead-edit" class="hidden mt-2">
                            <form id="lead-form" class="flex gap-2">
                                @csrf
                                <select id="lead-select" class="flex-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500" required>
                                    <option value="">Pilih Team Lead...</option>
                                    @foreach($availableLeads ?? [] as $user)
                                        <option value="{{ $user->user_id }}" {{ ($project->members->where('pivot.role', 'lead')->first()?->user_id == $user->user_id) ? 'selected' : '' }}>
                                            {{ $user->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                                    <i class="fas fa-save"></i>
                                </button>
                                <button type="button" onclick="cancelEdit('lead')" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div>
                        <label class="text-gray-400 text-sm">Tanggal Dibuat</label>
                        <p class="text-white mt-1">
                            <i class="fas fa-clock mr-2 text-gray-400"></i>
                            {{ $project->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Team Members Card -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i class="fas fa-users text-blue-400"></i>
                        Anggota Tim ({{ $project->members->count() }})
                    </h2>
                </div>

                <!-- Members Display -->
                <div id="members-display">
                    @if($project->members->count() > 0)
                        <div class="space-y-3">
                            @foreach($project->members as $member)
                                <div class="flex items-center gap-3 p-3 bg-gray-700/30 rounded-lg">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold">
                                        {{ strtoupper(substr($member->full_name ?? $member->username, 0, 1)) }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-white font-medium">{{ $member->full_name ?? $member->username }}</div>
                                        <div class="text-gray-400 text-sm">{{ $member->email }}</div>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-xs border {{ $member->pivot->role === 'lead' ? 'bg-purple-500/20 text-purple-300 border-purple-500/50' : 'bg-blue-500/20 text-blue-300 border-blue-500/50' }}">
                                        <i class="fas fa-{{ $member->pivot->role === 'lead' ? 'crown' : 'user' }} mr-1"></i>
                                        {{ ucfirst($member->pivot->role) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-users text-gray-600 text-4xl mb-3"></i>
                            <p class="text-gray-400">Belum ada anggota di proyek ini.</p>
                        </div>
                    @endif
                </div>

                <!-- Members Edit Form -->
                <div id="members-edit" class="hidden">
                    <form id="members-form">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-400 text-sm mb-2">Pilih Anggota Tim</label>
                            <select id="members-select" multiple class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500" style="min-height: 120px;">
                                @foreach($availableMembers ?? [] as $user)
                                    <option value="{{ $user->user_id }}" {{ $project->members->where('pivot.role', 'member')->contains('user_id', $user->user_id) ? 'selected' : '' }}>
                                        {{ $user->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-gray-500 text-xs mt-1">Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih multiple anggota</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <button type="button" onclick="cancelEdit('members')" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                                <i class="fas fa-times"></i> Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Progress Card -->
            <div class="bg-gradient-to-br from-blue-600/20 to-purple-600/20 backdrop-blur-lg rounded-xl border border-blue-500/50 p-6">
                <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i>
                    Progress Keseluruhan
                </h3>
                <div class="relative pt-1">
                    <div class="flex mb-2 items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-blue-200 bg-blue-600/50">
                                Progress
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-semibold text-white">{{ $project->progress }}%</span>
                        </div>
                    </div>
                    <div class="overflow-hidden h-4 mb-4 text-xs flex rounded-full bg-gray-700">
                        <div style="width:{{ $project->progress }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-blue-500 to-purple-500 transition-all duration-500"></div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-4">
                    <div class="text-gray-400 text-xs mb-1">Total Tasks</div>
                    <div class="text-white text-2xl font-bold">{{ $project->total_cards ?? 0 }}</div>
                </div>
                <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-green-700/50 p-4">
                    <div class="text-gray-400 text-xs mb-1">Completed</div>
                    <div class="text-green-400 text-2xl font-bold">{{ $project->done_cards ?? 0 }}</div>
                </div>
                <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-blue-700/50 p-4">
                    <div class="text-gray-400 text-xs mb-1">In Progress</div>
                    <div class="text-blue-400 text-2xl font-bold">{{ $project->in_progress_cards ?? 0 }}</div>
                </div>
                <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-yellow-700/50 p-4">
                    <div class="text-gray-400 text-xs mb-1">In Review</div>
                    <div class="text-yellow-400 text-2xl font-bold">{{ $project->review_cards ?? 0 }}</div>
                </div>
            </div>

            <!-- Team Lead Info -->
            @if($project->lead)
                <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        <i class="fas fa-crown text-yellow-400"></i>
                        Team Lead
                    </h3>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                            {{ strtoupper(substr($project->lead->full_name ?? $project->lead->username, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-white font-medium">{{ $project->lead->full_name ?? $project->lead->username }}</div>
                            <div class="text-gray-400 text-sm">{{ $project->lead->email }}</div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
                <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-cogs"></i>
                    Aksi
                </h3>
                <div class="space-y-2">
                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus project ini? Semua data akan hilang!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-trash-alt"></i>
                            <span>Hapus Project</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // CSRF token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Toggle edit mode
    function toggleEdit(field) {
        const displaySection = document.getElementById(field + '-display');
        const editSection = document.getElementById(field + '-edit');
        const editBtn = document.getElementById('edit-' + field + '-btn');

        displaySection.classList.add('hidden');
        editSection.classList.remove('hidden');
        editBtn.classList.add('hidden');
    }

    function cancelEdit(field) {
        const displaySection = document.getElementById(field + '-display');
        const editSection = document.getElementById(field + '-edit');
        const editBtn = document.getElementById('edit-' + field + '-btn');

        editSection.classList.add('hidden');
        displaySection.classList.remove('hidden');
        editBtn.classList.remove('hidden');
    }

    // Handle project name update
    document.getElementById('name-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const newName = document.getElementById('project-name-input').value;

        fetch(`{{ route('admin.projects.update', $project) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                project_name: newName,
                _method: 'PUT'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('project-name-display').textContent = newName;
                document.title = 'Detail Project - ' + newName;
                updateStatusDisplay(data.status);
                cancelEdit('name');
                showNotification('Nama project berhasil diperbarui', 'success');
            } else {
                showNotification('Gagal memperbarui nama project', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan', 'error');
        });
    });

    // Handle lead update
    document.getElementById('lead-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const newLeadId = document.getElementById('lead-select').value;

        fetch(`{{ route('admin.projects.update', $project) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                lead_id: newLeadId,
                _method: 'PUT'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the display
                const selectedOption = document.querySelector('#lead-select option[value="' + newLeadId + '"]');
                document.getElementById('lead-display').innerHTML = '<i class="fas fa-user-tie mr-2 text-gray-400"></i>' + (selectedOption ? selectedOption.text : 'No lead assigned');
                updateStatusDisplay(data.status);
                cancelEdit('lead');
                showNotification('Team lead berhasil diperbarui', 'success');
                // Reload page to update available members list
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification('Gagal memperbarui team lead', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan', 'error');
        });
    });

    // Handle members update
    document.getElementById('members-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const selectedMembers = Array.from(document.getElementById('members-select').selectedOptions).map(option => option.value);

        fetch(`{{ route('admin.projects.update', $project) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                members: selectedMembers,
                _method: 'PUT'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the members display
                document.getElementById('members-display').innerHTML = data.members_html;
                // Update the member count
                const countElement = document.querySelector('h2.text-xl.font-semibold.text-white.flex.items-center.gap-2 i.fas.fa-users + span');
                if (countElement) {
                    countElement.textContent = `(${data.member_count})`;
                }
                updateStatusDisplay(data.status);
                cancelEdit('members');
                showNotification('Anggota tim berhasil diperbarui', 'success');
            } else {
                showNotification('Gagal memperbarui anggota tim', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan', 'error');
        });
    });

    // Notification helper
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        }`;
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Update status display
    function updateStatusDisplay(status) {
        const statusElement = document.querySelector('.inline-flex.items-center.px-3.py-1.rounded-full.text-sm.border');
        if (statusElement) {
            const statusColors = {
                'not_started': 'bg-gray-500/20 text-gray-300 border-gray-500/50',
                'in_progress': 'bg-blue-500/20 text-blue-300 border-blue-500/50',
                'pending': 'bg-yellow-500/20 text-yellow-300 border-yellow-500/50',
                'completed': 'bg-green-500/20 text-green-300 border-green-500/50',
            };
            const statusLabels = {
                'not_started': 'Not Started',
                'in_progress': 'In Progress',
                'pending': 'Pending',
                'completed': 'Completed',
            };
            statusElement.className = `inline-flex items-center px-3 py-1 rounded-full text-sm border ${statusColors[status] || 'bg-gray-500/20 text-gray-300 border-gray-500/50'}`;
            statusElement.textContent = statusLabels[status] || ucfirst(status.replace('_', ' '));
        }
    }
</script>
@endsection
