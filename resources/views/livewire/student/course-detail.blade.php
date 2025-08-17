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
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
                            <p class="text-gray-600">{{ $course->description ?: 'No description available' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <div class="text-sm text-gray-500">Course Progress</div>
                            <div class="text-lg font-semibold text-blue-600">{{ $courseProgress }}%</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500">Assignments</div>
                            <div class="text-lg font-semibold text-green-600">{{ $assignmentCompletion }}%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar - Course Navigation -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border p-6 sticky top-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Course Content</h3>
                    
                    <!-- Navigation Tabs -->
                    <div class="flex space-x-1 mb-6 bg-gray-100 rounded-lg p-1">
                        <button wire:click="setActiveTab('lessons')" 
                                class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 {{ $activeTab === 'lessons' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                            Lessons
                        </button>
                        <button wire:click="setActiveTab('assignments')" 
                                class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 {{ $activeTab === 'assignments' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                            Assignments
                        </button>
                    </div>

                    @if($activeTab === 'lessons')
                        <!-- Lessons List -->
                        <div class="space-y-2">
                            @forelse($course->lessons as $lesson)
                                <button wire:click="selectLesson({{ $lesson->id }})" 
                                        class="w-full text-left p-3 rounded-lg border transition-colors duration-150 {{ $selectedLesson && $selectedLesson->id === $lesson->id ? 'border-blue-300 bg-blue-50' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <span class="text-sm font-medium text-gray-900">{{ $lesson->order }}.</span>
                                                <span class="text-sm font-medium text-gray-900 truncate">{{ $lesson->title }}</span>
                                            </div>
                                            @if($lesson->duration_minutes)
                                                <p class="text-xs text-gray-500 mt-1">{{ $lesson->duration_minutes }} min</p>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            @if($this->getLessonProgress($lesson->id))
                                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                </button>
                            @empty
                                <p class="text-sm text-gray-500 text-center py-4">No lessons available</p>
                            @endforelse
                        </div>
                    @else
                        <!-- Assignments List -->
                        <div class="space-y-2">
                            @forelse($course->assignments as $assignment)
                                <button wire:click="selectAssignment({{ $assignment->id }})" 
                                        class="w-full text-left p-3 rounded-lg border transition-colors duration-150 {{ $selectedAssignment && $selectedAssignment->id === $assignment->id ? 'border-blue-300 bg-blue-50' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1 min-w-0">
                                            <div class="text-sm font-medium text-gray-900 truncate">{{ $assignment->title }}</div>
                                            @if($assignment->due_date)
                                                <p class="text-xs text-gray-500 mt-1">Due: {{ $assignment->due_date->format('M d, Y') }}</p>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            @php $status = $this->getAssignmentStatus($assignment->id) @endphp
                                            @if($status === 'graded')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Graded
                                                </span>
                                            @elseif($status === 'submitted')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Submitted
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    Not Started
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </button>
                            @empty
                                <p class="text-sm text-gray-500 text-center py-4">No assignments available</p>
                            @endforelse
                        </div>
                    @endif
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="lg:col-span-3">
                @if($activeTab === 'lessons' && $selectedLesson)
                    <!-- Lesson Content -->
                    <div class="bg-white rounded-lg shadow-sm border">
                        <!-- Lesson Header -->
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-xl font-semibold text-gray-900">{{ $selectedLesson->title }}</h2>
                                    <p class="text-sm text-gray-500 mt-1">Lesson {{ $selectedLesson->order }}</p>
                                </div>
                                <div class="flex items-center space-x-3">
                                    @if($this->getLessonProgress($selectedLesson->id))
                                        <button wire:click="markLessonIncomplete({{ $selectedLesson->id }})" 
                                                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Mark Incomplete
                                        </button>
                                    @else
                                        <button wire:click="markLessonComplete({{ $selectedLesson->id }})" 
                                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Mark Complete
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Lesson Content -->
                        <div class="p-6">
                            @if($selectedLesson->video_url)
                                <!-- Video Section -->
                                <div class="mb-8">
                                    <h3 class="text-lg font-medium text-gray-900 mb-4">Video Lesson</h3>
                                    <div class="aspect-w-16 aspect-h-9 bg-gray-100 rounded-lg overflow-hidden">
                                        <iframe src="{{ $selectedLesson->video_url }}" 
                                                class="w-full h-full" 
                                                frameborder="0" 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                allowfullscreen>
                                        </iframe>
                                    </div>
                                </div>
                            @endif

                            <!-- Lesson Content -->
                            <div class="mb-8">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Lesson Content</h3>
                                <div class="prose max-w-none">
                                    {!! nl2br(e($selectedLesson->content)) !!}
                                </div>
                            </div>

                            @if($selectedLesson->learning_objectives)
                                <!-- Learning Objectives -->
                                <div class="mb-8">
                                    <h3 class="text-lg font-medium text-gray-900 mb-4">Learning Objectives</h3>
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                        <div class="prose max-w-none text-blue-900">
                                            {!! nl2br(e($selectedLesson->learning_objectives)) !!}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Lesson Navigation -->
                            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                                @if($previousLesson)
                                    <button wire:click="selectLesson({{ $previousLesson->id }})" 
                                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        Previous: {{ $previousLesson->title }}
                                    </button>
                                @else
                                    <div></div>
                                @endif

                                @if($nextLesson)
                                    <button wire:click="selectLesson({{ $nextLesson->id }})" 
                                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Next: {{ $nextLesson->title }}
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                @else
                                    <div></div>
                                @endif
                            </div>
                        </div>
                    </div>
                @elseif($activeTab === 'assignments' && $selectedAssignment)
                    <!-- Assignment Content -->
                    <div class="bg-white rounded-lg shadow-sm border">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-900">{{ $selectedAssignment->title }}</h2>
                            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                @if($selectedAssignment->due_date)
                                    <span>Due: {{ $selectedAssignment->due_date->format('M d, Y') }}</span>
                                @endif
                                <span>Max Grade: {{ $selectedAssignment->max_grade }}</span>
                                @if($selectedAssignment->lesson)
                                    <span>Lesson: {{ $selectedAssignment->lesson->title }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="mb-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Assignment Description</h3>
                                <div class="prose max-w-none">
                                    {!! nl2br(e($selectedAssignment->description)) !!}
                                </div>
                            </div>

                            @php $status = $this->getAssignmentStatus($selectedAssignment->id) @endphp
                            @if($status === 'not_started')
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3.586l.707.707a1 1 0 001.414-1.414l-2-2a1 1 0 00-1.414 0l-2 2a1 1 0 001.414 1.414L9 10.586V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-yellow-800">Assignment Not Started</h3>
                                            <div class="mt-2 text-sm text-yellow-700">
                                                <p>This assignment hasn't been started yet. Review the requirements and submit your work.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($status === 'submitted')
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-blue-800">Assignment Submitted</h3>
                                            <div class="mt-2 text-sm text-blue-700">
                                                <p>Your assignment has been submitted and is waiting for grading.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($status === 'graded')
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-green-800">Assignment Graded</h3>
                                            <div class="mt-2 text-sm text-green-700">
                                                <p>Your assignment has been graded. Check your grade in the submissions section.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <!-- No Selection State -->
                    <div class="bg-white rounded-lg shadow-sm border p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No {{ $activeTab === 'lessons' ? 'Lesson' : 'Assignment' }} Selected</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Select a {{ $activeTab === 'lessons' ? 'lesson' : 'assignment' }} from the sidebar to get started.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
