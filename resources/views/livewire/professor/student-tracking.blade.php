@if($showStudentDetail && $selectedStudent && $selectedCourse)
    <!-- Student Detail View -->
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <button wire:click="backToStudents" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $selectedStudent->name }}</h1>
                    </div>
                    <p class="text-gray-600">{{ $selectedStudent->email }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ __('professor.course') }}: {{ $selectedCourse->name }}</p>
                </div>
                <button wire:click="backToStudents" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    {{ __('professor.back_to_students') }}
                </button>
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session()->has('message'))
            <flux:callout variant="success" icon="check-circle">
                <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
                <flux:callout.text>{{ session('message') }}</flux:callout.text>
            </flux:callout>
        @endif

        @if(session()->has('error'))
            <flux:callout variant="danger" icon="x-circle">
                <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
                <flux:callout.text>{{ session('error') }}</flux:callout.text>
            </flux:callout>
        @endif

        <!-- Student Progress Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ $this->getStudentCourseProgress($selectedStudent->id) }}%</div>
                    <div class="text-sm text-gray-600">{{ __('professor.course_progress') }}</div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-600">{{ $this->getStudentAssignmentCompletion($selectedStudent->id) }}%</div>
                    <div class="text-sm text-gray-600">{{ __('professor.assignment_completion') }}</div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center">
                    @if($this->getStudentAverageGrade($selectedStudent->id))
                        <div class="text-2xl font-bold text-purple-600">{{ $this->getStudentAverageGrade($selectedStudent->id) }}%</div>
                        <div class="text-sm text-gray-600">{{ __('professor.average_grade') }}</div>
                    @else
                        <div class="text-2xl font-bold text-gray-400">-</div>
                        <div class="text-sm text-gray-600">{{ __('professor.no_grades_yet') }}</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Lesson Progress -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.lesson_progress') }}</h3>
            </div>
            <div class="p-6">
                @if($selectedCourse->lessons->count() > 0)
                    <div class="space-y-4">
                        @foreach($selectedCourse->lessons as $lesson)
                            @php
                                $progress = $selectedStudent->lessonProgress()->where('lesson_id', $lesson->id)->first();
                                $isCompleted = $progress ? $progress->is_completed : false;
                                $watchTime = $progress ? $progress->watch_time_seconds : 0;
                            @endphp
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h4 class="font-medium text-gray-900">{{ $lesson->title }}</h4>
                                        @if($isCompleted)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ __('professor.completed') }}
                                            </span>
                                        @elseif($watchTime > 0)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ __('professor.in_progress') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ __('professor.not_started') }}
                                            </span>
                                        @endif
                                    </div>
                                    @if($lesson->duration_minutes)
                                        <div class="text-sm text-gray-500">
                                            {{ __('professor.duration') }}: {{ $lesson->formatted_duration }}
                                            @if($watchTime > 0)
                                                • {{ __('professor.watched') }}: {{ gmdate('H:i:s', $watchTime) }}
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <div class="text-right">
                                    @if($progress && $progress->last_accessed_at)
                                        <div class="text-xs text-gray-500">
                                            {{ __('professor.last_accessed') }}: {{ $progress->last_accessed_at->diffForHumans() }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">{{ __('professor.no_lessons_available') }}</div>
                @endif
            </div>
        </div>

        <!-- Assignment Submissions -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.assignment_submissions') }}</h3>
            </div>
            <div class="p-6">
                @if($selectedCourse->assignments->count() > 0)
                    <div class="space-y-4">
                        @foreach($selectedCourse->assignments as $assignment)
                            @php
                                $isAuthorized = $selectedCourse->isModular() 
                                    ? ($assignment->lesson && in_array($assignment->lesson->module_id, $accessibleModuleIds, true))
                                    : true;
                            @endphp
                            @php
                                $submission = $selectedStudent->submissions()->where('assignment_id', $assignment->id)->first();
                            @endphp
                            <div class="border border-gray-200 rounded-lg p-4 {{ !$isAuthorized ? 'bg-gray-50' : '' }}">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h5 class="font-medium text-gray-900">{{ $assignment->title }}</h5>
                                            @if(!$isAuthorized)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                    {{ __('professor.read_only') }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">{{ $assignment->description }}</p>
                                        @if($assignment->due_date)
                                            <p class="text-sm text-gray-500 mt-1">
                                                {{ __('professor.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}
                                                @if($assignment->isOverdueInStudentContext($submission))
                                                    <span class="text-red-600 font-medium">({{ __('professor.overdue') }})</span>
                                                @endif
                                            </p>
                                        @endif
                                        <p class="text-sm text-gray-500 mt-1">{{ __('professor.max_grade') }}: {{ $assignment->max_grade }}</p>
                                    </div>
                                    <div class="text-right">
                                        @if($submission)
                                            @if($submission->isGraded())
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    {{ $submission->grade }}/{{ $assignment->max_grade }}
                                                </span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    {{ __('professor.submitted') }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                {{ __('professor.not_submitted') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($submission)
                                    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                                        <h6 class="font-medium text-gray-900 mb-2">{{ __('professor.student_answer') }}:</h6>
                                        <div class="prose max-w-none text-sm text-gray-700">
                                            {!! nl2br(e($submission->content)) !!}
                                        </div>
                                        <div class="mt-3 text-xs text-gray-500">
                                            {{ __('professor.submitted_at') }}: {{ $submission->submitted_at?->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}
                                        </div>
                                    </div>
                                    
                                    @if($submission->isGraded())
                                        <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <span class="font-medium text-green-900">{{ __('professor.grade') }}: {{ $submission->grade }}/{{ $assignment->max_grade }}</span>
                                                    <span class="text-green-600 ml-2">({{ $submission->grade_percentage }}% - {{ $submission->grade_letter }})</span>
                                                </div>
                                                @if($isAuthorized)
                                                    <button wire:click="showGrading({{ $submission->id }})" class="text-green-600 hover:text-green-800 text-sm cursor-pointer">
                                                        {{ __('professor.edit_grade') }}
                                                    </button>
                                                @endif
                                            </div>
                                            @if($submission->feedback)
                                                <div class="mt-2 text-sm text-green-700">
                                                    <strong>{{ __('professor.feedback') }}:</strong> {{ $submission->feedback }}
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        @if($isAuthorized)
                                            <div class="mt-3">
                                                <button wire:click="showGrading({{ $submission->id }})" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">
                                                    {{ __('professor.grade_submission') }}
                                                </button>
                                            </div>
                                        @else
                                            <div class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                                <div class="text-sm text-gray-600">
                                                    {{ __('professor.submission_pending_grading') }}
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">{{ __('professor.no_assignments_available') }}</div>
                @endif
            </div>
        </div>
    </div>

@elseif($selectedCourse)
    <!-- Course Students View -->
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <button wire:click="backToCourses" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $selectedCourse->name }}</h1>
                    </div>
                    <p class="text-gray-600">{{ $selectedCourse->description ?: __('professor.no_description') }}</p>
                    <div class="flex items-center mt-3 text-sm text-gray-500">
                        <span>{{ __('professor.students') }}: {{ $selectedCourse->students_count }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ __('professor.lessons') }}: {{ $selectedCourse->lessons_count }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ __('professor.assignments') }}: {{ $selectedCourse->assignments_count }}</span>
                    </div>
                </div>
                <button wire:click="backToCourses" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    {{ __('professor.back_to_courses') }}
                </button>
            </div>
        </div>

        <!-- Controls -->
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            <!-- Search -->
            <div class="max-w-md">
                <input wire:model.live="search" placeholder="{{ __('professor.search_students') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-gray-900" />
            </div>
            
            <!-- View Mode Toggle -->
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600">{{ __('professor.view_mode') }}:</span>
                <div class="flex bg-gray-100 rounded-lg p-1">
                    <button wire:click="setViewMode('summary')" 
                            class="px-3 py-1 text-xs rounded-md transition-colors {{ $viewMode === 'summary' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        {{ __('professor.summary') }}
                    </button>
                    <button wire:click="setViewMode('table')" 
                            class="px-3 py-1 text-xs rounded-md transition-colors {{ $viewMode === 'table' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        {{ __('professor.table') }}
                    </button>
                    <button wire:click="setViewMode('cards')" 
                            class="px-3 py-1 text-xs rounded-md transition-colors {{ $viewMode === 'cards' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        {{ __('professor.cards') }}
                    </button>
                </div>
            </div>
        </div>

        @if($viewMode === 'summary')
            <!-- Summary Dashboard -->
            <div class="space-y-6">
                <!-- Key Metrics -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $summaryStats['total_students'] }}</div>
                            <div class="text-sm text-gray-600">{{ __('professor.total_students') }}</div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $summaryStats['average_progress'] }}%</div>
                            <div class="text-sm text-gray-600">{{ __('professor.avg_progress') }}</div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600">{{ $summaryStats['students_at_risk'] }}</div>
                            <div class="text-sm text-gray-600">{{ __('professor.students_at_risk') }}</div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-red-600">{{ $summaryStats['pending_grades'] }}</div>
                            <div class="text-sm text-gray-600">{{ __('professor.pending_grades') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Performance Overview -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.performance_overview') }}</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ __('professor.top_performers') }}</span>
                                <span class="font-semibold text-green-600">{{ $summaryStats['top_performers'] }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ __('professor.avg_assignment_completion') }}</span>
                                <span class="font-semibold text-blue-600">{{ $summaryStats['average_assignment_completion'] }}%</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ __('professor.total_submissions') }}</span>
                                <span class="font-semibold text-gray-900">{{ $summaryStats['total_submissions'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.quick_actions') }}</h3>
                        <div class="space-y-2">
                            <button wire:click="setViewMode('table')" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">
                                📊 {{ __('professor.view_detailed_table') }}
                            </button>
                            <button wire:click="setViewMode('cards')" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">
                                👥 {{ __('professor.view_student_cards') }}
                            </button>
                            <button class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">
                                📥 {{ __('professor.export_student_data') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        @elseif($viewMode === 'table')
            <!-- Compact Table View -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.student') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.email') }}</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.progress') }}</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.assignments') }}</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.status') }}</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($students as $student)
                                @php
                                    $progress = $this->getStudentCourseProgress($student->id);
                                    $assignmentCompletion = $this->getStudentAssignmentCompletion($student->id);
                                    $status = $progress >= 80 ? 'excellent' : ($progress >= 50 ? 'good' : ($progress >= 30 ? 'needs_improvement' : 'at_risk'));
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8">
                                                <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center text-xs font-medium text-gray-700">
                                                    {{ substr($student->name, 0, 2) }}
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $student->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">{{ $progress }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $assignmentCompletion }}%"></div>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">{{ $assignmentCompletion }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($status === 'excellent')
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('professor.excellent') }}</span>
                                        @elseif($status === 'good')
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('professor.good') }}</span>
                                        @elseif($status === 'needs_improvement')
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('professor.needs_improvement') }}</span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('professor.at_risk') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <button wire:click="selectStudent({{ $student->id }})" class="text-blue-600 hover:text-blue-900">
                                            {{ __('professor.view_details') }}
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">{{ __('professor.no_students_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @else
            <!-- Cards View (Original) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($students as $student)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow cursor-pointer" 
                     wire:click="selectStudent({{ $student->id }})">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $student->name }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ $student->email }}</p>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-4 text-sm text-gray-500 mb-4">
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $this->getStudentCourseProgress($student->id) }}%</div>
                            <div>{{ __('professor.progress') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $this->getStudentAssignmentCompletion($student->id) }}%</div>
                            <div>{{ __('professor.assignments') }}</div>
                        </div>
                        <div class="text-center">
                            @if($this->getStudentAverageGrade($student->id))
                                <div class="font-semibold text-gray-900">{{ $this->getStudentAverageGrade($student->id) }}%</div>
                                <div>{{ __('professor.average') }}</div>
                            @else
                                <div class="font-semibold text-gray-400">-</div>
                                <div>{{ __('professor.no_grades') }}</div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-200">
                        <div class="text-xs text-gray-500">
                            {{ __('professor.click_to_view_details') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-500">{{ __('professor.no_students_found') }}</div>
                </div>
            @endforelse
            </div>
        @endif
        
        <!-- Pagination (for table and cards views) -->
        @if($viewMode !== 'summary')
            @include('livewire.partials.compact-pagination', [
                'paginator' => $students,
                'pageName' => $students->getPageName(),
            ])
        @endif
    </div>

@else
    <!-- Course Selection View -->
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('professor.student_tracking') }}</h1>
            <p class="text-gray-600 mt-2">{{ __('professor.select_course_to_track') }}</p>
        </div>

        <!-- Search -->
        <div class="max-w-md">
            <input wire:model.live="search" placeholder="{{ __('professor.search_courses') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
        </div>

        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($courses as $course)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow cursor-pointer" 
                     wire:click="selectCourse({{ $course->id }})">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ $course->description ?: __('professor.no_description') }}</p>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-4 text-sm text-gray-500">
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $course->lessons_count }}</div>
                            <div>{{ __('professor.lessons') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $course->assignments_count }}</div>
                            <div>{{ __('professor.assignments') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $course->students_count }}</div>
                            <div>{{ __('professor.students') }}</div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="text-xs text-gray-500">
                            {{ __('professor.click_to_track_students') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-500">{{ __('professor.no_courses_found') }}</div>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @include('livewire.partials.compact-pagination', [
            'paginator' => $courses,
            'pageName' => $courses->getPageName(),
        ])
    </div>
