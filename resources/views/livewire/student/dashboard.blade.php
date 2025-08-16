@if($selectedCourse)
    <!-- Course View -->
    <div class="space-y-6">
        <!-- Course Header -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $selectedCourse->name }}</h1>
                    <p class="text-gray-600 mt-2">{{ $selectedCourse->description ?: 'No description available' }}</p>
                    <div class="flex items-center mt-3 text-sm text-gray-500">
                        <span>Professors: </span>
                        @foreach($selectedCourse->professors as $professor)
                            <span class="ml-1 bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $professor->name }}</span>
                        @endforeach
                    </div>
                </div>
                <button wire:click="backToCourses" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Courses
                </button>
            </div>
        </div>

        <!-- Lessons and Assignments -->
        <div class="space-y-6">
            @forelse($selectedCourse->lessons as $lesson)
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-xl font-semibold text-gray-900">{{ $lesson->title }}</h3>
                        <div class="prose max-w-none mt-3 text-gray-700">
                            {!! nl2br(e($lesson->content)) !!}
                        </div>
                    </div>
                    
                    @if($lesson->assignments->count() > 0)
                        <div class="p-6">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Assignments</h4>
                            <div class="space-y-4">
                                @foreach($lesson->assignments as $assignment)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <h5 class="font-medium text-gray-900">{{ $assignment->title }}</h5>
                                                <p class="text-sm text-gray-600 mt-1">{{ $assignment->description }}</p>
                                                @if($assignment->due_date)
                                                    <p class="text-sm text-gray-500 mt-1">
                                                        Due: {{ $assignment->due_date->format('M d, Y') }}
                                                        @if($assignment->isOverdue())
                                                            <span class="text-red-600 font-medium">(Overdue)</span>
                                                        @endif
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="text-right">
                                                <div class="text-sm text-gray-500">Max Grade: {{ $assignment->max_grade }}</div>
                                                @if($assignment->getSubmissionForStudent(auth()->user()))
                                                    @php $submission = $assignment->getSubmissionForStudent(auth()->user()) @endphp
                                                    <div class="mt-1">
                                                        @if($submission->isGraded())
                                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                                {{ $submission->grade }}/{{ $assignment->max_grade }}
                                                            </span>
                                                        @else
                                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                                Submitted
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- Assignment Submission -->
                                        @livewire('student.assignment-submission', ['assignment' => $assignment], key('assignment-'.$assignment->id))
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <div class="text-gray-500">No lessons available for this course yet.</div>
                </div>
            @endforelse
        </div>
    </div>
@else
    <!-- Course List -->
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Welcome, {{ $user->name }}!</h1>
            <p class="text-gray-600 mt-2">Here are your enrolled courses</p>
        </div>

        <!-- Search -->
        <div class="max-w-md">
            <input type="text" wire:model.live="search" placeholder="Search courses..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
        </div>

        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($courses as $course)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow cursor-pointer" 
                     wire:click="selectCourse({{ $course->id }})">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ $course->description ?: 'No description' }}</p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-500">
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $course->lessons_count }}</div>
                            <div>Lessons</div>
                        </div>
                        <div class="text-center">
                            <div class="font-semibold text-gray-900">{{ $course->assignments_count }}</div>
                            <div>Assignments</div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="text-xs text-gray-500">
                            Click to view course
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-500">No courses enrolled yet</div>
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
@endif
