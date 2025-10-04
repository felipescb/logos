@props([
    'title' => '',
    'subtitle' => '',
    'image' => null,
    'imageAlt' => '',
    'backUrl' => null,
    'backText' => null,
    'showBreadcrumb' => false,
    'breadcrumbItems' => [],
    'rightContent' => null,
    'progress' => null,
    'stats' => [],
    'actions' => null,
    'variant' => 'default' // 'default', 'compact', 'full'
])

@php
    $containerClass = match($variant) {
        'compact' => 'bg-white rounded-lg shadow p-6',
        'full' => 'bg-white shadow-sm border-b',
        default => 'bg-white shadow-sm border-b'
    };
    
    $paddingClass = match($variant) {
        'compact' => '',
        'full' => 'w-full px-4 sm:px-6 lg:px-8',
        default => 'w-full px-4 sm:px-6 lg:px-8'
    };
    
    $contentClass = match($variant) {
        'compact' => '',
        'full' => 'py-6',
        default => 'py-6'
    };
@endphp

<div class="{{ $containerClass }}">
    @if($variant === 'full' || $variant === 'default')
        <div class="{{ $paddingClass }}">
            <div class="{{ $contentClass }}">
    @endif
    
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            @if($backUrl)
                <a href="{{ $backUrl }}" 
                   class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
            @endif
            
            @if($image)
                <div class="flex-shrink-0">
                    <img src="{{ $image }}" alt="{{ $imageAlt }}" 
                         class="w-16 h-16 rounded-lg object-cover">
                </div>
            @endif
            
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
                @if($subtitle)
                    <p class="text-gray-600">{{ $subtitle }}</p>
                @endif
                
                @if(!empty($stats))
                    <div class="flex items-center mt-3 text-sm text-gray-500">
                        @foreach($stats as $index => $stat)
                            <span>{{ $stat }}</span>
                            @if($index < count($stats) - 1)
                                <span class="mx-2">•</span>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        
        <div class="flex items-center space-x-4">
            @if($progress)
                @foreach($progress as $item)
                    <div class="text-right">
                        <div class="text-sm text-gray-500">{{ $item['label'] }}</div>
                        <div class="text-lg font-semibold {{ $item['color'] }}">{{ $item['value'] }}</div>
                    </div>
                @endforeach
            @endif
            
            @if($rightContent)
                {{ $rightContent }}
            @endif
            
            {{ $actions ?? '' }}
        </div>
    </div>
    
    @if($variant === 'full' || $variant === 'default')
            </div>
        </div>
    @endif
</div>

@if($showBreadcrumb && !empty($breadcrumbItems))
    <div class="w-full px-4 sm:px-6 lg:px-8 pt-4">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-4">
                @foreach($breadcrumbItems as $index => $item)
                    <li>
                        @if($index === 0)
                            <div>
                                <a href="{{ $item['url'] }}" class="text-gray-400 hover:text-gray-500">
                                    <svg class="flex-shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                    </svg>
                                    <span class="sr-only">{{ $item['label'] }}</span>
                                </a>
                            </div>
                        @else
                            <div class="flex items-center">
                                <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                @if(isset($item['url']))
                                    <a href="{{ $item['url'] }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">
                                        {{ $item['label'] }}
                                    </a>
                                @else
                                    <span class="ml-4 text-sm font-medium text-gray-500">{{ $item['label'] }}</span>
                                @endif
                            </div>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    </div>
@endif
