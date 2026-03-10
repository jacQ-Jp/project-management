@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div x-data="{
    search: '',
    roleFilter: 'all',
    users: {{ json_encode($users->toArray()) }},
    get filteredUsers() {
        return this.users.filter(user => {
            const matchesSearch = user.name.toLowerCase().includes(this.search.toLowerCase()) || 
                                 user.email.toLowerCase().includes(this.search.toLowerCase());
            const matchesRole = this.roleFilter === 'all' || user.role === this.roleFilter;
            return matchesSearch && matchesRole;
        });
    }
}">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">👥 Manage Users</h1>
            <p class="text-gray-400">View dan kelola data user di sistem (read-only)</p>
        </div>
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
                    <option value="lead">Team Lead</option>
                    <option value="developer">Developer</option>
                    <option value="designer">Designer</option>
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
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Tasks</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Performance</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/50">
                    <template x-for="user in filteredUsers" :key="user.id">
                        <tr class="hover:bg-gray-700/30 transition-colors">
                            <!-- User Info -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-semibold">
                                        <span x-text="user.name.charAt(0).toUpperCase()"></span>
                                    </div>
                                    <div>
                                        <div class="text-white font-medium" x-text="user.name"></div>
                                        <div class="text-sm text-gray-400" x-text="user.email"></div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Role Badge - STATIC NO ALPINE -->
                            <td class="px-6 py-4">
                                <div class="role-badge-container" data-role-bind="user.role">
                                    <!-- Badges will be rendered by vanilla JS -->
                                    <span class="role-badge-placeholder"></span>
                                </div>
                            </td>
                            
                            <!-- Tasks -->
                            <td class="px-6 py-4">
                                <div class="text-sm">
                                    <div class="text-white font-medium">
                                        <span x-text="user.total_tasks || 0"></span> Tasks
                                    </div>
                                    <div class="text-gray-400">
                                        <span x-text="user.completed_tasks || 0"></span> Completed
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Performance -->
                            <td class="px-6 py-4">
                                <template x-if="(user.total_tasks || 0) > 0">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <div class="flex-1 h-2 bg-gray-700 rounded-full overflow-hidden">
                                                <div 
                                                    class="h-full bg-gradient-to-r from-green-500 to-emerald-500 transition-all duration-500"
                                                    :style="`width: ${Math.round(((user.completed_tasks || 0) / (user.total_tasks || 1)) * 100)}%`"
                                                ></div>
                                            </div>
                                            <span 
                                                class="text-xs font-semibold text-gray-400"
                                                x-text="`${Math.round(((user.completed_tasks || 0) / (user.total_tasks || 1)) * 100)}%`"
                                            ></span>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="(user.total_tasks || 0) === 0">
                                    <span class="text-xs text-gray-500">No tasks yet</span>
                                </template>
                            </td>
                            
                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a 
                                        :href="`/admin/users/${user.id}`"
                                        class="p-2 text-blue-400 hover:bg-blue-600/20 rounded-lg transition-colors"
                                        title="View Details"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a 
                                        :href="`/admin/users/${user.id}/edit`"
                                        class="p-2 text-yellow-400 hover:bg-yellow-600/20 rounded-lg transition-colors"
                                        title="Edit User"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button 
                                        @click="confirmDelete(`delete-form-${user.id}`, user.name)"
                                        class="p-2 text-red-400 hover:bg-red-600/20 rounded-lg transition-colors"
                                        title="Delete User"
                                        :disabled="user.id === {{ auth()->id() }}"
                                        :class="{ 'opacity-50 cursor-not-allowed': user.id === {{ auth()->id() }} }"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form 
                                        :id="`delete-form-${user.id}`"
                                        :action="`/admin/users/${user.id}`"
                                        method="POST"
                                        class="hidden"
                                    >
                                        @csrf
                                        @method('DELETE')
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
            <template x-for="user in filteredUsers" :key="user.id">
                <div class="p-4 hover:bg-gray-700/30 transition-colors">
                    <div class="flex items-start gap-3">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-semibold flex-shrink-0">
                            <span x-text="user.name.charAt(0).toUpperCase()"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white font-medium mb-1" x-text="user.name"></div>
                            <div class="text-sm text-gray-400 mb-2" x-text="user.email"></div>
                            
                            <!-- Role Badge Mobile - STATIC -->
                            <div class="flex items-center gap-2 mb-3">
                                <div class="role-badge-container-mobile" data-role-bind="user.role">
                                    <span class="role-badge-placeholder"></span>
                                </div>
                            </div>
                            
                            <div class="text-xs text-gray-400 mb-2">
                                <span x-text="user.total_tasks || 0"></span> Tasks • 
                                <span x-text="user.completed_tasks || 0"></span> Completed
                            </div>
                            
                            <template x-if="(user.total_tasks || 0) > 0">
                                <div class="flex items-center gap-2 mb-3">
                                    <div class="flex-1 h-2 bg-gray-700 rounded-full overflow-hidden">
                                        <div 
                                            class="h-full bg-gradient-to-r from-green-500 to-emerald-500"
                                            :style="`width: ${Math.round(((user.completed_tasks || 0) / (user.total_tasks || 1)) * 100)}%`"
                                        ></div>
                                    </div>
                                    <span 
                                        class="text-xs font-semibold text-gray-400"
                                        x-text="`${Math.round(((user.completed_tasks || 0) / (user.total_tasks || 1)) * 100)}%`"
                                    ></span>
                                </div>
                            </template>
                            
                            <div class="flex items-center gap-2">
                                <a 
                                    :href="`/admin/users/${user.id}`"
                                    class="flex-1 px-3 py-2 bg-blue-600/20 text-blue-400 border border-blue-500/30 rounded-lg text-xs font-medium text-center hover:bg-blue-600/30 transition-colors"
                                >
                                    <i class="fas fa-eye mr-1"></i> View
                                </a>
                                <a 
                                    :href="`/admin/users/${user.id}/edit`"
                                    class="flex-1 px-3 py-2 bg-yellow-600/20 text-yellow-400 border border-yellow-500/30 rounded-lg text-xs font-medium text-center hover:bg-yellow-600/30 transition-colors"
                                >
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <button 
                                    @click="confirmDelete(`delete-form-${user.id}`, user.name)"
                                    class="px-3 py-2 bg-red-600/20 text-red-400 border border-red-500/30 rounded-lg text-xs font-medium hover:bg-red-600/30 transition-colors"
                                    :disabled="user.id === {{ auth()->id() }}"
                                    :class="{ 'opacity-50 cursor-not-allowed': user.id === {{ auth()->id() }} }"
                                >
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form 
                                    :id="`delete-form-${user.id}`"
                                    :action="`/admin/users/${user.id}`"
                                    method="POST"
                                    class="hidden"
                                >
                                    @csrf
                                    @method('DELETE')
                                </form>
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
@endsection

