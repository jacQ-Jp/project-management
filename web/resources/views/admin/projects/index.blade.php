@extends('layouts.app')

@section('title', 'Manage Projects')

@section('content')
<div x-data="{
    search: '',
    statusFilter: 'all',
    projects: {{ json_encode($projects) }},
    get filteredProjects() {
        return this.projects.filter(project => {
            const matchesSearch = project.project_name.toLowerCase().includes(this.search.toLowerCase()) || 
                                 (project.description && project.description.toLowerCase().includes(this.search.toLowerCase()));
            const matchesStatus = this.statusFilter === 'all' || 
                                 (this.statusFilter === 'completed' && project.progress >= 100) ||
                                 (this.statusFilter === 'in_progress' && project.progress > 0 && project.progress < 100) ||
                                 (this.statusFilter === 'not_started' && project.progress === 0);
            return matchesSearch && matchesStatus;
        });
    }
}">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">📊 Manage Projects</h1>
            <p class="text-gray-400">Kelola semua project di sistem</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition-all shadow-lg shadow-green-500/30 hover:shadow-green-500/50">
            <i class="fas fa-plus"></i>
            <span>Tambah Project</span>
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Search -->
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input 
                    type="text" 
                    x-model="search"
                    placeholder="Cari nama atau deskripsi project..." 
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all"
                >
            </div>
            
            <!-- Status Filter -->
            <div class="relative">
                <i class="fas fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <select 
                    x-model="statusFilter"
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all appearance-none cursor-pointer">
                    <option value="all">Semua Status</option>
                    <option value="completed">Completed (100%)</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="not_started">Not Started</option>
                </select>
                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
            </div>
        </div>
        
        <!-- Results Count -->
        <div class="mt-4 text-sm text-gray-400">
            Menampilkan <span x-text="filteredProjects.length" class="text-green-400 font-semibold"></span> dari <span x-text="projects.length" class="text-green-400 font-semibold"></span> projects
        </div>
    </div>

    <!-- Projects Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <template x-for="project in filteredProjects" :key="project.project_id">
            <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden hover:border-green-500/30 hover:shadow-lg hover:shadow-green-500/10 transition-all group">
                <!-- Project Header -->
                <div class="p-6 border-b border-gray-700/50">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="text-lg font-semibold text-white group-hover:text-green-400 transition-colors" x-text="project.project_name"></h3>
                        <span 
                            :class="{
                                'bg-green-600/20 text-green-400 border-green-500/30': project.progress >= 100,
                                'bg-blue-600/20 text-blue-400 border-blue-500/30': project.progress > 0 && project.progress < 100,
                                'bg-gray-600/20 text-gray-400 border-gray-500/30': project.progress === 0
                            }"
                            class="px-2 py-1 rounded-full text-xs font-medium border"
                        >
                            <template x-if="project.progress >= 100">
                                <span>✓ Done</span>
                            </template>
                            <template x-if="project.progress > 0 && project.progress < 100">
                                <span>⚡ Active</span>
                            </template>
                            <template x-if="project.progress === 0">
                                <span>○ New</span>
                            </template>
                        </span>
                    </div>
                    
                    <p class="text-sm text-gray-400 line-clamp-2 mb-4" x-text="project.description || 'No description'"></p>
                    
                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <div class="flex items-center justify-between text-xs text-gray-400 mb-1">
                            <span>Progress</span>
                            <span x-text="`${project.progress}%`" class="font-semibold"></span>
                        </div>
                        <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div 
                                class="h-full bg-gradient-to-r transition-all duration-500"
                                :class="{
                                    'from-green-500 to-emerald-500': project.progress >= 75,
                                    'from-blue-500 to-cyan-500': project.progress >= 50 && project.progress < 75,
                                    'from-yellow-500 to-orange-500': project.progress >= 25 && project.progress < 50,
                                    'from-red-500 to-pink-500': project.progress < 25
                                }"
                                :style="`width: ${project.progress}%`"
                            ></div>
                        </div>
                    </div>
                </div>
                
                <!-- Project Stats -->
                <div class="p-4 bg-gray-900/30">
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white" x-text="project.total_cards || 0"></div>
                            <div class="text-xs text-gray-400">Total Tasks</div>
                        </div>
                        <div class="text-center border-x border-gray-700/50">
                            <div class="text-2xl font-bold text-green-400" x-text="project.done_cards || 0"></div>
                            <div class="text-xs text-gray-400">Done</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-400" x-text="(project.total_cards - project.done_cards) || 0"></div>
                            <div class="text-xs text-gray-400">Active</div>
                        </div>
                    </div>
                    
                    <!-- Lead Info -->
                    <div class="flex items-center gap-2 mb-2 text-xs text-gray-400">
                        <i class="fas fa-user"></i>
                        <span>Lead:</span>
                        <span class="text-white" x-text="project.lead_name || 'No lead assigned'"></span>
                    </div>
                    
                    <!-- Deadline Info -->
                    <div class="flex items-center gap-2 mb-4 text-xs text-gray-400">
                        <i class="fas fa-calendar-check"></i>
                        <span>Deadline:</span>
                        <span class="text-white" x-text="project.deadline ? new Date(project.deadline).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'}) : 'No deadline'"></span>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex gap-2">
                        <a 
                            :href="`/admin/projects/${project.project_id}`"
                            class="flex-1 px-3 py-2 bg-blue-600/20 text-blue-400 border border-blue-500/30 rounded-lg text-xs font-medium text-center hover:bg-blue-600/30 transition-colors"
                        >
                            <i class="fas fa-eye mr-1"></i> View
                        </a>
                        <a 
                            :href="`/admin/projects/${project.project_id}/edit`"
                            class="flex-1 px-3 py-2 bg-yellow-600/20 text-yellow-400 border border-yellow-500/30 rounded-lg text-xs font-medium text-center hover:bg-yellow-600/30 transition-colors"
                        >
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <button 
                            @click="confirmDelete(`delete-form-${project.project_id}`, project.project_name)"
                            class="px-3 py-2 bg-red-600/20 text-red-400 border border-red-500/30 rounded-lg text-xs font-medium hover:bg-red-600/30 transition-colors"
                        >
                            <i class="fas fa-trash"></i>
                        </button>
                        <form 
                            :id="`delete-form-${project.project_id}`"
                            :action="`/admin/projects/${project.project_id}`"
                            method="POST"
                            class="hidden"
                        >
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Empty State -->
    <template x-if="filteredProjects.length === 0">
        <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-12 text-center">
            <i class="fas fa-folder-open text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-400 mb-2">Tidak ada project ditemukan</h3>
            <p class="text-gray-500 mb-6">Coba ubah filter atau pencarian Anda</p>
            <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition-all">
                <i class="fas fa-plus"></i>
                <span>Buat Project Baru</span>
            </a>
        </div>
    </template>
</div>
@endsection
