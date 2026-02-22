<x-layouts.app.header :title="__('admin.user_profile') . ' - ' . $user->name">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <!-- Header -->
        <div class="bg-white overflow-hidden sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button onclick="history.back()" 
                                class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </button>
                        
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.user_profile') }}</h1>
                            <p class="text-gray-600">{{ $user->name }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($user->role === 'admin') bg-red-100 text-red-800
                            @elseif($user->role === 'professor') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800
                            @endif">
                            {{ __('admin.roles.' . $user->role) }}
                        </span>
                        
                        <a href="{{ route('admin.users') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            {{ __('admin.back_to_users') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- User Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white overflow-hidden sm:rounded-lg">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.basic_information') }}</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.name') }}</label>
                                <p class="text-sm text-gray-900">{{ $user->name }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.email') }}</label>
                                <p class="text-sm text-gray-900">{{ $user->email }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.role') }}</label>
                                <p class="text-sm text-gray-900">{{ __('admin.roles.' . $user->role) }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.locale') }}</label>
                                <p class="text-sm text-gray-900">{{ $user->locale ?? __('admin.not_set') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.created_at') }}</label>
                                <p class="text-sm text-gray-900">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.last_updated') }}</label>
                                <p class="text-sm text-gray-900">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Information -->
                @if($user->full_name || $user->cpf || $user->birth_date || $user->phone)
                    <div class="bg-white overflow-hidden sm:rounded-lg">
                        <div class="p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.personal_information') }}</h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($user->full_name)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.full_name') }}</label>
                                        <p class="text-sm text-gray-900">{{ $user->full_name }}</p>
                                    </div>
                                @endif
                                
                                @if($user->social_name)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.social_name') }}</label>
                                        <p class="text-sm text-gray-900">{{ $user->social_name }}</p>
                                    </div>
                                @endif
                                
                                @if($user->cpf)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.cpf') }}</label>
                                        <p class="text-sm text-gray-900">{{ $user->cpf }}</p>
                                    </div>
                                @endif
                                
                                @if($user->birth_date)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.birth_date') }}</label>
                                        <p class="text-sm text-gray-900">{{ $user->birth_date->format('d/m/Y') }}</p>
                                    </div>
                                @endif
                                
                                @if($user->phone)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.phone') }}</label>
                                        <p class="text-sm text-gray-900">{{ $user->phone }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- University Information -->
                @if($user->university || $user->course || $user->university_function || $user->education_level)
                    <div class="bg-white overflow-hidden sm:rounded-lg">
                        <div class="p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.university_information') }}</h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($user->university)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.university') }}</label>
                                        <p class="text-sm text-gray-900">{{ $user->university }}</p>
                                    </div>
                                @endif
                                
                                @if($user->course)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.course') }}</label>
                                        <p class="text-sm text-gray-900">{{ $user->course }}</p>
                                    </div>
                                @endif
                                
                                @if($user->university_function)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.university_function') }}</label>
                                        <p class="text-sm text-gray-900">{{ __('admin.functions.' . $user->university_function) }}</p>
                                    </div>
                                @endif
                                
                                @if($user->education_level)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.education_level') }}</label>
                                        <p class="text-sm text-gray-900">{{ __('admin.education_levels.' . $user->education_level) }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Avatar -->
                <div class="bg-white overflow-hidden sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="flex justify-center mb-4">
                            @if($user->hasAvatar())
                                <img class="w-24 h-24 rounded-full object-cover" 
                                     src="{{ $user->avatar_url }}" 
                                     alt="{{ $user->name }}">
                            @else
                                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center">
                                    <span class="text-2xl font-semibold text-gray-600">
                                        {{ substr($user->name, 0, 1) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white overflow-hidden sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.quick_actions') }}</h3>
                        
                        <div class="space-y-3">
                            <a href="{{ route('admin.users', ['role' => $user->role]) }}" 
                               class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                                {{ __('admin.view_similar_users') }}
                            </a>
                            
                            <button class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                {{ __('admin.edit_user') }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="bg-white overflow-hidden sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.statistics') }}</h3>
                        
                        <div class="space-y-4">
                            @if($user->isStudent())
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ __('admin.enrolled_courses') }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $user->enrolledCourses()->count() }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ __('admin.completed_lessons') }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $user->lessonProgress()->where('is_completed', true)->count() }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ __('admin.submitted_assignments') }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $user->submissions()->count() }}</span>
                                </div>
                            @elseif($user->isProfessor())
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ __('admin.teaching_courses') }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $user->teachingCourses()->count() }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ __('admin.teaching_modules') }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $user->teachingModules()->count() }}</span>
                                </div>
                            @endif
                            
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">{{ __('admin.account_age') }}</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $user->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app.header>
