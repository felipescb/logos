<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <button wire:click="backToCourse" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
                </div>
                <p class="text-gray-600">{{ $course->description ?: __('professor.no_description') }}</p>
                <div class="flex items-center mt-3 text-sm text-gray-500">
                    <span>{{ __('professor.students') }}: {{ $course->students()->count() }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ __('professor.lessons') }}: {{ $course->lessons()->count() }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ __('professor.assignments') }}: {{ $course->assignments()->count() }}</span>
                </div>
            </div>
            <button wire:click="backToCourse" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                {{ __('professor.back_to_course') }}
            </button>
        </div>
    </div>

    <!-- Search -->
    <div class="max-w-md">
        <input wire:model.live="search" placeholder="{{ __('professor.search_students') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
    </div>

    <!-- Students Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($this->students as $student)
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow cursor-pointer" 
                 wire:click="viewStudent({{ $student->id }})">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $student->name }}</h3>
                    <p class="text-gray-600 text-sm mt-1">{{ $student->email }}</p>
                </div>
                
                <div class="grid grid-cols-3 gap-4 text-sm text-gray-500 mb-4">
                    <div class="text-center">
                        <div class="font-semibold text-gray-900">{{ $this->getStudentCourseProgress($student->id) }}%</div>
                        <div>{{ __('professor.progress') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="font-semibold text-gray-900">{{ $this->getStudentAssignmentCompletion($student->id) }}%</div>
                        <div>{{ __('professor.assignments') }}</div>
                    </div>
                    <div class="text-center">
                        @if($this->getStudentAverageGrade($student->id))
                            <div class="font-semibold text-gray-900">{{ $this->getStudentAverageGrade($student->id) }}%</div>
                            <div>{{ __('professor.average') }}</div>
                        @else
                            <div class="font-semibold text-gray-400">-</div>
                            <div>{{ __('professor.no_grades') }}</div>
                        @endif
                    </div>
                </div>
                
                <div class="pt-4 border-t border-gray-200">
                    <div class="text-xs text-gray-500">
                        {{ __('professor.click_to_view_details') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-500">{{ __('professor.no_students_found') }}</div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($this->students->hasPages())
        <div class="flex justify-center">
            {{ $this->students->links() }}
        </div>
    @endif
</div>
