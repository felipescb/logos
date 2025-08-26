@props([
    'user',
    'size' => 'md',
    'class' => ''
])

@php
    // Handle nested user object structure from Livewire
    $actualUser = $user;
    if (is_object($user)) {
        // Check for nested user object structure from Livewire
        $userVars = get_object_vars($user);
        if (count($userVars) === 1 && isset($userVars['App\\Models\\User'])) {
            $actualUser = $userVars['App\\Models\\User'];
        } elseif (count($userVars) === 1 && isset($userVars['App\Models\User'])) {
            // Handle case without escaped backslashes
            $actualUser = $userVars['App\Models\User'];
        }
    }
    
    // Simple validation
    if (!$actualUser || !is_object($actualUser)) {
        $avatarDisplay = [
            'type' => 'initials',
            'text' => '?',
            'background' => 'bg-gray-400'
        ];
    } else {
        // Try to get avatar display
        try {
            if (isset($actualUser->avatar_display)) {
                $avatarDisplay = $actualUser->avatar_display;
            } else {
                // Fallback: check avatar field directly
                if (!empty($actualUser->avatar)) {
                    $avatarDisplay = [
                        'type' => 'image',
                        'url' => asset('storage/' . $actualUser->avatar),
                        'alt' => $actualUser->name . ' avatar'
                    ];
                } else {
                    $avatarDisplay = [
                        'type' => 'initials',
                        'text' => '?',
                        'background' => 'bg-gray-400'
                    ];
                }
            }
        } catch (Exception $e) {
            $avatarDisplay = [
                'type' => 'initials',
                'text' => '?',
                'background' => 'bg-gray-400'
            ];
        }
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
