<div class="space-y-6">
    <!-- Course List Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('admin.course_management') }}</h2>
            <p class="text-gray-600">{{ __('admin.manage_courses_explanation') }}</p>
        </div>
        <button wire:click="showCreate" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ __('admin.add_course') }}
        </button>
    </div>

    <!-- Search -->
    <div class="max-w-md">
        <input wire:model.live="search" placeholder="{{ __('admin.search_courses') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
    </div>

    <!-- Success Message -->
    @if(session()->has('message'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-green-800">{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-5">
        @forelse($courses as $course)
            <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-200 border border-gray-100 overflow-hidden group">
                <!-- Course Image -->
                <div class="relative overflow-hidden">
                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}" 
                         class="w-full h-36 object-cover rounded-t-lg max-w-[200px] mx-auto min-w-[120px]">
                </div>
                
                <!-- Course Content -->
                <div class="p-4 space-y-3">
                    <!-- Title and Actions -->
                    <div class="flex justify-between items-start">
                        <h3 class="text-base font-semibold text-gray-900 leading-tight line-clamp-2 flex-1 mr-2">{{ $course->name }}</h3>
                        <div class="flex space-x-1">
                            <a href="{{ route('admin.course.management', $course) }}" 
                               class="p-1.5 rounded hover:bg-gray-100 transition-colors duration-150 text-blue-600 hover:text-blue-800" 
                               title="{{ __('admin.manage_course') }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </a>
                            <button wire:click="showEdit({{ $course->id }})" 
                                    class="p-1.5 rounded hover:bg-gray-100 transition-colors duration-150 text-blue-600 hover:text-blue-800" 
                                    title="{{ __('admin.edit_course') }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button wire:click="$dispatch('showUserAssignmentModal', { courseId: {{ $course->id }} })" 
                                    class="p-1.5 rounded hover:bg-gray-100 transition-colors duration-150 text-green-600 hover:text-green-800" 
                                    title="{{ __('admin.assign_users') }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </button>
                            <button wire:click="deleteCourse({{ $course->id }})" 
                                    class="p-1.5 rounded hover:bg-gray-100 transition-colors duration-150 text-red-600 hover:text-red-800" 
                                    title="{{ __('admin.delete_course') }}"
                                    onclick="return confirm('{{ __('admin.delete_confirmation_course') }}')">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-2">{{ $course->description ?: __('admin.no_description_available') }}</p>
                    
                    <!-- Compact Statistics -->
                    <div class="grid grid-cols-3 gap-3 pt-3 border-t border-gray-100">
                        <div class="text-center">
                            <div class="text-base font-bold text-gray-900">{{ $course->professors_count }}</div>
                            <div class="text-xs text-gray-500">{{ __('admin.professors') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-base font-bold text-gray-900">{{ $course->students_count }}</div>
                            <div class="text-xs text-gray-500">{{ __('admin.students') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-base font-bold text-gray-900">{{ $course->lessons_count }}</div>
                            <div class="text-xs text-gray-500">{{ __('admin.lessons') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-500">{{ __('admin.no_courses_found') }}</div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $courses->links() }}
    </div>

    <!-- Include the Course User Assignment Component -->
    <livewire:admin.course-user-assignment />

    <!-- Include the Course Modal Component -->
    <livewire:admin.course-modal />
</div>
