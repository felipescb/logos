<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.system_overview') }}</h1>
        <p class="text-gray-600 mt-2">{{ __('admin.system_overview_description') }}</p>
    </div>

    <!-- System Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.total_users') }}</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $systemStats['total_users'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.total_courses') }}</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $systemStats['total_courses'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.submissions') }}</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $systemStats['total_submissions'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.active_sessions') }}</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $systemStats['active_sessions'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ ($systemStats['system_health'] ?? 0) >= 80 ? 'border-green-500' : (($systemStats['system_health'] ?? 0) >= 60 ? 'border-yellow-500' : 'border-red-500') }}">
            <div class="flex items-center">
                <div class="p-2 {{ ($systemStats['system_health'] ?? 0) >= 80 ? 'bg-green-100' : (($systemStats['system_health'] ?? 0) >= 60 ? 'bg-yellow-100' : 'bg-red-100') }} rounded-lg">
                    <svg class="w-6 h-6 {{ ($systemStats['system_health'] ?? 0) >= 80 ? 'text-green-600' : (($systemStats['system_health'] ?? 0) >= 60 ? 'text-yellow-600' : 'text-red-600') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">{{ __('admin.system_health') }}</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $systemStats['system_health'] ?? 0 }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- System Alerts -->
    @if(count($recentActivity['system_alerts'] ?? []) > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-6 h-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                {{ __('admin.system_alerts') }}
            </h3>
            <div class="space-y-3">
                @foreach($recentActivity['system_alerts'] ?? [] as $alert)
                    <div class="flex items-center p-3 rounded-lg border-l-4 
                        @if(($alert['type'] ?? '') === 'error') border-red-500 bg-red-50
                        @elseif(($alert['type'] ?? '') === 'warning') border-yellow-500 bg-yellow-50
                        @else border-blue-500 bg-blue-50 @endif">
                        <div class="text-2xl mr-3">{{ $alert['icon'] ?? '⚠️' }}</div>
                        <div class="flex-1">
                            <div class="font-medium text-gray-900">{{ $alert['message'] ?? 'Alert' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Recent Activity & Stats Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.recent_activity') }}</h3>
            <div class="space-y-4">
                <!-- Recent Enrollments -->
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('admin.recent_enrollments') }}</h4>
                    <div class="space-y-2">
                        @forelse($recentActivity['recent_enrollments'] ?? [] as $enrollment)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-900">{{ $enrollment->user_name }}</span>
                                <span class="text-gray-500">{{ $enrollment->course_name }}</span>
                                <span class="text-gray-400">{{ \Carbon\Carbon::parse($enrollment->created_at)->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">{{ __('admin.no_recent_enrollments') }}</p>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Submissions -->
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('admin.recent_submissions') }}</h4>
                    <div class="space-y-2">
                        @forelse($recentActivity['recent_submissions'] ?? [] as $submission)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-900">{{ $submission->student->name ?? 'Unknown' }}</span>
                                <span class="text-gray-500">{{ $submission->assignment->title ?? 'Unknown' }}</span>
                                <span class="text-gray-400">{{ $submission->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">{{ __('admin.no_recent_submissions') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Performance -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.course_performance') }}</h3>
            <div class="space-y-4">
                <!-- Top Courses by Completion -->
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('admin.top_completion_rates') }}</h4>
                    <div class="space-y-2">
                        @forelse($courseStats['completion_rates'] ?? [] as $course)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-900">{{ Str::limit($course['course_name'], 20) }}</span>
                                <span class="text-gray-500">{{ $course['completion_rate'] }}%</span>
                                <span class="text-gray-400">{{ $course['total_students'] }} {{ __('admin.students') }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">{{ __('admin.no_course_data_available') }}</p>
                        @endforelse
                    </div>
                </div>

                <!-- Popular Courses -->
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('admin.most_popular_courses') }}</h4>
                    <div class="space-y-2">
                        @forelse($courseStats['popular_courses'] ?? [] as $course)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-900">{{ Str::limit($course->name, 20) }}</span>
                                <span class="text-gray-500">{{ $course->students_count }} {{ __('admin.students') }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">{{ __('admin.no_course_data_available') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.user_statistics') }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Role Distribution -->
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-3">{{ __('admin.role_distribution') }}</h4>
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">{{ __('admin.roles.student') }}</span>
                        <span class="text-sm font-medium text-gray-900">{{ $userStats['role_distribution']['students'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">{{ __('admin.roles.professor') }}</span>
                        <span class="text-sm font-medium text-gray-900">{{ $userStats['role_distribution']['professors'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">{{ __('admin.roles.admin') }}</span>
                        <span class="text-sm font-medium text-gray-900">{{ $userStats['role_distribution']['admins'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- User Growth -->
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-3">{{ __('admin.user_growth') }}</h4>
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">{{ __('admin.new_this_month') }}</span>
                        <span class="text-sm font-medium text-gray-900">{{ $userStats['user_growth']['new_users_this_month'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">{{ __('admin.growth_rate') }}</span>
                        <span class="text-sm font-medium {{ ($userStats['user_growth']['growth_rate'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ ($userStats['user_growth']['growth_rate'] ?? 0) >= 0 ? '+' : '' }}{{ $userStats['user_growth']['growth_rate'] ?? 0 }}%
                        </span>
                    </div>
                </div>
            </div>

            <!-- Engagement -->
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-3">{{ __('admin.engagement') }}</h4>
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">{{ __('admin.active_users_7d') }}</span>
                        <span class="text-sm font-medium text-gray-900">{{ $userStats['active_users'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">{{ __('admin.avg_submissions') }}</span>
                        <span class="text-sm font-medium text-gray-900">{{ $courseStats['course_engagement']['avg_submissions_per_student'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.quick_actions') }}</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.users') }}" class="p-4 bg-blue-50 hover:bg-blue-100 rounded-lg text-center transition-colors">
                <svg class="w-8 h-8 text-blue-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                <span class="text-sm font-medium text-blue-900">{{ __('admin.manage_users') }}</span>
            </a>
            
            <a href="{{ route('admin.courses') }}" class="p-4 bg-green-50 hover:bg-green-100 rounded-lg text-center transition-colors">
                <svg class="w-8 h-8 text-green-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                </svg>
                <span class="text-sm font-medium text-green-900">{{ __('admin.manage_courses') }}</span>
            </a>
            
            <button class="p-4 bg-purple-50 hover:bg-purple-100 rounded-lg text-center transition-colors">
                <svg class="w-8 h-8 text-purple-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span class="text-sm font-medium text-purple-900">{{ __('admin.view_reports') }}</span>
            </button>
            
            <button class="p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg text-center transition-colors">
                <svg class="w-8 h-8 text-yellow-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-6H4v6zM4 5h6V4a2 2 0 00-2-2H4a2 2 0 00-2 2v6h2V5zm10 0h6V4a2 2 0 00-2-2h-6a2 2 0 00-2 2v6h2V5z"></path>
                </svg>
                <span class="text-sm font-medium text-yellow-900">{{ __('admin.system_settings') }}</span>
            </button>
        </div>
    </div>
</div>
