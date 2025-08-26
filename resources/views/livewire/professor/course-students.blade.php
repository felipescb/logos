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
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center space-x-4">
                    <x-avatar :user="$student" size="lg" />
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $student->name }}</h3>
                        <p class="text-gray-600">{{ $student->email }}</p>
                        <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                            <span>{{ __('professor.progress') }}: {{ $this->getStudentCourseProgress($student->id) }}%</span>
                            <span>{{ __('professor.assignments') }}: {{ $this->getStudentAssignmentCompletion($student->id) }}%</span>
                            @if($this->getStudentAverageGrade($student->id))
                                <span>{{ __('professor.average') }}: {{ $this->getStudentAverageGrade($student->id) }}%</span>
                            @endif
                        </div>
                    </div>
                    <button 
                        wire:click="viewStudent({{ $student->id }})"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm transition-colors"
                    >
                        {{ __('professor.view_details') }}
                    </button>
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