@push('styles')
<style>
    /* PERMANENT VISIBLE - NO TRANSITIONS */
    .role-badge {
        display: inline-flex !important;
        align-items: center;
        gap: 0.5rem;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        border-width: 1px;
        text-transform: capitalize;
        visibility: visible !important;
        opacity: 1 !important;
        transition: none !important;
        animation: none !important;
        transform: none !important;
        pointer-events: auto !important;
    }
    
    .role-badge * {
        visibility: visible !important;
        opacity: 1 !important;
        display: inline !important;
    }
    
    /* Role-specific colors */
    .role-admin {
        background-color: rgb(220 38 38 / 0.2);
        color: rgb(248 113 113);
        border-color: rgb(239 68 68 / 0.3);
    }
    
    .role-lead {
        background-color: rgb(147 51 234 / 0.2);
        color: rgb(192 132 252);
        border-color: rgb(168 85 247 / 0.3);
    }
    
    .role-developer {
        background-color: rgb(37 99 235 / 0.2);
        color: rgb(96 165 250);
        border-color: rgb(59 130 246 / 0.3);
    }
    
    .role-designer {
        background-color: rgb(22 163 74 / 0.2);
        color: rgb(134 239 172);
        border-color: rgb(34 197 94 / 0.3);
    }
</style>
@endpush

