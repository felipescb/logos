<div class="space-y-6">
    @if(!$selectedCourseId)
        <!-- Course List View -->
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Course Management</h2>
                <p class="text-gray-600">Manage courses and assign users</p>
            </div>
            <button wire:click="showCreate" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Course
            </button>
        </div>

        <!-- Search -->
        <div class="max-w-md">
            <input wire:model.live="search" placeholder="Search courses..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
        </div>

        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($courses as $course)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                        <div class="flex space-x-2">
                            <button wire:click="selectCourse({{ $course->id }})" class="text-blue-600 hover:text-blue-900" title="Manage Course">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </button>
                            <button wire:click="showEdit({{ $course->id }})" class="text-blue-600 hover:text-blue-900" title="Edit Course">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button wire:click="$dispatch('showUserAssignmentModal', { courseId: {{ $course->id }} })" class="text-green-600 hover:text-green-900" title="Assign Users">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </button>
                            <button wire:click="deleteCourse({{ $course->id }})" class="text-red-600 hover:text-red-900" title="Delete Course"
                                    onclick="return confirm('Are you sure you want to delete this course?')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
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
    @else
        <!-- Detailed Course Management View -->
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
                    <button wire:click="backToCourses" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Courses
                    </button>
                </div>
            </div>

            <!-- Management Tabs -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8 px-6">
                        <button wire:click="setActiveTab('overview')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Overview
                        </button>
                        <button wire:click="setActiveTab('lessons')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'lessons' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Lessons
                        </button>
                        <button wire:click="setActiveTab('assignments')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'assignments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Assignments
                        </button>
                        <button wire:click="setActiveTab('users')" class="py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'users' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Users
                        </button>
                    </nav>
                </div>

                <div class="p-6">
                    @if($activeTab === 'overview')
                        <!-- Overview Tab -->
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="text-center p-4 bg-blue-50 rounded-lg">
                                    <div class="text-2xl font-bold text-blue-600">{{ $course->students_count }}</div>
                                    <div class="text-sm text-gray-600">Total Students</div>
                                </div>
                                <div class="text-center p-4 bg-green-50 rounded-lg">
                                    <div class="text-2xl font-bold text-green-600">{{ $course->lessons_count }}</div>
                                    <div class="text-sm text-gray-600">Total Lessons</div>
                                </div>
                                <div class="text-center p-4 bg-purple-50 rounded-lg">
                                    <div class="text-2xl font-bold text-purple-600">{{ $course->assignments_count }}</div>
                                    <div class="text-sm text-gray-600">Total Assignments</div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Recent Lessons -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-medium text-gray-900 mb-3">Recent Lessons</h4>
                                    @if($course->lessons->count() > 0)
                                        <div class="space-y-2">
                                            @foreach($course->lessons->take(5) as $lesson)
                                                <div class="text-sm text-gray-600">{{ $lesson->title }}</div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500">No lessons yet</p>
                                    @endif
                                </div>
                                
                                <!-- Recent Assignments -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-medium text-gray-900 mb-3">Recent Assignments</h4>
                                    @if($course->assignments->count() > 0)
                                        <div class="space-y-2">
                                            @foreach($course->assignments->take(5) as $assignment)
                                                <div class="text-sm text-gray-600">{{ $assignment->title }}</div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500">No assignments yet</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @elseif($activeTab === 'lessons')
                        <!-- Lessons Tab -->
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-medium text-gray-900">Course Lessons</h3>
                                <button wire:click="showCreateLesson" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Lesson
                                </button>
                            </div>
                            
                            @if($course->lessons->count() > 0)
                                <div class="space-y-4">
                                    @foreach($course->lessons as $lesson)
                                        <div class="bg-gray-50 p-4 rounded-lg">
                                            <div class="flex justify-between items-start">
                                                <div class="flex-1">
                                                    <h4 class="font-medium text-gray-900">{{ $lesson->title }}</h4>
                                                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($lesson->content, 100) }}</p>
                                                    @if($lesson->duration_minutes)
                                                        <p class="text-xs text-gray-500 mt-1">Duration: {{ $lesson->duration_minutes }} minutes</p>
                                                    @endif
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
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <p>No lessons created yet.</p>
                                    <button wire:click="showCreateLesson" class="mt-2 text-blue-600 hover:text-blue-800">Create your first lesson</button>
                                </div>
                            @endif
                        </div>
                    @elseif($activeTab === 'assignments')
                        <!-- Assignments Tab -->
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-medium text-gray-900">Course Assignments</h3>
                                <button wire:click="showCreateAssignment" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Assignment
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
                                                            <span>Due: {{ $assignment->due_date->format('M d, Y') }}</span>
                                                        @endif
                                                        <span>Max Grade: {{ $assignment->max_grade }}</span>
                                                        @if($assignment->lesson)
                                                            <span>Lesson: {{ $assignment->lesson->title }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex space-x-2 ml-4">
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
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <p>No assignments created yet.</p>
                                    <button wire:click="showCreateAssignment" class="mt-2 text-blue-600 hover:text-blue-800">Create your first assignment</button>
                                </div>
                            @endif
                        </div>
                    @elseif($activeTab === 'users')
                        <!-- Users Tab -->
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-medium text-gray-900">Course Users</h3>
                                <button wire:click="$dispatch('showUserAssignmentModal', { courseId: {{ $course->id }} })" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                    </svg>
                                    Manage Users
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Professors -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-medium text-gray-900 mb-3">Professors ({{ $course->professors->count() }})</h4>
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
                                        <p class="text-sm text-gray-500">No professors assigned</p>
                                    @endif
                                </div>
                                
                                <!-- Students -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-medium text-gray-900 mb-3">Students ({{ $course->students->count() }})</h4>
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
                                        <p class="text-sm text-gray-500">No students enrolled</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Create Course Modal -->
    @if($showCreateModal)
    <div class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="createCourseModal">
        <div class="relative top-20 mx-auto p-6 border w-96 shadow-xl rounded-lg bg-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Create New Course</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                    <input wire:model="name" id="name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                    @error('name') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea wire:model="description" id="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"></textarea>
                    @error('description') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">Cancel</button>
                <button wire:click="createCourse" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">Create Course</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Course Modal -->
    @if($showEditModal)
    <div class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="editCourseModal">
        <div class="relative top-20 mx-auto p-6 border w-96 shadow-xl rounded-lg bg-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Edit Course</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                    <input wire:model="editName" id="edit_name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                    @error('editName') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="edit_description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea wire:model="editDescription" id="edit_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"></textarea>
                    @error('editDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">Cancel</button>
                <button wire:click="updateCourse" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">Update Course</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Lesson Modal -->
    @if($showLessonModal)
    <div class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="lessonModal">
        <div class="relative top-20 mx-auto p-6 border w-2xl max-w-2xl shadow-xl rounded-lg bg-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingLessonId ? 'Edit Lesson' : 'Create New Lesson' }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label for="lesson_title" class="block text-sm font-medium text-gray-700 mb-2">Lesson Title</label>
                    <input wire:model="lessonTitle" id="lesson_title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                    @error('lessonTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="lesson_content" class="block text-sm font-medium text-gray-700 mb-2">Lesson Content</label>
                    <textarea wire:model="lessonContent" id="lesson_content" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"></textarea>
                    @error('lessonContent') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="lesson_video_url" class="block text-sm font-medium text-gray-700 mb-2">Video URL (Optional)</label>
                        <input wire:model="lessonVideoUrl" id="lesson_video_url" type="url" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                        @error('lessonVideoUrl') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="lesson_duration" class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                        <input wire:model="lessonDurationMinutes" id="lesson_duration" type="number" min="1" max="480" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                        @error('lessonDurationMinutes') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div>
                    <label for="lesson_order" class="block text-sm font-medium text-gray-700 mb-2">Lesson Order</label>
                    <input wire:model="lessonOrder" id="lesson_order" type="number" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                    @error('lessonOrder') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="lesson_objectives" class="block text-sm font-medium text-gray-700 mb-2">Learning Objectives (Optional)</label>
                    <textarea wire:model="lessonLearningObjectives" id="lesson_objectives" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"></textarea>
                    @error('lessonLearningObjectives') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">Cancel</button>
                <button wire:click="saveLesson" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ $editingLessonId ? 'Update Lesson' : 'Create Lesson' }}</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Assignment Modal -->
    @if($showAssignmentModal)
    <div class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="assignmentModal">
        <div class="relative top-20 mx-auto p-6 border w-2xl max-w-2xl shadow-xl rounded-lg bg-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingAssignmentId ? 'Edit Assignment' : 'Create New Assignment' }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label for="assignment_title" class="block text-sm font-medium text-gray-700 mb-2">Assignment Title</label>
                    <input wire:model="assignmentTitle" id="assignment_title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                    @error('assignmentTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="assignment_description" class="block text-sm font-medium text-gray-700 mb-2">Assignment Description</label>
                    <textarea wire:model="assignmentDescription" id="assignment_description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"></textarea>
                    @error('assignmentDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="assignment_lesson" class="block text-sm font-medium text-gray-700 mb-2">Associated Lesson</label>
                        <select wire:model="selectedLessonId" id="assignment_lesson" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150">
                            <option value="">Select a lesson</option>
                            @if($selectedCourseId && $course)
                                @foreach($course->lessons as $lesson)
                                    <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                                @endforeach
                            @endif
                        </select>
                        @error('selectedLessonId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="assignment_due_date" class="block text-sm font-medium text-gray-700 mb-2">Due Date (Optional)</label>
                        <input wire:model="assignmentDueDate" id="assignment_due_date" type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                        @error('assignmentDueDate') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="assignment_max_grade" class="block text-sm font-medium text-gray-700 mb-2">Max Grade</label>
                        <input wire:model="assignmentMaxGrade" id="assignment_max_grade" type="number" min="1" max="1000" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                        @error('assignmentMaxGrade') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">Cancel</button>
                <button wire:click="saveAssignment" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ $editingAssignmentId ? 'Update Assignment' : 'Create Assignment' }}</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Include the Course User Assignment Component -->
    <livewire:admin.course-user-assignment />
</div>
    