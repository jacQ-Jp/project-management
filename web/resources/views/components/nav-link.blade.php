@props(['route', 'icon' => '', 'label'])

@php
    $isActive = request()->routeIs($route);
@endphp

<a href="{{ route($route) }}"
   {{ $attributes->merge([
        'class' => ($isActive
            ? 'bg-blue-600/20 border-l-4 border-blue-500 text-blue-300'
            : 'text-gray-300 hover:bg-gray-700 hover:text-white'
        ) . ' flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200'
   ]) }}>
    @if($icon)
        <i class="{{ $icon }} w-5"></i>
    @endif
    <span>{{ $label }}</span>
</a>