@endif

<!-- Grading Modal -->
@if($showGradingModal && $selectedSubmission)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-50" style="background-color: rgba(0, 0, 0, 0.5);" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('professor.grade_assignment') }}</h3>
                    <button wire:click="closeGradingModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.student') }}</label>
                        <div class="text-sm text-gray-900">{{ $selectedSubmission->student->name }}</div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.assignment') }}</label>
                        <div class="text-sm text-gray-900">{{ $selectedSubmission->assignment->title }}</div>
                    </div>
                    
                    <div>
                        <label for="grade" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.grade') }} ({{ __('professor.max') }}: {{ $selectedSubmission->assignment->max_grade }})</label>
                        <input 
                            wire:model="grade" 
                            type="number" 
                            id="grade" 
                            min="0" 
                            max="{{ $selectedSubmission->assignment->max_grade }}" 
                            step="0.1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isGrading) disabled @endif
                        />
                        @error('grade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="feedback" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.feedback') }} ({{ __('professor.optional') }})</label>
                        <textarea 
                            wire:model="feedback" 
                            id="feedback" 
                            rows="3" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isGrading) disabled @endif
                        ></textarea>
                        @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button 
                        wire:click="closeGradingModal" 
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                        @if($isGrading) disabled @endif
                    >
                        {{ __('professor.cancel') }}
                    </button>
                    
                    <x-loading-button 
                        wire:click="saveGrade"
                        :loading="$isGrading"
                        loading-text="{{ __('professor.saving') }}..."
                        variant="primary"
                    >
                        {{ __('professor.save_grade') }}
                    </x-loading-button>
                </div>
            </div>
        </div>
    </div>
@endif
