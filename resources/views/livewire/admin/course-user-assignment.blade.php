<div>
    <!-- User Assignment Modal -->
    @if($showModal)
    <div class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="userAssignmentModal">
        <div class="relative top-20 mx-auto p-6 border max-w-4xl w-full shadow-xl rounded-lg bg-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Assign Users to Course: {{ $course->name }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Success/Error Messages -->
            @if(session()->has('message'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-800">{{ session('message') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session()->has('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-800">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Professors Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Professors ({{ count($selectedProfessors) }} selected)
                    </h4>
                    
                    @if($availableProfessors->count() > 0)
                        <div class="space-y-3 max-h-60 overflow-y-auto">
                            @foreach($availableProfessors as $professor)
                                <label class="flex items-center p-2 hover:bg-gray-100 rounded cursor-pointer transition-colors duration-150">
                                    <input type="checkbox" 
                                           wire:model="selectedProfessors" 
                                           value="{{ $professor->id }}" 
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 transition-colors duration-150">
                                    <div class="ml-3 flex-1">
                                        <span class="text-sm font-medium text-gray-700">{{ $professor->name }}</span>
                                        <p class="text-xs text-gray-500">{{ $professor->email }}</p>
                                    </div>
                                    @if(in_array($professor->id, $currentProfessors))
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ __('admin.current') ?? 'Current' }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">{{ __('admin.no_professors_available') ?? 'No professors available' }}</p>
                    @endif
                </div>
                
                <!-- Students Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        Students ({{ count($selectedStudents) }} selected)
                    </h4>
                    
                    @if($availableStudents->count() > 0)
                        <div class="space-y-3 max-h-60 overflow-y-auto">
                            @foreach($availableStudents as $student)
                                <label class="flex items-center p-2 hover:bg-gray-100 rounded cursor-pointer transition-colors duration-150">
                                    <input type="checkbox" 
                                           wire:model="selectedStudents" 
                                           value="{{ $student->id }}" 
                                           class="rounded border-gray-300 text-green-600 focus:ring-green-500 transition-colors duration-150">
                                    <div class="ml-3 flex-1">
                                        <span class="text-sm font-medium text-gray-700">{{ $student->name }}</span>
                                        <p class="text-xs text-gray-500">{{ $student->email }}</p>
                                    </div>
                                    @if(in_array($student->id, $currentStudents))
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">{{ __('admin.current') ?? 'Current' }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">{{ __('admin.no_students_available') ?? 'No students available' }}</p>
                    @endif
                </div>
            </div>
            
            <!-- Summary and Actions -->
            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-blue-800">
                        <span class="font-medium">{{ count($selectedProfessors) }}</span> professors and 
                        <span class="font-medium">{{ count($selectedStudents) }}</span> students will be assigned to this course.
                    </div>
                    <div class="flex space-x-3">
                        <button wire:click="closeModal" 
                                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">
                            Cancel
                        </button>
                        <button wire:click="assignUsers" 
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">
                            Assign Users
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
