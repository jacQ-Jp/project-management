<!-- Navbar with Notification Bell and Profile Dropdown - DARK THEME ONLY -->
<div class="flex items-center gap-3">
    <!-- Notifications Dropdown -->
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" type="button" class="relative p-2 rounded-lg hover:bg-gray-700/50 transition-colors">
            <i class="fas fa-bell text-gray-400 text-lg"></i>
            @php
                $unreadCount = Auth::user()->notifications()->whereNull('read_at')->count();
            @endphp
            @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-600 rounded-full">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
            @endif
        </button>

        <!-- Notifications Dropdown Menu -->
        <div x-show="open" 
             @click.away="open = false"
             x-transition:enter="transition ease-out duration-100"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed right-4 mt-2 w-80 bg-gray-800 rounded-lg shadow-2xl border border-gray-700 z-[250]"
             style="display: none; top: 70px;"
             x-cloak>
            
            <!-- Header -->
            <div class="px-4 py-2.5 border-b border-gray-700 flex items-center justify-between bg-gray-800">
                <h3 class="text-white font-semibold text-sm">Notifications</h3>
                @if($unreadCount > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">
                        Mark all
                    </button>
                </form>
                @endif
            </div>

            <!-- Notifications List - MAX 300px dengan scroll -->
            <div class="divide-y divide-gray-700" style="max-height: 300px; overflow-y: auto;">
                @php
                    $recentNotifications = Auth::user()->notifications()
                        ->orderBy('created_at', 'desc')
                        ->limit(4)
                        ->get();
                @endphp

                @forelse($recentNotifications as $notification)
                <div class="px-4 py-2.5 hover:bg-gray-700/30 transition-colors {{ is_null($notification->read_at) ? 'bg-blue-500/5' : '' }}">
                    <div class="flex items-start gap-2.5">
                        <!-- Icon -->
                        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0
                            @if($notification->type === 'task_assigned') bg-blue-500/20 text-blue-400
                            @elseif($notification->type === 'task_submitted') bg-yellow-500/20 text-yellow-400
                            @elseif($notification->type === 'task_approved') bg-green-500/20 text-green-400
                            @elseif($notification->type === 'task_rejected') bg-red-500/20 text-red-400
                            @elseif($notification->type === 'task_completed') bg-green-500/20 text-green-400
                            @elseif($notification->type === 'project_assigned') bg-purple-500/20 text-purple-400
                            @elseif($notification->type === 'comment_added') bg-cyan-500/20 text-cyan-400
                            @else bg-gray-500/20 text-gray-400
                            @endif">
                            @if($notification->type === 'task_assigned')
                                <i class="fas fa-user-tag text-xs"></i>
                            @elseif($notification->type === 'task_submitted')
                                <i class="fas fa-paper-plane text-xs"></i>
                            @elseif($notification->type === 'task_approved')
                                <i class="fas fa-check-circle text-xs"></i>
                            @elseif($notification->type === 'task_rejected')
                                <i class="fas fa-times-circle text-xs"></i>
                            @elseif($notification->type === 'task_completed')
                                <i class="fas fa-check-double text-xs"></i>
                            @elseif($notification->type === 'project_assigned')
                                <i class="fas fa-folder-plus text-xs"></i>
                            @elseif($notification->type === 'comment_added')
                                <i class="fas fa-comment text-xs"></i>
                            @else
                                <i class="fas fa-bell text-xs"></i>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            @php
                                $data = is_array($notification->data) ? $notification->data : json_decode($notification->data, true);
                            @endphp
                            <p class="text-xs text-white leading-tight">
                                {{ Str::limit($data['message'] ?? 'New notification', 50) }}
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        @if(is_null($notification->read_at))
                        <form action="{{ route('notifications.mark-as-read') }}" method="POST" class="flex-shrink-0">
                            @csrf
                            <input type="hidden" name="notification_id" value="{{ $notification->id }}">
                            <button type="submit" class="text-gray-400 hover:text-blue-400 transition-colors p-1" title="Mark as read">
                                <i class="fas fa-check text-xs"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="px-4 py-6 text-center text-gray-400">
                    <i class="fas fa-bell-slash text-xl mb-1 opacity-40"></i>
                    <p class="text-xs">No notifications yet</p>
                </div>
                @endforelse
            </div>

            <!-- Footer -->
            @if($recentNotifications->count() > 0)
            <div class="px-4 py-2 border-t border-gray-700 text-center bg-gray-800">
                <a href="{{ route('notifications.index') }}" class="text-xs text-blue-400 hover:text-blue-300 transition-colors inline-block">
                    View all →
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Profile Button - Direct Link to Edit Profile -->
    <a href="{{ route('profile.edit') }}" 
       class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-gray-700/50 transition-colors group"
       title="Edit Profile">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-md group-hover:shadow-lg transition-shadow">
            {{ strtoupper(substr(Auth::user()->full_name ?? Auth::user()->username, 0, 1)) }}
        </div>
        <div class="text-left hidden lg:block">
            <p class="text-white text-sm font-semibold leading-tight">{{ Str::limit(Auth::user()->full_name ?? Auth::user()->username, 12) }}</p>
            <p class="text-gray-400 text-xs capitalize">{{ Auth::user()->role }}</p>
        </div>
        <i class="fas fa-user-edit text-gray-400 text-xs hidden lg:block group-hover:text-blue-400 transition-colors"></i>
    </a>
</div>

<style>
/* Pastikan dropdown tidak menutupi konten - POSITIONING FIX */
.relative[x-data] {
    position: relative;
    z-index: auto;
}

/* Fixed positioning untuk dropdown agar tidak overflow */
[x-show] {
    max-height: calc(100vh - 120px);
}

/* Smooth scrollbar untuk notifications */
[x-show] > div[style*="overflow-y: auto"]::-webkit-scrollbar {
    width: 4px;
}

[x-show] > div[style*="overflow-y: auto"]::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 4px;
}

[x-show] > div[style*="overflow-y: auto"]::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 4px;
}

[x-show] > div[style*="overflow-y: auto"]::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}
</style>
