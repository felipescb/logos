<x-layouts.student-dashboard :title="__('student.assignments')">
    @php 
        $user = auth()->user();
        
        // Verify user is enrolled in this course
        if (!$course->isEnrolled($user)) {
            abort(403, 'You are not enrolled in this course.');
        }
        
        // Load course relationships
        $course->load(['assignments', 'professors', 'modules.lessons']);
        
        // Get assignments for this course with relationships
        $assignments = $course->assignments()->with(['lesson.module'])->get()->map(function($assignment, $index) use ($user) {
            return [
                'assignment' => $assignment,
                'submission' => \App\Models\Submission::where([
                    'user_id' => $user->id,
                    'assignment_id' => $assignment->id
                ])->first(),
                'index' => $index + 1
            ];
        })->sortBy(function($item) {
            return $item['assignment']->order ?? $item['index'];
        });
        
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
        $completedAssignments = $assignments->filter(function($item) {
            return $item['submission'] !== null;
        })->count();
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
                    
                    <div class="space-y-3" x-data="{ open: {} }">
                        @forelse($assignments as $item)
                            @php
                                $assignment = $item['assignment'];
                                $submission = $item['submission'];
                                $index = $item['index'];
                                
                                // Get module and lesson info
                                $lesson = $assignment->lesson;
                                $module = $lesson ? $lesson->module : null;
                                
                                // Build title text
                                $titleText = '';
                                if ($module && $lesson) {
                                    $titleText = 'CONTEÚDO DO MÓDULO ' . $module->order . ' - TAREFA ' . str_pad($index, 2, '0', STR_PAD_LEFT);
                                } elseif ($lesson) {
                                    $titleText = 'TAREFA ' . str_pad($index, 2, '0', STR_PAD_LEFT);
                                } else {
                                    $titleText = 'TAREFA ' . str_pad($index, 2, '0', STR_PAD_LEFT);
                                }
                            @endphp
                            
                            <div class="bg-[#FFAF35] rounded-lg overflow-hidden">
                                {{-- Header with badge and title --}}
                                <button @click="open[{{ $assignment->id }}] = !open[{{ $assignment->id }}]" 
                                        class="w-full p-4 flex items-center justify-between text-left bg-[#FFAF35]">
                                    <div class="flex items-center space-x-3 flex-1">
                                        <div class="w-8 h-8 bg-[#FD4047] rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                            {{ $index }}
                                        </div>
                                        <div class="text-white font-semibold text-sm uppercase">
                                            {{ $titleText }}
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-white transform transition-transform" 
                                         :class="open[{{ $assignment->id }}] ? 'rotate-180' : ''" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                {{-- Content area with red background --}}
                                <div x-show="open[{{ $assignment->id }}]" 
                                     x-collapse
                                     class="bg-[#FD4047]">
                                    <div class="p-4">
                                        <div class="grid grid-cols-[1fr_auto] gap-4 items-end">
                                            {{-- Left side: Table structure --}}
                                            <div class="space-y-0">
                                                {{-- Table rows --}}
                                                <div class="grid grid-cols-[120px_1fr] border-b border-white/20">
                                                    <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Tarefa</div>
                                                    <div class="bg-white px-4 py-3 text-gray-900 text-sm">{{ $assignment->title }}</div>
                                                </div>
                                                <div class="grid grid-cols-[120px_1fr] border-b border-white/20">
                                                    <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Entrega</div>
                                                    <div class="bg-white px-4 py-3 text-gray-900 text-sm">
                                                        @if($assignment->due_date)
                                                            {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d/m/Y') }}
                                                        @else
                                                            Sem prazo
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-[120px_1fr] border-b border-white/20">
                                                    <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Submissão</div>
                                                    <div class="bg-white px-4 py-3 text-gray-900 text-sm">
                                                        @if($submission && $submission->submitted_at)
                                                            {{ $submission->submitted_at->locale('pt_BR')->translatedFormat('d/m/Y H:i') }}
                                                        @else
                                                            Não enviado
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-[120px_1fr] border-b border-white/20">
                                                    <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Nota</div>
                                                    <div class="bg-white px-4 py-3 text-gray-900 text-sm">
                                                        @if($submission && $submission->grade !== null)
                                                            {{ $submission->grade }}/{{ $assignment->max_grade }}
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-[120px_1fr]">
                                                    <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Ações</div>
                                                    <div class="bg-white px-4 py-3"></div>
                                                </div>
                                            </div>
                                            
                                            {{-- Right side: Action buttons stacked vertically, aligned to bottom --}}
                                            <div class="flex flex-col gap-2">
                                                @if($assignment->fileAttachments->count() > 0)
                                                    <a href="{{ route('student.assignment.view', $assignment->id) }}" 
                                                       class="inline-flex items-center justify-center px-4 py-2 bg-[#FFAF35] text-white text-xs font-semibold rounded hover:bg-[#FFAF35]/90 transition-colors whitespace-nowrap">
                                                        Material
                                                    </a>
                                                @endif
                                                <a href="{{ route('student.assignment.view', $assignment->id) }}" 
                                                   class="inline-flex items-center justify-center px-4 py-2 bg-[#FFAF35] text-white text-xs font-semibold rounded hover:bg-[#FFAF35]/90 transition-colors whitespace-nowrap">
                                                    Adicionar Envio
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-[#3a3330] border border-white/10 rounded-lg p-6 text-center">
                                <p class="text-white/70">Nenhuma tarefa disponível no momento.</p>
                            </div>
                        @endforelse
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
                        <a href="{{ route('student.course.assignments.list', $course) }}" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#FFAF35] text-white">
                            Tarefas
                        </a>
                    </div>
                    
                    {{-- Assignments List --}}
                    <div class="space-y-3">
                        @forelse($course->assignments->sortBy('order') as $courseAssignment)
                            @php
                                $assignmentSubmission = \App\Models\Submission::where([
                                    'user_id' => $user->id,
                                    'assignment_id' => $courseAssignment->id
                                ])->first();
                                
                                $status = $assignmentSubmission ? ($assignmentSubmission->grade !== null ? 'graded' : 'submitted') : 'not_started';
                            @endphp
                            
                            <a href="{{ route('student.assignment.view', $courseAssignment->id) }}" 
                               class="block bg-[#3a3330] border border-white/10 rounded-lg p-3 hover:bg-[#3a3330]/80 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-semibold text-white truncate">{{ $courseAssignment->title }}</div>
                                        @if($courseAssignment->due_date)
                                            <div class="text-xs text-white/70">Prazo: {{ $courseAssignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</div>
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
                </div>
            </div>
        </div>
    </div>
</x-layouts.student-dashboard>
