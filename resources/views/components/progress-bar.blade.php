@props([
    'progress' => 0,
    'size' => 'md',
    'color' => 'blue',
    'showPercentage' => true,
    'label' => null,
    'animated' => true
])

@php
    $sizeClasses = [
        'sm' => 'h-1',
        'md' => 'h-2',
        'lg' => 'h-3',
        'xl' => 'h-4'
    ];
    
    $colorClasses = [
        'blue' => 'bg-blue-600',
        'green' => 'bg-green-600',
        'red' => 'bg-red-600',
        'yellow' => 'bg-yellow-600',
        'gray' => 'bg-gray-600',
        'purple' => 'bg-purple-600'
    ];
    
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
    $colorClass = $colorClasses[$color] ?? $colorClasses['blue'];
    $progress = min(100, max(0, $progress));
@endphp

<div class="space-y-2">
    @if($label)
        <div class="flex justify-between text-sm text-gray-600">
            <span>{{ $label }}</span>
            @if($showPercentage)
                <span>{{ round($progress) }}%</span>
            @endif
        </div>
    @elseif($showPercentage)
        <div class="flex justify-end text-sm text-gray-600">
            <span>{{ round($progress) }}%</span>
        </div>
    @endif
    
    <div class="w-full bg-gray-200 rounded-full {{ $sizeClass }}">
        <div 
            class="{{ $colorClass }} {{ $sizeClass }} rounded-full transition-all duration-300 ease-out {{ $animated ? 'animate-pulse' : '' }}"
            style="width: {{ $progress }}%"
        ></div>
    </div>
</div>
