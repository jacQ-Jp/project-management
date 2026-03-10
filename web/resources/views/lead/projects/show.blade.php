@extends('layouts.app')

@section('title', 'Kelola Tim & Hak Akses - ' . $project->project_name)

@section('content')
<div class="container mx-auto px-4 py-6 max-w-7xl">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2 flex items-center gap-3">
                    <i class="fas fa-users-cog text-blue-400"></i>
                    Kelola Tim & Hak Akses
                </h1>
                <p class="text-gray-400">Team Lead: {{ Auth::user()->full_name ?? Auth::user()->name }}</p>
                <p class="text-gray-500 text-sm">Total: {{ count($membersData) }} anggota</p>
            </div>
            <div class="bg-blue-900/30 border border-blue-700/50 px-6 py-3 rounded-lg">
                <p class="text-blue-300 text-sm flex items-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    Anda hanya dapat mengedit role & tugas member yang sudah ada
                </p>
            </div>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-lg text-green-300 flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <span>{{ session('success') }}</span>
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

    {{-- Project Info (Read-Only untuk Team Lead) --}}
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden mb-6">
        <div class="p-6 border-b border-gray-700">
            <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                <i class="fas fa-project-diagram text-blue-400"></i>
                Informasi Proyek
            </h2>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Nama Proyek</label>
                    <div class="text-white text-lg font-semibold">{{ $project->project_name }}</div>
                </div>
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Created By</label>
                    <div class="text-white">{{ $project->creator->full_name ?? $project->creator->name ?? 'Unknown' }}</div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-400 text-sm mb-2">Deskripsi</label>
                    <div class="text-white">{{ $project->description ?? '-' }}</div>
                </div>
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Progress</label>
                    <div class="flex items-center gap-3">
                        <div class="flex-1 h-3 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-green-500 to-emerald-500 transition-all duration-500" 
                                 style="width: {{ $project->progress ?? 0 }}%"></div>
                        </div>
                        <span class="text-white font-semibold">{{ $project->progress ?? 0 }}%</span>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Total Anggota</label>
                    <div class="text-white font-semibold">{{ count($membersData) }} anggota</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Table: Daftar Anggota --}}
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden">
        <div class="p-6 border-b border-gray-700">
            <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                <i class="fas fa-users text-blue-400"></i>
                Daftar Anggota - {{ $project->project_name }}
            </h2>
        </div>

        @if(count($membersData) > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-900/50 border-b border-gray-700">
                            <th class="text-left py-3 px-4 text-gray-400 font-medium text-sm">Nama</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-medium text-sm">Role</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-medium text-sm">Board</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-medium text-sm">Card</th>
                            <th class="text-center py-3 px-4 text-gray-400 font-medium text-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($membersData as $index => $data)
                            <tr class="border-b border-gray-700/50 hover:bg-gray-700/30 transition-colors">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                            {{ strtoupper(substr($data['member_name'], 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="text-white font-medium text-sm">{{ $data['member_name'] }}</div>
                                            @if(isset($data['assigned_members']) && count($data['assigned_members']) > 1)
                                                <div class="text-xs text-gray-400 mt-0.5">
                                                    +{{ count($data['assigned_members']) - 1 }} anggota lain
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    @php
                                        $roleColors = [
                                            'developer' => 'bg-blue-500/20 text-blue-300 border-blue-500/50',
                                            'designer' => 'bg-pink-500/20 text-pink-300 border-pink-500/50',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-xs border {{ $roleColors[strtolower($data['member_role'])] ?? 'bg-gray-500/20 text-gray-300 border-gray-500/50' }}">
                                        {{ ucfirst($data['member_role']) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="text-gray-300 text-sm font-medium">{{ $data['board_name'] ?: '-' }}</div>
                                    <div class="text-gray-400 text-xs mt-1">{{ $data['board_description'] ?: '-' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="text-gray-300 text-sm font-medium">{{ $data['card_title'] ?: '-' }}</div>
                                    <div class="text-gray-400 text-xs mt-1">{{ $data['card_description'] ?: '-' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-center">
                                        <button 
                                            onclick="openEditModal({{ json_encode($data) }})" 
                                            class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs transition-all flex items-center gap-1.5">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <i class="fas fa-users-slash text-gray-600 text-5xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-400 mb-2">Belum Ada Anggota</h3>
                <p class="text-gray-500">Hubungi admin untuk menambahkan anggota ke proyek ini.</p>
            </div>
        @endif
    </div>
</div>

{{-- Modal: Edit Hak Akses & Tugas --}}
<div id="editModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-gray-800 rounded-2xl border border-gray-700 max-w-3xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-gray-800 border-b border-gray-700 px-6 py-4 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-white flex items-center gap-2">
                <i class="fas fa-edit text-blue-400"></i>
                Edit Hak Akses & Tugas
            </h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form id="editForm" action="" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            {{-- Member Info (Read-only) --}}
            <div class="bg-gray-700/30 rounded-lg p-4 border border-gray-600">
                <div class="flex items-center gap-3">
                    <div id="edit_member_avatar" class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold text-lg"></div>
                    <div>
                        <div id="edit_member_name" class="text-white font-semibold text-lg"></div>
                        <div id="edit_member_role" class="text-gray-400 text-sm"></div>
                    </div>
                </div>
            </div>

            {{-- Role Member --}}
            <div>
                <label class="block text-gray-300 font-medium mb-2">
                    <i class="fas fa-user-tag mr-2"></i>Role Member di Project Ini
                </label>
                <select id="edit_member_role_select" name="role" required class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih Role --</option>
                    <option value="developer">Developer</option>
                    <option value="designer">Designer</option>
                </select>
                <p class="text-gray-400 text-sm mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Pilih role untuk member ini di project
                </p>
            </div>

            {{-- Hidden inputs --}}
            <input type="hidden" id="edit_board_id" name="board_id">
            <input type="hidden" id="edit_card_id" name="card_id">
            
            {{-- Judul & Deskripsi Card --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 font-medium mb-2">
                        <i class="fas fa-clipboard mr-2"></i>Judul Card
                    </label>
                    <input type="text" id="edit_card_title" name="card_title" required class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-gray-300 font-medium mb-2">
                        <i class="fas fa-align-left mr-2"></i>Deskripsi Card
                    </label>
                    <input type="text" id="edit_card_description" name="card_description" class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>

            {{-- Priority & Deadline --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 font-medium mb-2">
                        <i class="fas fa-flag mr-2"></i>Priority
                    </label>
                    <select id="edit_priority" name="priority" required class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500">
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-300 font-medium mb-2">
                        <i class="fas fa-calendar mr-2"></i>Deadline Card <span class="text-gray-500 text-xs">(Opsional)</span>
                    </label>
                    <input type="date" id="edit_due_date" name="due_date" 
                           min="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 pt-4 border-t border-gray-700">
                <button type="button" onclick="closeEditModal()" class="flex-1 px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition-all font-medium">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-all font-medium flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>

// Edit Modal
function openEditModal(data) {
    console.log('Opening edit modal with data:', data);
    
    // Set member info
    document.getElementById('edit_member_avatar').textContent = data.member_name.substring(0, 2).toUpperCase();
    document.getElementById('edit_member_name').textContent = data.member_name;
    document.getElementById('edit_member_role').textContent = 'Role: ' + data.member_role;
    
    // Set form values
    document.getElementById('edit_board_id').value = data.board_id || '';
    document.getElementById('edit_card_id').value = data.card_id || '';
    document.getElementById('edit_card_title').value = data.card_title || '';
    document.getElementById('edit_card_description').value = data.card_description || '';
    
    // Set member role dropdown
    document.getElementById('edit_member_role_select').value = data.member_role || '';
    
    document.getElementById('edit_priority').value = data.priority || 'Medium';
    document.getElementById('edit_due_date').value = data.due_date || '';
    
    // Reset all additional member checkboxes and role selects
    document.querySelectorAll('input[name="additional_members[]"]').forEach(checkbox => {
        checkbox.checked = false;
        const userId = checkbox.value;
        const roleSelectDiv = document.getElementById(`role_select_${userId}`);
        const selectElement = roleSelectDiv ? roleSelectDiv.querySelector('select') : null;
        
        // Hide and disable role select
        if (roleSelectDiv) {
            roleSelectDiv.classList.add('hidden');
        }
        if (selectElement) {
            selectElement.disabled = true;
            selectElement.required = false;
            selectElement.value = '';
        }
        
        // Disable the checkbox for the current primary member
        if (checkbox.value == data.member_id) {
            checkbox.checked = true;
            checkbox.disabled = true;
            const parentDiv = checkbox.closest('.bg-gray-700\\/30');
            if (parentDiv) parentDiv.classList.add('opacity-50');
        } else {
            checkbox.disabled = false;
            const parentDiv = checkbox.closest('.bg-gray-700\\/30');
            if (parentDiv) parentDiv.classList.remove('opacity-50');
        }
    });
    
    // Set form action to update member role & card
    const memberId = data.member_id || '';
    document.getElementById('editForm').action = `/lead/projects/{{ $project->project_id }}/members/${memberId}/update-role`;
    
    // Show modal
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('editModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
document.getElementById('editModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditModal();
    }
});
</script>

@endsection
