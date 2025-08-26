@props([
    'user',
    'size' => 'md',
    'class' => ''
])

@php
    // Safety check: ensure user is a valid User model
    if (!$user || !is_object($user) || !method_exists($user, 'avatar_display')) {
        // Return a default avatar display if user is invalid
        $avatarDisplay = [
            'type' => 'initials',
            'text' => '?',
            'background' => 'bg-gray-400'
        ];
    } else {
        $avatarDisplay = $user->avatar_display;
    }
    
    // Define size classes outside the conditional
    $sizeClasses = [
        'xs' => 'w-6 h-6 text-xs',
        'sm' => 'w-8 h-8 text-sm',
        'md' => 'w-10 h-10 text-base',
        'lg' => 'w-12 h-12 text-lg',
        'xl' => 'w-16 h-16 text-xl',
        '2xl' => 'w-20 h-20 text-2xl',
        '3xl' => 'w-24 h-24 text-3xl'
    ];
    
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

@if($avatarDisplay['type'] === 'image')
    <img 
        src="{{ $avatarDisplay['url'] }}" 
        alt="{{ $avatarDisplay['alt'] }}"
        class="rounded-full object-cover {{ $sizeClass }} {{ $class }}"
        {{ $attributes }}
    />
@else
    <div class="flex items-center justify-center rounded-full {{ $avatarDisplay['background'] }} text-white font-semibold {{ $sizeClass }} {{ $class }}" {{ $attributes }}>
        {{ $avatarDisplay['text'] }}
    </div>
@endif
