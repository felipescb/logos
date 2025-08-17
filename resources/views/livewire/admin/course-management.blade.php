<style>
    /* Ensure modals appear as overlays */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(75, 85, 99, 0.5);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
    }
    
    .modal-content {
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        max-height: 90vh;
        overflow-y: auto;
        animation: modalSlideIn 0.2s ease-out;
        border: 1px solid #e5e7eb;
        position: relative;
    }
    
    /* Prevent body scroll when modal is open */
    body.modal-open {
        overflow: hidden;
    }
    
    /* Modal animation */
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    /* Ensure modal content is properly positioned */
    .modal-content > div {
        position: relative;
    }
    
    /* Fix modal positioning */
    .modal-overlay {
        position: fixed !important;
        z-index: 9999 !important;
    }
    
    /* Ensure modals are visible */
    .modal-overlay {
        display: flex !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
    
    /* Debug modal visibility */
    .modal-overlay {
        border: 2px solid red !important;
    }
    
    /* Force modal to be visible and properly positioned */
    .modal-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 99999 !important;
        background-color: rgba(75, 85, 99, 0.5) !important;
    }
</style>

<div class="space-y-6">
    <!-- Debug Info (remove this after testing) -->
    <div class="bg-gray-100 p-4 rounded-lg mb-4">
        <h3 class="font-semibold mb-2">Debug Info:</h3>
        <p>showCreateModal: {{ $showCreateModal ? 'true' : 'false' }}</p>
        <p>showEditModal: {{ $showEditModal ? 'true' : 'false' }}</p>
        <p>showAssignModal: {{ $showAssignModal ? 'true' : 'false' }}</p>
        <p>editingCourseId: {{ $editingCourseId ?? 'null' }}</p>
        <p>Courses count: {{ $courses->count() ?? 'N/A' }}</p>
        <p>Component working: YES</p>
        <p>Test: {{ 2 + 2 }} = 4</p>
        <p>Current time: {{ date('H:i:s') }}</p>
        <p>Component class: {{ get_class($this) }}</p>
        <p>Component namespace: {{ get_class($this) }}</p>
        <p>Livewire ID: {{ $this->getId() }}</p>
        <p>Component name: {{ $this->getName() }}</p>
    </div>

    <!-- Header -->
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
        <button wire:click="testModal" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md ml-2">
            Test Modal
        </button>
        <button wire:click="testSimple" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md ml-2">
            Test Simple
        </button>
        <button onclick="alert('Regular button works!')" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md ml-2">
            Test JS
        </button>
        <button onclick="console.log('Button clicked'); alert('Button clicked!')" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-md ml-2">
            Console Test
        </button>
        <button onclick="testLivewire()" class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-md ml-2">
            Test Livewire
        </button>
    </div>

    <!-- Search -->
    <div class="max-w-md">
        <input wire:model.live="search" placeholder="Search courses..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                    <div class="flex space-x-2">
                        <button wire:click="showEdit({{ $course->id }})" class="text-blue-600 hover:text-blue-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button wire:click="showAssign({{ $course->id }})" class="text-green-600 hover:text-green-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </button>
                        <button wire:click="deleteCourse({{ $course->id }})" class="text-red-600 hover:text-red-900"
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

    <!-- Create Course Modal -->
    @if($showCreateModal)
    <div class="modal-overlay" id="createCourseModal">
        <div class="modal-content w-96">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Create New Course</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Course Name</label>
                        <input wire:model="name" id="name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea wire:model="description" id="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Cancel</button>
                    <button wire:click="createCourse" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Create Course</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Course Modal -->
    @if($showEditModal)
    <div class="modal-overlay" id="editCourseModal">
        <div class="modal-content w-96">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Edit Course</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-1">Course Name</label>
                        <input wire:model="editName" id="edit_name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                        @error('editName') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="edit_description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea wire:model="editDescription" id="edit_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('editDescription') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Cancel</button>
                    <button wire:click="updateCourse" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Update Course</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Assign Users Modal -->
    @if($showAssignModal)
    <div class="modal-overlay" id="assignUsersModal">
        <div class="modal-content max-w-4xl w-full">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Assign Users to Course</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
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
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Cancel</button>
                    <button wire:click="assignUsers" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Assign Users</button>
                </div>
            </div>
        </div>
            </div>
    @endif
</div>

<script>
    // Wait for Livewire to be ready (Flux handles initialization)
    document.addEventListener('livewire:init', () => {
        console.log('Livewire ready - setting up event listeners');
        
        // Set up modal event listeners
        Livewire.on('showModal', () => {
            document.body.classList.add('modal-open');
            console.log('Modal opened');
        });
        
        Livewire.on('closeModal', () => {
            document.body.classList.remove('modal-open');
            console.log('Modal closed');
        });
        
        // Test simple event
        Livewire.on('test-simple', () => {
            console.log('Test simple event received!');
            alert('Test simple method is working!');
        });
    });
    
    // Check Livewire status without reinitializing
    if (typeof Livewire !== 'undefined') {
        console.log('Livewire is available (managed by Flux)');
    }
    
    // Close modal on overlay click
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal-overlay')) {
            console.log('Overlay clicked, closing modal');
            Livewire.dispatch('closeModal');
        }
    });
    
    // Close modal on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal-overlay');
            if (openModals.length > 0) {
                console.log('Escape pressed, closing modal');
                Livewire.dispatch('closeModal');
            }
        }
    });
    
    // Prevent modal content clicks from closing the modal
    document.addEventListener('click', (e) => {
        if (e.target.closest('.modal-content')) {
            e.stopPropagation();
        }
    });
    
    // Simple page load detection
    document.addEventListener('DOMContentLoaded', () => {
        console.log('Course management page loaded');
    });
    
    // Global error handler
    window.addEventListener('error', (e) => {
        console.error('JavaScript error:', e.error);
    });
    
    // Unhandled promise rejection handler
    window.addEventListener('unhandledrejection', (e) => {
        console.error('Unhandled promise rejection:', e.reason);
    });
    
    // Test Livewire function
    function testLivewire() {
        console.log('Testing Livewire...');
        
        if (typeof Livewire === 'undefined') {
            alert('Livewire is not loaded!');
            return;
        }
        
        // Try to call a method
        try {
            Livewire.dispatch('test-simple');
            alert('Livewire dispatch worked!');
        } catch (error) {
            console.error('Livewire dispatch failed:', error);
            alert('Livewire dispatch failed: ' + error.message);
        }
    }
</script>
    