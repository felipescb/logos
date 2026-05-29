{{-- Legacy layout — /professor/course/{slug}/students/old --}}
<div class="space-y-6">
    <div class="rounded-lg bg-white p-6 shadow">
        <div class="mb-4 flex items-start justify-between">
            <div>
                <div class="mb-2 flex items-center gap-3">
                    <button type="button" wire:click="backToCourse" class="cursor-pointer text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
                </div>
                <p class="text-gray-600">{{ $course->description ?: __('professor.no_description') }}</p>
                <div class="mt-3 flex items-center text-sm text-gray-500">
                    <span>{{ __('professor.students') }}: {{ $course->students()->count() }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ __('professor.lessons') }}: {{ $course->lessons()->count() }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ __('professor.assignments') }}: {{ $course->assignments()->count() }}</span>
                </div>
            </div>
            <flux:button type="button" wire:click="backToCourse" variant="ghost" class="shrink-0">
                {{ __('professor.back_to_course') }}
            </flux:button>
        </div>
    </div>

    <div class="max-w-md">
        <flux:input wire:model.live.debounce.300ms="search" :placeholder="__('professor.search_students')" icon="magnifying-glass" />
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse($this->students as $student)
            <div class="rounded-lg bg-white p-6 shadow transition-shadow hover:shadow-lg">
                <div class="flex items-center space-x-4">
                    <x-avatar :user="$student" size="lg" />
                    <div class="min-w-0 flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $student->name }}</h3>
                        <p class="truncate text-gray-600">{{ $student->email }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500">
                            <span>{{ __('professor.progress') }}: {{ $this->getStudentCourseProgress($student->id) }}%</span>
                            <span>{{ __('professor.assignments') }}: {{ $this->getStudentAssignmentCompletion($student->id) }}%</span>
                            @if($this->getStudentAverageGrade($student->id))
                                <span>{{ __('professor.average') }}: {{ $this->getStudentAverageGrade($student->id) }}</span>
                            @endif
                        </div>
                    </div>
                    <flux:button type="button" wire:click="viewStudent({{ $student->id }})" variant="primary" size="sm" class="shrink-0">
                        {{ __('professor.view_details') }}
                    </flux:button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center">
                <div class="text-gray-500">{{ __('professor.no_students_found') }}</div>
            </div>
        @endforelse
    </div>

    @include('livewire.partials.compact-pagination', [
        'paginator' => $this->students,
        'pageName' => $this->students->getPageName(),
    ])
</div>
