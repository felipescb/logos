<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Course Management</h2>
            <p class="text-gray-600">Manage courses and assign users</p>
        </div>
        <x-flux::button wire:click="showCreate" class="bg-blue-600 hover:bg-blue-700">
            <x-heroicon-o-plus class="w-5 h-5 mr-2" />
            Add Course
        </x-flux::button>
    </div>

    <!-- Search -->
    <div class="max-w-md">
        <x-flux::input wire:model.live="search" placeholder="Search courses..." />
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                    <div class="flex space-x-2">
                        <button wire:click="showEdit({{ $course->id }})" class="text-blue-600 hover:text-blue-900">
                            <x-heroicon-o-pencil class="w-4 h-4" />
                        </button>
                        <button wire:click="showAssign({{ $course->id }})" class="text-green-600 hover:text-green-900">
                            <x-heroicon-o-users class="w-4 h-4" />
                        </button>
                        <button wire:click="deleteCourse({{ $course->id }})" class="text-red-600 hover:text-red-900"
                                onclick="return confirm('Are you sure you want to delete this course?')">
                            <x-heroicon-o-trash class="w-4 h-4" />
                        </button>
                    </div>
                </div>
                
                <p class="text-gray-600 text-sm mb-4">{{ $course->description ?: 'No description' }}</p>
                
                <div class="grid grid-cols-3 gap-4 text-sm text-gray-500">
                    <div class="text-center">
                        <div class="font-semibold text-gray-900">{{ $course->professors_count }}</div>
                        <div>Professors</div>
                    </div>
                    <div class="text-center">
                        <div class="font-semibold text-gray-900">{{ $course->students_count }}</div>
                        <div>Students</div>
                    </div>
                    <div class="text-center">
                        <div class="font-semibold text-gray-900">{{ $course->lessons_count }}</div>
                        <div>Lessons</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-500">No courses found</div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $courses->links() }}
    </div>

    <!-- Create Course Modal -->
    <x-flux::modal wire:model="showCreateModal">
        <x-slot name="title">Create New Course</x-slot>
        
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-flux::label for="name">Course Name</x-flux::label>
                    <x-flux::input wire:model="name" id="name" />
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="description">Description</x-flux::label>
                    <x-flux::textarea wire:model="description" id="description" rows="3" />
                    @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="closeModal" variant="secondary">Cancel</x-flux::button>
            <x-flux::button wire:click="createCourse" class="bg-blue-600 hover:bg-blue-700">Create Course</x-flux::button>
        </x-slot>
    </x-flux::modal>

    <!-- Edit Course Modal -->
    <x-flux::modal wire:model="showEditModal">
        <x-slot name="title">Edit Course</x-slot>
        
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-flux::label for="edit_name">Course Name</x-flux::label>
                    <x-flux::input wire:model="editName" id="edit_name" />
                    @error('editName') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="edit_description">Description</x-flux::label>
                    <x-flux::textarea wire:model="editDescription" id="edit_description" rows="3" />
                    @error('editDescription') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="closeModal" variant="secondary">Cancel</x-flux::button>
            <x-flux::button wire:click="updateCourse" class="bg-blue-600 hover:bg-blue-700">Update Course</x-flux::button>
        </x-slot>
    </x-flux::modal>

    <!-- Assign Users Modal -->
    <x-flux::modal wire:model="showAssignModal" max-width="4xl">
        <x-slot name="title">Assign Users to Course</x-slot>
        
        <x-slot name="content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Professors -->
                <div>
                    <h4 class="font-medium text-gray-900 mb-3">Professors</h4>
                    <div class="space-y-2 max-h-60 overflow-y-auto">
                        @foreach($availableProfessors as $professor)
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="currentProfessors" value="{{ $professor->id }}" 
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">{{ $professor->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                
                <!-- Students -->
                <div>
                    <h4 class="font-medium text-gray-900 mb-3">Students</h4>
                    <div class="space-y-2 max-h-60 overflow-y-auto">
                        @foreach($availableStudents as $student)
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="currentStudents" value="{{ $student->id }}" 
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">{{ $student->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="closeModal" variant="secondary">Cancel</x-flux::button>
            <x-flux::button wire:click="assignUsers" class="bg-blue-600 hover:bg-blue-700">Assign Users</x-flux::button>
        </x-slot>
    </x-flux::modal>
</div>
