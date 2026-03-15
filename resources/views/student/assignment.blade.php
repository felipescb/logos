<x-layouts.student-dashboard :title="__('student.assignment_details')">
    @php 
        $course = $assignment->course;
        $user = auth()->user();
        
        // Load course relationships (lesson.module for sidebar task titles)
        $course->load(['assignments.lesson.module', 'professors', 'modules.lessons']);
        
        // Load assignment file attachments
        $assignment->load('fileAttachments');
        
        // Get submission for current assignment with relationships
        $submission = \App\Models\Submission::where([
            'user_id' => $user->id,
            'assignment_id' => $assignment->id
        ])->with('fileAttachments')->first();
        
        // Get assignment index
        $assignmentIndex = $course->assignments->sortBy('order')->search(function($a) use ($assignment) {
            return $a->id === $assignment->id;
        });
        $assignmentIndex = $assignmentIndex !== false ? $assignmentIndex + 1 : 1;
        
        // Get module and lesson info
        $lesson = $assignment->lesson;
        $module = $lesson ? $lesson->module : null;
        
        // Build title text
        $titleText = '';
        if ($module && $lesson) {
            $titleText = 'CONTEÚDO DO MÓDULO ' . $module->order . ' - TAREFA ' . str_pad($assignmentIndex, 2, '0', STR_PAD_LEFT);
        } elseif ($lesson) {
            $titleText = 'TAREFA ' . str_pad($assignmentIndex, 2, '0', STR_PAD_LEFT);
        } else {
            $titleText = 'TAREFA ' . str_pad($assignmentIndex, 2, '0', STR_PAD_LEFT);
        }
        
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
            {{-- Left Column (5/7 width) - Course title outside box, Progress transparent, Announcements, Assignment Details --}}
            <div class="lg:col-span-5 space-y-6">
                {{-- Course Title: outside any box (new format) --}}
                <header class="mb-6">
                    <h1 class="text-xl font-bold text-white uppercase leading-tight">{{ $course->name }}</h1>
                    @if($course->description)
                        <p class="text-sm text-white/70 mt-2">{{ Str::limit($course->description, 200) }}</p>
                    @endif
                </header>

                {{-- Progress Section: transparent with white border --}}
                <section class="pt-4 px-4 pb-4 border-2 border-white rounded-lg" style="background: transparent !important;">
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
                </section>
                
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
                
                {{-- Assignment Details Card --}}
                <div class="bg-[#FFAF35] rounded-lg overflow-hidden">
                    {{-- Header with badge and title --}}
                    <div class="p-4 flex items-center justify-between bg-[#FFAF35]">
                        <div class="flex items-center space-x-3 flex-1">
                            <div class="w-8 h-8 bg-[#FD4047] rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                {{ $assignmentIndex }}
                            </div>
                            <div class="text-white font-semibold text-sm uppercase">
                                {{ $titleText }}
                            </div>
                        </div>
                    </div>
                    
                    {{-- Content area with red background --}}
                    <div class="bg-[#FD4047]">
                        <div class="p-4">
                            <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-4 items-end">
                                {{-- Left side: Table structure - stacked on mobile, side-by-side on desktop --}}
                                <div class="space-y-0 min-w-0">
                                    {{-- Table rows: stack label above value on mobile --}}
                                    <div class="flex flex-col md:grid md:grid-cols-[120px_1fr] border-b border-white/20">
                                        <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Tarefa</div>
                                        <div class="bg-white px-4 py-3 text-gray-900 text-sm break-words">{{ $assignment->title }}</div>
                                    </div>
                                    @if($assignment->description && trim($assignment->description) !== '')
                                        <div class="flex flex-col md:grid md:grid-cols-[120px_1fr] border-b border-white/20">
                                            <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Descrição</div>
                                            <div class="bg-white px-4 py-3">
                                                <div class="text-gray-900 text-sm leading-relaxed break-words">
                                                    {!! nl2br(e($assignment->description)) !!}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="flex flex-col md:grid md:grid-cols-[120px_1fr] border-b border-white/20">
                                        <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Entrega</div>
                                        <div class="bg-white px-4 py-3 text-gray-900 text-sm">
                                            @if($assignment->due_date)
                                                {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d/m/Y') }}
                                            @else
                                                Sem prazo
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:grid md:grid-cols-[120px_1fr] border-b border-white/20">
                                        <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Material</div>
                                        <div class="bg-white px-4 py-3 min-w-0">
                                            @if($assignment->fileAttachments && $assignment->fileAttachments->count() > 0)
                                                <div class="space-y-2">
                                                    @foreach($assignment->fileAttachments as $attachment)
                                                        <div class="flex items-center justify-between gap-3 bg-gray-50 rounded-lg px-3 py-2.5 border border-gray-200 hover:border-[#FFAF35]/50 transition-colors group">
                                                            <div class="flex items-center space-x-2 min-w-0 flex-1">
                                                                @if($attachment->isImage())
                                                                    <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                                    </svg>
                                                                @elseif($attachment->isPdf())
                                                                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                    </svg>
                                                                @elseif($attachment->isExcel())
                                                                    <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"></path>
                                                                    </svg>
                                                                @else
                                                                    <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                    </svg>
                                                                @endif
                                                                <div class="min-w-0">
                                                                    <span class="text-sm text-gray-700 truncate block">{{ $attachment->original_filename }}</span>
                                                                    <span class="text-xs text-gray-500">{{ $attachment->formatted_file_size }}</span>
                                                                </div>
                                                            </div>
                                                            <a href="{{ $attachment->file_url }}" target="_blank" download class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#FFAF35] hover:bg-[#FFAF35]/90 text-white text-sm font-semibold rounded-md transition-colors flex-shrink-0">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                                </svg>
                                                                {{ __('student.download') }}
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="text-gray-900 text-sm">Nenhum arquivo</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:grid md:grid-cols-[120px_1fr] border-b border-white/20">
                                        <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Submissão</div>
                                        <div class="bg-white px-4 py-3 min-w-0">
                                            @if($submission && $submission->submitted_at)
                                                <div class="space-y-3">
                                                    {{-- Status badges --}}
                                                    <div class="space-y-2">
                                                        <div class="bg-gray-200 rounded px-3 py-2 text-gray-700 text-xs">
                                                            Tarefa enviada
                                                        </div>
                                                        @if($submission->grade !== null)
                                                            <div class="bg-green-500/20 border border-green-500/30 rounded px-3 py-2">
                                                                <span class="text-green-300 text-xs">
                                                                    Avaliado
                                                                </span>
                                                            </div>
                                                        @else
                                                            <div class="bg-[#8b6a2e] rounded px-3 py-2">
                                                                <span class="text-yellow-300 text-xs">
                                                                    Enviado e aguardando avaliação
                                                                </span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    {{-- Submission content --}}
                                                    <div class="min-w-0">
                                                        <h5 class="text-xs font-semibold text-gray-700 mb-1">Sua resposta:</h5>
                                                        <div class="bg-gray-50 rounded px-3 py-2 border border-gray-200 min-w-0 overflow-hidden">
                                                            <div class="text-xs text-gray-700 whitespace-pre-wrap break-words">
                                                                {!! nl2br(e($submission->content)) !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    {{-- Attached files --}}
                                                    @if($submission->fileAttachments && $submission->fileAttachments->count() > 0)
                                                        <div>
                                                            <h5 class="text-xs font-semibold text-gray-700 mb-1">Arquivos anexados:</h5>
                                                            <div class="space-y-1">
                                                                @foreach($submission->fileAttachments as $attachment)
                                                                    <div class="flex items-center justify-between gap-3 bg-gray-50 rounded-lg px-3 py-2.5 border border-gray-200">
                                                                        <div class="flex items-center space-x-2 min-w-0 flex-1">
                                                                            @if($attachment->isImage())
                                                                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                                                </svg>
                                                                            @elseif($attachment->isPdf())
                                                                                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                                </svg>
                                                                            @elseif($attachment->isExcel())
                                                                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"></path>
                                                                                </svg>
                                                                            @else
                                                                                <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                                </svg>
                                                                            @endif
                                                                            <div class="min-w-0">
                                                                                <span class="text-sm text-gray-700 truncate block">{{ $attachment->original_filename }}</span>
                                                                                <span class="text-xs text-gray-500">{{ $attachment->formatted_file_size }}</span>
                                                                            </div>
                                                                        </div>
                                                                        <a href="{{ $attachment->file_url }}" target="_blank" download class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#FFAF35] hover:bg-[#FFAF35]/90 text-white text-sm font-semibold rounded-md transition-colors flex-shrink-0">
                                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                                            </svg>
                                                                            {{ __('student.download') }}
                                                                        </a>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                    
                                                    {{-- Grade and feedback --}}
                                                    @if($submission->grade !== null)
                                                        <div>
                                                            <h5 class="text-xs font-semibold text-gray-700 mb-1">Nota e feedback:</h5>
                                                            <div class="bg-green-50 border border-green-200 rounded px-3 py-2">
                                                                <div class="text-xs">
                                                                    <p class="text-green-700 font-semibold">
                                                                        <strong>Nota:</strong> {{ $submission->grade }}/{{ $assignment->max_grade }} ({{ round(($submission->grade / $assignment->max_grade) * 100, 1) }}%)
                                                                    </p>
                                                                    @if($submission->feedback)
                                                                        <p class="text-green-600 mt-1">
                                                                            <strong>Feedback:</strong> {{ $submission->feedback }}
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    
                                                    {{-- Dates --}}
                                                    <div class="text-xs text-gray-500 space-y-0.5">
                                                        <p><strong>Enviado em:</strong> {{ $submission->submitted_at->userFormat('d/m/Y H:i') }}</p>
                                                        @if($submission->graded_at)
                                                            <p><strong>Avaliado em:</strong> {{ $submission->graded_at->userFormat('d/m/Y H:i') }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            @else
                                                <div class="text-gray-900 text-sm">Não enviado</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:grid md:grid-cols-[120px_1fr] border-b border-white/20">
                                        <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Nota</div>
                                        <div class="bg-white px-4 py-3 text-gray-900 text-sm">
                                            @if($submission && $submission->grade !== null)
                                                {{ $submission->grade }}/{{ $assignment->max_grade }}
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:grid md:grid-cols-[120px_1fr]">
                                        <div class="bg-[#FFAF35] px-4 py-3 text-white text-xs font-semibold">Ações</div>
                                        <div class="bg-white px-4 py-3"></div>
                                    </div>
                                </div>
                                
                                {{-- Right side: Action buttons - below table on mobile --}}
                                <div class="flex flex-col gap-2 flex-shrink-0">
                                    <a href="#submission" 
                                       class="inline-flex items-center justify-center px-4 py-2 bg-[#FFAF35] text-white text-xs font-semibold rounded hover:bg-[#FFAF35]/90 transition-colors whitespace-nowrap">
                                        Adicionar Envio
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Submission Section - min-w-0 so form/textarea don't overflow on mobile --}}
                        <div id="submission" class="mt-4 pt-4 border-t border-white/20 min-w-0">
                            @livewire('student.assignment-detail', ['assignment' => $assignment], key('assignment-detail-' . $assignment->id))
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Right Column (2/7 width) - Same sidebar as course front page, transparent --}}
            <div class="lg:col-span-2">
                <div class="rounded-lg p-6 border-2 border-white" style="background: transparent !important;">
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
                    
                    {{-- Navigation Tabs (same as course page) --}}
                    <div class="flex gap-2 mb-4">
                        <a href="{{ route('student.course.view', $course) }}?tab=lessons" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#3a3330] border border-white/10 text-white hover:text-white text-center">
                            Aulas
                        </a>
                        <a href="{{ route('student.course.view', $course) }}?tab=assignments" 
                           class="flex-1 py-2 px-3 text-sm font-semibold rounded-lg transition-all duration-200 bg-[#FFAF35] text-white text-center">
                            Tarefas
                        </a>
                    </div>
                    
                    {{-- Task list: same accordion style as course front page --}}
                    <div class="space-y-4" x-data="{ openId: null }">
                        @forelse($course->assignments->sortBy('order') as $index => $courseAssignment)
                            @php
                                $assignmentSubmission = \App\Models\Submission::where([
                                    'user_id' => $user->id,
                                    'assignment_id' => $courseAssignment->id
                                ])->first();
                                $taskNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                                $moduleOrder = $courseAssignment->lesson?->module ? $courseAssignment->lesson->module->order : null;
                                $headerTitle = $moduleOrder !== null
                                    ? 'Conteúdo do Módulo ' . ($moduleOrder + 1) . ' - Tarefa ' . $taskNumber
                                    : 'Tarefa ' . $taskNumber;
                            @endphp
                            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                                <div class="bg-[#FFAF35] cursor-pointer p-3 flex items-center justify-between gap-2 transition-all"
                                     :class="openId === {{ $courseAssignment->id }} ? 'rounded-t-lg' : 'rounded-lg'"
                                     @click="openId = openId === {{ $courseAssignment->id }} ? null : {{ $courseAssignment->id }}">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-[#FD4047] text-xs font-bold text-[#373435] ring-2 ring-white">{{ $index + 1 }}</span>
                                        <span class="text-xs font-bold text-gray-900 truncate">{{ $headerTitle }}</span>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-900 flex-shrink-0 transition-transform"
                                         :class="openId === {{ $courseAssignment->id }} ? 'rotate-180' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                <div x-show="openId === {{ $courseAssignment->id }}" x-collapse
                                     class="bg-white border-t border-gray-100">
                                    <div class="p-3 space-y-2 text-sm">
                                        <div class="flex justify-between"><span class="font-medium text-gray-700">Tarefa</span><span class="text-gray-900 truncate ml-2">{{ $courseAssignment->title }}</span></div>
                                        <div class="flex justify-between"><span class="font-medium text-gray-700">Entrega</span><span class="text-gray-900">{{ $courseAssignment->due_date ? $courseAssignment->due_date->locale('pt_BR')->translatedFormat('d/m/Y') : '—' }}</span></div>
                                        <div class="flex justify-between"><span class="font-medium text-gray-700">Submissão</span><span class="text-gray-900">{{ $assignmentSubmission ? ($assignmentSubmission->submitted_at?->locale('pt_BR')->translatedFormat('d/m/Y H:i') ?? 'Enviado') : 'Não enviado' }}</span></div>
                                        <div class="flex justify-between"><span class="font-medium text-gray-700">Nota</span><span class="text-gray-900">{{ $assignmentSubmission && $assignmentSubmission->grade !== null ? $assignmentSubmission->grade : '—' }}</span></div>
                                        <div class="flex flex-wrap gap-2 pt-2">
                                            <a href="{{ route('student.assignment.view', $courseAssignment->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wide bg-[#FFAF35] text-gray-900 border border-gray-900/20">Material</a>
                                            <a href="{{ route('student.assignment.view', $courseAssignment->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wide bg-white text-gray-900 border-2 border-[#FFAF35] hover:bg-[#FFAF35]/10">Adicionar envio</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-[#3a3330] border border-white/10 rounded-lg p-4 text-center">
                                <p class="text-sm text-white/70">Nenhuma tarefa disponível.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.student-dashboard>
