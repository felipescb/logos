<!-- Course List -->
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('professor.welcome') }}, {{ $user->name }}!</h1>
            <p class="text-gray-600 mt-2">{{ __('professor.courses_teaching') }}</p>
        </div>

    </div>

    <!-- Search -->
    <div class="max-w-md">
        <input wire:model.live="search" placeholder="{{ __('professor.search_courses') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
            <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow">
                <!-- Course Image -->
                <div class="aspect-[16/9] bg-gray-100">
                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="w-full h-full object-cover" />
                </div>
                
                <div class="p-6">
                    <div class="flex items-center -space-x-2 mb-3">
                        @foreach($course->professors->take(2) as $professor)
                            <x-avatar :user="$professor" size="sm" class="ring-2 ring-white" />
                        @endforeach
                        @if($course->professors->count() > 2)
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-600 ring-2 ring-white">
                                +{{ $course->professors->count() - 2 }}
                            </div>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                    <p class="text-gray-600 text-sm mt-1">{{ $course->description ?: __('professor.no_description') }}</p>
                </div>
                
                <div class="px-6 pb-6">
                    <div class="grid grid-cols-3 gap-4 text-sm text-gray-500">
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $course->lessons_count }}</div>
                            <div>{{ __('professor.lessons') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $course->assignments_count }}</div>
                            <div>{{ __('professor.assignments') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $course->students_count }}</div>
                            <div>{{ __('professor.students') }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="px-6 pb-6">
                    <div class="mt-2 pt-4 border-t border-gray-200">
                        <div class="flex space-x-2">
                            <a href="{{ route('professor.course.students', $course) }}" 
                               class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded text-xs text-center transition-colors">
                                {{ __('professor.track_students') }}
                            </a>
                            <a href="{{ route('professor.course.management', $course) }}" 
                               class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-xs text-center transition-colors">
                                {{ __('professor.manage_course') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-500">{{ __('professor.no_courses_assigned_yet') }}</div>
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
