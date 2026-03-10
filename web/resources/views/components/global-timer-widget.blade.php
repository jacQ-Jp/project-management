<!-- Global Active Timer Widget -->
<!-- Letakkan di layouts/app.blade.php atau navbar -->

@php
    $globalActiveTimer = auth()->check() ? 
        \App\Models\TimeLog::where('user_id', auth()->id())
            ->whereNull('stopped_at')
            ->with('card')
            ->first() 
        : null;
@endphp

@if($globalActiveTimer)
<div class="fixed bottom-6 right-6 z-50 bg-gradient-to-br from-green-600 to-green-700 text-white rounded-2xl shadow-2xl p-4 min-w-[300px] border border-green-400/30">
    <div class="flex items-center justify-between mb-2">
        <div class="flex items-center gap-2">
            <div class="w-3 h-3 rounded-full bg-white animate-pulse"></div>
            <span class="font-semibold text-sm">Timer Running</span>
        </div>
        <a href="{{ route('time-logs.index') }}" class="text-white/80 hover:text-white transition">
            <i class="fas fa-external-link-alt text-xs"></i>
        </a>
    </div>
    
    <div class="mb-3">
        <div class="text-3xl font-mono font-bold global-timer-display" data-started="{{ strtotime($globalActiveTimer->started_at) }}">
            00:00:00
        </div>
        <div class="text-sm text-green-100 mt-1 truncate">
            {{ $globalActiveTimer->card->title ?? 'Unknown Task' }}
        </div>
    </div>
    
    <div class="flex gap-2">
        <form action="{{ route('time-logs.stop', $globalActiveTimer) }}" method="POST" class="flex-1">
            @csrf
            <button type="submit" class="w-full px-3 py-2 bg-white/20 hover:bg-white/30 rounded-lg text-sm font-medium transition">
                <i class="fas fa-stop mr-1"></i> Stop
            </button>
        </form>
        
        @if($globalActiveTimer->card_id)
        <form action="{{ route('cards.complete', $globalActiveTimer->card_id) }}" method="POST" class="flex-1">
            @csrf
            <button type="submit" class="w-full px-3 py-2 bg-white hover:bg-white/90 text-green-700 rounded-lg text-sm font-medium transition">
                <i class="fas fa-check mr-1"></i> Complete
            </button>
        </form>
        @endif
    </div>
</div>

<!-- Global Timer Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const timerDisplay = document.querySelector('.global-timer-display');
    if (!timerDisplay) return;
    
    const startTimestamp = parseInt(timerDisplay.getAttribute('data-started'));
    
    function updateTimer() {
        const now = Math.floor(Date.now() / 1000);
        const diff = now - startTimestamp;
        
        const hours = Math.floor(diff / 3600);
        const minutes = Math.floor((diff % 3600) / 60);
        const seconds = diff % 60;
        
        const formatted = 
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');
        
        timerDisplay.textContent = formatted;
    }
    
    // Update immediately
    updateTimer();
    
    // Update every second
    const interval = setInterval(updateTimer, 1000);
    
    // Cleanup
    window.addEventListener('beforeunload', () => clearInterval(interval));
});
</script>
@endif
