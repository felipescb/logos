<x-layouts.student-dashboard :title="__('student.assignment_details')">
    @php 
        $course = $assignment->course;
        $user = auth()->user();
        
        // Get submission for current assignment
        $submission = \App\Models\Submission::where([
            'user_id' => $user->id,
            'assignment_id' => $assignment->id
        ])->first();
        
        // Calculate progress
        $totalModules = $course->isModular() ? $course->modules->count() : 0;
        $completedModules = 0;
        if ($course->isModular()) {
            foreach ($course->modules as $mod) {
                $totalLessons = $mod->lessons->count();
                if ($totalLessons > 0) {
                    $completedLessons = $mod->lessons->filter(function($l) use ($user) {
                        $p = \App\Models\LessonProgress::where(['user_id' => $user->id, 'lesson_id' => $l->id])->first();
                        return $p && $p->is_completed;
                    })->count();
                    if ($completedLessons == $totalLessons) {
                        $completedModules++;
                    }
                }
            }
        }
        
        $totalAssignments = $course->assignments->count();
        $completedAssignments = \App\Models\Submission::where('user_id', $user->id)
            ->whereHas('assignment', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->count();
    @endphp

    <div class="mx-auto max-w-7xl py-8 px-4 md:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-7 gap-6">
            {{-- Left Column (5/7 width) - Course Info, Progress, Announcements, Tasks --}}
            <div class="lg:col-span-5 space-y-6">
                {{-- Course Info and Progress Section --}}
                <div class="bg-[#3a3330] border border-white/10 rounded-lg p-6">
                    <h1 class="text-xl font-bold text-white mb-3">{{ $course->name }}</h1>
                    @if($course->description)
                        <p class="text-sm text-white/70 mb-4">{{ Str::limit($course->description, 150) }}</p>
                    @endif
                    
                    {{-- Progress Section --}}
                    <div class="mt-4">
                        <h3 class="text-sm font-semibold text-white mb-3">Seu progresso</h3>
                        
                        {{-- Modules Progress --}}
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs text-white/70">Módulos</span>
                                <span class="text-xs text-white/70">{{ $completedModules }}/{{ $totalModules }}</span>
                            </div>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="bg-[#FD4047] h-2 rounded-full transition-all duration-300" 
                                     style="width: {{ $totalModules > 0 ? round(($completedModules / $totalModules) * 100) : 0 }}%"></div>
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
                                     style="width: {{ $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100) : 0 }}%"></div>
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
                
                {{-- Tasks Section --}}
                <div>
                    <h2 class="text-lg font-bold text-white mb-2">TAREFAS</h2>
                    <p class="text-sm text-white/70 mb-4">Tabela com todas as suas submissões, notas e status.</p>
                    
                    <div class="space-y-3" x-data="{ open: { {{ $assignment->id }}: true } }">
                        @foreach($course->assignments->sortBy('order') as $courseAssignment)
                            @php
                                $assignmentSubmission = \App\Models\Submission::where([
                                    'user_id' => $user->id,
                                    'assignment_id' => $courseAssignment->id
                                ])->first();
                                
                                $isCurrent = $courseAssignment->id === $assignment->id;
                            @endphp
                            
                            <div class="bg-[#FFAF35] rounded-lg overflow-hidden">
                                <button @click="open[{{ $courseAssignment->id }}] = !open[{{ $courseAssignment->id }}]" 
                                        class="w-full p-4 flex items-center justify-between text-left">
                                    <div class="flex items-center space-x-3 flex-1">
                                        <div class="text-white font-semibold text-sm">
                                            {{ $courseAssignment->title }}
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-white transform transition-transform" 
                                         :class="open[{{ $courseAssignment->id }}] ? 'rotate-180' : ''" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <div x-show="open[{{ $courseAssignment->id }}]" 
                                     @if($isCurrent)
                                     x-init="setTimeout(() => { $el.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }, 100)"
                                     @endif
                                     x-collapse
                                     class="bg-white border-t border-[#FFAF35]/20">
                                    <div class="p-4 space-y-4">
                                        {{-- Task Fields --}}
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Tarefa</label>
                                                <div class="text-sm text-gray-900">{{ $courseAssignment->title }}</div>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Entrega</label>
                                                <div class="text-sm text-gray-900">
                                                    @if($courseAssignment->due_date)
                                                        {{ $courseAssignment->due_date->locale('pt_BR')->translatedFormat('d/m/Y') }}
                                                    @else
                                                        Sem prazo
                                                    @endif
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Submissão</label>
                                                <div class="text-sm text-gray-900">
                                                    @if($assignmentSubmission && $assignmentSubmission->submitted_at)
                                                        {{ $assignmentSubmission->submitted_at->locale('pt_BR')->translatedFormat('d/m/Y H:i') }}
                                                    @else
                                                        Não enviado
                                                    @endif
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nota</label>
                                                <div class="text-sm text-gray-900">
                                                    @if($assignmentSubmission && $assignmentSubmission->grade !== null)
                                                        {{ $assignmentSubmission->grade }}/{{ $courseAssignment->max_grade }}
                                                    @else
                                                        -
                                                    @endif
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Ações</label>
                                                <div class="flex space-x-2">
                                                    @if($courseAssignment->fileAttachments->count() > 0)
                                                        <a href="{{ route('student.assignment.view', $courseAssignment->id) }}" 
                                                           class="inline-flex items-center px-3 py-1.5 bg-[#FD4047] text-white text-xs font-semibold rounded hover:bg-[#FD4047]/90 transition-colors">
                                                            Material
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('student.assignment.view', $courseAssignment->id) }}" 
                                                       class="inline-flex items-center px-3 py-1.5 bg-[#FD4047] text-white text-xs font-semibold rounded hover:bg-[#FD4047]/90 transition-colors">
                                                        Adicionar Envio
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        {{-- Show submission form for current assignment --}}
                                        @if($isCurrent)
                                            <div class="border-t border-gray-200 pt-4 mt-4">
                                                @livewire('student.assignment-detail', ['assignment' => $assignment])
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            {{-- Right Column (2/7 width) - Course Content Sidebar --}}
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
                        <a href="{{ route('student.course.view', $course) }}?tab=lessons" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#3a3330] border border-white/10 text-white hover:text-white">
                            Aulas
                        </a>
                        <a href="{{ route('student.course.view', $course) }}?tab=assignments" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#FFAF35] text-white">
                            Tarefas
                        </a>
                        <a href="{{ route('student.course.view', $course) }}?tab=discussion" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#3a3330] border border-white/10 text-white hover:text-white">
                            Discussão
                        </a>
                    </div>
                    
                    {{-- Student Status: Modules List --}}
                    <div>
                        <h3 class="text-sm font-semibold text-white/70 mb-3">Student Status:</h3>
                        <div class="space-y-3">
                            @if($course->isModular())
                                @foreach($course->modules->sortBy('order') as $index => $module)
                                    @php
                                        $totalLessons = $module->lessons->count();
                                        $completedLessons = $module->lessons->filter(function($l) use ($user) {
                                            $p = \App\Models\LessonProgress::where(['user_id' => $user->id, 'lesson_id' => $l->id])->first();
                                            return $p && $p->is_completed;
                                        })->count();
                                        $progressPct = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                                        
                                        $moduleAssignments = $module->lessons->flatMap->assignments;
                                        $totalModuleTasks = $moduleAssignments->count();
                                        $completedModuleTasks = $moduleAssignments->filter(function($a) use ($user) {
                                            return \App\Models\Submission::where(['user_id' => $user->id, 'assignment_id' => $a->id])->exists();
                                        })->count();
                                    @endphp
                                    
                                    <div class="bg-[#FFAF35] rounded-lg overflow-hidden">
                                        <div class="p-3">
                                            <div class="flex items-center space-x-3 mb-2">
                                                <div class="w-8 h-8 bg-[#FD4047] rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                                    {{ $index + 1 }}
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="text-sm font-semibold text-white truncate">MÓDULO {{ $index + 1 }}</div>
                                                    <div class="text-xs text-white/90">{{ $completedModuleTasks }}/{{ $totalModuleTasks }} Tarefa</div>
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
                                                <div class="text-xs text-white/80 truncate">
                                                    @if($module->primaryProfessor)
                                                        {{ $module->primaryProfessor->name }}
                                                    @else
                                                        Nome Instrutor
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                {{-- Non-modular: Show lessons as modules --}}
                                @foreach($course->lessons->sortBy('order') as $index => $lesson)
                                    @php
                                        $progress = \App\Models\LessonProgress::where(['user_id' => $user->id, 'lesson_id' => $lesson->id])->first();
                                        $isCompleted = $progress && $progress->is_completed;
                                        $lessonAssignments = $lesson->assignments;
                                        $totalLessonTasks = $lessonAssignments->count();
                                        $completedLessonTasks = $lessonAssignments->filter(function($a) use ($user) {
                                            return \App\Models\Submission::where(['user_id' => $user->id, 'assignment_id' => $a->id])->exists();
                                        })->count();
                                    @endphp
                                    
                                    <div class="bg-[#FFAF35] rounded-lg overflow-hidden">
                                        <div class="p-3">
                                            <div class="flex items-center space-x-3 mb-2">
                                                <div class="w-8 h-8 bg-[#FD4047] rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                                    {{ $index + 1 }}
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="text-sm font-semibold text-white truncate">MÓDULO {{ $index + 1 }}</div>
                                                    <div class="text-xs text-white/90">{{ $completedLessonTasks }}/{{ $totalLessonTasks }} Tarefa</div>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <div class="flex items-center justify-between mb-2">
                                                    <div class="flex-1 mr-4">
                                                        <div class="w-full bg-white/30 rounded-full h-1.5">
                                                            <div class="bg-[#FD4047] h-1.5 rounded-full" 
                                                                 style="width: {{ $isCompleted ? 100 : 0 }}%"></div>
                                                        </div>
                                                    </div>
                                                    <div class="text-xs text-white">{{ $isCompleted ? 100 : 0 }}%</div>
                                                </div>
                                                <div class="text-xs text-white/80 truncate">
                                                    @if($course->professors->first())
                                                        {{ $course->professors->first()->name }}
                                                    @else
                                                        Nome Instrutor
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.student-dashboard>