@push('scripts')
<script>
    /**
     * 🎯 REVOLUTIONARY APPROACH: Vanilla JS Role Badges
     * NO Alpine.js reactivity - Pure JavaScript DOM manipulation
     */
    (function() {
        'use strict';
        
        console.log('🚀 Initializing Vanilla JS Role Badge System...');
        
        // Role configuration
        const ROLE_CONFIG = {
            admin: {
                icon: 'fas fa-crown',
                class: 'role-admin'
            },
            lead: {
                icon: 'fas fa-star',
                class: 'role-lead'
            },
            developer: {
                icon: 'fas fa-code',
                class: 'role-developer'
            },
            designer: {
                icon: 'fas fa-palette',
                class: 'role-designer'
            }
        };
        
        // Create badge HTML
        function createRoleBadge(role) {
            const config = ROLE_CONFIG[role] || { icon: 'fas fa-user', class: 'role-developer' };
            
            const badge = document.createElement('span');
            badge.className = `role-badge ${config.class}`;
            badge.setAttribute('data-role', role);
            
            const icon = document.createElement('i');
            icon.className = config.icon;
            
            const text = document.createElement('span');
            text.textContent = role;
            
            badge.appendChild(icon);
            badge.appendChild(text);
            
            return badge;
        }
        
        // Render all badges
        function renderAllBadges() {
            // Desktop badges
            document.querySelectorAll('.role-badge-container').forEach(container => {
                const roleText = container.closest('tr')?.querySelector('[x-text*="user.name"]')?.textContent;
                if (!roleText) return;
                
                // Get role from Alpine data
                const row = container.closest('tr');
                if (!row) return;
                
                // Find role from the parent Alpine scope
                const alpineData = row.__x?.$data;
                if (alpineData && alpineData.user && alpineData.user.role) {
                    const badge = createRoleBadge(alpineData.user.role);
                    container.innerHTML = '';
                    container.appendChild(badge);
                }
            });
            
            // Mobile badges
            document.querySelectorAll('.role-badge-container-mobile').forEach(container => {
                const card = container.closest('[x-data]');
                if (!card) return;
                
                const alpineData = card.__x?.$data;
                if (alpineData && alpineData.user && alpineData.user.role) {
                    const badge = createRoleBadge(alpineData.user.role);
                    container.innerHTML = '';
                    container.appendChild(badge);
                }
            });
            
            console.log('✅ Role badges rendered');
        }
        
        // Watch for DOM changes and re-render badges
        const observer = new MutationObserver(function(mutations) {
            let needsRender = false;
            
            mutations.forEach(mutation => {
                if (mutation.addedNodes.length > 0) {
                    mutation.addedNodes.forEach(node => {
                        if (node.nodeType === 1) {
                            if (node.querySelector && (
                                node.querySelector('.role-badge-container') ||
                                node.querySelector('.role-badge-container-mobile')
                            )) {
                                needsRender = true;
                            }
                        }
                    });
                }
            });
            
            if (needsRender) {
                setTimeout(renderAllBadges, 100);
            }
        });
        
        // Initialize
        function init() {
            // Wait for Alpine to render the list
            setTimeout(() => {
                renderAllBadges();
                
                // Start observing
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
                
                console.log('🔒 Badge observer active');
            }, 500);
        }
        
        // Listen for Alpine initialization
        document.addEventListener('alpine:initialized', function() {
            console.log('🟢 Alpine ready - rendering badges');
            init();
            
            // Re-render periodically to ensure visibility
            setInterval(renderAllBadges, 2000);
        });
        
        // Fallback if Alpine is already initialized
        if (window.Alpine) {
            init();
        }
        
        console.log('🎯 Vanilla JS Role Badge System Initialized');
    })();
</script>
@endpush
