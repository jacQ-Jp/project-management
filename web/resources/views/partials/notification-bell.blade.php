<!-- Notification Bell Badge Component -->
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" class="relative text-gray-400">
        <i class="fas fa-bell text-xl"></i>
        @php
            $unreadCount = Auth::user()->notifications()->whereNull('read_at')->count();
        @endphp
        @if($unreadCount > 0)
        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
        </span>
        @endif
    </button>

    <!-- Dropdown -->
    <div x-show="open" 
         @click.outside="open = false"
         class="absolute right-0 mt-2 w-80 bg-gray-800 border border-gray-700 rounded-lg shadow-xl z-50"
         style="display: none;">
        
        <!-- Header -->
        <div class="p-4 border-b border-gray-700 flex items-center justify-between">
            <h3 class="text-white font-semibold">Notifications</h3>
            <a href="{{ route('notifications.index') }}" class="text-blue-400 text-sm">
                View All
            </a>
        </div>

        <!-- Notifications List -->
        <div class="max-h-96 overflow-y-auto">
            @php
                $recentNotifications = Auth::user()->notifications()
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp
            
            @forelse($recentNotifications as $notification)
                @php
                    $data = is_array($notification->data) ? $notification->data : json_decode($notification->data, true);
                    $isUnread = is_null($notification->read_at);
                @endphp
                <div class="p-3 border-b border-gray-700 {{ $isUnread ? 'bg-blue-500/5' : '' }}">
                    <div class="flex items-start gap-3">
                        <!-- Icon -->
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 
                                    {{ str_contains($notification->type, 'approved') ? 'bg-green-500/20 text-green-400' : '' }}
                                    {{ str_contains($notification->type, 'rejected') ? 'bg-red-500/20 text-red-400' : '' }}
                                    {{ str_contains($notification->type, 'assigned') ? 'bg-blue-500/20 text-blue-400' : '' }}
                                    {{ str_contains($notification->type, 'submitted') ? 'bg-yellow-500/20 text-yellow-400' : '' }}
                                    {{ !str_contains($notification->type, 'approved') && !str_contains($notification->type, 'rejected') && !str_contains($notification->type, 'assigned') && !str_contains($notification->type, 'submitted') ? 'bg-gray-500/20 text-gray-400' : '' }}">
                            @if(str_contains($notification->type, 'approved'))
                                <i class="fas fa-check-circle text-sm"></i>
                            @elseif(str_contains($notification->type, 'rejected'))
                                <i class="fas fa-times-circle text-sm"></i>
                            @elseif(str_contains($notification->type, 'assigned'))
                                <i class="fas fa-user-tag text-sm"></i>
                            @elseif(str_contains($notification->type, 'submitted'))
                                <i class="fas fa-paper-plane text-sm"></i>
                            @else
                                <i class="fas fa-bell text-sm"></i>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-white text-sm">
                                @if($isUnread)
                                <span class="inline-block w-1.5 h-1.5 bg-blue-500 rounded-full mr-1"></span>
                                @endif
                                {{ Str::limit($data['message'] ?? 'New notification', 60) }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-gray-400">
                    <i class="fas fa-inbox text-3xl mb-2"></i>
                    <p class="text-sm">No notifications yet</p>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        @if($unreadCount > 0)
        <div class="p-3 border-t border-gray-700">
            <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-center text-blue-400 text-sm">
                    <i class="fas fa-check-double mr-1"></i>Mark all as read
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
