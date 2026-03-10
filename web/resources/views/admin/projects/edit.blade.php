@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 transition-colors mb-4">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Projects</span>
        </a>
        <h1 class="text-3xl font-bold text-white mb-2">✏️ Edit Project</h1>
        <p class="text-gray-400">Edit informasi project: <strong>{{ $project->name }}</strong></p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-6">
            <label for="project_name" class="block text-sm font-medium text-gray-300 mb-2">
                Nama Project <span class="text-red-400">*</span>
            </label>
            <div class="relative">
                <i class="fas fa-project-diagram absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input 
                    type="text" 
                    id="project_name" 
                    name="project_name" 
                    value="{{ old('project_name', $project->project_name) }}"
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border @error('project_name') border-red-500 @else border-gray-600 @enderror rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    placeholder="Masukkan nama project"
                    required
                >
            </div>
            @error('project_name')
                <p class="mt-2 text-sm text-red-400">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Description -->
        <div class="mb-6">
            <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                Deskripsi Project
            </label>
            <div class="relative">
                <i class="fas fa-align-left absolute left-4 top-4 text-gray-400"></i>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="4"
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border @error('description') border-red-500 @else border-gray-600 @enderror rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all resize-none"
                    placeholder="Masukkan deskripsi project (opsional)"
                >{{ old('description', $project->description) }}</textarea>
            </div>
            @error('description')
                <p class="mt-2 text-sm text-red-400">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Start Date - HAPUS (tidak ada di database) -->
        
        <!-- Deadline -->
        <div class="mb-6">
            <label for="deadline" class="block text-sm font-medium text-gray-300 mb-2">
                Deadline <span class="text-red-400">*</span>
            </label>
            <div class="relative">
                <i class="fas fa-calendar-check absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input 
                    type="date" 
                    id="deadline" 
                    name="deadline" 
                    min="{{ date('Y-m-d') }}"
                    value="{{ old('deadline', $project->deadline ? $project->deadline->format('Y-m-d') : '') }}"
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border @error('deadline') border-red-500 @else border-gray-600 @enderror rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    required
                >
            </div>
            @error('deadline')
                <p class="mt-2 text-sm text-red-400">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Team Lead (Admin bisa ganti) -->
        <div class="mb-6">
            <label for="lead_user_id" class="block text-sm font-medium text-gray-300 mb-2">
                Team Lead <span class="text-red-400">*</span>
            </label>
            @php
                $currentLead = $project->members->where('pivot.role', 'lead')->first();
            @endphp
            <div class="relative">
                <i class="fas fa-user-tie absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <select 
                    id="lead_user_id" 
                    name="lead_user_id" 
                    required
                    class="w-full pl-12 pr-10 py-3 bg-gray-700/50 border @error('lead_user_id') border-red-500 @else border-gray-600 @enderror rounded-lg text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all appearance-none cursor-pointer"
                >
                    <option value="">-- Select Team Lead --</option>
                    @foreach($availableLeads as $user)
                        <option value="{{ $user->user_id }}" {{ old('lead_user_id', $currentLead?->user_id) == $user->user_id ? 'selected' : '' }}>
                            {{ $user->full_name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
            </div>
            @error('lead_user_id')
                <p class="mt-2 text-sm text-red-400">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
            @enderror
            <p class="mt-2 text-xs text-gray-500">
                <i class="fas fa-info-circle mr-1"></i> Pilih user yang akan menjadi team lead untuk project ini
            </p>
        </div>

        <!-- Team Members (Admin bisa pilih multi-member) -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-300 mb-3">
                <i class="fas fa-users text-blue-400 mr-1"></i> Team Members (Anggota Biasa)
            </label>
            <p class="text-sm text-gray-400 mb-3">Pilih satu atau lebih member untuk project ini:</p>
            
            @php
                $currentMemberIds = $project->members->where('pivot.role', '!=', 'lead')->pluck('user_id')->toArray();
            @endphp
            
            <!-- Multi-Select dengan Checkbox -->
            @if($availableMembers->count() > 0)
            <div class="bg-gray-700/30 border border-gray-600 rounded-lg p-4 max-h-80 overflow-y-auto">
                <div class="space-y-2">
                    @foreach($availableMembers as $user)
                    <label class="flex items-center gap-3 p-3 bg-gray-800/50 hover:bg-gray-800 rounded-lg cursor-pointer transition-colors">
                        <input 
                            type="checkbox" 
                            name="member_ids[]" 
                            value="{{ $user->user_id }}"
                            {{ in_array($user->user_id, $currentMemberIds) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2"
                        >
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                            {{ substr($user->full_name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white font-medium">{{ $user->full_name }}</div>
                            <div class="text-xs text-gray-400 truncate">{{ $user->email }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
            @else
            <div class="bg-gray-700/30 border border-gray-600 rounded-lg p-6 text-center">
                <i class="fas fa-users text-4xl text-gray-600 mb-2"></i>
                <p class="text-sm text-gray-400">Tidak ada member tersedia untuk dipilih</p>
            </div>
            @endif
            
            <p class="mt-2 text-xs text-gray-500">
                <i class="fas fa-info-circle mr-1"></i> Centang member yang ingin ditambahkan ke project ini. Member yang sudah dipilih akan otomatis tercentang.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 pt-6 border-t border-gray-700/50">
            <button 
                type="submit" 
                class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-blue-500/50 flex items-center justify-center gap-2"
            >
                <i class="fas fa-save"></i>
                <span>Update Project</span>
            </button>
            
            <a 
                href="{{ route('admin.projects.index') }}" 
                class="px-6 py-3 bg-gray-700/50 text-gray-300 rounded-lg hover:bg-gray-700 transition-all border border-gray-600 flex items-center gap-2"
            >
                <i class="fas fa-times"></i>
                <span>Batal</span>
            </a>
        </div>
    </form>
</div>
@endsection
