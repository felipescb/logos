<div class="space-y-6">
    <!-- Course Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-4">
            <div class="flex items-start space-x-4">
                <!-- Course Image -->
                <div class="flex-shrink-0">
                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}" 
                         class="course-image-detail">
                </div>
                
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $course->name }}</h1>
                    <p class="text-gray-600 mt-2">{{ $course->description ?: 'No description available' }}</p>
                    <div class="flex items-center mt-3 text-sm text-gray-500">
                        <span>Students: {{ $stats['students_count'] }}</span>
                        <span class="mx-2">•</span>
                        <span>Lessons: {{ $stats['lessons_count'] }}</span>
                        <span class="mx-2">•</span>
                        <span>Assignments: {{ $stats['assignments_count'] }}</span>
                        @if($stats['total_duration'] > 0)
                            <span class="mx-2">•</span>
                            <span>Duration: {{ $stats['formatted_total_duration'] }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('professor.dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                {{ __('professor.back_to_courses') }}
            </a>
        </div>
    </div>

    <!-- Management Actions -->
    <div class="flex space-x-4">
        <x-loading-button 
            wire:click="showCreateLesson"
            :loading="$isSavingLesson"
            loading-text="{{ __('professor.creating') }}..."
            variant="success"
        >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ __('professor.add_lesson') }}
        </x-loading-button>
        
        <x-loading-button 
            wire:click="showCreateAssignment"
            :loading="$isSavingAssignment"
            loading-text="{{ __('professor.creating') }}..."
            variant="primary"
        >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ __('professor.add_assignment') }}
        </x-loading-button>
        
        <a href="{{ route('professor.course.students', $course) }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md flex items-center transition-colors duration-150">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            {{ __('professor.track_students') }}
        </a>
    </div>

    <!-- Success Message -->
    @if(session()->has('message'))
        <x-flash-message type="success">
            {{ session('message') }}
        </x-flash-message>
    @endif

    <!-- Error Message -->
    @if(session()->has('error'))
        <x-flash-message type="error">
            {{ session('error') }}
        </x-flash-message>
    @endif

    <!-- Navigation Tabs -->
    <div class="bg-white rounded-lg shadow">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                <button wire:click="setActiveTab('overview')" 
                        class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ __('professor.overview') }}
                </button>
                <button wire:click="setActiveTab('lessons')" 
                        class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'lessons' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ __('professor.lessons') }} ({{ $stats['lessons_count'] }})
                </button>
                <button wire:click="setActiveTab('assignments')" 
                        class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'assignments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ __('professor.assignments') }} ({{ $stats['assignments_count'] }})
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            @if($activeTab === 'overview')
                <!-- Overview Tab -->
                <div class="space-y-6">
                    <!-- Course Progress Overview -->
                    @if($stats['students_count'] > 0)
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.student_progress_overview') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ $stats['students_count'] }}</div>
                                    <div class="text-sm text-gray-600">{{ __('professor.total_students') }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">{{ $stats['lessons_count'] }}</div>
                                    <div class="text-sm text-gray-600">{{ __('professor.total_lessons') }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-purple-600">{{ $stats['assignments_count'] }}</div>
                                    <div class="text-sm text-gray-600">{{ __('professor.total_assignments') }}</div>
                                </div>
                            </div>
                            
                            @if($stats['lessons_count'] > 0)
                                <div class="mt-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-3">{{ __('professor.lesson_completion_rates') }}</h4>
                                    <div class="space-y-3">
                                        @foreach($course->lessons as $lesson)
                                            <div class="flex items-center justify-between">
                                                <div class="flex-1">
                                                    <div class="text-sm font-medium text-gray-900">{{ $lesson->title }}</div>
                                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $lesson->completion_rate }}%"></div>
                                                    </div>
                                                </div>
                                                <div class="ml-4 text-sm text-gray-600">
                                                    {{ $lesson->completion_rate }}%
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Professor Information -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.course_professors') }}</h3>
                        <div class="flex items-center space-x-4">
                            @foreach($course->professors as $professor)
                                <div class="flex items-center space-x-3">
                                    <x-avatar :user="$professor" size="lg" />
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $professor->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $professor->email }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.quick_actions') }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <button wire:click="showCreateLesson" class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-green-400 hover:bg-green-50 transition-colors duration-150 text-center cursor-pointer">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <div class="text-sm font-medium text-gray-900">{{ __('professor.create_new_lesson') }}</div>
                                <div class="text-xs text-gray-500 mt-1">Add content, videos, and learning objectives</div>
                            </button>
                            <button wire:click="showCreateAssignment" class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition-colors duration-150 text-center cursor-pointer">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div class="text-sm font-medium text-gray-900">{{ __('professor.create_new_assignment') }}</div>
                                <div class="text-xs text-gray-500 mt-1">Set tasks, due dates, and grading criteria</div>
                            </button>
                        </div>
                    </div>
                </div>

            @elseif($activeTab === 'lessons')
                <!-- Lessons Tab -->
                <div class="space-y-6">
                    @if($stats['lessons_count'] > 0)
                        @foreach($course->lessons as $lesson)
                            <div class="bg-white border border-gray-200 rounded-lg">
                                <div class="p-6 border-b border-gray-200">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-xl font-semibold text-gray-900">{{ $lesson->title }}</h3>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    Lesson {{ $lesson->order }}
                                                </span>
                                                @if($lesson->hasVideo())
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M2 6a2 2 0 012-2h6l2 2h6a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                                        </svg>
                                                        Video
                                                    </span>
                                                @endif
                                                @if($lesson->duration_minutes)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        {{ $lesson->formatted_duration }}
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            @if($lesson->learning_objectives)
                                                <div class="mb-3">
                                                    <h4 class="text-sm font-medium text-gray-700 mb-1">Learning Objectives:</h4>
                                                    <p class="text-sm text-gray-600">{{ $lesson->learning_objectives }}</p>
                                                </div>
                                            @endif
                                            
                                            <div class="prose max-w-none text-gray-700 text-sm">
                                                {{ Str::limit($lesson->content, 200) }}
                                            </div>
                                        </div>
                                        <div class="flex space-x-2 ml-4">
                                                                                         <button wire:click="showEditLesson({{ $lesson->id }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-md hover:bg-blue-50 transition-colors duration-150 cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                                                                         <button wire:click="deleteLesson({{ $lesson->id }})" 
                                                     onclick="return confirm('Are you sure you want to delete this lesson? This action cannot be undone.')"
                                                     class="text-red-600 hover:text-red-900 p-2 rounded-md hover:bg-red-50 transition-colors duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                                     @if($isDeletingLesson && $deletingLessonId === $lesson->id) disabled @endif
                                                >
                                                    @if($isDeletingLesson && $deletingLessonId === $lesson->id)
                                                        <x-loading-spinner size="sm" color="red" />
                                                    @else
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    @endif
                                                </button>
                                        </div>
                                    </div>
                                </div>
                                
                                @if($lesson->assignments->count() > 0)
                                    <div class="p-6 bg-gray-50">
                                        <h4 class="text-lg font-medium text-gray-900 mb-4">Assignments for this Lesson</h4>
                                        <div class="space-y-3">
                                            @foreach($lesson->assignments as $assignment)
                                                <div class="bg-white border border-gray-200 rounded-lg p-4">
                                                    <div class="flex justify-between items-start">
                                                        <div>
                                                            <h5 class="font-medium text-gray-900">{{ $assignment->title }}</h5>
                                                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($assignment->description, 100) }}</p>
                                                            @if($assignment->due_date)
                                                                <p class="text-sm text-gray-500 mt-1">
                                                                    Due: {{ $assignment->due_date->format('M d, Y') }}
                                                                    @if($assignment->isOverdue())
                                                                        <span class="text-red-600 font-medium">(Overdue)</span>
                                                                    @endif
                                                                </p>
                                                            @endif
                                                            <p class="text-sm text-gray-500 mt-1">Max Grade: {{ $assignment->max_grade }}</p>
                                                        </div>
                                                        <div class="flex space-x-2">
                                                            <button wire:click="showEditAssignment({{ $assignment->id }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-md hover:bg-blue-50 transition-colors duration-150 cursor-pointer">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                                </svg>
                                                            </button>
                                                            <button wire:click="deleteAssignment({{ $assignment->id }})" 
                                                                    onclick="return confirm('Are you sure you want to delete this assignment? This action cannot be undone.')"
                                                                    class="text-red-600 hover:text-red-900 p-2 rounded-md hover:bg-red-50 transition-colors duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                                                    @if($isDeletingAssignment && $deletingAssignmentId === $assignment->id) disabled @endif
                                                                >
                                                                    @if($isDeletingAssignment && $deletingAssignmentId === $assignment->id)
                                                                        <x-loading-spinner size="sm" color="red" />
                                                                    @else
                                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                        </svg>
                                                                    @endif
                                                                </button>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Submissions Summary -->
                                                    @if($assignment->submissions->count() > 0)
                                                        <div class="mt-4 pt-4 border-t border-gray-200">
                                                            <h6 class="font-medium text-gray-900 mb-2">Submissions ({{ $assignment->submitted_count }}/{{ $assignment->enrolled_count }})</h6>
                                                            <div class="grid grid-cols-3 gap-4 text-sm">
                                                                <div class="text-center">
                                                                    <div class="font-semibold text-blue-600">{{ $assignment->submissions->where('grade', '!=', null)->count() }}</div>
                                                                    <div class="text-gray-500">Graded</div>
                                                                </div>
                                                                <div class="text-center">
                                                                    <div class="font-semibold text-yellow-600">{{ $assignment->submissions->where('grade', null)->count() }}</div>
                                                                    <div class="text-gray-500">Pending</div>
                                                                </div>
                                                                <div class="text-center">
                                                                    <div class="font-semibold text-gray-600">{{ $stats['students_count'] - $assignment->submissions->count() }}</div>
                                                                    <div class="text-gray-500">Not Submitted</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No lessons available</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating your first lesson.</p>
                            <div class="mt-6">
                                <x-loading-button 
                                    wire:click="showCreateLesson"
                                    :loading="$isSavingLesson"
                                    loading-text="Creating..."
                                    variant="success"
                                >
                                    Create Your First Lesson
                                </x-loading-button>
                            </div>
                        </div>
                    @endif
                </div>

            @elseif($activeTab === 'assignments')
                <!-- Assignments Tab -->
                <div class="space-y-6">
                    @if($stats['assignments_count'] > 0)
                        @foreach($course->assignments as $assignment)
                            <div class="bg-white border border-gray-200 rounded-lg">
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex-1">
                                            <h3 class="text-xl font-semibold text-gray-900">{{ $assignment->title }}</h3>
                                            @if($assignment->lesson)
                                                <p class="text-sm text-gray-500 mt-1">Lesson: {{ $assignment->lesson->title }}</p>
                                            @endif
                                            <p class="text-gray-600 mt-2">{{ Str::limit($assignment->description, 200) }}</p>
                                            <div class="flex items-center space-x-4 mt-3 text-sm text-gray-500">
                                                @if($assignment->due_date)
                                                    <span>Due: {{ $assignment->due_date->format('M d, Y') }}</span>
                                                @endif
                                                <span>Max Grade: {{ $assignment->max_grade }}</span>
                                                <span>Submissions: {{ $assignment->submissions->count() }}/{{ $stats['students_count'] }}</span>
                                            </div>
                                        </div>
                                                                                 <div class="flex space-x-2 ml-4">
                                             <button wire:click="showAssignmentFiles({{ $assignment->id }})" 
                                                     class="text-green-600 hover:text-green-900 p-2 rounded-md hover:bg-green-50 transition-colors duration-150 cursor-pointer"
                                                     title="Manage Files">
                                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a2 2 0 11-2.828-2.828l6.586-6.586A6 6 0 0121.172 7z"></path>
                                                 </svg>
                                             </button>
                                             <button wire:click="showBulkGrading({{ $assignment->id }})" 
                                                     class="{{ $assignment->submissions->count() > 0 ? 'text-purple-600 hover:text-purple-900 hover:bg-purple-50' : 'text-gray-400 cursor-not-allowed' }} p-2 rounded-md transition-colors duration-150" 
                                                     title="{{ $assignment->submissions->count() > 0 ? 'Bulk Grade' : 'No submissions to grade' }}"
                                                     {{ $assignment->submissions->count() == 0 ? 'disabled' : '' }}>
                                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 00-2 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                 </svg>
                                             </button>
                                             <button wire:click="showEditAssignment({{ $assignment->id }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-md hover:bg-blue-50 transition-colors duration-150 cursor-pointer">
                                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                 </svg>
                                             </button>
                                             <button wire:click="deleteAssignment({{ $assignment->id }})" 
                                                     onclick="return confirm('Are you sure you want to delete this assignment? This action cannot be undone.')"
                                                     class="text-red-600 hover:text-red-900 p-2 rounded-md hover:bg-red-50 transition-colors duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                                     @if($isDeletingAssignment && $deletingAssignmentId === $assignment->id) disabled @endif
                                                >
                                                    @if($isDeletingAssignment && $deletingAssignmentId === $assignment->id)
                                                        <x-loading-spinner size="sm" color="red" />
                                                    @else
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    @endif
                                                </button>
                                         </div>
                                    </div>
                                    
                                    <!-- Submissions Table -->
                                    @if($assignment->submissions->count() > 0)
                                        <div class="border-t border-gray-200 pt-4">
                                            <h4 class="font-medium text-gray-900 mb-3">Student Submissions</h4>
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gray-50">
                                                        <tr>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Grade</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                        @foreach($assignment->submissions as $submission)
                                                            <tr>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">{{ $submission->student->name }}</td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">
                                                                    {{ $submission->submitted_at?->format('M d, Y H:i') ?: 'Not submitted' }}
                                                                </td>
                                                                <td class="px-3 py-2 whitespace-nowrap">
                                                                    @if($submission->isGraded())
                                                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                                            {{ $submission->grade }}/{{ $assignment->max_grade }}
                                                                        </span>
                                                                    @else
                                                                        <span class="text-gray-500 text-sm">Not graded</span>
                                                                    @endif
                                                                </td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm font-medium">
                                                                                                                                         <button wire:click="showGrading({{ $submission->id }})" 
                                                                             class="text-blue-600 hover:text-blue-900 cursor-pointer">
                                                                         {{ $submission->isGraded() ? 'Edit Grade' : 'Grade' }}
                                                                     </button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <div class="border-t border-gray-200 pt-4 text-sm text-gray-500">No submissions yet</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No assignments available</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating your first assignment.</p>
                            <div class="mt-6">
                                <button wire:click="showCreateAssignment" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors duration-150 cursor-pointer">
                                    Create Your First Assignment
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Create/Edit Lesson Modal -->
    @if($showLessonModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="lessonModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ $editingLessonId ? __('professor.edit_lesson') : __('professor.create_new_lesson') }}</h3>
                    <button 
                        wire:click="closeModal" 
                        class="text-gray-400 hover:text-gray-600 cursor-pointer disabled:opacity-50"
                        @if($isSavingLesson) disabled @endif
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="lesson_title" class="block text-sm font-medium text-gray-700 mb-1">Lesson Title</label>
                        <input 
                            wire:model="lessonTitle" 
                            id="lesson_title" 
                            type="text" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingLesson) disabled @endif
                        />
                        @error('lessonTitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="lesson_video_url" class="block text-sm font-medium text-gray-700 mb-1">YouTube Video URL (Optional)</label>
                        <input 
                            wire:model="lessonVideoUrl" 
                            id="lesson_video_url" 
                            type="url" 
                            placeholder="https://www.youtube.com/watch?v=..." 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingLesson) disabled @endif
                        />
                        <p class="text-xs text-gray-500 mt-1">Supports YouTube watch URLs, youtu.be links, and embed URLs</p>
                        @error('lessonVideoUrl') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="lesson_duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                            <input 
                                wire:model="lessonDurationMinutes" 
                                type="number" 
                                id="lesson_duration" 
                                min="1" 
                                max="480" 
                                placeholder="45" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                @if($isSavingLesson) disabled @endif
                            />
                            @error('lessonDurationMinutes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="lesson_order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                            <input 
                                wire:model="lessonOrder" 
                                type="number" 
                                id="lesson_order" 
                                min="1" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                @if($isSavingLesson) disabled @endif
                            />
                            @error('lessonOrder') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="lesson_content" class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                        <textarea 
                            wire:model="lessonContent" 
                            id="lesson_content" 
                            rows="6" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingLesson) disabled @endif
                        ></textarea>
                        @error('lessonContent') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="lesson_objectives" class="block text-sm font-medium text-gray-700 mb-1">Learning Objectives (Optional)</label>
                        <textarea 
                            wire:model="lessonLearningObjectives" 
                            id="lesson_objectives" 
                            rows="3" 
                            placeholder="What will students learn from this lesson?" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingLesson) disabled @endif
                        ></textarea>
                        @error('lessonLearningObjectives') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button 
                        wire:click="closeModal" 
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer disabled:opacity-50"
                        @if($isSavingLesson) disabled @endif
                    >
                        Cancel
                    </button>
                    
                    <x-loading-button 
                        wire:click="saveLesson"
                        :loading="$isSavingLesson"
                        loading-text="{{ $editingLessonId ? 'Updating...' : 'Creating...' }}"
                        variant="success"
                    >
                        {{ $editingLessonId ? 'Update Lesson' : 'Create Lesson' }}
                    </x-loading-button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Create/Edit Assignment Modal -->
    @if($showAssignmentModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="assignmentModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ $editingAssignmentId ? __('professor.edit_assignment') : __('professor.create_new_assignment') }}</h3>
                    <button 
                        wire:click="closeModal" 
                        class="text-gray-400 hover:text-gray-600 cursor-pointer disabled:opacity-50"
                        @if($isSavingAssignment) disabled @endif
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="assignment_title" class="block text-sm font-medium text-gray-700 mb-1">Assignment Title</label>
                        <input 
                            wire:model="assignmentTitle" 
                            id="assignment_title" 
                            type="text" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingAssignment) disabled @endif
                        />
                        @error('assignmentTitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="assignment_description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea 
                            wire:model="assignmentDescription" 
                            id="assignment_description" 
                            rows="4" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingAssignment) disabled @endif
                        ></textarea>
                        @error('assignmentDescription') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="assignment_due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date (Optional)</label>
                            <input 
                                wire:model="assignmentDueDate" 
                                type="date" 
                                id="assignment_due_date" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                @if($isSavingAssignment) disabled @endif
                            />
                            @error('assignmentDueDate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="assignment_max_grade" class="block text-sm font-medium text-gray-700 mb-1">Max Grade</label>
                            <input 
                                wire:model="assignmentMaxGrade" 
                                type="number" 
                                id="assignment_max_grade" 
                                min="1" 
                                max="1000" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                @if($isSavingAssignment) disabled @endif
                            />
                            @error('assignmentMaxGrade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="selected_lesson_id" class="block text-sm font-medium text-gray-700 mb-1">Lesson</label>
                        <select 
                            wire:model="selectedLessonId" 
                            id="selected_lesson_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingAssignment) disabled @endif
                        >
                            <option value="">Select a lesson</option>
                            @foreach($course->lessons as $lesson)
                                <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                            @endforeach
                        </select>
                        @error('selectedLessonId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button 
                        wire:click="closeModal" 
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer disabled:opacity-50"
                        @if($isSavingAssignment) disabled @endif
                    >
                        Cancel
                    </button>
                    
                    <x-loading-button 
                        wire:click="saveAssignment"
                        :loading="$isSavingAssignment"
                        loading-text="{{ $editingAssignmentId ? 'Updating...' : 'Creating...' }}"
                        variant="primary"
                    >
                        {{ $editingAssignmentId ? 'Update Assignment' : 'Create Assignment' }}
                    </x-loading-button>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Grading Modal -->
    @if($showGradingModal && $selectedSubmission)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="gradingModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Grade Assignment</h3>
                    <button wire:click="closeGradingModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Submission Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-900 mb-2">Student Submission</h4>
                    <div class="text-sm text-gray-600 mb-3">
                        <p><strong>Student:</strong> {{ $selectedSubmission->student->name }}</p>
                        <p><strong>Assignment:</strong> {{ $selectedSubmission->assignment->title }}</p>
                        <p><strong>Submitted:</strong> {{ $selectedSubmission->submitted_at->format('M d, Y H:i') }}</p>
                        @if($selectedSubmission->grade !== null)
                            <p><strong>Current Grade:</strong> {{ $selectedSubmission->grade }}/{{ $selectedSubmission->assignment->max_grade }} ({{ round(($selectedSubmission->grade / $selectedSubmission->assignment->max_grade) * 100, 1) }}%)</p>
                        @endif
                    </div>
                    
                    <div class="border-t border-gray-200 pt-3">
                        <h5 class="font-medium text-gray-900 mb-2">Student's Answer:</h5>
                        <div class="bg-white rounded border p-3 text-sm text-gray-700">
                            {!! nl2br(e($selectedSubmission->content)) !!}
                        </div>
                    </div>
                    
                    <!-- Display attached files if any -->
                    @if($selectedSubmission->fileAttachments->count() > 0)
                        <div class="border-t border-gray-200 pt-3">
                            <h5 class="font-medium text-gray-900 mb-2">Attached Files:</h5>
                            <div class="space-y-2">
                                @foreach($selectedSubmission->fileAttachments as $attachment)
                                    <div class="flex items-center justify-between bg-white rounded-lg p-2 border">
                                        <div class="flex items-center space-x-2">
                                            @if($attachment->isImage())
                                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            @elseif($attachment->isPdf())
                                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            @endif
                                            <span class="text-sm text-gray-700">{{ $attachment->original_filename }}</span>
                                            <span class="text-xs text-gray-500">({{ $attachment->formatted_file_size }})</span>
                                        </div>
                                        <a href="{{ $attachment->file_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Assignment Statistics -->
                @php $assignmentStats = $this->getAssignmentStats($selectedSubmission->assignment->id) @endphp
                @if($assignmentStats)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-blue-900 mb-3">Assignment Overview</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div class="text-center">
                            <div class="text-lg font-semibold text-blue-600">{{ $assignmentStats['submitted_count'] }}/{{ $assignmentStats['total_students'] }}</div>
                            <div class="text-blue-700">Submitted</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-semibold text-green-600">{{ $assignmentStats['graded_count'] }}</div>
                            <div class="text-green-700">Graded</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-semibold text-yellow-600">{{ $assignmentStats['pending_count'] }}</div>
                            <div class="text-yellow-700">Pending</div>
                        </div>
                        @if($assignmentStats['average_grade'])
                        <div class="text-center">
                            <div class="text-lg font-semibold text-purple-600">{{ $assignmentStats['average_grade'] }}</div>
                            <div class="text-purple-700">Avg Grade</div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
                
                <!-- Grading Form -->
                <div class="space-y-4">
                    <div>
                        <label for="grade" class="block text-sm font-medium text-gray-700 mb-1">
                            Grade (Max: {{ $selectedSubmission->assignment->max_grade }})
                        </label>
                        <input 
                            wire:model="grade" 
                            type="number" 
                            id="grade" 
                            min="0" 
                            max="{{ $selectedSubmission->assignment->max_grade }}" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isGrading) disabled @endif
                        />
                        @error('grade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="feedback" class="block text-sm font-medium text-gray-700 mb-1">Feedback (Optional)</label>
                        <textarea 
                            wire:model="feedback" 
                            id="feedback" 
                            rows="4" 
                            placeholder="Provide constructive feedback to help the student improve..." 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isGrading) disabled @endif
                        ></textarea>
                        @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button 
                        wire:click="closeGradingModal" 
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer disabled:opacity-50"
                        @if($isGrading) disabled @endif
                    >
                        Cancel
                    </button>
                    
                    <x-loading-button 
                        wire:click="saveGrade"
                        :loading="$isGrading"
                        loading-text="Saving..."
                        variant="success"
                    >
                        Save Grade
                    </x-loading-button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Bulk Grading Modal -->
    @if($showBulkGradingModal && $selectedAssignment)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="bulkGradingModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Bulk Grade Assignment</h3>
                    <button wire:click="closeBulkGradingModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Assignment Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-900 mb-2">Assignment: {{ $selectedAssignment->title }}</h4>
                    <div class="text-sm text-gray-600">
                        <p><strong>Max Grade:</strong> {{ $selectedAssignment->max_grade }}</p>
                        @php $assignmentStats = $this->getAssignmentStats($selectedAssignment->id) @endphp
                        @if($assignmentStats)
                            <p><strong>Ungraded Submissions:</strong> {{ $assignmentStats['pending_count'] }} out of {{ $assignmentStats['submitted_count'] }}</p>
                            @if($assignmentStats['submitted_count'] == 0)
                                <div class="mt-2 p-2 bg-yellow-50 border border-yellow-200 rounded text-yellow-800 text-xs">
                                    ⚠️ This assignment has no submissions yet. Bulk grading will be available once students submit their work.
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
                
                <!-- Bulk Grading Form -->
                @php $assignmentStats = $this->getAssignmentStats($selectedAssignment->id) @endphp
                @if($assignmentStats && $assignmentStats['submitted_count'] > 0)
                <div class="space-y-4">
                    <div>
                        <label for="bulk_grade" class="block text-sm font-medium text-gray-700 mb-1">
                            Grade to Apply (Max: {{ $selectedAssignment->max_grade }})
                        </label>
                        <input wire:model="bulkGrade" type="number" id="bulk_grade" 
                               min="0" max="{{ $selectedAssignment->max_grade }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                        @error('bulkGrade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="bulk_feedback" class="block text-sm font-medium text-gray-700 mb-1">Feedback to Apply (Optional)</label>
                        <textarea wire:model="bulkFeedback" id="bulk_feedback" rows="4" 
                                  placeholder="Provide feedback that will be applied to all ungraded submissions..." 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('bulkFeedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                    <svg class="mx-auto h-8 w-8 text-yellow-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <p class="text-yellow-800 font-medium">No submissions available for bulk grading</p>
                    <p class="text-yellow-600 text-sm mt-1">Students need to submit their assignments before you can use bulk grading.</p>
                </div>
                @endif
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeBulkGradingModal" 
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer">
                        Close
                    </button>
                    @if($assignmentStats && $assignmentStats['submitted_count'] > 0)
                    <button wire:click="applyBulkGrade" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 cursor-pointer">
                        Apply Bulk Grade
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Assignment Files Management Modal -->
    @if($showAssignmentFilesModal && $editingAssignmentForFiles)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="assignmentFilesModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Manage Assignment Files</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Assignment Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-900 mb-2">{{ $editingAssignmentForFiles->title }}</h4>
                    <div class="text-sm text-gray-600">
                        <p><strong>Lesson:</strong> {{ $editingAssignmentForFiles->lesson->title ?? 'No lesson assigned' }}</p>
                        <p><strong>Max Grade:</strong> {{ $editingAssignmentForFiles->max_grade }}</p>
                        @if($editingAssignmentForFiles->due_date)
                            <p><strong>Due Date:</strong> {{ $editingAssignmentForFiles->due_date->format('M d, Y') }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- File Upload Component -->
                <livewire:components.file-upload 
                    :attachable-type="'App\Models\Assignment'" 
                    :attachable-id="$editingAssignmentForFiles->id" 
                    :uploaded-by="auth()->id()" />
            </div>
        </div>
    </div>
    @endif
</div>