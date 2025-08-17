@if(isset($error))
    <!-- Error Display -->
    <div class="bg-red-50 border border-red-200 rounded-lg p-6">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-medium text-red-800">Dashboard Error</h3>
                <p class="text-red-700 mt-1">{{ $error }}</p>
            </div>
        </div>
    </div>
@elseif(!isset($overallProgress) || !isset($user))
    <!-- Missing Data Display -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-yellow-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-medium text-yellow-800">Dashboard Loading</h3>
                <p class="text-yellow-700 mt-1">Please wait while we load your dashboard data...</p>
            </div>
        </div>
    </div>
@elseif($selectedCourse)
    <!-- Course Detail View -->
    <div class="space-y-6">
        <!-- Course Header with Progress -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-6">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $selectedCourse->name }}</h1>
                    <p class="text-gray-600 mt-2">{{ $selectedCourse->description ?: 'No description available' }}</p>
                    <div class="flex items-center mt-3 text-sm text-gray-500">
                        <span>Professors: </span>
                        @foreach($selectedCourse->professors as $professor)
                            <span class="ml-1 bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $professor->name }}</span>
                        @endforeach
                    </div>
                </div>
                <button wire:click="backToCourses" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Dashboard
                </button>
            </div>

            <!-- Course Progress Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-4 text-white">
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $courseProgress }}%</div>
                        <div class="text-blue-100">Lesson Progress</div>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-4 text-white">
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $assignmentCompletion }}%</div>
                        <div class="text-green-100">Assignments Completed</div>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-4 text-white">
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $selectedCourse->lessons->count() }}</div>
                        <div class="text-purple-100">Total Lessons</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <button class="p-4 bg-blue-50 hover:bg-blue-100 rounded-lg text-center transition-colors">
                    <svg class="w-8 h-8 text-blue-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                    </svg>
                    <span class="text-sm font-medium text-blue-900">Continue Reading</span>
                </button>
                <button class="p-4 bg-green-50 hover:bg-green-100 rounded-lg text-center transition-colors">
                    <svg class="w-8 h-8 text-green-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span class="text-sm font-medium text-green-900">Submit Assignment</span>
                </button>
                <button class="p-4 bg-purple-50 hover:bg-purple-100 rounded-lg text-center transition-colors">
                    <svg class="w-8 h-8 text-purple-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium text-purple-900">Ask Question</span>
                </button>
                <button class="p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg text-center transition-colors">
                    <svg class="w-8 h-8 text-yellow-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="text-sm font-medium text-yellow-900">View Progress</span>
                </button>
            </div>
        </div>

        <!-- Lessons and Assignments -->
        <div class="space-y-6">
            @forelse($selectedCourse->lessons as $lesson)
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-xl font-semibold text-gray-900">{{ $lesson->title }}</h3>
                        <div class="prose max-w-none mt-3 text-gray-700">
                            {!! nl2br(e($lesson->content)) !!}
                        </div>
                    </div>
                    
                    @if($lesson->assignments->count() > 0)
                        <div class="p-6">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Assignments</h4>
                            <div class="space-y-4">
                                @foreach($lesson->assignments as $assignment)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <h5 class="font-medium text-gray-900">{{ $assignment->title }}</h5>
                                                <p class="text-sm text-gray-600 mt-1">{{ $assignment->description }}</p>
                                                @if($assignment->due_date)
                                                    <p class="text-sm text-gray-500 mt-1">
                                                        Due: {{ $assignment->due_date->format('M d, Y') }}
                                                        @if($assignment->isOverdue())
                                                            <span class="text-red-600 font-medium">(Overdue)</span>
                                                        @endif
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="text-right">
                                                <div class="text-sm text-gray-500">Max Grade: {{ $assignment->max_grade }}</div>
                                                @if($assignment->getSubmissionForStudent(auth()->user()))
                                                    @php $submission = $assignment->getSubmissionForStudent(auth()->user()) @endphp
                                                    <div class="mt-1">
                                                        @if($submission->isGraded())
                                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                                {{ $submission->grade }}/{{ $assignment->max_grade }}
                                                            </span>
                                                        @else
                                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                                Submitted
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- Assignment Submission -->
                                        @livewire('student.assignment-submission', ['assignment' => $assignment], key('assignment-'.$assignment->id))
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <div class="text-gray-500">No lessons available for this course yet.</div>
                </div>
            @endforelse
        </div>
    </div>
