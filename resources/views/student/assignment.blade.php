<x-layouts.app :title="__('student.assignment') . ': ' . $assignment->title">
    <div class="min-h-screen bg-white">
        <!-- Assignment Header -->
        <div class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('student.course.view', $assignment->course->id) }}" 
                               class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                            </a>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">{{ $assignment->title }}</h1>
                                <p class="text-gray-600">{{ $assignment->course->name }} - {{ __('student.assignment') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <div class="text-sm text-gray-500">{{ __('student.course') }}</div>
                                <div class="text-lg font-semibold text-blue-600">{{ $assignment->course->name }}</div>
                            </div>
                            @if($assignment->due_date)
                                <div class="text-right">
                                    <div class="text-sm text-gray-500">{{ __('student.due_date') }}</div>
                                    <div class="text-lg font-semibold text-red-600">{{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Breadcrumb Navigation -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <div>
                            <a href="{{ route('student.dashboard') }}" class="text-gray-400 hover:text-gray-500">
                                <svg class="flex-shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                </svg>
                                <span class="sr-only">{{ __('student.dashboard') }}</span>
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                            <a href="{{ route('student.course.view', $assignment->course->id) }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">
                                {{ $assignment->course->name }}
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="ml-4 text-sm font-medium text-gray-500">{{ $assignment->title }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Course Content with Sidebar -->
        <div class="max-w-full mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-8 gap-8">
                <!-- Main Content Area (Assignment Details) on the left -->
                <div class="lg:col-span-6 order-2 lg:order-1">
                    @livewire('student.assignment-detail', ['assignment' => $assignment])
                </div>

                <!-- Sidebar - Course Navigation on the right -->
                <div class="lg:col-span-2 order-1 lg:order-2">
                    <div class="bg-white rounded-lg shadow-sm border p-3 h-fit">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">{{ __('student.course_content') }}</h3>
                        
                        <!-- Professor Information -->
                        <div class="mb-4 pb-4 border-b border-gray-200">
                            <h4 class="text-xs font-medium text-gray-900 mb-2">{{ __('student.course_instructor') }}</h4>
                            @if($assignment->course->isModular())
                                <!-- Modular Course - Show all professors -->
                                <div class="space-y-2">
                                    @foreach($assignment->course->professors as $professor)
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs font-medium text-gray-600">
                                                {{ substr($professor->name, 0, 1) }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-xs font-medium text-gray-900 truncate">{{ $professor->name }}</div>
                                                <div class="text-xs text-gray-500 truncate">{{ $professor->email }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <!-- Single Course - Show main professor -->
                                @if($assignment->course->professors->count() > 0)
                                    @php $mainProfessor = $assignment->course->professors->first(); @endphp
                                    <div class="flex items-center space-x-2">
                                        <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs font-medium text-gray-600">
                                            {{ substr($mainProfessor->name, 0, 1) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-medium text-gray-900 truncate">{{ $mainProfessor->name }}</div>
                                            <div class="text-xs text-gray-500 truncate">{{ $mainProfessor->email }}</div>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500">{{ __('student.no_instructor_assigned') }}</div>
                                @endif
                            @endif
                        </div>
                        
                        <!-- Navigation Tabs -->
                        <div class="flex space-x-1 mb-3 bg-gray-100 rounded-lg p-1">
                            <a href="{{ route('student.course.view', $assignment->course->id) }}?tab=lessons" 
                               class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 text-gray-600 hover:text-gray-900">
                                {{ __('student.lessons') }}
                            </a>
                            <a href="{{ route('student.course.view', $assignment->course->id) }}?tab=assignments" 
                               class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 bg-white text-blue-600 shadow-sm">
                                {{ __('student.assignments') }}
                            </a>
                        </div>

                        <!-- Lessons List (supports modular grouping) -->
                        @if($assignment->course->isModular())
                            <div class="space-y-2" x-data="{ open: {} }">
                                @foreach($assignment->course->modules->sortBy('order') as $mod)
                                    @php
                                        $total = $mod->lessons->count();
                                        $done = $mod->lessons->filter(function($l){
                                            $p = \App\Models\LessonProgress::where(['user_id'=>auth()->id(),'lesson_id'=>$l->id])->first();
                                            return $p && $p->is_completed;
                                        })->count();
                                        $pct = $total > 0 ? round(($done/$total)*100) : 0;
                                    @endphp
                                    <div class="border rounded-lg">
                                        <button class="w-full flex items-center justify-between px-3 py-2 text-left" @click="open['m{{ $mod->id }}'] = !open['m{{ $mod->id }}']">
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">{{ $mod->title }}</div>
                                                <div class="text-xs text-gray-500 mt-1">{{ $pct }}%</div>
                                                @if($mod->primaryProfessor)
                                                    <div class="text-xs text-blue-600 mt-1">{{ __('student.instructor') }}: {{ $mod->primaryProfessor->name }}</div>
                                                @endif
                                            </div>
                                            <svg class="w-4 h-4 text-gray-400" :class="open['m{{ $mod->id }}'] ? 'transform rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </button>
                                        <div class="px-2 pb-2 space-y-1" x-show="open['m{{ $mod->id }}']" x-collapse>
                                            @foreach($mod->lessons->sortBy('order') as $lesson)
                                                <a href="{{ route('student.lesson.view', $lesson->id) }}" 
                                                   class="w-full text-left p-3 rounded-lg border transition-colors duration-150 border-gray-200 hover:border-gray-300 hover:bg-gray-50 block group">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex-1 min-w-0">
                                                            <div class="flex items-center space-x-2">
                                                                <span class="text-sm font-medium text-gray-900">{{ $lesson->order }}.</span>
                                                                <span class="text-sm font-medium text-gray-900 truncate">{{ $lesson->title }}</span>
                                                            </div>
                                                            @if($lesson->duration_minutes)
                                                                <p class="text-xs text-gray-500 mt-1">{{ $lesson->duration_minutes }} {{ __('student.min') }}</p>
                                                            @endif
                                                        </div>
                                                        <div class="flex items-center space-x-2">
                                                            @php
                                                                $progress = \App\Models\LessonProgress::where([
                                                                    'user_id' => auth()->id(),
                                                                    'lesson_id' => $lesson->id
                                                                ])->first();
                                                            @endphp
                                                            @if($progress && $progress->is_completed)
                                                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                </svg>
                                                            @endif
                                                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <!-- Single Course Lessons -->
                            <div class="space-y-1">
                                @foreach($assignment->course->lessons->sortBy('order') as $lesson)
                                    <a href="{{ route('student.lesson.view', $lesson->id) }}" 
                                       class="w-full text-left p-3 rounded-lg border transition-colors duration-150 border-gray-200 hover:border-gray-300 hover:bg-gray-50 block group">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-sm font-medium text-gray-900">{{ $lesson->order }}.</span>
                                                    <span class="text-sm font-medium text-gray-900 truncate">{{ $lesson->title }}</span>
                                                </div>
                                                @if($lesson->duration_minutes)
                                                    <p class="text-xs text-gray-500 mt-1">{{ $lesson->duration_minutes }} {{ __('student.min') }}</p>
                                                @endif
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                @php
                                                    $progress = \App\Models\LessonProgress::where([
                                                        'user_id' => auth()->id(),
                                                        'lesson_id' => $lesson->id
                                                    ])->first();
                                                @endphp
                                                @if($progress && $progress->is_completed)
                                                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                    </svg>
                                                @endif
                                                <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <!-- Assignments List -->
                        <div class="mt-3">
                            <h4 class="text-xs font-medium text-gray-900 mb-2">{{ __('student.assignments') }}</h4>
                            <div class="space-y-1">
                                @foreach($assignment->course->assignments as $courseAssignment)
                                    <a href="{{ route('student.assignment.view', $courseAssignment->id) }}" 
                                       class="w-full text-left p-3 rounded-lg border transition-colors duration-150 {{ $courseAssignment->id === $assignment->id ? 'border-blue-300 bg-blue-50' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }} block group">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-medium text-gray-900 truncate">{{ $courseAssignment->title }}</div>
                                                @if($courseAssignment->due_date)
                                                    <p class="text-xs text-gray-500 mt-1">{{ __('student.due') }}: {{ $courseAssignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</p>
                                                @endif
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                @php
                                                    $submission = \App\Models\Submission::where([
                                                        'user_id' => auth()->id(),
                                                        'assignment_id' => $courseAssignment->id
                                                    ])->first();
                                                    $status = $submission ? ($submission->grade !== null ? 'graded' : 'submitted') : 'not_started';
                                                @endphp
                                                @if($status === 'graded')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        {{ __('student.graded') }}
                                                    </span>
                                                @elseif($status === 'submitted')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        {{ __('student.submitted') }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        {{ __('student.not_started') }}
                                                    </span>
                                                @endif
                                                @if($courseAssignment->id === $assignment->id)
                                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                    </svg>
                                                @else
                                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
