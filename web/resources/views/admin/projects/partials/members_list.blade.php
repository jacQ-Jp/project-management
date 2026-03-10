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
