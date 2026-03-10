@extends('layouts.app')

@section('title', 'Notifications')
@section('subtitle', 'Recent events and updates')

@section('content')
<div class="space-y-6">
    
    <!-- Header with filters -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-white">Notifications</h2>
            <p class="text-gray-400 mt-1">Stay updated with your tasks and projects</p>
        </div>
        <div class="flex gap-3">
            @if($notifications->where('read_at', null)->count() > 0)
            <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-all">
                    <i class="fas fa-check-double mr-2"></i>Mark All as Read
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Notifications List -->
    <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
        @forelse($notifications as $notification)
        @php
            $data = is_array($notification->data) ? $notification->data : json_decode($notification->data, true);
            $isUnread = is_null($notification->read_at);
        @endphp
        <div class="p-4 border-b border-gray-700 hover:bg-gray-700/50 transition-colors {{ $isUnread ? 'bg-blue-500/5' : '' }}">
            <div class="flex items-start gap-4">
                <!-- Icon based on action -->
                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0
                    {{ $notification->action === 'created' ? 'bg-green-500/20 text-green-400' : '' }}
                    {{ $notification->action === 'assigned' ? 'bg-blue-500/20 text-blue-400' : '' }}
                    {{ $notification->action === 'status_changed' ? 'bg-yellow-500/20 text-yellow-400' : '' }}
                    {{ $notification->action === 'accept' ? 'bg-green-500/20 text-green-400' : '' }}
                    {{ $notification->action === 'rejected' ? 'bg-red-500/20 text-red-400' : '' }}">
                    @if($notification->action === 'created')
                        <i class="fas fa-plus"></i>
                    @elseif($notification->action === 'assigned')
                        <i class="fas fa-user-tag"></i>
                    @elseif($notification->action === 'status_changed')
                        <i class="fas fa-exchange-alt"></i>
                    @elseif($notification->action === 'accept')
                        <i class="fas fa-check-circle"></i>
                    @elseif($notification->action === 'rejected')
                        <i class="fas fa-times-circle"></i>
                    @else
                        <i class="fas fa-bell"></i>
                    @endif
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            @if($isUnread)
                            <div class="inline-block w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                            @endif
                            
                            <p class="text-white font-medium">
                                {{ $data['message'] ?? 'New notification' }}
                            </p>
                            
                            @if(isset($data['task_title']))
                            <p class="text-gray-400 text-sm mt-1">
                                <i class="fas fa-tasks mr-1"></i>{{ $data['task_title'] }}
                            </p>
                            @endif

                            @if(isset($data['project_name']))
                            <p class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-folder mr-1"></i>{{ $data['project_name'] }}
                            </p>
                            @endif

                            @if(isset($data['reason']))
                            <p class="text-sm text-red-400 mt-2 p-2 bg-red-500/10 rounded">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $data['reason'] }}
                            </p>
                            @endif

                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-clock mr-1"></i>{{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            @if(isset($data['url']))
                            <a href="{{ $data['url'] }}" 
                               class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-all">
                                <i class="fas fa-arrow-right mr-1"></i>View
                            </a>
                            @endif
                            
                            @if($isUnread)
                            <form action="{{ route('notifications.mark-as-read', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-gray-400 hover:text-white text-sm">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>

                    <!-- Changes Summary -->
                    @if($notification->changes)
                    <div class="mt-2 p-2 bg-gray-900 rounded text-xs">
                        <div class="text-gray-400 mb-1">Changes:</div>
                        @php
                            $changes = is_string($notification->changes) ? json_decode($notification->changes, true) : $notification->changes;
                        @endphp
                        @if(is_array($changes))
                        <div class="space-y-1">
                            @foreach($changes as $key => $value)
                            <div class="text-gray-300">
                                <span class="text-gray-500">{{ ucfirst($key) }}:</span>
                                @if(is_array($value) && isset($value['old'], $value['new']))
                                <span class="line-through text-red-400">{{ $value['old'] }}</span>
                                <i class="fas fa-arrow-right mx-1 text-gray-600"></i>
                                <span class="text-green-400">{{ $value['new'] }}</span>
                                @else
                                <span>{{ is_array($value) ? json_encode($value) : $value }}</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="p-12 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gray-700 flex items-center justify-center">
                <i class="fas fa-bell-slash text-2xl text-gray-500"></i>
            </div>
            <p class="text-gray-400">No recent notifications</p>
            <p class="text-sm text-gray-500 mt-1">You're all caught up!</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
    <div class="flex justify-center">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
