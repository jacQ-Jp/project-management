@extends('layouts.app')

@section('title', 'Tambah Project Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 transition-colors mb-4">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Projects</span>
        </a>
        <h1 class="text-3xl font-bold text-white mb-2">➕ Tambah Project Baru</h1>
        <p class="text-gray-400">Isi form dibawah untuk menambah project baru</p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.projects.store') }}" method="POST" class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6">
        @csrf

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
                    value="{{ old('project_name') }}"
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
                >{{ old('description') }}</textarea>
            </div>
            @error('description')
                <p class="mt-2 text-sm text-red-400">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Deadline -->
        <div class="mb-6">
            <label for="deadline" class="block text-sm font-medium text-gray-300 mb-2">
                Deadline
            </label>
            <div class="relative">
                <i class="fas fa-calendar-check absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input 
                    type="date" 
                    id="deadline" 
                    name="deadline" 
                    min="{{ date('Y-m-d') }}"
                    value="{{ old('deadline') }}"
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border @error('deadline') border-red-500 @else border-gray-600 @enderror rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                >
            </div>
            @error('deadline')
                <p class="mt-2 text-sm text-red-400">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Team Lead -->
        <div class="mb-6">
            <label for="lead_id" class="block text-sm font-medium text-gray-300 mb-2">
                Team Lead <span class="text-red-400">*</span>
            </label>
            <div class="relative">
                <i class="fas fa-user-tie absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <select 
                    id="lead_id" 
                    name="lead_id" 
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border @error('lead_id') border-red-500 @else border-gray-600 @enderror rounded-lg text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all appearance-none cursor-pointer"
                    required
                >
                    <option value="">-- Pilih Team Lead --</option>
                    @foreach($availableLeads as $user)
                        <option value="{{ $user->user_id }}" {{ old('lead_id') == $user->user_id ? 'selected' : '' }}>
                            {{ $user->full_name ?? $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
            </div>
            @error('lead_id')
                <p class="mt-2 text-sm text-red-400">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
            @enderror
            <p class="mt-2 text-xs text-gray-400">
                <i class="fas fa-info-circle mr-1"></i>Hanya member yang belum menjadi team lead di project lain yang dapat dipilih.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 pt-6 border-t border-gray-700/50">
            <button 
                type="submit" 
                class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-blue-500/50 flex items-center justify-center gap-2"
            >
                <i class="fas fa-save"></i>
                <span>Simpan Project</span>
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