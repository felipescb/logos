<div class="min-h-screen bg-gray-50">
    <!-- Course Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button wire:click="$dispatch('navigate', { url: '/student/dashboard' })" 
                                class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </button>
                        
                        <!-- Course Image -->
                        <div class="flex-shrink-0">
                            <img src="{{ $course->image_url }}" alt="{{ $course->name }}" 
                                 class="course-image-detail">
                        </div>
                        
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
                            <p class="text-gray-600">{{ $course->description ?: __('student.no_description_available') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <div class="text-sm text-gray-500">{{ __('student.course_progress') }}</div>
                            <div class="text-lg font-semibold text-blue-600">{{ $courseProgress }}%</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500">{{ __('student.assignments') }}</div>
                            <div class="text-lg font-semibold text-green-600">{{ $assignmentCompletion }}%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-7 gap-6">
                        <!-- Sidebar - Course Navigation -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border p-3 h-fit">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">{{ __('student.course_content') }}</h3>
                        
                        <!-- Navigation Tabs -->
                        <div class="flex space-x-1 mb-3 bg-gray-100 rounded-lg p-1">
                        <button wire:click="setActiveTab('lessons')" 
                                class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 {{ $activeTab === 'lessons' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                            {{ __('student.lessons') }}
                        </button>
                        <button wire:click="setActiveTab('assignments')" 
                                class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 {{ $activeTab === 'assignments' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                            {{ __('student.assignments') }}
                        </button>
                    </div>

                                            @if($activeTab === 'lessons')
                            <!-- Lessons List -->
                            <div class="space-y-1">
                            @forelse($course->lessons as $lesson)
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
                                            @if($this->getLessonProgress($lesson->id))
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
                            @empty
                                <p class="text-sm text-gray-500 text-center py-4">{{ __('student.no_lessons_available') }}</p>
                            @endforelse
                        </div>
                                            @else
                            <!-- Assignments List -->
                            <div class="space-y-1">
                            @forelse($course->assignments as $assignment)
                                <a href="{{ route('student.assignment.view', $assignment->id) }}" 
                                   class="w-full text-left p-3 rounded-lg border transition-colors duration-150 border-gray-200 hover:border-gray-300 hover:bg-gray-50 block group">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1 min-w-0">
                                            <div class="text-sm font-medium text-gray-900 truncate">{{ $assignment->title }}</div>
                                            @if($assignment->due_date)
                                                <p class="text-xs text-gray-500 mt-1">{{ __('student.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</p>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            @php $status = $this->getAssignmentStatus($assignment->id) @endphp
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
                                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="text-sm text-gray-500 text-center py-4">{{ __('student.no_assignments_available') }}</p>
                            @endforelse
                        </div>
                    @endif
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="lg:col-span-5">
                @if($activeTab === 'lessons')
                    <!-- Lessons Overview -->
                    <div class="bg-white rounded-lg shadow-sm border p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('student.course_lessons') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('student.select_lesson_to_start_learning') }}
                        </p>
                    </div>
                @elseif($activeTab === 'assignments')
                    <!-- Assignments Overview -->
                    <div class="bg-white rounded-lg shadow-sm border p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('student.course_assignments') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('student.select_assignment_to_view_submit') }}
                        </p>
                    </div>
                @else
                    <!-- No Selection State -->
                    <div class="bg-white rounded-lg shadow-sm border p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('student.no_lesson_selected') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('student.select_lesson_from_sidebar') }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
