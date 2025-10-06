<div>
    <!-- User Assignment Modal -->
    @if($showModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
        <div class="relative top-10 mx-auto p-6 border max-w-6xl w-full shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop>
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('admin.assign_users_to_course') }}: {{ $course->name }}</h3>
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
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Professors Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-medium text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ __('admin.professors') }} ({{ count($selectedProfessors) }} {{ __('admin.selected') }})
                        </h4>
                        <div class="flex gap-1">
                            <button wire:click="selectAllProfessors" class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200 transition-colors">
                                {{ __('admin.select_all') }}
                            </button>
                            <button wire:click="selectNoneProfessors" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200 transition-colors">
                                {{ __('admin.select_none') }}
                            </button>
                        </div>
                    </div>
                    
                    <!-- Professor Search -->
                    <div class="mb-4">
                        <input type="text" 
                               wire:model.live="professorSearch" 
                               placeholder="{{ __('admin.search_professors') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm text-gray-900">
                    </div>
                    
                    @if($filteredProfessors->count() > 0)
                        <div class="space-y-2 max-h-80 overflow-y-auto">
                            @foreach($filteredProfessors as $professor)
                                <label class="flex items-center p-3 hover:bg-gray-100 rounded cursor-pointer transition-colors duration-150 border border-gray-200">
                                    <input type="checkbox" 
                                           wire:model="selectedProfessors" 
                                           value="{{ $professor->id }}" 
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 transition-colors duration-150">
                                    <div class="ml-3 flex-1">
                                        <span class="text-sm font-medium text-gray-700">{{ $professor->name }}</span>
                                        <p class="text-xs text-gray-500">{{ $professor->email }}</p>
                                    </div>
                                    @if(in_array($professor->id, $currentProfessors))
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ __('admin.current') }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-2 text-xs text-gray-500 text-center">
                            {{ $filteredProfessors->count() }} {{ __('admin.of') }} {{ $availableProfessors->count() }} {{ __('admin.professors') }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <p class="text-sm">{{ $professorSearch ? __('admin.no_professors_found') : __('admin.no_professors_available') }}</p>
                        </div>
                    @endif
                </div>
                
                <!-- Students Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-medium text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            {{ __('admin.students') }} ({{ count($selectedStudents) }} {{ __('admin.selected') }})
                        </h4>
                        <div class="flex gap-1">
                            <button wire:click="selectAllStudents" class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded hover:bg-green-200 transition-colors">
                                {{ __('admin.select_all') }}
                            </button>
                            <button wire:click="selectNoneStudents" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200 transition-colors">
                                {{ __('admin.select_none') }}
                            </button>
                        </div>
                    </div>
                    
                    <!-- Student Search -->
                    <div class="mb-4">
                        <input type="text" 
                               wire:model.live="studentSearch" 
                               placeholder="{{ __('admin.search_students') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm text-gray-900">
                    </div>
                    
                    @if($filteredStudents->count() > 0)
                        <div class="space-y-2 max-h-80 overflow-y-auto">
                            @foreach($filteredStudents as $student)
                                <label class="flex items-center p-3 hover:bg-gray-100 rounded cursor-pointer transition-colors duration-150 border border-gray-200">
                                    <input type="checkbox" 
                                           wire:model="selectedStudents" 
                                           value="{{ $student->id }}" 
                                           class="rounded border-gray-300 text-green-600 focus:ring-green-500 transition-colors duration-150">
                                    <div class="ml-3 flex-1">
                                        <span class="text-sm font-medium text-gray-700">{{ $student->name }}</span>
                                        <p class="text-xs text-gray-500">{{ $student->email }}</p>
                                    </div>
                                    @if(in_array($student->id, $currentStudents))
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">{{ __('admin.current') }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-2 text-xs text-gray-500 text-center">
                            {{ $filteredStudents->count() }} {{ __('admin.of') }} {{ $availableStudents->count() }} {{ __('admin.students') }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <p class="text-sm">{{ $studentSearch ? __('admin.no_students_found') : __('admin.no_students_available') }}</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Summary and Actions -->
            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-blue-800">
                        @php
                            $professorCount = count($selectedProfessors);
                            $studentCount = count($selectedStudents);
                        @endphp
                        @if($professorCount > 0 && $studentCount > 0)
                            {{ __('admin.users_assignment_summary', [
                                'professors' => $professorCount,
                                'students' => $studentCount
                            ]) }}
                        @elseif($professorCount > 0)
                            {{ __('admin.professors_assignment_summary', ['count' => $professorCount]) }}
                        @elseif($studentCount > 0)
                            {{ __('admin.students_assignment_summary', ['count' => $studentCount]) }}
                        @else
                            {{ __('admin.no_users_selected') }}
                        @endif
                    </div>
                    <div class="flex space-x-3">
                        <button wire:click="closeModal" 
                                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">
                            {{ __('admin.cancel') }}
                        </button>
                        <button wire:click="assignUsers" 
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">
                            {{ __('admin.assign_users') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
