<div class="space-y-6">

    <!-- Course Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $course->name }}</h1>
                <p class="text-gray-600 mt-2">{{ $course->description ?: 'No description available' }}</p>
                <div class="flex items-center mt-3 text-sm text-gray-500">
                    <span>Students: {{ $course->students_count }}</span>
                    <span class="mx-2">•</span>
                    <span>Lessons: {{ $course->lessons_count }}</span>
                    <span class="mx-2">•</span>
                    <span>Assignments: {{ $course->assignments_count }}</span>
                    @if($course->total_duration > 0)
                        <span class="mx-2">•</span>
                        <span>Duration: {{ $course->formatted_total_duration }}</span>
                    @endif
                </div>
            </div>
            <a href="{{ route('professor.dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Courses
            </a>
        </div>
    </div>

    <!-- Management Actions -->
    <div class="flex space-x-4">
        <button wire:click="showCreateLesson" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Lessons
        </button>
        <button wire:click="showCreateAssignment" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Assignment
        </button>
        <a href="{{ route('professor.student-tracking') }}?course={{ $course->id }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            Track Students
        </a>
    </div>

    <!-- Course Progress Overview -->
    @if($course->students_count > 0)
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Progress Overview</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $course->students_count }}</div>
                <div class="text-sm text-gray-600">Total Students</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $course->lessons_count }}</div>
                <div class="text-sm text-gray-600">Total Lessons</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $course->assignments_count }}</div>
                <div class="text-sm text-gray-600">Total Assignments</div>
            </div>
        </div>
        
        @if($course->lessons_count > 0)
        <div class="mt-6">
            <h4 class="text-md font-medium text-gray-900 mb-3">Lesson Completion Rates</h4>
            <div class="space-y-3">
                @foreach($course->lessons as $lesson)
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900">{{ $lesson->title }}</div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $lesson->completion_rate }}%"></div>
                            </div>
                        </div>
                        <div class="ml-4 text-sm text-gray-600">
                            {{ $lesson->completion_rate }}%
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Lessons and Assignments -->
    <div class="space-y-6">
        @forelse($course->lessons as $lesson)
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-semibold text-gray-900">{{ $lesson->title }}</h3>
                                @if($lesson->hasVideo())
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 6a2 2 0 012-2h6l2 2h6a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                        </svg>
                                        Video
                                    </span>
                                @endif
                                @if($lesson->duration_minutes)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $lesson->formatted_duration }}
                                    </span>
                                @endif
                            </div>
                            
                            @if($lesson->learning_objectives)
                                <div class="mb-3">
                                    <h4 class="text-sm font-medium text-gray-700 mb-1">Learning Objectives:</h4>
                                    <p class="text-sm text-gray-600">{{ $lesson->learning_objectives }}</p>
                                </div>
                            @endif
                            
                            @if($lesson->hasVideo())
                                <div class="mb-4">
                                    <div class="aspect-video w-full max-w-2xl">
                                        <iframe 
                                            src="{{ $lesson->embed_url }}" 
                                            title="{{ $lesson->title }}"
                                            class="w-full h-full rounded-lg"
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="prose max-w-none text-gray-700">
                                {!! nl2br(e($lesson->content)) !!}
                            </div>
                        </div>
                        <div class="flex space-x-2 ml-4">
                            <button wire:click="showEditLesson({{ $lesson->id }})" class="text-blue-600 hover:text-blue-900">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button wire:click="deleteLesson({{ $lesson->id }})" class="text-red-600 hover:text-red-900"
                                    onclick="return confirm('Are you sure you want to delete this lesson?')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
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
                                            <p class="text-sm text-gray-500 mt-1">Max Grade: {{ $assignment->max_grade }}</p>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button wire:click="showEditAssignment({{ $assignment->id }})" class="text-blue-600 hover:text-blue-900">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                            <button wire:click="deleteAssignment({{ $assignment->id }})" class="text-red-600 hover:text-red-900"
                                                    onclick="return confirm('Are you sure you want to delete this assignment?')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Submissions Table -->
                                    @if($assignment->submissions->count() > 0)
                                        <div class="mt-4">
                                            <h6 class="font-medium text-gray-900 mb-2">Student Submissions ({{ $assignment->submitted_count }}/{{ $assignment->enrolled_count }})</h6>
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gray-50">
                                                        <tr>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Grade</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                        @foreach($assignment->submissions as $submission)
                                                            <tr>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">{{ $submission->student->name }}</td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">
                                                                    {{ $submission->submitted_at?->format('M d, Y H:i') ?: 'Not submitted' }}
                                                                </td>
                                                                <td class="px-3 py-2 whitespace-nowrap">
                                                                    @if($submission->isGraded())
                                                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                                            {{ $submission->grade }}/{{ $assignment->max_grade }}
                                                                        </span>
                                                                    @else
                                                                        <span class="text-gray-500 text-sm">Not graded</span>
                                                                    @endif
                                                                </td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm font-medium">
                                                                    <button wire:click="$dispatch('show-grading', { submissionId: {{ $submission->id }} })" 
                                                                            class="text-blue-600 hover:text-blue-900">
                                                                        {{ $submission->isGraded() ? 'Edit Grade' : 'Grade' }}
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <div class="mt-4 text-sm text-gray-500">No submissions yet</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <div class="text-gray-500">No lessons available for this course yet.</div>
                <div class="mt-4">
                    <button wire:click="showCreateLesson" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                        Create Your First Lesson
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Create/Edit Lesson Modal -->
    @if($showLessonModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="lessonModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ $editingLessonId ? 'Edit Lesson' : 'Create New Lesson' }}</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="lesson_title" class="block text-sm font-medium text-gray-700 mb-1">Lesson Title</label>
                        <input wire:model="lessonTitle" id="lesson_title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                        @error('lessonTitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="lesson_video_url" class="block text-sm font-medium text-gray-700 mb-1">YouTube Video URL (Optional)</label>
                        <input wire:model="lessonVideoUrl" id="lesson_video_url" type="url" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                        <p class="text-xs text-gray-500 mt-1">Supports YouTube watch URLs, youtu.be links, and embed URLs</p>
                        @error('lessonVideoUrl') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="lesson_duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                            <input wire:model="lessonDurationMinutes" type="number" id="lesson_duration" min="1" max="480" placeholder="45" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                            @error('lessonDurationMinutes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="lesson_order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                            <input wire:model="lessonOrder" type="number" id="lesson_order" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                            @error('lessonOrder') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="lesson_content" class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                        <textarea wire:model="lessonContent" id="lesson_content" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('lessonContent') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="lesson_objectives" class="block text-sm font-medium text-gray-700 mb-1">Learning Objectives (Optional)</label>
                        <textarea wire:model="lessonLearningObjectives" id="lesson_objectives" rows="3" placeholder="What will students learn from this lesson?" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('lessonLearningObjectives') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Cancel</button>
                    <button wire:click="saveLesson" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        {{ $editingLessonId ? 'Update Lesson' : 'Create Lesson' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Create/Edit Assignment Modal -->
    @if($showAssignmentModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="assignmentModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ $editingAssignmentId ? 'Edit Assignment' : 'Create New Assignment' }}</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="assignment_title" class="block text-sm font-medium text-gray-700 mb-1">Assignment Title</label>
                        <input wire:model="assignmentTitle" id="assignment_title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                        @error('assignmentTitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="assignment_description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea wire:model="assignmentDescription" id="assignment_description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('assignmentDescription') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="assignment_due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date (Optional)</label>
                            <input wire:model="assignmentDueDate" type="date" id="assignment_due_date" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                            @error('assignmentDueDate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="assignment_max_grade" class="block text-sm font-medium text-gray-700 mb-1">Max Grade</label>
                            <input wire:model="assignmentMaxGrade" type="number" id="assignment_max_grade" min="1" max="1000" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                            @error('assignmentMaxGrade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="selected_lesson_id" class="block text-sm font-medium text-gray-700 mb-1">Lesson</label>
                        <select wire:model="selectedLessonId" id="selected_lesson_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select a lesson</option>
                            @foreach($course->lessons as $lesson)
                                <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                            @endforeach
                        </select>
                        @error('selectedLessonId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Cancel</button>
                    <button wire:click="saveAssignment" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        {{ $editingAssignmentId ? 'Update Assignment' : 'Create Assignment' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>