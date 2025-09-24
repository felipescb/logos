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
                    <p class="text-gray-600 mt-2">{{ $course->description ?: __('admin.no_description_available') }}</p>
                    <div class="flex items-center mt-3 text-sm text-gray-500">
                        <span>{{ __('admin.students') }}: {{ $course->students()->count() }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ __('admin.lessons') }}: {{ $course->lessons()->count() }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ __('admin.assignments') }}: {{ $course->assignments()->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Tabs -->
    <div class="bg-white rounded-lg shadow">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8 px-6">
                <button wire:click="setActiveTab('overview')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ __('admin.overview') }}
                </button>
                <button wire:click="setActiveTab('settings')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'settings' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ __('admin.settings') ?? 'Settings' }}
                </button>
                @if(!$course->isModular())
                <button wire:click="setActiveTab('lessons')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'lessons' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ __('admin.lessons') }}
                </button>
                @else
                    <button wire:click="setActiveTab('modules')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'modules' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        {{ __('admin.modules') ?? 'Modules' }}
                    </button>
                @endif
                <button wire:click="setActiveTab('assignments')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'assignments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ __('admin.assignments') }}
                </button>
                <button wire:click="setActiveTab('users')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'users' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ __('admin.users') }}
                </button>
            </nav>
        </div>

        <div class="p-6">
            @if($activeTab === 'overview')
                <!-- Overview Tab -->
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600">{{ $course->students()->count() }}</div>
                            <div class="text-sm text-gray-600">{{ __('admin.total_students') }}</div>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <div class="text-2xl font-bold text-green-600">{{ $course->lessons()->count() }}</div>
                            <div class="text-sm text-gray-600">{{ __('admin.total_lessons') }}</div>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-lg">
                            <div class="text-2xl font-bold text-purple-600">{{ $course->assignments()->count() }}</div>
                            <div class="text-sm text-gray-600">{{ __('admin.total_assignments') }}</div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Recent Lessons -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-3">{{ __('admin.recent_lessons') }}</h4>
                            @if($course->lessons->count() > 0)
                                <div class="space-y-2">
                                    @foreach($course->lessons->take(5) as $lesson)
                                        <div class="text-sm text-gray-600">{{ $lesson->title }}</div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">{{ __('admin.no_lessons_yet') }}</p>
                            @endif
                        </div>
                        
                        <!-- Recent Assignments -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-3">{{ __('admin.recent_assignments') }}</h4>
                            @if($course->assignments->count() > 0)
                                <div class="space-y-2">
                                    @foreach($course->assignments->take(5) as $assignment)
                                        <div class="text-sm text-gray-600">{{ $assignment->title }}</div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">{{ __('admin.no_assignments_yet') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @elseif($activeTab === 'settings')
                <!-- Settings Tab -->
                <div class="space-y-6 max-w-3xl">
                    <div>
                        <label for="course_name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.course_name') }}</label>
                        <input wire:model="courseName" id="course_name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                        @error('courseName') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="course_description" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.description') }}</label>
                        <textarea wire:model="courseDescription" id="course_description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"></textarea>
                        @error('courseDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="course_image" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.course_image') ?? 'Course Image' }}</label>
                        <input wire:model="courseImage" id="course_image" type="file" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                        @error('courseImage') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        @if($course->image_url)
                            <div class="mt-2">
                                <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="w-40 h-28 object-cover rounded border" />
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end">
                        <button wire:click="saveCourseSettings" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.save_changes') ?? 'Save Changes' }}</button>
                    </div>
                </div>
            @elseif($activeTab === 'lessons')
                <!-- Lessons Tab -->
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('admin.course_lessons') }}</h3>
                        <button wire:click="showCreateLesson" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('admin.add_lesson') }}
                        </button>
                    </div>
                    
                    @if($course->lessons->count() > 0)
                        <div class="space-y-4">
                            @if($course->isModular())
                                @foreach($course->modules->sortBy('order') as $module)
                                    <div class="bg-white p-4 rounded-lg border">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="font-semibold text-gray-800">{{ $module->title }}</div>
                                            <span class="text-xs text-gray-500">Module {{ $module->order }}</span>
                                        </div>
                                        <ul class="space-y-2" id="module-lessons-{{ $module->id }}">
                                            @foreach($module->lessons->sortBy('order') as $lesson)
                                                <li class="bg-gray-50 p-3 rounded border" draggable="true"
                                                    ondragstart="event.dataTransfer.setData('text/plain', '{{ $lesson->id }}');"
                                                    ondragover="event.preventDefault();"
                                                    ondrop="(function(e){ e.preventDefault(); const draggedId = e.dataTransfer.getData('text/plain'); const ids=[...e.currentTarget.parentElement.querySelectorAll('li')].map(li=>li.getAttribute('data-id')); const idx=ids.indexOf(draggedId); if(idx>-1){ ids.splice(idx,1);} const targetId=e.currentTarget.getAttribute('data-id'); const targetIdx=ids.indexOf(targetId); ids.splice(targetIdx,0,draggedId); Livewire.dispatch('callComponentMethod', {component: 'admin.course-management', method: 'reorderModuleLessons', params: [{{ $module->id }}, ids]}); })(event)"
                                                    data-id="{{ $lesson->id }}">
                                                    <div class="flex justify-between items-start">
                                                        <div class="flex-1">
                                                            <h4 class="font-medium text-gray-900">{{ $lesson->title }}</h4>
                                                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($lesson->content, 100) }}</p>
                                                        </div>
                                                        <div class="flex space-x-2 ml-4">
                                                            <button wire:click="showEditLesson({{ $lesson->id }})" class="text-blue-600 hover:text-blue-900 cursor-pointer">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                                </svg>
                                                            </button>
                                                            <button wire:click="deleteLesson({{ $lesson->id }})" class="text-red-600 hover:text-red-900 cursor-pointer"
                                                                    onclick="return confirm('{{ __('admin.delete_confirmation_lesson') }}')">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            @else
                                @foreach($course->lessons->sortBy('order') as $lesson)
                                    <div class="bg-gray-50 p-4 rounded-lg border" draggable="true"
                                         ondragstart="event.dataTransfer.setData('text/plain', '{{ $lesson->id }}');"
                                         ondragover="event.preventDefault();"
                                         ondrop="(function(e){ e.preventDefault(); const draggedId = e.dataTransfer.getData('text/plain'); const ids=[...e.currentTarget.parentElement.querySelectorAll('[draggable]')].map(el=>el.getAttribute('data-id')); const idx=ids.indexOf(draggedId); if(idx>-1){ ids.splice(idx,1);} const targetId=e.currentTarget.getAttribute('data-id'); const targetIdx=ids.indexOf(targetId); ids.splice(targetIdx,0,draggedId); Livewire.dispatch('callComponentMethod', {component: 'admin.course-management', method: 'reorderLessons', params: [ids]}); })(event)"
                                         data-id="{{ $lesson->id }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900">{{ $lesson->title }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($lesson->content, 100) }}</p>
                                            @if($lesson->duration_minutes)
                                                <p class="text-xs text-gray-500 mt-1">{{ __('admin.duration') }}: {{ $lesson->duration_minutes }} {{ __('admin.minutes') }}</p>
                                            @endif
                                        </div>
                                        <div class="flex space-x-2 ml-4">
                                            <button wire:click="showEditLesson({{ $lesson->id }})" class="text-blue-600 hover:text-blue-900 cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                            <button wire:click="deleteLesson({{ $lesson->id }})" class="text-red-600 hover:text-red-900 cursor-pointer"
                                                    onclick="return confirm('{{ __('admin.delete_confirmation_lesson') }}')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @endif
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p>{{ __('admin.no_lessons_created_yet') }}</p>
                            <button wire:click="showCreateLesson" class="mt-2 text-blue-600 hover:text-blue-800">{{ __('admin.create_first_lesson') }}</button>
                        </div>
                    @endif
                </div>
            @elseif($activeTab === 'modules' && $course->isModular())
                <!-- Modules Tab: hierarchical view -->
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('admin.course_modules') ?? 'Course Modules' }}</h3>
                        <button wire:click="showCreateModule" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('admin.add_module') ?? 'Add Module' }}
                        </button>
                    </div>

                    @forelse($course->modules->sortBy('order') as $module)
                        <div class="bg-white rounded-lg border border-gray-200">
                            <div class="p-4 flex items-start justify-between">
                                <div>
                                    <div class="flex items-center gap-3">
                                        <h4 class="font-medium text-gray-900">{{ $module->title }}</h4>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Module {{ $module->order }}</span>
                                    </div>
                                    @if($module->description)
                                        <p class="text-sm text-gray-600 mt-1">{{ $module->description }}</p>
                                    @endif
                                    @if($module->image_url)
                                        <div class="mt-2">
                                            <img src="{{ $module->image_url }}" alt="{{ $module->title }}" class="w-40 h-28 object-cover rounded border" />
                                        </div>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <button wire:click="showCreateLessonForModule({{ $module->id }})" class="px-2 py-1 text-xs bg-green-600 hover:bg-green-700 text-white rounded">{{ __('admin.add_lesson') }}</button>
                                    <button wire:click="showEditModule({{ $module->id }})" class="text-blue-600 hover:text-blue-900 cursor-pointer">{{ __('admin.edit') }}</button>
                                    <button wire:click="deleteModule({{ $module->id }})" class="text-red-600 hover:text-red-900 cursor-pointer" onclick="return confirm('{{ __('admin.delete_confirmation_module') ?? 'Are you sure you want to delete this module?' }}')">{{ __('admin.delete') }}</button>
                                </div>
                            </div>

                            <div class="border-t bg-gray-50">
                                <div class="px-4 py-3 flex items-center justify-between">
                                    <div class="text-sm font-medium text-gray-700">{{ __('admin.lessons') }}</div>
                                    @if($module->lessons->isNotEmpty())
                                        <div class="text-xs text-gray-500">{{ $module->lessons->count() }} {{ __('admin.lessons') }}</div>
                                    @endif
                                </div>
                                <ul class="px-4 pb-4 space-y-2">
                                    @forelse($module->lessons->sortBy('order') as $lesson)
                                        <li class="bg-white p-3 rounded border">
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <div class="font-medium text-gray-900">{{ $lesson->title }}</div>
                                                    <div class="text-xs text-gray-500 mt-1">{{ __('admin.order') ?? 'Order' }}: {{ $lesson->order }}</div>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <button wire:click="showCreateAssignmentForLesson({{ $lesson->id }})" class="px-2 py-1 text-xs bg-purple-600 hover:bg-purple-700 text-white rounded">{{ __('admin.add_assignment') }}</button>
                                                    <button wire:click="showEditLesson({{ $lesson->id }})" class="text-blue-600 hover:text-blue-900 cursor-pointer">{{ __('admin.edit') }}</button>
                                                    <button wire:click="deleteLesson({{ $lesson->id }})" class="text-red-600 hover:text-red-900 cursor-pointer" onclick="return confirm('{{ __('admin.delete_confirmation_lesson') }}')">{{ __('admin.delete') }}</button>
                                                </div>
                                            </div>
                                            @if($lesson->assignments->isNotEmpty())
                                                <div class="mt-3 pl-3 border-l">
                                                    <div class="text-xs font-medium text-gray-700 mb-2">{{ __('admin.assignments') }}</div>
                                                    <ul class="space-y-2">
                                                        @foreach($lesson->assignments as $ass)
                                                            <li class="bg-gray-50 p-2 rounded border">
                                                                <div class="flex items-start justify-between">
                                                                    <div>
                                                                        <div class="text-sm text-gray-900">{{ $ass->title }}</div>
                                                                        @if($ass->due_date)
                                                                            <div class="text-xs text-gray-500">{{ __('admin.due') }}: {{ $ass->due_date->locale('pt_BR')->translatedFormat('d \\d\\e M \\d\\e Y') }}</div>
                                                                        @endif
                                                                    </div>
                                                                    <div class="flex items-center gap-2">
                                                                        <button wire:click="showAssignmentFiles({{ $ass->id }})" class="text-green-600 hover:text-green-900 cursor-pointer">{{ __('admin.manage_files') }}</button>
                                                                        <button wire:click="showEditAssignment({{ $ass->id }})" class="text-blue-600 hover:text-blue-900 cursor-pointer">{{ __('admin.edit') }}</button>
                                                                        <button wire:click="deleteAssignment({{ $ass->id }})" class="text-red-600 hover:text-red-900 cursor-pointer" onclick="return confirm('{{ __('admin.delete_confirmation_assignment') }}')">{{ __('admin.delete') }}</button>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        </li>
                                    @empty
                                        <li class="text-sm text-gray-500">{{ __('admin.no_lessons_created_yet') }}</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500">
                            <p>{{ __('admin.no_modules_created_yet') ?? 'No modules created yet.' }}</p>
                            <button wire:click="showCreateModule" class="mt-2 text-indigo-600 hover:text-indigo-800">{{ __('admin.create_first_module') ?? 'Create first module' }}</button>
                        </div>
                    @endforelse
                </div>
            @elseif($activeTab === 'assignments')
                <!-- Assignments Tab -->
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('admin.course_assignments') }}</h3>
                        <button wire:click="showCreateAssignment" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('admin.add_assignment') }}
                        </button>
                    </div>
                    
                    @if($course->assignments->count() > 0)
                        <div class="space-y-4">
                            @foreach($course->assignments as $assignment)
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900">{{ $assignment->title }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($assignment->description, 100) }}</p>
                                            <div class="flex items-center mt-2 space-x-4 text-xs text-gray-500">
                                                @if($assignment->due_date)
                                                    <span>{{ __('admin.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</span>
                                                @endif
                                                <span>{{ __('admin.max_grade') }}: {{ $assignment->max_grade }}</span>
                                                @if($assignment->lesson)
                                                    <span>{{ __('admin.lesson') }}: {{ $assignment->lesson->title }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex space-x-2 ml-4">
                                            <button wire:click="showAssignmentFiles({{ $assignment->id }})" 
                                                    class="text-green-600 hover:text-green-900 cursor-pointer" title="{{ __('admin.manage_files') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a2 2 0 11-2.828-2.828l6.586-6.586A6 6 0 0121.172 7z"></path>
                                                </svg>
                                            </button>
                                            <button wire:click="showEditAssignment({{ $assignment->id }})" class="text-blue-600 hover:text-blue-900 cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                            <button wire:click="deleteAssignment({{ $assignment->id }})" class="text-red-600 hover:text-red-900 cursor-pointer"
                                                    onclick="return confirm('{{ __('admin.delete_confirmation_assignment') }}')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p>{{ __('admin.no_assignments_created_yet') }}</p>
                            <button wire:click="showCreateAssignment" class="mt-2 text-blue-600 hover:text-blue-800">{{ __('admin.create_first_assignment') }}</button>
                        </div>
                    @endif
                </div>
            @elseif($activeTab === 'users')
                <!-- Users Tab -->
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('admin.course_users') }}</h3>
                        <button wire:click="$dispatch('showUserAssignmentModal', { courseId: {{ $course->id }} })" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            {{ __('admin.manage_users') }}
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Professors -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-3">{{ __('admin.professors') }} ({{ $course->professors->count() }})</h4>
                            @if($course->professors->count() > 0)
                                <div class="space-y-2">
                                    @foreach($course->professors as $professor)
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-700">{{ $professor->name }}</span>
                                            <span class="text-xs text-gray-500">{{ $professor->email }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">{{ __('admin.no_professors_assigned') }}</p>
                            @endif
                        </div>
                        
                        <!-- Students -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-3">{{ __('admin.students') }} ({{ $course->students->count() }})</h4>
                            @if($course->students->count() > 0)
                                <div class="space-y-2 max-h-40 overflow-y-auto">
                                    @foreach($course->students as $student)
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-700">{{ $student->name }}</span>
                                            <span class="text-xs text-gray-500">{{ $student->email }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">{{ __('admin.no_students_enrolled') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Lesson Modal -->
    @if($showLessonModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
        <div class="relative top-20 mx-auto p-6 border w-[1200px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop="">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingLessonId ? __('admin.edit_lesson') : __('admin.create_new_lesson') }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-800 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="space-y-4">
                <div>
                    <label for="lesson_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.lesson_title') }}</label>
                    <input wire:model="lessonTitle" id="lesson_title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('lessonTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="lesson_image" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.lesson_image') ?? 'Lesson Image (Optional)' }}</label>
                    <input 
                        wire:model="lessonImage" 
                        id="lesson_image" 
                        type="file" 
                        accept="image/*" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                    />
                    <p class="text-xs text-gray-500 mt-1">{{ __('admin.image_upload_info') ?? 'Supports JPG, PNG, GIF. Max size: 2MB' }}</p>
                    @error('lessonImage') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="lesson_content" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.lesson_content') }}</label>
                    <textarea wire:model="lessonContent" id="lesson_content" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"></textarea>
                    @error('lessonContent') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($course->isModular())
                    <div>
                        <label for="lesson_module" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module') ?? 'Module' }}</label>
                        <select wire:model="lessonModuleId" id="lesson_module" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900">
                            <option value="">{{ __('admin.select_a_module') ?? 'Select a module' }}</option>
                            @foreach($course->modules as $m)
                                <option value="{{ $m->id }}">{{ $m->title }}</option>
                            @endforeach
                        </select>
                        @error('lessonModuleId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    @endif
                    <div>
                        <label for="lesson_video_url" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.video_url_optional') }}</label>
                        <input wire:model="lessonVideoUrl" id="lesson_video_url" type="url" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                        @error('lessonVideoUrl') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                </div>
                
                <div>
                    <label for="lesson_order" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.lesson_order') }}</label>
                    <input wire:model="lessonOrder" id="lesson_order" type="number" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('lessonOrder') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="lesson_objectives" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.learning_objectives_optional') }}</label>
                    <textarea wire:model="lessonLearningObjectives" id="lesson_objectives" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"></textarea>
                    @error('lessonLearningObjectives') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.cancel') }}</button>
                <button wire:click="saveLesson" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ $editingLessonId ? __('admin.update_lesson') : __('admin.create_lesson') }}</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Assignment Modal -->
    @if($showAssignmentModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
        <div class="relative top-20 mx-auto p-6 border w-[1200px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop="">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingAssignmentId ? __('admin.edit_assignment') : __('admin.create_new_assignment') }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-800 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="space-y-6">
                <div>
                    <label for="assignment_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.assignment_title') }}</label>
                    <input wire:model="assignmentTitle" id="assignment_title" type="text" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('assignmentTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="assignment_description" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.assignment_description') }}</label>
                    <textarea wire:model="assignmentDescription" id="assignment_description" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900 resize-none"></textarea>
                    @error('assignmentDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="assignment_lesson" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.associated_lesson') }}</label>
                        <select wire:model="selectedLessonId" id="assignment_lesson" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900">
                            <option value="">{{ __('admin.select_a_lesson') }}</option>
                            @foreach($course->lessons as $lesson)
                                <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                            @endforeach
                        </select>
                        @error('selectedLessonId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="assignment_due_date" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.due_date_optional') }}</label>
                        <input wire:model="assignmentDueDate" id="assignment_due_date" type="date" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                        @error('assignmentDueDate') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="assignment_max_grade" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.max_grade') }}</label>
                        <input wire:model="assignmentMaxGrade" id="assignment_max_grade" type="number" min="1" max="1000" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                        @error('assignmentMaxGrade') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4 mt-8">
                <button wire:click="closeModal" class="px-6 py-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.cancel') }}</button>
                <button wire:click="saveAssignment" class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ $editingAssignmentId ? __('admin.update_assignment') : __('admin.create_assignment') }}</button>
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
                    <h3 class="text-lg font-medium text-gray-900">{{ __('admin.manage_assignment_files') }}</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-900 mb-2">{{ $editingAssignmentForFiles->title }}</h4>
                    <div class="text-sm text-gray-600">
                        <p><strong>{{ __('admin.lesson') }}:</strong> {{ $editingAssignmentForFiles->lesson->title ?? __('admin.no_lesson_assigned') }}</p>
                        <p><strong>{{ __('admin.max_grade') }}:</strong> {{ $editingAssignmentForFiles->max_grade }}</p>
                        @if($editingAssignmentForFiles->due_date)
                            <p><strong>{{ __('admin.due_date') }}:</strong> {{ $editingAssignmentForFiles->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</p>
                        @endif
                    </div>
                </div>
                <livewire:components.file-upload
                    :attachable-type="'App\Models\Assignment'"
                    :attachable-id="$editingAssignmentForFiles->id"
                    :uploaded-by="auth()->id()" />
            </div>
        </div>
    </div>
    @endif

    <!-- Create/Edit Module Modal -->
    @if($showModuleModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
        <div class="relative top-20 mx-auto p-6 border w-[700px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop="">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingModuleId ? __('admin.edit_module') ?? 'Edit Module' : __('admin.create_new_module') ?? 'Create New Module' }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="module_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module_title') ?? 'Module Title' }}</label>
                    <input wire:model="moduleTitle" id="module_title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('moduleTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="module_description" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module_description_optional') ?? 'Module Description (Optional)' }}</label>
                    <textarea wire:model="moduleDescription" id="module_description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"></textarea>
                    @error('moduleDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="module_order" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.order') ?? 'Order' }}</label>
                    <input wire:model="moduleOrder" id="module_order" type="number" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('moduleOrder') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="module_image" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module_image') ?? 'Module Image' }}</label>
                    <input wire:model="moduleImage" id="module_image" type="file" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('moduleImage') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    @if($editingModuleId)
                        @php $editingModule = $course->modules->firstWhere('id', $editingModuleId); @endphp
                        @if($editingModule && $editingModule->image_url)
                            <div class="mt-2">
                                <img src="{{ $editingModule->image_url }}" alt="{{ $editingModule->title }}" class="w-40 h-28 object-cover rounded border" />
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.cancel') }}</button>
                <button wire:click="saveModule" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-150">{{ $editingModuleId ? __('admin.update_module') ?? 'Update Module' : __('admin.create_module') ?? 'Create Module' }}</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Include the Course User Assignment Component -->
    <livewire:admin.course-user-assignment />
</div>