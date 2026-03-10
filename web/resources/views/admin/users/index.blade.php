@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div x-data="userManagement()" x-init="init()" x-cloak>
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">👥 User Management</h1>
            <p class="text-gray-400">Manage users - Add and delete</p>
        </div>
        <a href="{{ route('admin.users.create') }}" 
           class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-semibold transition-all transform hover:scale-105 shadow-lg hover:shadow-blue-500/50 flex items-center gap-2 justify-center">
            <i class="fas fa-user-plus"></i>
            Add New User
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
                    placeholder="Cari nama atau email..." 
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                >
            </div>
            
            <!-- Role Filter -->
            <div class="relative">
                <i class="fas fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <select 
                    x-model="roleFilter"
                    class="w-full pl-12 pr-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all appearance-none cursor-pointer"
                >
                    <option value="all">Semua Role</option>
                    <option value="admin">Admin</option>
                    <option value="member">Member</option>
                </select>
                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
            </div>
        </div>
        
        <!-- Results Count -->
        <div class="mt-4 text-sm text-gray-400">
            Menampilkan <span x-text="filteredUsers.length" class="text-blue-400 font-semibold"></span> dari <span x-text="users.length" class="text-blue-400 font-semibold"></span> users
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 overflow-hidden">
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">User</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Joined Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/50">
                    <template x-for="user in filteredUsers" :key="user.user_id">
                        <tr class="hover:bg-gray-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-semibold">
                                        <span x-text="(user.full_name || user.username || 'U').substring(0, 1).toUpperCase()"></span>
                                    </div>
                                    <div>
                                        <div class="text-white font-medium" x-text="user.full_name || user.username || 'Unknown'"></div>
                                        <div class="text-sm text-gray-400" x-show="user.username">
                                            @<span x-text="user.username"></span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span x-text="user.email || '-'" class="text-sm text-gray-300"></span>
                            </td>
                            <td class="px-6 py-4">
                                <span 
                                    :class="{
                                        'bg-red-600/20 text-red-400 border-red-500/30': user.role === 'admin',
                                        'bg-blue-600/20 text-blue-400 border-blue-500/30': user.role === 'member'
                                    }"
                                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium border capitalize"
                                >
                                    <i :class="{
                                        'fas fa-crown': user.role === 'admin',
                                        'fas fa-user': user.role === 'member'
                                    }"></i>
                                    <span x-text="user.role"></span>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span 
                                    :class="(user.current_task_status === 'working') ? 'bg-green-600/20 text-green-400 border-green-500/30' : 'bg-gray-600/20 text-gray-400 border-gray-500/30'"
                                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium border capitalize"
                                >
                                    <span class="w-2 h-2 rounded-full" :class="(user.current_task_status === 'working') ? 'bg-green-400' : 'bg-gray-400'"></span>
                                    <span x-text="(user.current_task_status === 'working') ? 'Working' : 'Available'"></span>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-300" x-text="user.created_at ? new Date(user.created_at).toLocaleDateString('id-ID') : '-'"></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <form :action="`{{ url('admin/users') }}/${user.user_id}`" method="POST" class="inline" 
                                          @submit="return confirm('Are you sure you want to delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600/30 text-red-400 rounded-lg text-sm transition-colors">
                                            <i class="fas fa-trash mr-1"></i>Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden divide-y divide-gray-700/50">
            <template x-for="user in filteredUsers" :key="user.user_id">
                <div class="p-4 hover:bg-gray-700/30 transition-colors">
                    <div class="flex items-start gap-3">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-semibold flex-shrink-0">
                            <span x-text="(user.full_name || user.username || 'U').substring(0, 1).toUpperCase()"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white font-medium mb-1" x-text="user.full_name || user.username || 'Unknown'"></div>
                            <div class="text-sm text-gray-400 mb-2" x-text="user.email || '-'"></div>
                            
                            <div class="flex items-center gap-2 mb-3">
                                <span 
                                    :class="{
                                        'bg-red-600/20 text-red-400 border-red-500/30': user.role === 'admin',
                                        'bg-blue-600/20 text-blue-400 border-blue-500/30': user.role === 'member'
                                    }"
                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium border capitalize"
                                >
                                    <i :class="{
                                        'fas fa-crown': user.role === 'admin',
                                        'fas fa-user': user.role === 'member'
                                    }"></i>
                                    <span x-text="user.role"></span>
                                </span>
                                
                                <span 
                                    :class="(user.current_task_status === 'working') ? 'bg-green-600/20 text-green-400 border-green-500/30' : 'bg-gray-600/20 text-gray-400 border-gray-500/30'"
                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium border capitalize"
                                >
                                    <span class="w-1.5 h-1.5 rounded-full" :class="(user.current_task_status === 'working') ? 'bg-green-400' : 'bg-gray-400'"></span>
                                    <span x-text="(user.current_task_status === 'working') ? 'Working' : 'Available'"></span>
                                </span>
                            </div>
                            
                            <div class="text-xs text-gray-400">
                                Joined: <span x-text="user.created_at ? new Date(user.created_at).toLocaleDateString('id-ID') : '-'"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <template x-if="filteredUsers.length === 0">
            <div class="p-12 text-center">
                <i class="fas fa-users text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-400 mb-2">Tidak ada user ditemukan</h3>
                <p class="text-gray-500">Coba ubah filter atau pencarian Anda</p>
            </div>
        </template>
    </div>
</div>

<script>
function userManagement() {
    return {
        search: '',
        roleFilter: 'all',
        users: [],
        
        init() {
            // Load users data from backend
            this.users = @json($usersForJson ?? []);
        },
        
        get filteredUsers() {
            return this.users.filter(user => {
                const searchLower = this.search.toLowerCase();
                const matchesSearch = (user.full_name || '').toLowerCase().includes(searchLower) || 
                                     (user.username || '').toLowerCase().includes(searchLower) ||
                                     (user.email || '').toLowerCase().includes(searchLower);
                const matchesRole = this.roleFilter === 'all' || user.role === this.roleFilter;
                return matchesSearch && matchesRole;
            });
        }
    }
}
</script>
@endsection