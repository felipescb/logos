<div class="min-h-screen bg-[#373737] md:bg-[#373435]">
    <div class="mx-auto max-w-7xl py-8 px-4 md:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-7 gap-6">
            {{-- Left Column (5/7 width) - Video Player Area --}}
            <div class="lg:col-span-5 relative">
                {{-- Back Button --}}
                <a href="{{ route('student.course.view', $lesson->course) }}" 
                   class="inline-flex items-center mb-6 text-white/70 hover:text-white transition-colors">
                    <div class="w-10 h-10 bg-[#FD4047] rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </div>
                </a>
                
                {{-- Video Number and Title --}}
                <div class="mb-6">
                    <div class="text-2xl font-bold text-white mb-2">VÍDEO {{ str_pad($lesson->order, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="text-lg text-white/90">{{ $lesson->title }}</div>
                </div>

                <div class="mb-6">
                    @if($isCompleted)
                        <flux:button
                            type="button"
                            wire:click="markLessonIncomplete"
                            variant="ghost"
                            class="!border !border-white/25 !text-white hover:!bg-white/10"
                        >
                            {{ __('student.mark_incomplete') }}
                        </flux:button>
                    @else
                        <flux:button
                            type="button"
                            wire:click="markLessonComplete"
                            variant="primary"
                            class="!bg-[#FD4047] hover:!bg-[#f42b34] !text-white"
                        >
                            {{ __('student.mark_complete') }}
                        </flux:button>
                    @endif
                </div>
                
                {{-- Video Player Area --}}
                <div class="mb-6">
                    @if($lesson->video_url)
                        <div class="bg-[#FFAF35] rounded-lg overflow-hidden shadow-xl aspect-video">
                            <iframe id="lesson-video-iframe" 
                                    src="" 
                                    data-original-url="{{ $lesson->video_url }}"
                                    class="w-full h-full" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen
                                    referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <script>
                            (function() {
                                function initializeVideo() {
                                    const iframe = document.getElementById('lesson-video-iframe');
                                    if (!iframe) return;
                                    
                                    const originalUrl = iframe.getAttribute('data-original-url');
                                    if (!originalUrl) return;
                                    
                                    function extractYouTubeId(url) {
                                        if (!url) return null;
                                        url = url.trim();
                                        const urlWithoutParams = url.split('?')[0].split('#')[0];
                                        
                                        const patterns = [
                                            /(?:www\.)?youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/i,
                                            /youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/i,
                                            /youtu\.be\/([a-zA-Z0-9_-]{11})/i,
                                            /m\.youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/i,
                                            /youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/i,
                                            /youtube\.com\/.*[?&]v=([a-zA-Z0-9_-]{11})/i,
                                        ];
                                        
                                        const urlsToCheck = [url, urlWithoutParams];
                                        for (const urlToCheck of urlsToCheck) {
                                            for (const pattern of patterns) {
                                                const match = urlToCheck.match(pattern);
                                                if (match && match[1] && match[1].length === 11) {
                                                    return match[1];
                                                }
                                            }
                                        }
                                        return null;
                                    }
                                    
                                    const currentOrigin = window.location.origin;
                                    const isYouTube = /youtube\.com|youtu\.be/i.test(originalUrl);
                                    
                                    if (isYouTube) {
                                        const videoId = extractYouTubeId(originalUrl);
                                        if (videoId) {
                                            const embedUrl = 'https://www.youtube.com/embed/' + videoId + '?origin=' + encodeURIComponent(currentOrigin);
                                            iframe.src = embedUrl;
                                            return;
                                        }
                                    }
                                    
                                    if (/meet\.google\.com/i.test(originalUrl)) {
                                        iframe.src = originalUrl;
                                        return;
                                    }
                                    
                                    const backendEmbedUrl = @json($lesson->embed_url ?? null);
                                    if (backendEmbedUrl) {
                                        if (backendEmbedUrl.includes('youtube.com/embed/') && !backendEmbedUrl.includes('origin=')) {
                                            const separator = backendEmbedUrl.includes('?') ? '&' : '?';
                                            iframe.src = backendEmbedUrl + separator + 'origin=' + encodeURIComponent(currentOrigin);
                                        } else {
                                            iframe.src = backendEmbedUrl;
                                        }
                                    } else {
                                        iframe.src = originalUrl;
                                    }
                                }
                                
                                if (document.readyState === 'loading') {
                                    document.addEventListener('DOMContentLoaded', initializeVideo);
                                } else {
                                    initializeVideo();
                                }
                                
                                if (typeof Livewire !== 'undefined') {
                                    Livewire.hook('morph.updated', () => {
                                        setTimeout(initializeVideo, 100);
                                    });
                                }
                            })();
                        </script>
                    @elseif($lesson->hasImage())
                        <div class="bg-[#FFAF35] rounded-lg overflow-hidden shadow-xl aspect-video flex items-center justify-center">
                            <img src="{{ $lesson->image_url }}" 
                                 alt="{{ $lesson->title }}" 
                                 class="w-full h-full object-contain">
                        </div>
                    @else
                        {{-- Placeholder --}}
                        <div class="bg-[#FFAF35] rounded-lg overflow-hidden shadow-xl aspect-video flex items-center justify-center">
                            <div class="text-center text-white/70">
                                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-lg font-semibold">Sem vídeo disponível</p>
                            </div>
                        </div>
                    @endif
                </div>
                
                {{-- Lesson Content --}}
                @if($lesson->content)
                    <div class="bg-[#3a3330] border border-white/10 rounded-lg p-6 mb-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Conteúdo da Aula</h3>
                        <div class="prose prose-invert max-w-none text-white/90 leading-relaxed">
                            {!! nl2br(e($lesson->content)) !!}
                        </div>
                    </div>
                @endif
                
                {{-- Next Lessons Button --}}
                <a href="{{ route('student.course.view', $lesson->course) }}" 
                   class="absolute bottom-4 right-4 inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#FD4047] to-[#FFAF35] px-8 py-4 text-sm font-bold uppercase tracking-wide text-white shadow-lg hover:shadow-xl transition-all duration-300">
                    PRÓXIMAS AULAS
                </a>
            </div>
            
            {{-- Right Column (2/7 width) - Course Content Sidebar --}}
            <div class="lg:col-span-2">
                <div class="bg-[#3a3330] border border-white/10 rounded-lg p-6">
                    <h2 class="text-lg font-bold text-white mb-4">CONTEÚDO DO CURSO</h2>
                    
                    {{-- Instructor Information --}}
                    <div class="mb-4 pb-4 border-b border-white/10">
                        <h3 class="text-sm font-semibold text-[#FFAF35] mb-2">Instrutor do Curso</h3>
                        @if($course->professors->count() > 0)
                            @foreach($course->professors as $professor)
                                <div class="text-sm text-white/90 mb-1">{{ $professor->name }}</div>
                                <div class="text-xs text-white/60 mb-3">{{ $professor->email }}</div>
                            @endforeach
                        @else
                            <div class="text-sm text-white/60">Nenhum instrutor atribuído</div>
                        @endif
                    </div>
                    
                    {{-- Navigation Tabs --}}
                    <div class="flex gap-2 mb-4">
                        <a href="{{ route('student.course.view', $course) }}?tab=lessons" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#FFAF35] text-white">
                            Aulas
                        </a>
                        <a href="{{ route('student.course.assignments.list', $course) }}" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#3a3330] border border-white/10 text-white hover:text-white">
                            Tarefas
                        </a>
                    </div>
                    
                    {{-- Module/Lessons List --}}
                    <div class="space-y-3" x-data="{ open: {} }">
                        @if($course->isModular())
                            @foreach($course->modules->sortBy('order') as $index => $module)
                                @php
                                    $totalLessons = $module->lessons->count();
                                    $completedLessons = $module->lessons->filter(function($l) {
                                        $p = \App\Models\LessonProgress::where(['user_id' => auth()->id(), 'lesson_id' => $l->id])->first();
                                        return $p && $p->is_completed;
                                    })->count();
                                    $progressPct = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                                @endphp
                                
                                <div class="bg-[#FFAF35] rounded-lg overflow-hidden">
                                    <div class="p-3">
                                        <div class="flex items-center space-x-3 mb-2">
                                            <div class="w-8 h-8 bg-[#FD4047] rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                                {{ $index + 1 }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-semibold text-white truncate">Módulo {{ $index + 1 }} - {{ $module->title }}</div>
                                                <div class="text-xs text-white/90">{{ $completedLessons }}/{{ $totalLessons }} Concluído</div>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <div class="flex items-center justify-between mb-2">
                                                <div class="flex-1 mr-4">
                                                    <div class="w-full bg-white/30 rounded-full h-1.5">
                                                        <div class="bg-[#FD4047] h-1.5 rounded-full" 
                                                             style="width: {{ $progressPct }}%"></div>
                                                    </div>
                                                </div>
                                                <div class="text-xs text-white">{{ $progressPct }}%</div>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <button @click="open['m{{ $module->id }}'] = !open['m{{ $module->id }}']" 
                                                        class="text-xs font-semibold text-white hover:text-white/80 transition-colors flex items-center space-x-1">
                                                    <span>Ver Aulas</span>
                                                    <svg class="w-3 h-3" :class="open['m{{ $module->id }}'] ? 'transform rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                    </svg>
                                                </button>
                                                <span class="text-xs text-white/80 truncate max-w-24">
                                                    @if($module->primaryProfessor)
                                                        {{ $module->primaryProfessor->name }}
                                                    @else
                                                        Instrutor
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    {{-- Lessons Dropdown --}}
                                    <div class="border-t border-white/20 bg-white/10" x-show="open['m{{ $module->id }}']" x-collapse>
                                        <div class="p-2 space-y-1">
                                            @foreach($module->lessons->sortBy('order') as $courseLesson)
                                                <a href="{{ route('student.lesson.view', $courseLesson->id) }}" 
                                                   class="flex items-center justify-between p-2 rounded-md hover:bg-white/10 transition-colors duration-150 group {{ $courseLesson->id === $lesson->id ? 'bg-white/20' : '' }}">
                                                    <div class="flex items-center space-x-2 flex-1 min-w-0">
                                                        <div class="w-5 h-5 bg-white/20 rounded-full flex items-center justify-center text-xs font-medium text-white">
                                                            {{ $courseLesson->order }}
                                                        </div>
                                                        <span class="text-sm text-white truncate group-hover:text-white/90 transition-colors duration-150">
                                                            {{ $courseLesson->title }}
                                                        </span>
                                                    </div>
                                                    <div class="flex items-center space-x-1">
                                                        @php
                                                            $progress = \App\Models\LessonProgress::where(['user_id' => auth()->id(), 'lesson_id' => $courseLesson->id])->first();
                                                        @endphp
                                                        @if($progress && $progress->is_completed)
                                                            <svg class="w-4 h-4 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                            </svg>
                                                        @endif
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            {{-- Non-modular: Show Lessons List --}}
                            <div class="space-y-3">
                                @foreach($course->lessons->sortBy('order') as $courseLesson)
                                    <a href="{{ route('student.lesson.view', $courseLesson->id) }}" 
                                       class="block bg-[#FFAF35] rounded-lg p-3 hover:opacity-90 transition-opacity {{ $courseLesson->id === $lesson->id ? 'ring-2 ring-white/50' : '' }}">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 bg-[#FD4047] rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                                {{ $courseLesson->order }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-semibold text-white truncate">{{ $courseLesson->title }}</div>
                                                <div class="text-xs text-white/90">
                                                    @php
                                                        $progress = \App\Models\LessonProgress::where(['user_id' => auth()->id(), 'lesson_id' => $courseLesson->id])->first();
                                                    @endphp
                                                    {{ ($progress && $progress->is_completed) ? '1/1' : '0/1' }} Concluído
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
