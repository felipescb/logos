@props([
    'user',
    'size' => 'md',
    'class' => ''
])

@php
    $sizeClasses = [
        'xs' => 'w-6 h-6 text-xs',
        'sm' => 'w-8 h-8 text-sm',
        'md' => 'w-10 h-10 text-base',
        'lg' => 'w-12 h-12 text-lg',
        'xl' => 'w-16 h-16 text-xl'
    ];
    
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

@if($user->hasAvatar())
    <img 
        src="{{ $user->avatar_url }}" 
        alt="{{ $user->name }} avatar"
        class="rounded-full object-cover {{ $sizeClass }} {{ $class }}"
        {{ $attributes }}
    />
@else
    <div class="flex items-center justify-center rounded-full bg-gray-300 text-gray-700 font-semibold {{ $sizeClass }} {{ $class }}" {{ $attributes }}>
        {{ $user->initials() }}
    </div>
@endif
