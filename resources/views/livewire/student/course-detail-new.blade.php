<div>
    <div class="mx-auto max-w-6xl px-4 py-8 md:px-8 relative">
        {{-- Decorative Background Elements --}}
        <div class="absolute top-0 left-0 w-64 h-64 opacity-20 pointer-events-none" 
             style="background-image: url('/images/home/rainbow_top.png'); background-size: contain; background-repeat: no-repeat; background-position: top left;">
        </div>
        <div class="absolute bottom-0 right-0 w-64 h-64 opacity-20 pointer-events-none" 
             style="background-image: url('/images/home/rainbow_down.png'); background-size: contain; background-repeat: no-repeat; background-position: bottom right;">
        </div>

        {{-- Course Title --}}
        <div class="mb-8 relative z-10">
            <h1 class="text-4xl font-bold uppercase mb-2 text-white">{{ $course->name }}</h1>
            @if($course->description)
                <p class="text-lg text-white/80">{{ $course->description }}</p>
            @endif
        </div>

        {{-- Modules Grid (for modular courses) --}}
        @if($course->isModular() && $course->modules->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                @foreach($course->modules->sortBy('order') as $index => $module)
                    @php
                        // Define colors for modules (fallback when no image)
                        $colors = [
                            ['bg' => '#3b82f6', 'pattern' => '#2563eb', 'name' => 'blue'], // M01 - Blue
                            ['bg' => '#4ade80', 'pattern' => '#22c55e', 'name' => 'green-light'], // M02 - Light Green
                            ['bg' => '#16a34a', 'pattern' => '#15803d', 'name' => 'green'], // M03 - Green
                            ['bg' => '#facc15', 'pattern' => '#eab308', 'name' => 'yellow'], // M04 - Yellow
                            ['bg' => '#f97316', 'pattern' => '#ea580c', 'name' => 'orange'], // M05 - Orange
                            ['bg' => '#ef4444', 'pattern' => '#dc2626', 'name' => 'red'], // M06 - Red
                            ['bg' => '#f472b6', 'pattern' => '#ec4899', 'name' => 'pink'], // M07 - Pink
                            ['bg' => '#c084fc', 'pattern' => '#a855f7', 'name' => 'purple-light'], // M08 - Light Purple
                            ['bg' => '#a855f7', 'pattern' => '#9333ea', 'name' => 'purple'], // M09 - Purple
                            ['bg' => '#1e40af', 'pattern' => '#1e3a8a', 'name' => 'blue-dark'], // M10 - Dark Blue
                        ];
                        $colorIndex = $index % count($colors);
                        $moduleColor = $colors[$colorIndex];
                        $moduleNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                        $moduleImage = $module->image_url;
                        $hasImage = !empty($moduleImage);
                    @endphp
                    
                    <div class="flex flex-col">
                        {{-- Module Card with Image --}}
                        <div class="relative rounded-lg overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 cursor-pointer group transform hover:scale-[1.02] mb-4"
                             wire:click="selectModule({{ $module->id }})">
                            @if($hasImage)
                                {{-- Module Image Background --}}
                                <div class="relative w-full h-64 bg-cover bg-center"
                                     style="background-image: url('{{ $moduleImage }}');">
                                    {{-- Dark overlay for text readability --}}
                                    <div class="absolute inset-0 bg-gradient-to-b from-black/20 to-black/60"></div>
                                    
                                    {{-- Diagonal Pattern Overlay (corners) --}}
                                    <div class="absolute top-0 right-0 w-32 h-32 opacity-40" 
                                         style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, rgba(0,0,0,0.3) 8px, rgba(0,0,0,0.3) 16px);">
                                    </div>
                                    <div class="absolute bottom-0 left-0 w-32 h-32 opacity-40" 
                                         style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, rgba(0,0,0,0.3) 8px, rgba(0,0,0,0.3) 16px);">
                                    </div>
                                    
                                    {{-- Module Title --}}
                                    <div class="absolute inset-0 flex items-center justify-center p-6">
                                        <h3 class="text-2xl font-bold text-white text-center leading-tight">
                                            {{ $module->title }}
                                        </h3>
                                    </div>
                                </div>
                            @else
                                {{-- Fallback: Colored Background --}}
                                <div class="relative p-8 min-h-[200px] flex flex-col justify-center" 
                                     style="background-color: {{ $moduleColor['bg'] }};">
                                    {{-- Diagonal Pattern Overlay --}}
                                    <div class="absolute inset-0 opacity-40" 
                                         style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, {{ $moduleColor['pattern'] }} 8px, {{ $moduleColor['pattern'] }} 16px);">
                                    </div>
                                    
                                    {{-- Module Title --}}
                                    <div class="relative z-10">
                                        <h3 class="text-2xl font-bold text-white text-center leading-tight">
                                            {{ $module->title }}
                                        </h3>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        {{-- Module Button (Below the card) --}}
                        <div class="flex justify-center">
                            <button wire:click="selectModule({{ $module->id }})"
                                    class="inline-flex items-center justify-center rounded-lg border-2 border-white bg-transparent px-6 py-3 text-sm font-bold uppercase tracking-wide text-white shadow-lg hover:bg-white hover:text-[#2a2320] transition-all duration-300">
                                MÓDULO {{ $moduleNumber }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        {{-- Lessons Grid (for non-modular courses) --}}
        @elseif(!$course->isModular() && $course->lessons->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                @foreach($course->lessons->sortBy('order') as $index => $lesson)
                    @php
                        // Define colors for lessons (fallback when no image)
                        $colors = [
                            ['bg' => '#3b82f6', 'pattern' => '#2563eb', 'name' => 'blue'],
                            ['bg' => '#4ade80', 'pattern' => '#22c55e', 'name' => 'green-light'],
                            ['bg' => '#16a34a', 'pattern' => '#15803d', 'name' => 'green'],
                            ['bg' => '#facc15', 'pattern' => '#eab308', 'name' => 'yellow'],
                            ['bg' => '#f97316', 'pattern' => '#ea580c', 'name' => 'orange'],
                            ['bg' => '#ef4444', 'pattern' => '#dc2626', 'name' => 'red'],
                            ['bg' => '#f472b6', 'pattern' => '#ec4899', 'name' => 'pink'],
                            ['bg' => '#c084fc', 'pattern' => '#a855f7', 'name' => 'purple-light'],
                            ['bg' => '#a855f7', 'pattern' => '#9333ea', 'name' => 'purple'],
                            ['bg' => '#1e40af', 'pattern' => '#1e3a8a', 'name' => 'blue-dark'],
                        ];
                        $colorIndex = $index % count($colors);
                        $lessonColor = $colors[$colorIndex];
                        $lessonNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                        
                        // Try to get lesson image, then video thumbnail, then fallback to colored background
                        $lessonImage = null;
                        $hasImage = false;
                        
                        if ($lesson->hasImage()) {
                            $lessonImage = $lesson->image_url;
                            $hasImage = true;
                        } elseif ($lesson->hasVideoThumbnail()) {
                            $lessonImage = $lesson->video_thumbnail_url;
                            $hasImage = true;
                        }
                    @endphp
                    
                    <div class="flex flex-col">
                        {{-- Lesson Card with Image --}}
                        <a href="{{ route('student.lesson.view', $lesson->id) }}" 
                           class="relative rounded-lg overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 cursor-pointer group transform hover:scale-[1.02] mb-4 block">
                            @if($hasImage)
                                {{-- Lesson Image Background --}}
                                <div class="relative w-full h-64 bg-cover bg-center"
                                     style="background-image: url('{{ $lessonImage }}');">
                                    {{-- Dark overlay for text readability --}}
                                    <div class="absolute inset-0 bg-gradient-to-b from-black/20 to-black/60"></div>
                                    
                                    {{-- Diagonal Pattern Overlay (corners) --}}
                                    <div class="absolute top-0 right-0 w-32 h-32 opacity-40" 
                                         style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, rgba(0,0,0,0.3) 8px, rgba(0,0,0,0.3) 16px);">
                                    </div>
                                    <div class="absolute bottom-0 left-0 w-32 h-32 opacity-40" 
                                         style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, rgba(0,0,0,0.3) 8px, rgba(0,0,0,0.3) 16px);">
                                    </div>
                                    
                                    {{-- Lesson Title --}}
                                    <div class="absolute inset-0 flex items-center justify-center p-6">
                                        <h3 class="text-2xl font-bold text-white text-center leading-tight">
                                            {{ $lesson->title }}
                                        </h3>
                                    </div>
                                </div>
                            @else
                                {{-- Fallback: Colored Background --}}
                                <div class="relative p-8 min-h-[200px] flex flex-col justify-center" 
                                     style="background-color: {{ $lessonColor['bg'] }};">
                                    {{-- Diagonal Pattern Overlay --}}
                                    <div class="absolute inset-0 opacity-40" 
                                         style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, {{ $lessonColor['pattern'] }} 8px, {{ $lessonColor['pattern'] }} 16px);">
                                    </div>
                                    
                                    {{-- Lesson Title --}}
                                    <div class="relative z-10">
                                        <h3 class="text-2xl font-bold text-white text-center leading-tight">
                                            {{ $lesson->title }}
                                        </h3>
                                    </div>
                                </div>
                            @endif
                        </a>
                        
                        {{-- Lesson Button (Below the card) --}}
                        <div class="flex justify-center">
                            <a href="{{ route('student.lesson.view', $lesson->id) }}"
                               class="inline-flex items-center justify-center rounded-lg border-2 border-white bg-transparent px-6 py-3 text-sm font-bold uppercase tracking-wide text-white shadow-lg hover:bg-white hover:text-[#2a2320] transition-all duration-300">
                                AULA {{ $lessonNumber }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Fallback for courses without modules or lessons --}}
            <div class="text-center py-12 relative z-10">
                <p class="text-white/70 text-lg">{{ __('student.no_content_available') }}</p>
            </div>
        @endif
    </div>
</div>
