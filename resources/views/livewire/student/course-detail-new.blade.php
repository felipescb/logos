<div class="min-h-screen bg-[#2a2320]">
    <div class="mx-auto max-w-7xl py-8 px-4 md:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-7 gap-6">
            {{-- Left Column (5/7 width) - Course Info, Progress, Announcements, Modules --}}
            <div class="lg:col-span-5 space-y-6">
                {{-- Course Info and Progress Section --}}
                <div class="bg-[#3a3330] border border-white/10 rounded-lg p-6">
                    <h1 class="text-xl font-bold text-white mb-3">{{ $course->name }}</h1>
                    @if($course->description)
                        <p class="text-sm text-white/70 mb-4">{{ $course->description }}</p>
                    @endif
                    
                    {{-- Progress Section --}}
                    <div class="mt-4">
                        <h3 class="text-sm font-semibold text-white mb-3">Seu progresso</h3>
                        
                        @php
                            // Calculate module progress
                            $totalModules = $course->isModular() ? $course->modules->count() : 0;
                            $completedModules = 0;
                            if ($course->isModular()) {
                                foreach ($course->modules as $mod) {
                                    $totalLessons = $mod->lessons->count();
                                    if ($totalLessons > 0) {
                                        $completedLessons = $mod->lessons->filter(function($l) {
                                            $p = \App\Models\LessonProgress::where(['user_id' => auth()->id(), 'lesson_id' => $l->id])->first();
                                            return $p && $p->is_completed;
                                        })->count();
                                        if ($completedLessons == $totalLessons) {
                                            $completedModules++;
                                        }
                                    }
                                }
                            }
                            $moduleProgress = $totalModules > 0 ? round(($completedModules / $totalModules) * 100) : 0;
                            
                            // Calculate assignment progress
                            $totalAssignments = $course->assignments->count();
                            $completedAssignments = \App\Models\Submission::where('user_id', auth()->id())
                                ->whereHas('assignment', function ($query) use ($course) {
                                    $query->where('course_id', $course->id);
                                })
                                ->count();
                            $assignmentProgress = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100) : 0;
                        @endphp
                        
                        {{-- Modules Progress --}}
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs text-white/70">Módulos</span>
                                <span class="text-xs text-white/70">{{ $completedModules }}/{{ $totalModules }}</span>
                            </div>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="bg-[#FD4047] h-2 rounded-full transition-all duration-300" 
                                     style="width: {{ $moduleProgress }}%"></div>
                            </div>
                        </div>
                        
                        {{-- Tasks Progress --}}
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs text-white/70">Tarefas</span>
                                <span class="text-xs text-white/70">{{ $completedAssignments }}/{{ $totalAssignments }}</span>
                            </div>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="bg-[#FD4047] h-2 rounded-full transition-all duration-300" 
                                     style="width: {{ $assignmentProgress }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Announcements Section --}}
                <div class="bg-[#FD4047] rounded-lg p-6">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                        </svg>
                        <h2 class="text-lg font-bold text-white uppercase">ANÚCIOS DO CURSO</h2>
                    </div>
                    <livewire:student.announcement-display :course="$course" :limit="5" />
                </div>
                
                {{-- Modules Section --}}
                <div>
                    <h2 class="text-lg font-bold text-white mb-2">MÓDULOS DO CURSO</h2>
                    <p class="text-sm text-white/70 mb-4">Selecione um módulo para ver suas aulas e começar a aprender.</p>
                    
                    @if($course->isModular())
                        {{-- Course Overview Card --}}
                        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">Visão Geral do Curso</div>
                                    <div class="text-xs text-gray-600">{{ $course->modules->count() }} Módulos • {{ $course->lessons->count() }} Aulas</div>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Module Cards Grid --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($course->modules->sortBy('order') as $index => $module)
                                @php
                                    // Define colors for modules
                                    $colors = [
                                        ['bg' => '#3b82f6', 'pattern' => '#2563eb'], // Blue
                                        ['bg' => '#4ade80', 'pattern' => '#22c55e'], // Light Green
                                        ['bg' => '#16a34a', 'pattern' => '#15803d'], // Green
                                        ['bg' => '#facc15', 'pattern' => '#eab308'], // Yellow
                                        ['bg' => '#f97316', 'pattern' => '#ea580c'], // Orange
                                        ['bg' => '#ef4444', 'pattern' => '#dc2626'], // Red
                                        ['bg' => '#f472b6', 'pattern' => '#ec4899'], // Pink
                                        ['bg' => '#c084fc', 'pattern' => '#a855f7'], // Light Purple
                                        ['bg' => '#a855f7', 'pattern' => '#9333ea'], // Purple
                                        ['bg' => '#1e40af', 'pattern' => '#1e3a8a'], // Dark Blue
                                    ];
                                    $colorIndex = $index % count($colors);
                                    $moduleColor = $colors[$colorIndex];
                                    $moduleImage = $module->image_url;
                                    $hasImage = !empty($moduleImage);
                                    $moduleNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                                @endphp
                                
                                <div class="flex flex-col" x-data="{ open: false }">
                                    {{-- Module Card with Image --}}
                                    <div class="relative rounded-lg overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 cursor-pointer group transform hover:scale-[1.02] mb-3"
                                         @click="open = !open">
                                        @if($hasImage)
                                            <div class="relative w-full h-32 bg-cover bg-center"
                                                 style="background-image: url('{{ $moduleImage }}');">
                                                <div class="absolute inset-0 bg-gradient-to-b from-black/20 to-black/60"></div>
                                                <div class="absolute inset-0 flex items-center justify-center p-4">
                                                    <h3 class="text-sm font-bold text-white text-center line-clamp-2">
                                                        {{ $module->title }}
                                                    </h3>
                                                </div>
                                            </div>
                                        @else
                                            <div class="relative p-4 h-32 flex flex-col justify-center"
                                                 style="background-color: {{ $moduleColor['bg'] }};">
                                                <div class="absolute inset-0 opacity-40" 
                                                     style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, {{ $moduleColor['pattern'] }} 8px, {{ $moduleColor['pattern'] }} 16px);">
                                                </div>
                                                <h3 class="text-sm font-bold text-white text-center relative z-10 line-clamp-2">
                                                    {{ $module->title }}
                                                </h3>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    {{-- Module Button (Below the card) --}}
                                    <div class="flex justify-center">
                                        <button @click="open = !open"
                                                class="inline-flex items-center justify-center rounded-lg border-2 border-white bg-transparent px-4 py-2 text-xs font-bold uppercase tracking-wide text-white shadow-lg hover:bg-white hover:text-[#2a2320] transition-all duration-300">
                                            MÓDULO {{ $moduleNumber }}
                                            <svg class="w-3 h-3 ml-1 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    {{-- Drawer: Classes of the module (pushes content below) --}}
                                    <div x-show="open"
                                         x-collapse
                                         class="mt-2 bg-[#3a3330] border border-white/10 rounded-lg shadow-lg overflow-hidden">
                                        <div class="p-2 max-h-64 overflow-y-auto">
                                            <div class="text-xs font-semibold text-white/70 px-2 py-1.5 uppercase tracking-wide">Aulas do módulo</div>
                                            @forelse($module->lessons->sortBy('order') as $lesson)
                                                <a href="{{ route('student.lesson.view', $lesson->id) }}"
                                                   class="flex items-center justify-between px-3 py-2 rounded-md hover:bg-white/10 transition-colors group">
                                                    <div class="flex items-center space-x-2 flex-1 min-w-0">
                                                        <div class="w-6 h-6 bg-[#FD4047] rounded-full flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                                                            {{ $lesson->order }}
                                                        </div>
                                                        <span class="text-sm text-white truncate group-hover:text-white/90">{{ $lesson->title }}</span>
                                                    </div>
                                                    <div class="flex items-center space-x-1 flex-shrink-0">
                                                        @if($lesson->duration_minutes)
                                                            <span class="text-xs text-white/60">{{ $lesson->duration_minutes }}min</span>
                                                        @endif
                                                        @if($this->getLessonProgress($lesson->id))
                                                            <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                            </svg>
                                                        @endif
                                                    </div>
                                                </a>
                                            @empty
                                                <div class="px-3 py-4 text-sm text-white/60 text-center">Nenhuma aula neste módulo</div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Non-modular: Show Lessons --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($course->lessons->sortBy('order') as $index => $lesson)
                                @php
                                    $lessonImage = null;
                                    $hasImage = false;
                                    
                                    if ($lesson->hasImage()) {
                                        $lessonImage = $lesson->image_url;
                                        $hasImage = true;
                                    } elseif ($lesson->hasVideoThumbnail()) {
                                        $lessonImage = $lesson->video_thumbnail_url;
                                        $hasImage = true;
                                    }
                                    
                                    $colors = [
                                        ['bg' => '#3b82f6', 'pattern' => '#2563eb'],
                                        ['bg' => '#4ade80', 'pattern' => '#22c55e'],
                                        ['bg' => '#16a34a', 'pattern' => '#15803d'],
                                        ['bg' => '#facc15', 'pattern' => '#eab308'],
                                        ['bg' => '#f97316', 'pattern' => '#ea580c'],
                                        ['bg' => '#ef4444', 'pattern' => '#dc2626'],
                                        ['bg' => '#f472b6', 'pattern' => '#ec4899'],
                                        ['bg' => '#c084fc', 'pattern' => '#a855f7'],
                                        ['bg' => '#a855f7', 'pattern' => '#9333ea'],
                                        ['bg' => '#1e40af', 'pattern' => '#1e3a8a'],
                                    ];
                                    $colorIndex = $index % count($colors);
                                    $lessonColor = $colors[$colorIndex];
                                    $lessonNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                                @endphp
                                
                                <div class="flex flex-col">
                                    <a href="{{ route('student.lesson.view', $lesson->id) }}" 
                                       class="block relative rounded-lg overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 cursor-pointer group transform hover:scale-[1.02] mb-3">
                                        @if($hasImage)
                                            <div class="relative w-full h-32 bg-cover bg-center"
                                                 style="background-image: url('{{ $lessonImage }}');">
                                                <div class="absolute inset-0 bg-gradient-to-b from-black/20 to-black/60"></div>
                                                <div class="absolute inset-0 flex items-center justify-center p-4">
                                                    <h3 class="text-sm font-bold text-white text-center line-clamp-2">
                                                        {{ $lesson->title }}
                                                    </h3>
                                                </div>
                                            </div>
                                        @else
                                            <div class="relative p-4 h-32 flex flex-col justify-center"
                                                 style="background-color: {{ $lessonColor['bg'] }};">
                                                <div class="absolute inset-0 opacity-40" 
                                                     style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, {{ $lessonColor['pattern'] }} 8px, {{ $lessonColor['pattern'] }} 16px);">
                                                </div>
                                                <h3 class="text-sm font-bold text-white text-center relative z-10 line-clamp-2">
                                                    {{ $lesson->title }}
                                                </h3>
                                            </div>
                                        @endif
                                    </a>
                                    
                                    <div class="flex justify-center">
                                        <a href="{{ route('student.lesson.view', $lesson->id) }}"
                                           class="inline-flex items-center justify-center rounded-lg border-2 border-white bg-transparent px-4 py-2 text-xs font-bold uppercase tracking-wide text-white shadow-lg hover:bg-white hover:text-[#2a2320] transition-all duration-300">
                                            AULA {{ $lessonNumber }}
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            
            {{-- Right Column (2/7 width) - Course Content, Tabs, Lessons List --}}
            <div class="lg:col-span-2">
                <div class="bg-[#3a3330] border border-white/10 rounded-lg p-6">
                    <h2 class="text-lg font-bold text-white mb-4">CONTEÚDO DO CURSO</h2>
                    
                    {{-- Instructor Information --}}
                    <div class="mb-4 pb-4 border-b border-white/10">
                        <h3 class="text-sm font-semibold text-white/70 mb-2">Instrutor do Curso</h3>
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
                        <button wire:click="setActiveTab('lessons')" 
                                class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 {{ $activeTab === 'lessons' ? 'bg-[#FFAF35] text-white' : 'bg-[#3a3330] border border-white/10 text-white hover:text-white' }}">
                            Aulas
                        </button>
                        <a href="{{ route('student.course.assignments.list', $course) }}" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#3a3330] border border-white/10 text-white hover:text-white text-center">
                            Tarefas
                        </a>
                    </div>
                    
                    {{-- Tab Content --}}
                    <div class="space-y-3" x-data="{ open: {} }">
                        @if($activeTab === 'lessons')
                            {{-- Module List View (for modular courses) --}}
                            @if($course->isModular())
                                <div class="space-y-3">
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
                                                    @foreach($module->lessons->sortBy('order') as $lesson)
                                                        <a href="{{ route('student.lesson.view', $lesson->id) }}" 
                                                           class="flex items-center justify-between p-2 rounded-md hover:bg-white/10 transition-colors duration-150 group">
                                                            <div class="flex items-center space-x-2 flex-1 min-w-0">
                                                                <div class="w-5 h-5 bg-white/20 rounded-full flex items-center justify-center text-xs font-medium text-white">
                                                                    {{ $lesson->order }}
                                                                </div>
                                                                <span class="text-sm text-white truncate group-hover:text-white/90 transition-colors duration-150">
                                                                    {{ $lesson->title }}
                                                                </span>
                                                            </div>
                                                            <div class="flex items-center space-x-1">
                                                                @if($lesson->duration_minutes)
                                                                    <span class="text-xs text-white/70">{{ $lesson->duration_minutes }}min</span>
                                                                @endif
                                                                @if($this->getLessonProgress($lesson->id))
                                                                    <svg class="w-4 h-4 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                                    </svg>
                                                                @else
                                                                    <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                                    </svg>
                                                                @endif
                                                            </div>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @else
                                    {{-- Non-modular: Show Lessons List --}}
                                    <div class="space-y-3">
                                        @foreach($course->lessons->sortBy('order') as $lesson)
                                    <a href="{{ route('student.lesson.view', $lesson->id) }}" 
                                       class="block bg-[#FFAF35] rounded-lg p-3 hover:opacity-90 transition-opacity">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 bg-[#FD4047] rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                                {{ $lesson->order }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-semibold text-white truncate">{{ $lesson->title }}</div>
                                                <div class="text-xs text-white/90">
                                                    @php
                                                        $completed = $this->getLessonProgress($lesson->id);
                                                    @endphp
                                                    {{ $completed ? '1/1' : '0/1' }} Concluído
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                        @endforeach
                                    </div>
                                @endif
                        @elseif($activeTab === 'assignments')
                            {{-- Assignments Tab --}}
                            <div class="space-y-3">
                                @forelse($course->assignments as $assignment)
                                    @php
                                        $status = $this->getAssignmentStatus($assignment->id);
                                    @endphp
                                    
                                    <a href="{{ route('student.assignment.view', $assignment->id) }}" 
                                       class="block bg-[#3a3330] border border-white/10 rounded-lg p-3 hover:bg-[#3a3330]/80 transition-colors">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-semibold text-white truncate">{{ $assignment->title }}</div>
                                                @if($assignment->due_date)
                                                    <div class="text-xs text-white/70">Prazo: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</div>
                                                @endif
                                            </div>
                                            @if($status === 'graded')
                                                <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-green-500/20 text-green-400 border border-green-500/30">
                                                    Avaliado
                                                </span>
                                            @elseif($status === 'submitted')
                                                <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">
                                                    Enviado
                                                </span>
                                            @endif
                                        </div>
                                    </a>
                                @empty
                                    <div class="bg-[#3a3330] border border-white/10 rounded-lg p-6 text-center">
                                        <p class="text-sm text-white/70">Nenhuma tarefa disponível no momento.</p>
                                    </div>
                                @endforelse
                            </div>
                        @elseif($activeTab === 'discussion')
                            {{-- Discussion Tab --}}
                            <div class="bg-[#3a3330] border border-white/10 rounded-lg p-4">
                                <div id="fb-root"></div>
                                <script>
                                    window.fbAsyncInit = function() {
                                        var appId = "{{ config('services.facebook.app_id') }}";
                                        FB.init({
                                            appId: appId || undefined,
                                            xfbml: true,
                                            version: 'v24.0'
                                        });
                                        if (window.FB && document.querySelector('.fb-comments')) {
                                            FB.XFBML.parse();
                                        }
                                    };
                                    (function(d, s, id) {
                                        var js, fjs = d.getElementsByTagName(s)[0];
                                        if (d.getElementById(id)) { if (window.FB) { FB.XFBML.parse(); } return; }
                                        js = d.createElement(s); js.id = id; js.crossOrigin = 'anonymous';
                                        var locale = "{{ app()->getLocale() === 'pt_BR' ? 'pt_BR' : 'en_US' }}";
                                        var appId = "{{ config('services.facebook.app_id') }}";
                                        js.src = 'https://connect.facebook.net/' + locale + '/sdk.js#xfbml=1&version=v24.0' + (appId ? '&appId=' + appId : '');
                                        fjs.parentNode.insertBefore(js, fjs);
                                    }(document, 'script', 'facebook-jssdk'));
                                </script>

                                <div class="fb-comments"
                                     data-href="{{ route('student.course.view', $course) }}?tab=discussion"
                                     data-width="100%"
                                     data-numposts="10"
                                     data-order-by="reverse_time"></div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
