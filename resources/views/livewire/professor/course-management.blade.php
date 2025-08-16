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
                </div>
            </div>
            <x-flux::button wire:click="$dispatch('back-to-courses')" variant="secondary">
                <x-heroicon-o-arrow-left class="w-4 h-4 mr-2" />
                Back to Courses
            </x-flux::button>
        </div>
    </div>

    <!-- Management Actions -->
    <div class="flex space-x-4">
        <x-flux::button wire:click="showCreateLesson" class="bg-green-600 hover:bg-green-700">
            <x-heroicon-o-plus class="w-5 h-5 mr-2" />
            Add Lesson
        </x-flux::button>
        <x-flux::button wire:click="showCreateAssignment" class="bg-blue-600 hover:bg-blue-700">
            <x-heroicon-o-plus class="w-5 h-5 mr-2" />
            Add Assignment
        </x-flux::button>
    </div>

    <!-- Lessons and Assignments -->
    <div class="space-y-6">
        @forelse($course->lessons as $lesson)
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">{{ $lesson->title }}</h3>
                            <div class="prose max-w-none mt-3 text-gray-700">
                                {!! nl2br(e($lesson->content)) !!}
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button wire:click="showEditLesson({{ $lesson->id }})" class="text-blue-600 hover:text-blue-900">
                                <x-heroicon-o-pencil class="w-4 h-4" />
                            </button>
                            <button wire:click="deleteLesson({{ $lesson->id }})" class="text-red-600 hover:text-red-900"
                                    onclick="return confirm('Are you sure you want to delete this lesson?')">
                                <x-heroicon-o-trash class="w-4 h-4" />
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
                                                <x-heroicon-o-pencil class="w-4 h-4" />
                                            </button>
                                            <button wire:click="deleteAssignment({{ $assignment->id }})" class="text-red-600 hover:text-red-900"
                                                    onclick="return confirm('Are you sure you want to delete this assignment?')">
                                                <x-heroicon-o-trash class="w-4 h-4" />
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
                    <x-flux::button wire:click="showCreateLesson" class="bg-green-600 hover:bg-green-700">
                        Create Your First Lesson
                    </x-flux::button>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Create/Edit Lesson Modal -->
    <x-flux::modal wire:model="showLessonModal">
        <x-slot name="title">{{ $editingLessonId ? 'Edit Lesson' : 'Create New Lesson' }}</x-slot>
        
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-flux::label for="lesson_title">Lesson Title</x-flux::label>
                    <x-flux::input wire:model="lessonTitle" id="lesson_title" />
                    @error('lessonTitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="lesson_content">Content</x-flux::label>
                    <x-flux::textarea wire:model="lessonContent" id="lesson_content" rows="6" />
                    @error('lessonContent') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="lesson_order">Order</x-flux::label>
                    <x-flux::input wire:model="lessonOrder" type="number" id="lesson_order" min="1" />
                    @error('lessonOrder') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="closeModal" variant="secondary">Cancel</x-flux::button>
            <x-flux::button wire:click="saveLesson" class="bg-green-600 hover:bg-green-700">
                {{ $editingLessonId ? 'Update Lesson' : 'Create Lesson' }}
            </x-flux::button>
        </x-slot>
    </x-flux::modal>

    <!-- Create/Edit Assignment Modal -->
    <x-flux::modal wire:model="showAssignmentModal">
        <x-slot name="title">{{ $editingAssignmentId ? 'Edit Assignment' : 'Create New Assignment' }}</x-slot>
        
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-flux::label for="assignment_title">Assignment Title</x-flux::label>
                    <x-flux::input wire:model="assignmentTitle" id="assignment_title" />
                    @error('assignmentTitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="assignment_description">Description</x-flux::label>
                    <x-flux::textarea wire:model="assignmentDescription" id="assignment_description" rows="4" />
                    @error('assignmentDescription') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-flux::label for="assignment_due_date">Due Date (Optional)</x-flux::label>
                        <x-flux::input wire:model="assignmentDueDate" type="date" id="assignment_due_date" />
                        @error('assignmentDueDate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <x-flux::label for="assignment_max_grade">Max Grade</x-flux::label>
                        <x-flux::input wire:model="assignmentMaxGrade" type="number" id="assignment_max_grade" min="1" max="1000" />
                        @error('assignmentMaxGrade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div>
                    <x-flux::label for="selected_lesson_id">Lesson</x-flux::label>
                    <x-flux::select wire:model="selectedLessonId" id="selected_lesson_id">
                        <option value="">Select a lesson</option>
                        @foreach($course->lessons as $lesson)
                            <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                        @endforeach
                    </x-flux::select>
                    @error('selectedLessonId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="closeModal" variant="secondary">Cancel</x-flux::button>
            <x-flux::button wire:click="saveAssignment" class="bg-blue-600 hover:bg-blue-700">
                {{ $editingAssignmentId ? 'Update Assignment' : 'Create Assignment' }}
            </x-flux::button>
        </x-slot>
    </x-flux::modal>
</div>