@else
    <!-- Main Dashboard View -->
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Welcome back, {{ $user->name ?? 'Student' }}! 👋</h1>
            <p class="text-gray-600 mt-2">Here's your learning progress and upcoming activities</p>
        </div>

        <!-- Progress Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Enrolled Courses</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $overallProgress['total_courses'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Overall Progress</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $overallProgress['overall_progress'] ?? 0 }}%</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Assignments</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $overallProgress['completed_assignments'] ?? 0 }}/{{ $overallProgress['total_assignments'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.118 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Average Grade</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $overallProgress['average_grade'] ?? 0 }}%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <button class="p-4 bg-blue-50 hover:bg-blue-100 rounded-lg text-center transition-colors">
                    <svg class="w-8 h-8 text-blue-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                    </svg>
                    <span class="text-sm font-medium text-blue-900">Browse Courses</span>
                </button>
                <button class="p-4 bg-green-50 hover:bg-green-100 rounded-lg text-center transition-colors">
                    <svg class="w-8 h-8 text-green-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span class="text-sm font-medium text-green-900">View Assignments</span>
                </button>
                <button class="p-4 bg-purple-50 hover:bg-purple-100 rounded-lg text-center transition-colors">
                    <svg class="w-8 h-8 text-purple-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium text-purple-900">Get Help</span>
                </button>
                <button class="p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg text-center transition-colors">
                    <svg class="w-8 h-8 text-yellow-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="text-sm font-medium text-yellow-900">Progress Report</span>
                </button>
            </div>
        </div>

        <!-- My Courses Overview -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                    </svg>
                    My Courses ({{ ($courses ?? collect())->count() }})
                </h3>
                <button wire:click="setActiveTab('courses')" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    View All →
                </button>
            </div>
            
            @if(($courses ?? collect())->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach(($courses ?? collect())->take(3) as $course)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer" 
                             wire:click="selectCourse({{ $course->id }})">
                            <div class="mb-3">
                                <h4 class="font-semibold text-gray-900 text-sm">{{ $course->name }}</h4>
                                <p class="text-gray-600 text-xs mt-1 line-clamp-2">{{ $course->description ?: 'No description' }}</p>
                            </div>
                            
                            @php
                                $courseProgress = $this->getCourseProgress($course->id);
                                $assignmentProgress = $this->getAssignmentCompletion($course->id);
                            @endphp
                            
                            <div class="space-y-2 mb-3">
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-600">Progress</span>
                                    <span class="text-gray-900 font-medium">{{ $courseProgress }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $courseProgress }}%"></div>
                                </div>
                            </div>
                            
                            <div class="flex justify-between text-xs text-gray-500">
                                <span>{{ $course->lessons_count }} lessons</span>
                                <span>{{ $course->assignments_count }} assignments</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if(($courses ?? collect())->count() > 3)
                    <div class="text-center mt-4">
                        <button wire:click="setActiveTab('courses')" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            +{{ ($courses ?? collect())->count() - 3 }} more courses
                        </button>
                    </div>
                @endif
            @else
                <div class="text-center py-8">
                    <div class="text-gray-400 mb-2">
                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-sm">No courses enrolled yet</p>
                    <p class="text-gray-400 text-xs mt-1">Contact your administrator to get enrolled in courses</p>
                </div>
            @endif
        </div>

        <!-- Learning Streak & Achievements -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Learning Streak -->
            <div class="bg-gradient-to-r from-orange-400 to-red-500 rounded-lg shadow p-6 text-white">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Learning Streak
                </h3>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">{{ $learningStreak['current_streak'] ?? 0 }}</div>
                    <div class="text-orange-100">Days in a row</div>
                    <div class="text-sm text-orange-200 mt-2">Longest: {{ $learningStreak['longest_streak'] ?? 0 }} days</div>
                </div>
            </div>

            <!-- Achievements -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.118 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                    Achievements ({{ count($achievements ?? []) }})
                </h3>
                @if(count($achievements ?? []) > 0)
                    <div class="space-y-3">
                        @foreach(array_slice($achievements ?? [], 0, 3) as $achievement)
                            <div class="flex items-center p-3 bg-yellow-50 rounded-lg">
                                <div class="text-2xl mr-3">{{ $achievement['icon'] ?? '🏆' }}</div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $achievement['name'] ?? 'Achievement' }}</div>
                                    <div class="text-sm text-gray-600">{{ $achievement['description'] ?? 'Description' }}</div>
                                </div>
                            </div>
                        @endforeach
                        @if(count($achievements ?? []) > 3)
                            <div class="text-center text-sm text-gray-500">
                                +{{ count($achievements ?? []) - 3 }} more achievements
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Start learning to earn achievements!</p>
                @endif
            </div>
        </div>

        <!-- Smart Recommendations -->
        @if(count($recommendations ?? []) > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    Smart Recommendations
                </h3>
                <div class="space-y-3">
                    @foreach($recommendations ?? [] as $recommendation)
                        <div class="flex items-center p-4 rounded-lg border-l-4 
                            @if(($recommendation['type'] ?? '') === 'urgent') border-red-500 bg-red-50
                            @elseif(($recommendation['type'] ?? '') === 'info') border-blue-500 bg-blue-50
                            @else border-green-500 bg-green-50 @endif">
                            <div class="text-2xl mr-3">{{ $recommendation['icon'] ?? '💡' }}</div>
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ $recommendation['message'] ?? 'Message' }}</div>
                                <div class="text-sm text-gray-600">{{ $recommendation['action'] ?? 'Action' }}</div>
                            </div>
                            <button class="px-3 py-1 text-sm font-medium rounded-md
                                @if(($recommendation['type'] ?? '') === 'urgent') text-red-700 bg-red-100 hover:bg-red-200
                                @elseif(($recommendation['type'] ?? '') === 'info') text-blue-700 bg-blue-100 hover:bg-blue-200
                                @else text-green-700 bg-green-100 hover:bg-green-200 @endif">
                                Take Action
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Dashboard Tabs -->
        <div class="bg-white rounded-lg shadow">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6">
                    <button wire:click="setActiveTab('overview')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Overview
                    </button>
                    <button wire:click="setActiveTab('courses')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'courses' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        My Courses
                    </button>
                    <button wire:click="setActiveTab('assignments')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'assignments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Assignments
                    </button>
                    <button wire:click="setActiveTab('activity')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'activity' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Recent Activity
                    </button>
                    <button wire:click="setActiveTab('achievements')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'achievements' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Achievements
                    </button>
                </nav>
            </div>

            <div class="p-6">
                <!-- Overview Tab -->
                @if($activeTab === 'overview')
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Upcoming Deadlines -->
                        <div class="bg-gradient-to-r from-red-50 to-red-100 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Upcoming Deadlines (Next 7 Days)
                            </h3>
                            @if(($upcomingAssignments ?? collect())->count() > 0)
                                <div class="space-y-3">
                                    @foreach($upcomingAssignments ?? [] as $assignment)
                                        <div class="flex justify-between items-center p-3 bg-white rounded-lg shadow-sm">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $assignment->title }}</p>
                                                <p class="text-sm text-gray-600">{{ $assignment->lesson->course->name }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-medium text-red-600">{{ $assignment->due_date->diffForHumans() }}</p>
                                                <p class="text-xs text-gray-500">{{ $assignment->due_date->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-600 text-center py-4">No upcoming deadlines! 🎉</p>
                            @endif
                        </div>

                        <!-- Overdue Assignments -->
                        <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-orange-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                Overdue Assignments
                            </h3>
                            @if(($overdueAssignments ?? collect())->count() > 0)
                                <div class="space-y-3">
                                    @foreach($overdueAssignments ?? [] as $assignment)
                                        <div class="flex justify-between items-center p-3 bg-white rounded-lg shadow-sm">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $assignment->title }}</p>
                                                <p class="text-sm text-gray-600">{{ $assignment->lesson->course->name }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-medium text-orange-600">{{ $assignment->due_date->diffForHumans() }}</p>
                                                <p class="text-xs text-gray-500">{{ $assignment->due_date->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-600 text-center py-4">All assignments are up to date! ✅</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Courses Tab -->
                @if($activeTab === 'courses')
                    <div class="space-y-4">
                        <!-- Search -->
                        <div class="max-w-md">
                            <input type="text" wire:model.live="search" placeholder="Search courses..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>

                        <!-- Courses Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @forelse($courses ?? [] as $course)
                                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow cursor-pointer border border-gray-200" 
                                     wire:click="selectCourse({{ $course->id }})">
                                    <div class="mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                                        <p class="text-gray-600 text-sm mt-1">{{ $course->description ?: 'No description' }}</p>
                                    </div>
                                    
                                    <!-- Progress Bar -->
                                    @php
                                        $courseProgress = $this->getCourseProgress($course->id);
                                        $assignmentProgress = $this->getAssignmentCompletion($course->id);
                                    @endphp
                                    <div class="mb-4 space-y-2">
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">Lessons</span>
                                            <span class="text-gray-900 font-medium">{{ $courseProgress }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $courseProgress }}%"></div>
                                        </div>
                                        
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">Assignments</span>
                                            <span class="text-gray-900 font-medium">{{ $assignmentProgress }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $assignmentProgress }}%"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-500">
                                        <div class="text-center">
                                            <div class="font-semibold text-gray-900">{{ $course->lessons_count }}</div>
                                            <div>Lessons</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="font-semibold text-gray-900">{{ $course->assignments_count }}</div>
                                            <div>Assignments</div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <div class="text-xs text-gray-500 text-center">
                                            Click to view course
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-12">
                                    <div class="text-gray-500">No courses enrolled yet</div>
                                </div>
                            @endforelse
                        </div>
                        
                        <!-- Pagination -->
                        @if($courses->hasPages())
                            <div class="flex justify-center">
                                {{ $courses->links() }}
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Assignments Tab -->
                @if($activeTab === 'assignments')
                    <div class="space-y-6">
                        <!-- Assignment Summary -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ $overallProgress['completed_assignments'] ?? 0 }}</div>
                                <div class="text-sm text-blue-600">Completed</div>
                            </div>
                            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-yellow-600">{{ $upcomingAssignments->count() }}</div>
                                <div class="text-sm text-yellow-600">Upcoming</div>
                            </div>
                            <div class="bg-red-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-red-600">{{ $overdueAssignments->count() }}</div>
                                <div class="text-sm text-red-600">Overdue</div>
                            </div>
                        </div>

                        <!-- Assignment Lists -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Upcoming Assignments -->
                            <div class="bg-white rounded-lg border border-gray-200">
                                <div class="px-4 py-3 border-b border-gray-200">
                                    <h3 class="text-lg font-medium text-gray-900">Upcoming Assignments</h3>
                                </div>
                                <div class="p-4">
                                                                @if(($upcomingAssignments ?? collect())->count() > 0)
                                <div class="space-y-3">
                                    @foreach($upcomingAssignments ?? [] as $assignment)
                                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                                    <div>
                                                        <p class="font-medium text-gray-900">{{ $assignment->title }}</p>
                                                        <p class="text-sm text-gray-600">{{ $assignment->lesson->course->name }}</p>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-sm font-medium text-gray-900">{{ $assignment->due_date->format('M d') }}</p>
                                                        <p class="text-xs text-gray-500">{{ $assignment->due_date->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-gray-500 text-center py-4">No upcoming assignments</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Overdue Assignments -->
                            <div class="bg-white rounded-lg border border-gray-200">
                                <div class="px-4 py-3 border-b border-gray-200">
                                    <h3 class="text-lg font-medium text-gray-900">Overdue Assignments</h3>
                                </div>
                                <div class="p-4">
                                                                @if(($overdueAssignments ?? collect())->count() > 0)
                                <div class="space-y-3">
                                    @foreach($overdueAssignments ?? [] as $assignment)
                                                <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                                                    <div>
                                                        <p class="font-medium text-gray-900">{{ $assignment->title }}</p>
                                                        <p class="text-sm text-gray-600">{{ $assignment->lesson->course->name }}</p>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-sm font-medium text-red-600">{{ $assignment->due_date->format('M d') }}</p>
                                                        <p class="text-xs text-red-500">{{ $assignment->due_date->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-gray-500 text-center py-4">All assignments are up to date!</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Recent Activity Tab -->
                @if($activeTab === 'activity')
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                        @if(($recentActivity ?? collect())->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentActivity ?? [] as $submission)
                                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                        <div class="flex-shrink-0">
                                            @if($submission->isGraded())
                                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </div>
                                            @else
                                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $submission->isGraded() ? 'Graded' : 'Submitted' }}: {{ $submission->assignment->title }}
                                            </p>
                                            <p class="text-sm text-gray-600">{{ $submission->assignment->lesson->course->name }}</p>
                                        </div>
                                        <div class="text-right">
                                            @if($submission->isGraded())
                                                <p class="text-sm font-medium text-green-600">{{ $submission->grade }}/{{ $submission->assignment->max_grade }}</p>
                                            @endif
                                            <p class="text-xs text-gray-500">{{ $submission->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-8">No recent activity</p>
                        @endif
                    </div>
                @endif

                <!-- Achievements Tab -->
                @if($activeTab === 'achievements')
                    <div class="space-y-6">
                        <!-- Learning Statistics -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white text-center">
                                <div class="text-3xl font-bold mb-2">{{ $learningStreak['current_streak'] ?? 0 }}</div>
                                <div class="text-blue-100">Current Streak</div>
                            </div>
                            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white text-center">
                                <div class="text-3xl font-bold mb-2">{{ $learningStreak['longest_streak'] ?? 0 }}</div>
                                <div class="text-green-100">Longest Streak</div>
                            </div>
                            <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white text-center">
                                <div class="text-3xl font-bold mb-2">{{ count($achievements ?? []) }}</div>
                                <div class="text-purple-100">Total Achievements</div>
                            </div>
                        </div>

                        <!-- All Achievements -->
                        <div class="bg-white rounded-lg border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">All Achievements</h3>
                            </div>
                            <div class="p-6">
                                @if(count($achievements ?? []) > 0)
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($achievements ?? [] as $achievement)
                                            <div class="p-4 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg border border-yellow-200">
                                                <div class="text-center">
                                                    <div class="text-4xl mb-3">{{ $achievement['icon'] }}</div>
                                                    <h4 class="font-semibold text-gray-900 mb-2">{{ $achievement['name'] }}</h4>
                                                    <p class="text-sm text-gray-600">{{ $achievement['description'] }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-12">
                                        <div class="text-6xl mb-4">🎯</div>
                                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Achievements Yet</h3>
                                        <p class="text-gray-500">Start learning to earn your first achievement!</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Progress Milestones -->
                        <div class="bg-white rounded-lg border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Progress Milestones</h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <!-- Course Progress Milestones -->
                                    <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">Course Completion</div>
                                                <div class="text-sm text-gray-600">Complete your first course</div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-medium text-gray-900">{{ $overallProgress['total_courses'] ?? 0 }} enrolled</div>
                                            <div class="text-xs text-gray-500">Goal: 1 course</div>
                                        </div>
                                    </div>

                                    <!-- Assignment Milestones -->
                                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">Assignment Master</div>
                                                <div class="text-sm text-gray-600">Submit 25 assignments</div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-medium text-gray-900">{{ $overallProgress['completed_assignments'] ?? 0 }}/25</div>
                                            <div class="text-xs text-gray-500">{{ round((($overallProgress['completed_assignments'] ?? 0) / 25) * 100) }}% complete</div>
                                        </div>
                                    </div>

                                    <!-- Grade Milestones -->
                                    <div class="flex items-center justify-between p-4 bg-purple-50 rounded-lg">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.118 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">Academic Excellence</div>
                                                <div class="text-sm text-gray-600">Maintain 90%+ average</div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-medium text-gray-900">{{ $overallProgress['average_grade'] ?? 0 }}%</div>
                                            <div class="text-xs text-gray-500">Goal: 90%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
