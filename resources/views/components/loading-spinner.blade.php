@props([
    'size' => 'md',
    'color' => 'blue',
    'text' => null,
    'inline' => false
])

@php
    $sizeClasses = [
        'xs' => 'w-3 h-3',
        'sm' => 'w-4 h-4',
        'md' => 'w-5 h-5',
        'lg' => 'w-6 h-6',
        'xl' => 'w-8 h-8',
        '2xl' => 'w-12 h-12'
    ];
    
    $colorClasses = [
        'blue' => 'text-blue-600',
        'green' => 'text-green-600',
        'red' => 'text-red-600',
        'yellow' => 'text-yellow-600',
        'gray' => 'text-gray-600',
        'white' => 'text-white'
    ];
    
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
    $colorClass = $colorClasses[$color] ?? $colorClasses['blue'];
@endphp

<div @class([
    'flex items-center',
    'justify-center' => !$inline,
    'inline-flex' => $inline
])>
    <svg class="{{ $sizeClass }} {{ $colorClass }} animate-spin" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
    
    @if($text)
        <span @class([
            'ml-2 text-sm',
            $colorClass
        ])>{{ $text }}</span>
    @endif
</div>
