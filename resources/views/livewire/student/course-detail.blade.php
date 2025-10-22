<div class="min-h-screen bg-white">
    <x-page-header
        :title="$course->name"
        :subtitle="$course->description ?: __('student.no_description_available')"
        :image="$course->image_url"
        :image-alt="$course->name"
        :back-url="route('student.dashboard')"
        :progress="[
            ['label' => __('student.course_progress'), 'value' => $courseProgress . '%', 'color' => 'text-blue-600'],
            ['label' => __('student.assignments'), 'value' => $assignmentCompletion . '%', 'color' => 'text-green-600']
        ]"
    />

    <div class="w-full py-8 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-7 gap-6">
            <!-- Main Content (left) -->
            <div class="lg:col-span-5 order-2 lg:order-1">
                @php
                    $lastCompleted = \App\Models\LessonProgress::where('user_id', auth()->id())
                        ->whereHas('lesson', function($q) use ($course) { $q->where('course_id', $course->id); })
                        ->where('is_completed', true)
                        ->orderByDesc('completed_at')
                        ->first();
                    $nextFromProgress = $lastCompleted && $lastCompleted->lesson ? $lastCompleted->lesson->nextLesson() : null;
                    $featuredLesson = $nextFromProgress ?: $course->lessons->sortBy('order')->first();
                @endphp
                @if($featuredLesson && $activeTab === 'lessons')
                    <div class="mb-6">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900">{{ __('student.continue_learning') }}</h3>
                                            <p class="text-sm text-gray-600">{{ __('student.next_lesson_available') }}</p>
                                        </div>
                                    </div>
                                    <div class="ml-11">
                                        <div class="text-sm text-gray-500 mb-1">{{ __('student.lesson') }} {{ $featuredLesson->order }}</div>
                                        <h4 class="text-base font-semibold text-gray-900 mb-2">{{ $featuredLesson->title }}</h4>
                                        @if($featuredLesson->duration_minutes)
                                            <div class="text-sm text-gray-500 mb-3">
                                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $featuredLesson->duration_minutes }} {{ __('student.min') }}
                                            </div>
                                @endif
                            </div>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <a href="{{ route('student.lesson.view', $featuredLesson->id) }}" 
                                       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ __('student.start_lesson') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Course Announcements -->
                <div class="mb-6">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex items-center mb-4">
                            <svg class="w-6 h-6 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900">{{ __('student.course_announcements') }}</h3>
                        </div>
                        <livewire:student.announcement-display :course="$course" :limit="5" />
                    </div>
                </div>
                
                @if($activeTab === 'lessons')
                    <!-- Modules List for Modular Courses -->
                    @if($course->isModular())
                        <div class="space-y-6">
                            <!-- Course Modules Header -->
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">{{ __('student.course_modules') }}</h2>
                                        <p class="text-gray-600 mt-1">{{ __('student.select_module_to_view_lessons') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-500">{{ __('student.total_modules') }}</div>
                                        <div class="text-2xl font-bold text-blue-600">{{ $course->modules->count() }}</div>
                                    </div>
                                </div>
                                
                                <!-- Modules Grid -->
                                <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                                    @foreach($course->modules->sortBy('order') as $index => $module)
                                        @php
                                            $totalLessons = $module->lessons->count();
                                            $completedLessons = $module->lessons->filter(function($lesson) {
                                                $progress = \App\Models\LessonProgress::where([
                                                    'user_id' => auth()->id(),
                                                    'lesson_id' => $lesson->id
                                                ])->first();
                                                return $progress && $progress->is_completed;
                                            })->count();
                                            $progressPercentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                                            $isCompleted = $progressPercentage === 100;
                                            $isInProgress = $progressPercentage > 0 && $progressPercentage < 100;
                                        @endphp
                                        
                                        <div class="bg-white border-2 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer group relative overflow-hidden
                                                    {{ $isCompleted ? 'border-green-200 bg-green-50' : ($isInProgress ? 'border-blue-200 bg-blue-50' : 'border-gray-200 hover:border-blue-300') }}"
                                             wire:click="selectModule({{ $module->id }})">
                                            
                                            <!-- Module Status Badge -->
                                            <div class="absolute top-4 right-4 z-10">
                                                @if($isCompleted)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                        </svg>
                                                        {{ __('student.completed') }}
                                                    </span>
                                                @elseif($isInProgress)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                        </svg>
                                                        {{ __('student.in_progress') }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                        </svg>
                                                        {{ __('student.not_started') }}
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <!-- Module Number -->
                                            <div class="absolute top-4 left-4 z-10">
                                                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-sm font-bold text-gray-600 shadow-sm">
                                                    {{ $index + 1 }}
                                                </div>
                                            </div>
                                            
                                            <!-- Module Image -->
                                            <div class="h-48 bg-gray-100 overflow-hidden relative">
                                                @if($module->image)
                                                    <img src="{{ $module->image_url }}" 
                                                         alt="{{ $module->title }}" 
                                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 flex items-center justify-center">
                                                        <div class="text-center">
                                                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                            </svg>
                                                            <p class="text-xs text-gray-500 font-medium">{{ __('student.module') }} {{ $index + 1 }}</p>
                                                        </div>
                                                    </div>
                                                @endif
                                                
                                                <!-- Progress Overlay -->
                                                @if($progressPercentage > 0)
                                                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gray-200">
                                                        <div class="h-full bg-blue-500 transition-all duration-500" 
                                                             style="width: {{ $progressPercentage }}%"></div>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Module Content -->
                                            <div class="p-6">
                                                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-200 line-clamp-2">
                                                    {{ $module->title }}
                                                </h3>
                                                
                                                @if($module->description)
                                                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                                                        {{ Str::limit($module->description, 120) }}
                                                    </p>
                                                @endif
                                                
                                                <!-- Module Stats -->
                                                <div class="space-y-3">
                                                    <div class="flex items-center justify-between text-sm">
                                                        <span class="text-gray-500">{{ __('student.lessons') }}</span>
                                                        <span class="font-semibold text-gray-900">{{ $totalLessons }}</span>
                                                    </div>
                                                    
                                                    <div class="flex items-center justify-between text-sm">
                                                        <span class="text-gray-500">{{ __('student.completed') }}</span>
                                                        <span class="font-semibold {{ $isCompleted ? 'text-green-600' : 'text-gray-900' }}">
                                                            {{ $completedLessons }}/{{ $totalLessons }}
                                                        </span>
                                                    </div>
                                                    
                                                    <!-- Progress Bar -->
                                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                                        <div class="h-2 rounded-full transition-all duration-500 {{ $isCompleted ? 'bg-green-500' : 'bg-blue-500' }}" 
                                                             style="width: {{ $progressPercentage }}%"></div>
                                                    </div>
                                                    
                                                    <div class="flex items-center justify-between text-xs text-gray-500">
                                                        <span>{{ $progressPercentage }}% {{ __('student.complete') }}</span>
                                                        @if($module->primaryProfessor)
                                                            <span class="truncate ml-2">{{ $module->primaryProfessor->name }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <!-- Action Button -->
                                                <div class="mt-4 pt-4 border-t border-gray-100">
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-sm font-medium text-blue-600 group-hover:text-blue-700">
                                                            {{ $isCompleted ? __('student.review_module') : ($isInProgress ? __('student.continue_learning') : __('student.start_module')) }}
                                                        </span>
                                                        <svg class="w-5 h-5 text-blue-600 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Non-Modular Course - Show Lessons Overview -->
                    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('student.course_lessons') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('student.select_lesson_to_start_learning') }}
                        </p>
                        </div>
                    @endif
                @elseif($activeTab === 'module-lessons' && $selectedModule)
                    <!-- Selected Module Lessons -->
                    <div class="space-y-6">
                        <!-- Module Header -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <button wire:click="backToModules" 
                                            class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                        </svg>
                                    </button>
                                    <div>
                                        <h2 class="text-xl font-semibold text-gray-900">{{ $selectedModule->title }}</h2>
                                        @if($selectedModule->description)
                                            <p class="text-gray-600 mt-1">{{ $selectedModule->description }}</p>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Module Image -->
                                @if($selectedModule->image)
                                    <div class="flex-shrink-0">
                                        <img src="{{ $selectedModule->image_url }}" 
                                             alt="{{ $selectedModule->title }}" 
                                             class="w-20 h-20 object-cover rounded-lg">
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Module Stats -->
                            @php
                                $totalLessons = $selectedModule->lessons->count();
                                $completedLessons = $selectedModule->lessons->filter(function($lesson) {
                                    $progress = \App\Models\LessonProgress::where([
                                        'user_id' => auth()->id(),
                                        'lesson_id' => $lesson->id
                                    ])->first();
                                    return $progress && $progress->is_completed;
                                })->count();
                                $progressPercentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                            @endphp
                            
                            <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                <span>{{ $totalLessons }} {{ __('student.lessons') }} • {{ $completedLessons }} {{ __('student.completed') }}</span>
                                <span>{{ $progressPercentage }}% {{ __('student.complete') }}</span>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                                     style="width: {{ $progressPercentage }}%"></div>
                            </div>
                        </div>
                        
                        <!-- Module Professor -->
                        @if($selectedModule->primaryProfessor)
                            <div class="bg-white rounded-lg shadow-sm">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('student.module_instructor') }}</h3>
                                    
                                    <div class="flex items-start space-x-4">
                                        <!-- Professor Avatar -->
                                        <div class="flex-shrink-0">
                                            @if($selectedModule->primaryProfessor->hasAvatar())
                                                <img class="w-16 h-16 rounded-full object-cover" 
                                                     src="{{ $selectedModule->primaryProfessor->avatar_url }}" 
                                                     alt="{{ $selectedModule->primaryProfessor->name }}">
                                            @else
                                                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <span class="text-xl font-semibold text-blue-600">
                                                        {{ substr($selectedModule->primaryProfessor->name, 0, 1) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Professor Info -->
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-lg font-semibold text-gray-900">{{ $selectedModule->primaryProfessor->name }}</h4>
                                            <p class="text-sm text-gray-600 mb-2">{{ $selectedModule->primaryProfessor->email }}</p>
                                            
                                            <!-- Professor Description/Bio -->
                                            <div class="text-sm text-gray-700">
                                                <p>{{ __('student.module_instructor_description') }}</p>
                                            </div>
                                            
                                            <!-- Contact Button -->
                                            <div class="mt-4">
                                                <button class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                    </svg>
                                                    {{ __('student.contact_instructor') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Lessons List -->
                        <div class="bg-white rounded-lg shadow-sm">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('student.module_lessons') }}</h3>
                                
                                <div class="space-y-3">
                                    @forelse($selectedModule->lessons->sortBy('order') as $lesson)
                                        <a href="{{ route('student.lesson.view', $lesson->id) }}" 
                                           class="block p-4 border border-gray-200 rounded-lg hover:border-gray-300 hover:bg-gray-50 transition-colors duration-200 group">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-4">
                                                    <!-- Lesson Number -->
                                                    <div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">
                                                        {{ $lesson->order }}
                                                    </div>
                                                    
                                                    <!-- Lesson Info -->
                                                    <div class="flex-1 min-w-0">
                                                        <h4 class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors duration-200">
                                                            {{ $lesson->title }}
                                                        </h4>
                                                        @if($lesson->duration_minutes)
                                                            <p class="text-xs text-gray-500 mt-1">{{ $lesson->duration_minutes }} {{ __('student.min') }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <!-- Lesson Status -->
                                                <div class="flex items-center space-x-3">
                                                    @if($this->getLessonProgress($lesson->id))
                                                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                        </svg>
                                                    @endif
                                                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="text-center py-8">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('student.no_lessons_available') }}</h3>
                                            <p class="mt-1 text-sm text-gray-500">{{ __('student.no_lessons_in_module') }}</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Module Assignments -->
                        @php
                            $moduleAssignments = $selectedModule->lessons->flatMap(function($lesson) {
                                return $lesson->assignments;
                            });
                        @endphp
                        
                        @if($moduleAssignments->count() > 0)
                            <div class="bg-white rounded-lg shadow-sm">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('student.module_assignments') }}</h3>
                                    
                                    <div class="space-y-3">
                                        @foreach($moduleAssignments as $assignment)
                                            @php
                                                $status = $this->getAssignmentStatus($assignment->id);
                                            @endphp
                                            
                                            <a href="{{ route('student.assignment.view', $assignment->id) }}" 
                                               class="block p-4 border border-gray-200 rounded-lg hover:border-gray-300 hover:bg-gray-50 transition-colors duration-200 group">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex-1 min-w-0">
                                                        <h4 class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors duration-200">
                                                            {{ $assignment->title }}
                                                        </h4>
                                                        @if($assignment->due_date)
                                                            <p class="text-xs text-gray-500 mt-1">
                                                                {{ __('student.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Assignment Status -->
                                                    <div class="flex items-center space-x-3">
                                                        @if($status === 'graded')
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                                {{ __('student.graded') }}
                                                            </span>
                                                        @elseif($status === 'submitted')
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                                {{ __('student.submitted') }}
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                                {{ __('student.not_started') }}
                                                            </span>
                                                        @endif
                                                        
                                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @elseif($activeTab === 'assignments')
                    <!-- Assignments Overview -->
                    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('student.course_assignments') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('student.select_assignment_to_view_submit') }}
                        </p>
                    </div>
                @elseif($activeTab === 'discussion')
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex items-center mb-4">
                            <svg class="w-6 h-6 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v7a2 2 0 01-2 2H7l-4 4V10a2 2 0 012-2h2"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900">{{ __('student.discussion') }}</h3>
                        </div>

                        <div id="fb-root"></div>
                        <script>
                            window.fbAsyncInit = function() {
                                var appId = "{{ config('services.facebook.app_id') }}";
                                FB.init({
                                    appId: appId || undefined,
                                    xfbml: true,
                                    version: 'v24.0'
                                });
                                if (window.FB && document.querySelector('.fb-comments')) {
                                    FB.XFBML.parse();
                                }
                            };
                            (function(d, s, id) {
                                var js, fjs = d.getElementsByTagName(s)[0];
                                if (d.getElementById(id)) { if (window.FB) { FB.XFBML.parse(); } return; }
                                js = d.createElement(s); js.id = id; js.crossOrigin = 'anonymous';
                                var locale = "{{ app()->getLocale() === 'pt_BR' ? 'pt_BR' : 'en_US' }}";
                                var appId = "{{ config('services.facebook.app_id') }}";
                                js.src = 'https://connect.facebook.net/' + locale + '/sdk.js#xfbml=1&version=v24.0' + (appId ? '&appId=' + appId : '');
                                fjs.parentNode.insertBefore(js, fjs);
                            }(document, 'script', 'facebook-jssdk'));
                        </script>

                        <div class="fb-comments"
                             data-href="{{ route('student.course.view', $course->id) }}?tab=discussion"
                             data-width="100%"
                             data-numposts="10"
                             data-order-by="reverse_time"></div>
                    </div>
                @else
                    <!-- No Selection State -->
                    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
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

            <!-- Sidebar - Course Navigation (right) -->
            <div class="lg:col-span-2 order-1 lg:order-2">
                <div class="bg-white rounded-lg shadow-sm p-3 lg:sticky lg:top-4 lg:max-h-[calc(100vh-2rem)] lg:overflow-y-auto">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">{{ __('student.course_content') }}</h3>
                        
                        <!-- Professor Information -->
                        <div class="mb-4 pb-4 border-b border-gray-200">
                            <h4 class="text-xs font-medium text-gray-900 mb-2">{{ __('student.course_instructor') }}</h4>
                            @if($course->isModular())
                                <!-- Modular Course - Show all professors -->
                                <div class="space-y-2">
                                    @foreach($course->professors as $professor)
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
                                @if($course->professors->count() > 0)
                                    @php $mainProfessor = $course->professors->first(); @endphp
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
                        <button wire:click="setActiveTab('lessons')" 
                                class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 {{ $activeTab === 'lessons' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                            {{ __('student.lessons') }}
                        </button>
                        <a href="{{ route('student.course.assignments', $course->id) }}" 
                           class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 text-gray-600 hover:text-gray-900 text-center">
                            {{ __('student.assignments') }}
                        </a>
                        <button wire:click="setActiveTab('discussion')"
                                class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 {{ $activeTab === 'discussion' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                            {{ __('student.discussion') }}
                        </button>
                    </div>

                                            @if($activeTab === 'lessons')
                        <!-- Modular Course Navigation -->
                        @if($course->isModular())
                            <div class="space-y-3" x-data="{ open: {} }">
                                <!-- Course Overview -->
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                        <span class="text-sm font-semibold text-blue-900">{{ __('student.course_overview') }}</span>
                                    </div>
                                    <div class="text-xs text-blue-700">
                                        {{ $course->modules->count() }} {{ __('student.modules') }} • 
                                        {{ $course->lessons->count() }} {{ __('student.lessons') }}
                                    </div>
                                </div>

                                <!-- Modules List -->
                                <div class="space-y-2">
                                    @foreach($course->modules->sortBy('order') as $index => $mod)
                                    @php
                                        $total = $mod->lessons->count();
                                        $done = $mod->lessons->filter(function($l){
                                            $p = \App\Models\LessonProgress::where(['user_id'=>auth()->id(),'lesson_id'=>$l->id])->first();
                                            return $p && $p->is_completed;
                                        })->count();
                                        $pct = $total > 0 ? round(($done/$total)*100) : 0;
                                            $isCompleted = $pct === 100;
                                            $isInProgress = $pct > 0 && $pct < 100;
                                    @endphp
                                        
                                        <div class="border rounded-lg overflow-hidden {{ $isCompleted ? 'border-green-200 bg-green-50' : ($isInProgress ? 'border-blue-200 bg-blue-50' : 'border-gray-200') }}">
                                            <!-- Module Header -->
                                            <div class="p-3">
                                                <div class="flex items-center justify-between mb-2">
                                                    <div class="flex items-center space-x-2">
                                                        <div class="w-6 h-6 bg-white rounded-full flex items-center justify-center text-xs font-bold text-gray-600 shadow-sm">
                                                            {{ $index + 1 }}
                                            </div>
                                                        <div class="flex-1 min-w-0">
                                                            <h4 class="text-sm font-semibold text-gray-900 truncate">{{ $mod->title }}</h4>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Module Status -->
                                                        <div class="flex items-center space-x-2">
                                                        @if($isCompleted)
                                                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                            </svg>
                                                        @elseif($isInProgress)
                                                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                                            @endif
                                                        </div>
                                                </div>
                                                
                                                <!-- Module Progress -->
                                                <div class="space-y-2">
                                                    <div class="flex items-center justify-between text-xs text-gray-600">
                                                        <span>{{ $done }}/{{ $total }} {{ __('student.completed') }}</span>
                                                        <span class="font-semibold">{{ $pct }}%</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                                                        <div class="h-1.5 rounded-full transition-all duration-300 {{ $isCompleted ? 'bg-green-500' : 'bg-blue-500' }}" 
                                                             style="width: {{ $pct }}%"></div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Module Actions -->
                                                <div class="flex items-center justify-between mt-3">
                                                    <button @click="open['m{{ $mod->id }}'] = !open['m{{ $mod->id }}']" 
                                                            class="flex items-center space-x-1 text-xs text-gray-600 hover:text-gray-900 transition-colors duration-150">
                                                        <span>{{ __('student.view_lessons') }}</span>
                                                        <svg class="w-3 h-3" :class="open['m{{ $mod->id }}'] ? 'transform rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                        </svg>
                                                    </button>
                                                    
                                                    @if($mod->primaryProfessor)
                                                        <div class="text-xs text-gray-500 truncate max-w-24">
                                                            {{ $mod->primaryProfessor->name }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <!-- Lessons List -->
                                            <div class="border-t border-gray-200 bg-white" x-show="open['m{{ $mod->id }}']" x-collapse>
                                                <div class="p-2 space-y-1">
                                                    @foreach($mod->lessons->sortBy('order') as $lesson)
                                                        <a href="{{ route('student.lesson.view', $lesson->id) }}" 
                                                           class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 transition-colors duration-150 group">
                                                            <div class="flex items-center space-x-2 flex-1 min-w-0">
                                                                <div class="w-5 h-5 bg-gray-100 rounded-full flex items-center justify-center text-xs font-medium text-gray-600">
                                                                    {{ $lesson->order }}
                                                                </div>
                                                                <span class="text-sm text-gray-900 truncate group-hover:text-blue-600 transition-colors duration-150">
                                                                    {{ $lesson->title }}
                                                                </span>
                                                            </div>
                                                            <div class="flex items-center space-x-1">
                                                                @if($lesson->duration_minutes)
                                                                    <span class="text-xs text-gray-500">{{ $lesson->duration_minutes }}min</span>
                                                                @endif
                                                                @if($this->getLessonProgress($lesson->id))
                                                                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                                    </svg>
                                                                @else
                                                                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                                    </svg>
                                                                @endif
                                                    </div>
                                                </a>
                                            @endforeach
                                                </div>
                                        </div>
                                    </div>
                                @endforeach
                                </div>
                            </div>
                        @else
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
                        @endif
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
        </div>
    </div>
</div>
