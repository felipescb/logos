@if(isset($error))
    <!-- Error Display -->
    <div class="bg-red-50 border border-red-200 rounded-lg p-6">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-medium text-red-800">{{ __('student.dashboard_error') }}</h3>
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
                <h3 class="text-lg font-medium text-yellow-800">{{ __('student.dashboard_loading') }}</h3>
                <p class="text-yellow-700 mt-1">{{ __('student.dashboard_loading_message') }}</p>
            </div>
        </div>
    </div>
@else
    <!-- Main Dashboard View -->
    <div class="space-y-6">
        <!-- Welcome Header -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('student.welcome_back') }}, {{ $user->name }}!</h1>
                    <p class="text-gray-600 mt-2">{{ __('student.learning_progress_message') }}</p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">{{ __('student.overall_progress') }}</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $overallProgress['overall_progress'] }}%</div>
                </div>
            </div>
        </div>

        <!-- Progress Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-gray-900">{{ $overallProgress['total_courses'] }}</div>
                        <div class="text-sm text-gray-500">{{ __('student.enrolled_courses') }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-gray-900">{{ $overallProgress['completed_lessons'] ?? 0 }}</div>
                        <div class="text-sm text-gray-500">{{ __('student.lessons_completed') }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-gray-900">{{ $overallProgress['completed_assignments'] ?? 0 }}</div>
                        <div class="text-sm text-gray-500">{{ __('student.assignments_done') }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-gray-900">{{ $overallProgress['average_grade'] ?? 0 }}%</div>
                        <div class="text-sm text-gray-500">{{ __('student.average_grade') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Courses Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                    </svg>
                    {{ __('student.my_courses') }} ({{ $courses->count() }})
                </h3>
                <div class="max-w-md">
                    <input type="text" wire:model.live="search" placeholder="{{ __('student.search_courses') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                </div>
            </div>
            
            @if($courses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($courses as $course)
                        <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow cursor-pointer" 
                             onclick="window.location.href='/student/course/{{ $course->id }}'">
                            <!-- Course Image -->
                            <div class="mb-4">
                                <img src="{{ $course->image_url }}" alt="{{ $course->name }}" 
                                     class="course-image-dashboard">
                            </div>
                            
                            <div class="mb-4">
                                <h4 class="font-semibold text-gray-900 text-lg">{{ $course->name }}</h4>
                                <p class="text-gray-600 text-sm mt-1 line-clamp-2">{{ $course->description ?: __('student.no_description') }}</p>
                                
                                <!-- Professor Avatars -->
                                <div class="flex items-center space-x-2 mt-2">
                                    @foreach($course->professors->take(3) as $professor)
                                        <x-avatar :user="$professor" size="xs" />
                                    @endforeach
                                    @if($course->professors->count() > 3)
                                        <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-600">
                                            +{{ $course->professors->count() - 3 }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            @php
                                $courseProgress = $this->getCourseProgress($course->id);
                                $assignmentProgress = $this->getAssignmentCompletion($course->id);
                            @endphp
                            
                            <div class="space-y-3 mb-4">
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span class="text-gray-600">{{ __('student.lessons_progress') }}</span>
                                        <span class="text-gray-900 font-medium">{{ $courseProgress }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $courseProgress }}%"></div>
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span class="text-gray-600">{{ __('student.assignments') }}</span>
                                        <span class="text-gray-900 font-medium">{{ $assignmentProgress }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $assignmentProgress }}%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-between text-sm text-gray-500 mb-3">
                                <span>{{ $course->lessons_count }} {{ __('student.lessons') }}</span>
                                <span>{{ $course->assignments_count }} {{ __('student.assignments') }}</span>
                            </div>
                            
                            <div class="pt-3 border-t border-gray-200">
                                <div class="text-xs text-gray-500 text-center">
                                    {{ __('student.click_to_view_course_details') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if($courses->hasPages())
                    <div class="flex justify-center mt-6">
                        {{ $courses->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-lg">{{ __('student.no_courses_enrolled_yet') }}</p>
                    <p class="text-gray-400 text-sm mt-1">{{ __('student.contact_administrator_message') }}</p>
                </div>
            @endif
        </div>

        <!-- Dashboard Tabs -->
        <div class="bg-white rounded-lg shadow">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6">
                    <button wire:click="setActiveTab('overview')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        {{ __('student.overview') }}
                    </button>
                    <button wire:click="setActiveTab('assignments')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'assignments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        {{ __('student.assignments') }}
                    </button>
                    <button wire:click="setActiveTab('activity')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'activity' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        {{ __('student.recent_activity') }}
                    </button>
                    <button wire:click="setActiveTab('achievements')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'achievements' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        {{ __('student.achievements') }}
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
                                {{ __('student.upcoming_deadlines_next_7_days') }}
                            </h3>
                            @if($upcomingAssignments->count() > 0)
                                <div class="space-y-3">
                                    @foreach($upcomingAssignments as $assignment)
                                        <div class="flex justify-between items-center p-3 bg-white rounded-lg shadow-sm">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $assignment->title }}</p>
                                                <p class="text-sm text-gray-600">{{ $assignment->lesson->course->name }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-medium text-red-600">{{ $assignment->due_date->diffForHumans() }}</p>
                                                <p class="text-xs text-gray-500">{{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-600 text-center py-4">{{ __('student.no_upcoming_deadlines') }} 🎉</p>
                            @endif
                        </div>

                        <!-- Overdue Assignments -->
                        <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-orange-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                {{ __('student.overdue_assignments') }}
                            </h3>
                            @if($overdueAssignments->count() > 0)
                                <div class="space-y-3">
                                    @foreach($overdueAssignments as $assignment)
                                        <div class="flex justify-between items-center p-3 bg-white rounded-lg shadow-sm">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $assignment->title }}</p>
                                                <p class="text-sm text-gray-600">{{ $assignment->lesson->course->name }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-medium text-orange-600">{{ $assignment->due_date->diffForHumans() }}</p>
                                                <p class="text-xs text-gray-500">{{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-600 text-center py-4">{{ __('student.all_assignments_up_to_date') }} ✅</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Assignments Tab -->
                @if($activeTab === 'assignments')
                    <div class="space-y-6">
                        <!-- Assignment Summary -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ $overallProgress['completed_assignments'] }}</div>
                                <div class="text-sm text-blue-600">{{ __('student.completed') }}</div>
                            </div>
                            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-yellow-600">{{ $upcomingAssignments->count() }}</div>
                                <div class="text-sm text-yellow-600">{{ __('student.upcoming') }}</div>
                            </div>
                            <div class="bg-red-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-red-600">{{ $overdueAssignments->count() }}</div>
                                <div class="text-sm text-red-600">{{ __('student.overdue') }}</div>
                            </div>
                        </div>

                        <!-- Assignment Lists -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Upcoming Assignments -->
                            <div class="bg-white rounded-lg border border-gray-200">
                                <div class="px-4 py-3 border-b border-gray-200">
                                    <h3 class="text-lg font-medium text-gray-900">{{ __('student.upcoming_assignments') }}</h3>
                                </div>
                                <div class="p-4">
                                    @if($upcomingAssignments->count() > 0)
                                        <div class="space-y-3">
                                            @foreach($upcomingAssignments as $assignment)
                                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                                    <div>
                                                        <p class="font-medium text-gray-900">{{ $assignment->title }}</p>
                                                        <p class="text-sm text-gray-600">{{ $assignment->lesson->course->name }}</p>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-sm font-medium text-gray-900">{{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M') }}</p>
                                                        <p class="text-xs text-gray-500">{{ $assignment->due_date->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-gray-500 text-center py-4">{{ __('student.no_upcoming_assignments') }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Overdue Assignments -->
                            <div class="bg-white rounded-lg border border-gray-200">
                                <div class="px-4 py-3 border-b border-gray-200">
                                    <h3 class="text-lg font-medium text-gray-900">{{ __('student.overdue_assignments') }}</h3>
                                </div>
                                <div class="p-4">
                                    @if($overdueAssignments->count() > 0)
                                        <div class="space-y-3">
                                            @foreach($overdueAssignments as $assignment)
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
                                        <p class="text-gray-500 text-center py-4">{{ __('student.all_assignments_up_to_date') }}!</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Recent Activity Tab -->
                @if($activeTab === 'activity')
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('student.recent_activity') }}</h3>
                        @if($recentActivity->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentActivity as $submission)
                                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                        <div class="flex-shrink-0">
                                            @if($submission->grade !== null)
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
                                                {{ $submission->grade !== null ? __('student.graded') : __('student.submitted') }}: {{ $submission->assignment->title }}
                                            </p>
                                            <p class="text-sm text-gray-600">{{ $submission->assignment->lesson->course->name }}</p>
                                        </div>
                                        <div class="text-right">
                                            @if($submission->grade !== null)
                                                <p class="text-sm font-medium text-green-600">{{ $submission->grade }}/{{ $submission->assignment->max_grade }}</p>
                                            @endif
                                            <p class="text-xs text-gray-500">{{ $submission->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-8">{{ __('student.no_recent_activity') }}</p>
                        @endif
                    </div>
                @endif

                <!-- Achievements Tab -->
                @if($activeTab === 'achievements')
                    <div class="space-y-6">
                        <!-- Learning Statistics -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white text-center">
                                <div class="text-3xl font-bold mb-2">{{ $learningStreak['current_streak'] }}</div>
                                <div class="text-blue-100">{{ __('student.current_streak') }}</div>
                            </div>
                            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white text-center">
                                <div class="text-3xl font-bold mb-2">{{ $learningStreak['longest_streak'] }}</div>
                                <div class="text-green-100">{{ __('student.longest_streak') }}</div>
                            </div>
                            <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white text-center">
                                <div class="text-3xl font-bold mb-2">{{ count($achievements) }}</div>
                                <div class="text-purple-100">{{ __('student.total_achievements') }}</div>
                            </div>
                        </div>

                        <!-- All Achievements -->
                        <div class="bg-white rounded-lg border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">{{ __('student.all_achievements') }}</h3>
                            </div>
                            <div class="p-6">
                                @if(count($achievements) > 0)
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($achievements as $achievement)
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
                                        <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('student.no_achievements_yet') }}</h3>
                                        <p class="text-gray-500">{{ __('student.start_learning_message') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
