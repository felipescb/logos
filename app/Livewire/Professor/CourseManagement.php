<?php

namespace App\Livewire\Professor;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Module;
use App\Models\Submission;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class CourseManagement extends Component
{
    use WithPagination, WithFileUploads;

    // Component properties
    public Course $course;
    public $showLessonModal = false;
    public $showAssignmentModal = false;
    public $showGradingModal = false;
    public $showBulkGradingModal = false;
    public $editingLessonId = null;
    public $editingAssignmentId = null;
    public $activeTab = 'overview';
    public $selectedLesson = null;
    public $selectedAssignment = null;
    public $selectedSubmission = null;
    public $accessibleModuleIds = [];

    // Lesson form properties
    public $lessonTitle = '';

    public $lessonContent = '';

    public $lessonImage;

    public $lessonVideoUrl = '';

    public $lessonLearningObjectives = '';

    public $lessonOrder = 0;
    public $lessonModuleId = '';

    // Assignment form properties
    public $assignmentTitle = '';

    public $assignmentDescription = '';

    public $assignmentDueDate = '';
    public $assignmentMaxGrade = 10;
    public $selectedLessonId = '';
    public $showAssignmentFilesModal = false;
    public $editingAssignmentForFiles = null;
    public $showLessonFilesModal = false;
    public $editingLessonForFiles = null;

    public $showMaterialsModal = false;
    public $materialTargetType = null;
    public $materialTargetId = null;
    public $materialTargetTitle = '';

    // Grading form properties
    public $grade = '';

    public $feedback = '';

    // Bulk grading properties
    public $bulkGrade = '';
    public $bulkFeedback = '';

    // Loading states
    public $isSavingLesson = false;
    public $isSavingAssignment = false;
    public $isDeletingLesson = false;
    public $isDeletingAssignment = false;
    public $isGrading = false;
    public $isBulkGrading = false;
    public $isLoading = false;
    public $deletingLessonId = null;
    public $deletingAssignmentId = null;
    public $gradingSubmissionId = null;

    // Feedback messages
    public $successMessage = '';
    public $errorMessage = '';
    public $gradingErrorMessage = '';

    /**
     * Mount the component with a course
     */
    public function mount(Course $course)
    {
        $this->course = $course;
        
        // Verify user is teaching this course or is an admin
        if (!$this->course->isTeaching(auth()->user()) && !$this->course->hasAdminAccess(auth()->user())) {
            abort(403, 'You do not have access to this course.');
        }

        $this->refreshAccessScope();

        // Set active tab from query parameter
        if (request()->has('tab')) {
            $tab = request()->get('tab');
            if (in_array($tab, ['overview', 'modules', 'lessons', 'assignments', 'discussion', 'announcements', 'reports'])) {
                $this->activeTab = $tab;
            }
        }

        // If assignment ID is provided, select it (will be used to highlight or scroll to it)
        if (request()->has('assignment_id')) {
            $assignmentId = request()->get('assignment_id');
            $assignment = Assignment::find($assignmentId);
            // If assignment exists and belongs to this course, select it
            if ($assignment && $assignment->course_id === $this->course->id) {
                $this->selectedAssignment = $assignment;
                // Ensure we're on the assignments tab
                $this->activeTab = 'assignments';
            }
        }
    }

    /**
     * Refresh the list of modules this professor can manage
     */
    protected function refreshAccessScope(): void
    {
        $user = auth()->user();
        if ($this->course->hasAdminAccess($user)) {
            $this->accessibleModuleIds = $this->course->modules()->pluck('id')->all();
            return;
        }
        if ($this->course->isModular()) {
            // Check both primary_professor_id and module_user pivot table
            $this->accessibleModuleIds = $this->course->modules()
                ->where(function ($query) use ($user) {
                    $query->where('primary_professor_id', $user->id)
                          ->orWhereHas('professors', function ($q) use ($user) { 
                              $q->where('users.id', $user->id); 
                          });
                })
                ->pluck('id')->all();
        } else {
            $this->accessibleModuleIds = [];
        }
    }

    protected function isAuthorizedForModule(?int $moduleId): bool
    {
        if (!$this->course->isModular()) { return true; }
        if ($moduleId === null) { return false; }
        $user = auth()->user();
        if ($this->course->hasAdminAccess($user)) { return true; }
        return in_array($moduleId, $this->accessibleModuleIds, true);
    }

    protected function isAuthorizedForLesson(int $lessonId): bool
    {
        if (!$this->course->isModular()) { return true; }
        $lesson = $this->course->lessons()->where('id', $lessonId)->first();
        if (!$lesson) { return false; }
        return $this->isAuthorizedForModule($lesson->module_id ?? null);
    }

    protected function isAuthorizedForCourse(): bool
    {
        $user = auth()->user();
        if ($this->course->hasAdminAccess($user)) { return true; }
        // For modular courses, check if professor has access to at least one module
        if ($this->course->isModular()) {
            return !empty($this->accessibleModuleIds);
        }
        // For non-modular courses, check if professor is assigned to the course
        return $this->course->professors()->where('users.id', $user->id)->exists();
    }

    /**
     * Set active tab
     */
    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    /**
     * Select a lesson for detailed view
     */
    public function selectLesson($lessonId)
    {
        $this->selectedLesson = $this->course->lessons->find($lessonId);
        $this->activeTab = 'lessons';
    }

    /**
     * Select an assignment for detailed view
     */
    public function selectAssignment($assignmentId)
    {
        $this->selectedAssignment = $this->course->assignments->find($assignmentId);
        $this->activeTab = 'assignments';
    }

    /**
     * Reset lesson form
     */
    public function resetLessonForm()
    {
        $this->reset(['lessonTitle', 'lessonContent', 'lessonImage', 'lessonVideoUrl', 'lessonLearningObjectives', 'lessonOrder', 'lessonModuleId']);
        $this->resetValidation();
        $this->successMessage = '';
        $this->errorMessage = '';
    }

    /**
     * Reset assignment form
     */
    public function resetAssignmentForm()
    {
        $this->reset(['assignmentTitle', 'assignmentDescription', 'assignmentDueDate', 'assignmentMaxGrade', 'selectedLessonId']);
        $this->resetValidation();
        $this->successMessage = '';
        $this->errorMessage = '';
    }

    /**
     * Show create lesson modal
     */
    public function showCreateLesson()
    {
        // For modular courses, ensure professor has access to at least one module
        if ($this->course->isModular() && empty($this->accessibleModuleIds)) {
            abort(403, 'You do not have access to any modules in this course.');
        }
        
        $this->resetLessonForm();
        $this->lessonOrder = $this->course->lessons()->count() + 1;
        $this->showLessonModal = true;
    }

    /**
     * Create lesson scoped to a module this professor manages
     */
    public function showCreateLessonForModule(int $moduleId)
    {
        if (! $this->isAuthorizedForModule($moduleId)) {
            abort(403, 'Not allowed to manage this module.');
        }
        $this->resetLessonForm();
        $this->lessonModuleId = $moduleId;
        $module = $this->course->modules()->where('id', $moduleId)->first();
        $this->lessonOrder = $module ? ($module->lessons()->count() + 1) : 1;
        $this->showLessonModal = true;
    }

    /**
     * Show edit lesson modal
     */
    public function showEditLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        if (! $this->isAuthorizedForLesson($lesson->id)) {
            abort(403, 'Not allowed to manage this lesson.');
        }
        $this->editingLessonId = $lessonId;
        $this->lessonTitle = $lesson->title;
        $this->lessonContent = $lesson->content;
        $this->lessonImage = null; // Reset image for new upload
        $this->lessonVideoUrl = $lesson->video_url;
        $this->lessonLearningObjectives = $lesson->learning_objectives ?? '';
        $this->lessonOrder = $lesson->order;
        $this->lessonModuleId = $lesson->module_id ?? '';
        $this->showLessonModal = true;
    }

    /**
     * Show create assignment modal
     */
    public function showCreateAssignment()
    {
        // For modular courses, ensure professor has access to at least one module
        if ($this->course->isModular() && empty($this->accessibleModuleIds)) {
            abort(403, 'You do not have access to any modules in this course.');
        }
        
        $this->resetAssignmentForm();
        // Ensure lesson_id is null for new assignments (course-wide only)
        $this->selectedLessonId = null;
        $this->showAssignmentModal = true;
    }

    /**
     * Note: This method is kept for backward compatibility but now creates course-wide assignments
     */
    public function showCreateAssignmentForLesson(int $lessonId)
    {
        // No longer check lesson authorization since we're creating course-wide assignments
        $this->resetAssignmentForm();
        // Force null to ensure all new assignments are course-wide
        $this->selectedLessonId = null;
        $this->showAssignmentModal = true;
    }

    /**
     * Show edit assignment modal
     */
    public function showEditAssignment($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        // Check authorization: if lesson_id exists, check lesson access; if null, check course access
        if ($assignment->lesson_id && ! $this->isAuthorizedForLesson($assignment->lesson_id)) {
            abort(403, 'Not allowed to manage this assignment.');
        }
        if (!$assignment->lesson_id && !$this->isAuthorizedForCourse()) {
            abort(403, 'Not allowed to manage this assignment.');
        }
        $this->editingAssignmentId = $assignmentId;
        $this->assignmentTitle = $assignment->title;
        $this->assignmentDescription = $assignment->description;
        $this->assignmentDueDate = optional($assignment->due_date)->format('Y-m-d');
        $this->assignmentMaxGrade = $assignment->max_grade;
        // Don't set selectedLessonId - lesson association is hidden from UI
        // Existing lesson_id will be preserved when saving if it exists
        $this->selectedLessonId = null;
        $this->showAssignmentModal = true;
    }

    /**
     * Save lesson (create or update)
     */
    public function saveLesson()
    {
        $this->isSavingLesson = true;
        $this->successMessage = '';
        $this->errorMessage = '';
        
        try {
            $validationRules = [
                'lessonTitle' => 'required|string|max:255',
                'lessonContent' => 'required|string',
                'lessonImage' => 'nullable|image|max:2048',
                'lessonVideoUrl' => 'nullable|url',
                'lessonLearningObjectives' => 'nullable|string',
                'lessonOrder' => 'required|integer|min:1',
            ];
            
            // For modular courses, require module selection
            if ($this->course->isModular()) {
                $validationRules['lessonModuleId'] = [
                    'required',
                    'exists:modules,id',
                    function ($attribute, $value, $fail) {
                        // Ensure the module belongs to this course
                        if (!$this->course->modules()->where('id', $value)->exists()) {
                            $fail(__('professor.module_not_in_course') ?? 'The selected module does not belong to this course.');
                        }
                        // Ensure the professor has access to this module
                        if (!$this->isAuthorizedForModule((int)$value)) {
                            $fail(__('professor.no_access_to_module') ?? 'You do not have access to this module.');
                        }
                    }
                ];
            }
            
            $this->validate($validationRules, [
                'lessonModuleId.required' => __('professor.module_required') ?? 'Please select a module for this lesson.',
                'lessonModuleId.exists' => __('professor.invalid_module') ?? 'The selected module is invalid.',
            ]);

            if ($this->editingLessonId) {
                // Update existing lesson
                $lesson = Lesson::findOrFail($this->editingLessonId);
                if (! $this->isAuthorizedForLesson($lesson->id)) {
                    abort(403, 'Not allowed to update this lesson.');
                }
                
                // Handle image upload
                $imagePath = $lesson->image; // Keep existing image by default
                if ($this->lessonImage) {
                    // Delete old image if it exists
                    if ($lesson->image && \Storage::disk('public')->exists($lesson->image)) {
                        \Storage::disk('public')->delete($lesson->image);
                    }
                    $imagePath = $this->lessonImage->store('lessons', 'public');
                }
                
                // Log the data being updated for debugging
                \Log::info('Updating lesson', [
                    'lesson_id' => $this->editingLessonId,
                    'data' => [
                        'title' => $this->lessonTitle,
                        'content' => $this->lessonContent,
                        'image' => $imagePath,
                        'video_url' => $this->lessonVideoUrl,
                        'duration_minutes' => null,
                        'order' => $this->lessonOrder,
                    ]
                ]);
                
                $lesson->update([
                    'title' => $this->lessonTitle,
                    'content' => $this->lessonContent,
                    'image' => $imagePath,
                    'video_url' => $this->lessonVideoUrl,
                    'duration_minutes' => null,
                    'learning_objectives' => $this->lessonLearningObjectives,
                    'order' => $this->lessonOrder,
                    'module_id' => $this->course->isModular() ? ($this->lessonModuleId ?: null) : null,
                ]);
                $this->successMessage = __('professor.lesson_updated') ?? 'Lesson updated successfully!';
            } else {
                // Create new lesson
                $imagePath = null;
                if ($this->lessonImage) {
                    $imagePath = $this->lessonImage->store('lessons', 'public');
                }
                
                if ($this->course->isModular() && ! $this->isAuthorizedForModule($this->lessonModuleId ? (int)$this->lessonModuleId : null)) {
                    abort(403, 'Not allowed to create lesson in this module.');
                }
                Lesson::create([
                    'course_id' => $this->course->id,
                    'module_id' => $this->course->isModular() ? ($this->lessonModuleId ?: null) : null,
                    'title' => $this->lessonTitle,
                    'content' => $this->lessonContent,
                    'image' => $imagePath,
                    'video_url' => $this->lessonVideoUrl,
                    'duration_minutes' => null,
                    'learning_objectives' => $this->lessonLearningObjectives,
                    'order' => $this->lessonOrder,
                ]);
                $this->successMessage = __('professor.lesson_created') ?? 'Lesson created successfully!';
            }

            $this->showLessonModal = false;
            $this->resetLessonForm();
            $this->editingLessonId = null;
            $this->course->refresh();
            $this->dispatch('lesson-saved', message: $this->successMessage);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors specifically - let Livewire handle displaying them
            \Log::error('Lesson validation failed', ['errors' => $e->errors()]);
            throw $e; // Re-throw so Livewire can display field-specific errors
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle database query errors specifically
            \Log::error('Database error saving lesson', [
                'message' => $e->getMessage(),
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings()
            ]);
            // Show a user-friendly message but include key details
            $this->errorMessage = __('professor.database_error') ?? 'Database error: ' . $this->getDatabaseErrorMessage($e);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            // Handle authorization errors
            \Log::warning('Authorization error saving lesson', [
                'user_id' => auth()->id(),
                'course_id' => $this->course->id,
                'message' => $e->getMessage()
            ]);
            $this->errorMessage = __('professor.not_authorized') ?? 'You are not authorized to perform this action.';
        } catch (\Exception $e) {
            // Log the actual error for debugging
            \Log::error('Error saving lesson', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Show the actual error message to help debug issues
            $errorPrefix = __('professor.error_saving_lesson') ?? 'Error saving lesson';
            $this->errorMessage = $errorPrefix . ': ' . $e->getMessage();
            $this->dispatch('lesson-save-error', message: $this->errorMessage);
        } finally {
            $this->isSavingLesson = false;
        }
    }

    /**
     * Get a user-friendly database error message
     */
    private function getDatabaseErrorMessage(\Illuminate\Database\QueryException $e): string
    {
        $errorCode = $e->errorInfo[1] ?? null;
        
        // Common MySQL error codes
        switch ($errorCode) {
            case 1062:
                return __('professor.duplicate_entry') ?? 'A lesson with these details already exists.';
            case 1452:
                return __('professor.invalid_reference') ?? 'Invalid reference to course or module.';
            case 1406:
                return __('professor.data_too_long') ?? 'One or more fields contain too much data.';
            default:
                return __('professor.database_error_generic') ?? 'A database error occurred. Please check your input and try again.';
        }
    }

    /**
     * Save assignment (create or update)
     */
    public function saveAssignment()
    {
        $this->isSavingAssignment = true;
        $this->successMessage = '';
        $this->errorMessage = '';
        
        try {
        $this->validate([
            'assignmentTitle' => 'required|string|max:255',
            'assignmentDescription' => 'nullable|string',
            'assignmentDueDate' => 'nullable|date',
            'assignmentMaxGrade' => 'required|integer|min:1|max:10',
            'selectedLessonId' => 'nullable|exists:lessons,id',
        ]);

            if ($this->editingAssignmentId) {
                // Update existing assignment
                $assignment = Assignment::findOrFail($this->editingAssignmentId);
                // Check authorization: if lesson_id exists, check lesson access; if null, check course access
                if ($assignment->lesson_id && ! $this->isAuthorizedForLesson($assignment->lesson_id)) {
                    abort(403, 'Not allowed to update this assignment.');
                }
                if (!$assignment->lesson_id && !$this->isAuthorizedForCourse()) {
                    abort(403, 'Not allowed to update this assignment.');
                }
                $assignment->update([
                    'title' => $this->assignmentTitle,
                    'description' => $this->assignmentDescription,
                    'due_date' => $this->assignmentDueDate,
                    'max_grade' => $this->assignmentMaxGrade,
                    // Keep existing lesson_id if it exists, otherwise null (course-wide)
                    // Since UI doesn't allow setting lesson, we preserve existing value
                    'lesson_id' => $assignment->lesson_id ?? null,
                    'course_id' => $this->course->id,
                ]);
                $this->successMessage = __('professor.assignment_updated') ?? 'Assignment updated successfully!';
            } else {
                // Create new assignment - always course-wide (lesson_id = null)
                // Check course authorization
                if (!$this->isAuthorizedForCourse()) {
                    abort(403, 'Not allowed to create course-wide assignment.');
                }
                $assignment = Assignment::create([
                    'lesson_id' => null, // All new assignments are course-wide
                    'course_id' => $this->course->id,
                    'responsible_teacher_id' => auth()->id(),
                    'title' => $this->assignmentTitle,
                    'description' => $this->assignmentDescription,
                    'due_date' => $this->assignmentDueDate,
                    'max_grade' => $this->assignmentMaxGrade,
                ]);
                
                // Fire event for notifications
                event(new \App\Events\AssignmentCreated($assignment));
                
                $this->successMessage = __('professor.assignment_created') ?? 'Assignment created successfully!';
            }

            $this->showAssignmentModal = false;
            $this->resetAssignmentForm();
            $this->editingAssignmentId = null;
            $this->course->refresh();
            $this->dispatch('assignment-saved', message: $this->successMessage);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors specifically - let Livewire handle displaying them
            \Log::error('Assignment validation failed', ['errors' => $e->errors()]);
            throw $e; // Re-throw so Livewire can display field-specific errors
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle database query errors specifically
            \Log::error('Database error saving assignment', [
                'message' => $e->getMessage(),
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings()
            ]);
            // Show a user-friendly message but include key details
            $this->errorMessage = __('professor.database_error') ?? 'Database error: ' . $this->getDatabaseErrorMessage($e);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            // Handle authorization errors
            \Log::warning('Authorization error saving assignment', [
                'user_id' => auth()->id(),
                'course_id' => $this->course->id,
                'message' => $e->getMessage()
            ]);
            $this->errorMessage = __('professor.not_authorized') ?? 'You are not authorized to perform this action.';
        } catch (\Exception $e) {
            // Log the actual error for debugging
            \Log::error('Error saving assignment', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Show the actual error message to help debug issues
            $errorPrefix = __('professor.error_saving_assignment') ?? 'Error saving assignment';
            $this->errorMessage = $errorPrefix . ': ' . $e->getMessage();
            $this->dispatch('assignment-save-error', message: $this->errorMessage);
        } finally {
            $this->isSavingAssignment = false;
        }
    }

    /**
     * Delete lesson
     */
    public function deleteLesson($lessonId)
    {
        $this->isDeletingLesson = true;
        $this->deletingLessonId = $lessonId;
        
        try {
            $lesson = Lesson::findOrFail($lessonId);
            if (! $this->isAuthorizedForLesson($lesson->id)) {
                abort(403, 'Not allowed to delete this lesson.');
            }
            $lesson->delete();
            $this->course->refresh();
            session()->flash('message', __('professor.lesson_deleted_successfully'));
            $this->dispatch('lesson-deleted');
        } catch (\Exception $e) {
            \Log::error('Error deleting lesson', [
                'lesson_id' => $lessonId,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $errorPrefix = __('professor.error_deleting_lesson') ?? 'Error deleting lesson';
            session()->flash('error', $errorPrefix . ': ' . $e->getMessage());
        } finally {
            $this->isDeletingLesson = false;
            $this->deletingLessonId = null;
        }
    }

    /**
     * Delete assignment
     */
    public function deleteAssignment($assignmentId)
    {
        $this->isDeletingAssignment = true;
        $this->deletingAssignmentId = $assignmentId;
        
        try {
            $assignment = Assignment::findOrFail($assignmentId);
            // Check authorization: if lesson_id exists, check lesson access; if null, check course access
            if ($assignment->lesson_id && ! $this->isAuthorizedForLesson($assignment->lesson_id)) {
                abort(403, 'Not allowed to delete this assignment.');
            }
            if (!$assignment->lesson_id && !$this->isAuthorizedForCourse()) {
                abort(403, 'Not allowed to delete this assignment.');
            }
            $assignment->delete();
            $this->course->refresh();
            session()->flash('message', __('professor.assignment_deleted_successfully'));
            $this->dispatch('assignment-deleted');
        } catch (\Exception $e) {
            \Log::error('Error deleting assignment', [
                'assignment_id' => $assignmentId,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $errorPrefix = __('professor.error_deleting_assignment') ?? 'Error deleting assignment';
            session()->flash('error', $errorPrefix . ': ' . $e->getMessage());
        } finally {
            $this->isDeletingAssignment = false;
            $this->deletingAssignmentId = null;
        }
    }

    /**
     * Show materials modal for a course (non-modular)
     */
    public function showCourseMaterials()
    {
        if (!$this->isAuthorizedForCourse()) {
            abort(403, 'Not allowed to manage course materials.');
        }
        $this->materialTargetType = 'App\\Models\\Course';
        $this->materialTargetId = $this->course->id;
        $this->materialTargetTitle = $this->course->name;
        $this->showMaterialsModal = true;
    }

    /**
     * Show materials modal for a specific module (modular)
     */
    public function showModuleMaterials(int $moduleId)
    {
        if (!$this->isAuthorizedForModule($moduleId)) {
            abort(403, 'Not allowed to manage this module\'s materials.');
        }
        $module = $this->course->modules()->where('id', $moduleId)->firstOrFail();
        $this->materialTargetType = 'App\\Models\\Module';
        $this->materialTargetId = $module->id;
        $this->materialTargetTitle = $module->title;
        $this->showMaterialsModal = true;
    }

    /**
     * Close modals
     */
    public function closeModal()
    {
        $this->showLessonModal = false;
        $this->showAssignmentModal = false;
        $this->showGradingModal = false;
        $this->showBulkGradingModal = false;
        $this->showAssignmentFilesModal = false;
        $this->showLessonFilesModal = false;
        $this->showMaterialsModal = false;
        $this->resetLessonForm();
        $this->resetAssignmentForm();
        $this->editingLessonId = null;
        $this->editingAssignmentId = null;
        $this->editingAssignmentForFiles = null;
        $this->editingLessonForFiles = null;
        $this->selectedSubmission = null;
        $this->selectedAssignment = null;
        $this->materialTargetType = null;
        $this->materialTargetId = null;
        $this->materialTargetTitle = '';
        $this->reset(['grade', 'feedback', 'bulkGrade', 'bulkFeedback', 'gradingErrorMessage']);
        
        // Reset all loading states
        $this->isSavingLesson = false;
        $this->isSavingAssignment = false;
        $this->isDeletingLesson = false;
        $this->isDeletingAssignment = false;
        $this->isGrading = false;
        $this->isBulkGrading = false;
        $this->deletingLessonId = null;
        $this->deletingAssignmentId = null;
        $this->gradingSubmissionId = null;
    }

    /**
     * Get course statistics
     */
    public function getCourseStats()
    {
        return [
            'students_count' => $this->course->students()->count(),
            'lessons_count' => $this->course->lessons()->count(),
            'assignments_count' => $this->course->assignments()->count(),
            'total_duration' => $this->course->total_duration,
            'formatted_total_duration' => $this->course->formatted_total_duration,
            'graded_submissions_count' => $this->course->assignments->flatMap->submissions->where('grade', '!=', null)->count(),
            'total_submissions_count' => $this->course->assignments->flatMap->submissions->count(),
        ];
    }

    /**
     * Show grading modal for a submission
     */
    public function showGrading($submissionId)
    {
        $this->selectedSubmission = Submission::with(['student', 'assignment.responsibleTeacher'])->findOrFail($submissionId);
        
        // Verify the submission belongs to this course
        if ($this->selectedSubmission->assignment->course_id !== $this->course->id) {
            abort(403, 'You do not have access to this submission.');
        }
        
        // Check if user is authorized to grade this assignment
        if (!$this->selectedSubmission->assignment->isAuthorizedToGrade(auth()->user())) {
            abort(403, 'You are not authorized to grade this assignment.');
        }
        
        // Pre-fill the form with existing grade and feedback
        $this->grade = $this->selectedSubmission->grade ?? '';
        $this->feedback = $this->selectedSubmission->feedback ?? '';
        
        // Clear any previous error messages
        $this->gradingErrorMessage = '';
        
        $this->showGradingModal = true;
    }

    /**
     * Live grade validation to provide immediate feedback in the modal.
     */
    public function updatedGrade($value): void
    {
        if (! $this->showGradingModal || ! $this->selectedSubmission) {
            return;
        }

        $this->resetErrorBag('grade');

        if ($value === null || $value === '') {
            return;
        }

        if (is_string($value)) {
            $normalized = str_replace(',', '.', trim($value));
            if ($normalized !== $value) {
                $this->grade = $normalized;
            }
            $value = $normalized;
        }

        if (! is_numeric($value)) {
            $this->addError('grade', __('professor.grade_must_be_number'));
            return;
        }

        $numericGrade = (float) $value;
        $maxGrade = $this->currentSubmissionMaxGrade();
        $maxGradeDisplay = $this->formatGradeValue($maxGrade);

        if ($numericGrade < 0) {
            $this->addError('grade', __('professor.grade_min_validation'));
            return;
        }

        if ($numericGrade > $maxGrade) {
            $this->addError('grade', __('professor.grade_max_validation', ['max' => $maxGradeDisplay]));
        }
    }

    /**
     * Show assignment files management modal
     */
    public function showAssignmentFiles($assignmentId)
    {
        $this->editingAssignmentForFiles = Assignment::findOrFail($assignmentId);
        
        // Verify the assignment belongs to this course
        if ($this->editingAssignmentForFiles->course_id !== $this->course->id) {
            abort(403, 'You do not have access to this assignment.');
        }
        
        $this->showAssignmentFilesModal = true;
    }

    /**
     * Show lesson files management modal
     */
    public function showLessonFiles($lessonId)
    {
        $this->editingLessonForFiles = Lesson::findOrFail($lessonId);
        
        // Verify the lesson belongs to this course
        if ($this->editingLessonForFiles->course_id !== $this->course->id) {
            abort(403, 'You do not have access to this lesson.');
        }
        
        $this->showLessonFilesModal = true;
    }

    /**
     * Save grade and feedback for a submission
     */
    public function saveGrade()
    {
        $this->isGrading = true;
        $this->gradingSubmissionId = $this->selectedSubmission->id;
        
        try {
            if (is_string($this->grade)) {
                $this->grade = str_replace(',', '.', trim($this->grade));
            }

            $maxGrade = $this->currentSubmissionMaxGrade();
            $this->validate([
                'grade' => 'required|numeric|min:0|max:' . $maxGrade,
                'feedback' => 'nullable|string|max:1000'
            ]);
            
            // Verify the submission belongs to this course
            if ($this->selectedSubmission->assignment->course_id !== $this->course->id) {
                abort(403, 'You do not have access to this submission.');
            }
            
            // Double-check authorization before saving
            if (!$this->selectedSubmission->assignment->isAuthorizedToGrade(auth()->user())) {
                abort(403, 'You are not authorized to grade this assignment.');
            }
            
            // Update the submission
            $this->selectedSubmission->update([
                'grade' => $this->grade,
                'feedback' => $this->feedback,
                'graded_at' => now(),
            ]);
            
            // Flash success message
            session()->flash('message', __('professor.grade_and_feedback_saved_successfully'));
            
            // Close modal and reset form
            $this->closeGradingModal();
            
            // Refresh the course data
            $this->course->refresh();
            
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error saving grade', [
                'error' => $e->getMessage(),
                'submission_id' => $this->selectedSubmission->id ?? null,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);
            $errorPrefix = __('professor.error_saving_grade') ?? 'Error saving grade';
            $this->gradingErrorMessage = $errorPrefix . ': ' . $e->getMessage();
        } finally {
            $this->isGrading = false;
            $this->gradingSubmissionId = null;
        }
    }

    /**
     * Close grading modal and reset form
     */
    public function closeGradingModal()
    {
        $this->showGradingModal = false;
        $this->selectedSubmission = null;
        $this->reset(['grade', 'feedback', 'gradingErrorMessage']);
    }

    protected function currentSubmissionMaxGrade(): float
    {
        return (float) ($this->selectedSubmission->assignment->max_grade ?? 10);
    }

    protected function formatGradeValue(float $value): string
    {
        return rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.');
    }

    /**
     * Get assignment statistics
     */
    public function getAssignmentStats($assignmentId)
    {
        $assignment = $this->course->assignments->find($assignmentId);
        if (!$assignment) {
            return null;
        }

        $submissions = $assignment->submissions;
        $totalStudents = $this->course->students()->count();
        $submittedCount = $submissions->count();
        $gradedCount = $submissions->where('grade', '!=', null)->count();
        $averageGrade = $submissions->where('grade', '!=', null)->avg('grade');

        return [
            'total_students' => $totalStudents,
            'submitted_count' => $submittedCount,
            'graded_count' => $gradedCount,
            'pending_count' => $submittedCount - $gradedCount,
            'not_submitted_count' => $totalStudents - $submittedCount,
            'submission_rate' => $totalStudents > 0 ? round(($submittedCount / $totalStudents) * 100, 1) : 0,
            'grading_rate' => $submittedCount > 0 ? round(($gradedCount / $submittedCount) * 100, 1) : 0,
            'average_grade' => $averageGrade ? round($averageGrade, 1) : null,
        ];
    }

    /**
     * Show bulk grading modal for an assignment
     */
    public function showBulkGrading($assignmentId)
    {
        $this->selectedAssignment = $this->course->assignments->find($assignmentId);
        
        if (!$this->selectedAssignment) {
            abort(404, 'Assignment not found.');
        }
        
        // Check if user is authorized to grade this assignment
        if (!$this->selectedAssignment->isAuthorizedToGrade(auth()->user())) {
            abort(403, 'You are not authorized to grade this assignment.');
        }
        
        $this->showBulkGradingModal = true;
    }

    /**
     * Apply bulk grade to all ungraded submissions for an assignment
     */
    public function applyBulkGrade()
    {
        $this->isBulkGrading = true;
        
        try {
            $this->validate([
                'bulkGrade' => 'required|numeric|min:0|max:' . $this->selectedAssignment->max_grade,
                'bulkFeedback' => 'nullable|string|max:1000',
            ]);
            
            // Double-check authorization before applying bulk grades
            if (!$this->selectedAssignment->isAuthorizedToGrade(auth()->user())) {
                abort(403, 'You are not authorized to grade this assignment.');
            }
            
            // Get all ungraded submissions for this assignment
            $ungradedSubmissions = $this->selectedAssignment->submissions()->whereNull('grade')->get();
            
            $updatedCount = 0;
            foreach ($ungradedSubmissions as $submission) {
                $submission->update([
                    'grade' => $this->bulkGrade,
                    'feedback' => $this->bulkFeedback,
                    'graded_at' => now(),
                ]);
                $updatedCount++;
            }
            
            // Flash success message
            session()->flash('message', __('professor.bulk_grade_applied_successfully', ['count' => $updatedCount]));
            
            // Close modal and reset form
            $this->closeBulkGradingModal();
            
            // Refresh the course data
            $this->course->refresh();
            
        } catch (\Exception $e) {
            \Log::error('Error applying bulk grades', [
                'assignment_id' => $this->selectedAssignment->id ?? null,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $errorPrefix = __('professor.error_applying_bulk_grades') ?? 'Error applying bulk grades';
            session()->flash('error', $errorPrefix . ': ' . $e->getMessage());
        } finally {
            $this->isBulkGrading = false;
        }
    }

    /**
     * Close bulk grading modal and reset form
     */
    public function closeBulkGradingModal()
    {
        $this->showBulkGradingModal = false;
        $this->selectedAssignment = null;
        $this->reset(['bulkGrade', 'bulkFeedback']);
    }

    /**
     * Export student data to CSV (visible to authorized professors)
     */
    public function exportStudentData()
    {
        if (! $this->isAuthorizedForCourse()) {
            abort(403, 'Not allowed to export course data.');
        }

        $course = $this->course;
        $students = $course->students()->with(['submissions.assignment', 'lessonProgress.lesson'])->get();

        $filename = 'course_' . $course->id . '_students_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($students, $course) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                __('professor.student_name') ?? __('admin.student_name') ?? 'Student',
                __('professor.email') ?? __('admin.email') ?? 'Email',
                __('professor.enrolled_date') ?? __('admin.enrolled_date') ?? 'Enrolled Date',
                __('professor.lessons_completed') ?? __('admin.lessons_completed') ?? 'Lessons Completed',
                __('professor.total_lessons') ?? __('admin.total_lessons') ?? 'Total Lessons',
                __('professor.assignments_submitted') ?? __('admin.assignments_submitted') ?? 'Assignments Submitted',
                __('professor.total_assignments') ?? __('admin.total_assignments') ?? 'Total Assignments',
                __('professor.average_grade') ?? __('admin.average_grade') ?? 'Average Grade',
                __('professor.progress_percentage') ?? __('admin.progress_percentage') ?? 'Progress',
            ]);

            foreach ($students as $student) {
                $enrollment = $student->pivot;
                $lessonsCompleted = $student->lessonProgress()
                    ->whereHas('lesson', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })
                    ->where('is_completed', true)
                    ->count();
                $totalLessons = $course->lessons()->count();
                $assignmentsSubmitted = $student->submissions()
                    ->whereHas('assignment', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })
                    ->count();
                $totalAssignments = $course->assignments()->count();
                $averageGrade = $student->submissions()
                    ->whereHas('assignment', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })
                    ->whereNotNull('grade')
                    ->avg('grade');
                $progress = $totalLessons > 0 ? round(($lessonsCompleted / $totalLessons) * 100) : 0;

                fputcsv($file, [
                    $student->name,
                    $student->email,
                    optional($enrollment->created_at)->format('Y-m-d'),
                    $lessonsCompleted,
                    $totalLessons,
                    $assignmentsSubmitted,
                    $totalAssignments,
                    $averageGrade ? number_format($averageGrade, 2) : '',
                    $progress . '%',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export complete student data with all assignments and grades to Excel
     * Each assignment becomes a separate sheet
     */
    public function exportCompleteStudentData()
    {
        if (! $this->isAuthorizedForCourse()) {
            abort(403, 'Not allowed to export course data.');
        }

        $course = $this->course;
        $students = $course->students()->orderBy('name')->get();
        $assignments = $course->assignments()->orderBy('created_at')->get();

        $filename = 'course_' . $course->id . '_complete_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->removeSheetByIndex(0); // Remove default sheet

        // Create a summary sheet first
        $summarySheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, __('professor.summary') ?? 'Summary');
        $spreadsheet->addSheet($summarySheet, 0);
        $summarySheet->setCellValue('A1', __('professor.student_name') ?? 'Student Name');
        $summarySheet->setCellValue('B1', __('professor.email') ?? 'Email');
        $summarySheet->setCellValue('C1', __('professor.enrolled_date') ?? 'Enrolled Date');
        $summarySheet->setCellValue('D1', __('professor.lessons_completed') ?? 'Lessons Completed');
        $summarySheet->setCellValue('E1', __('professor.total_lessons') ?? 'Total Lessons');
        $summarySheet->setCellValue('F1', __('professor.assignments_submitted') ?? 'Assignments Submitted');
        $summarySheet->setCellValue('G1', __('professor.total_assignments') ?? 'Total Assignments');
        $summarySheet->setCellValue('H1', __('professor.average_grade') ?? 'Average Grade');
        $summarySheet->setCellValue('I1', __('professor.progress') ?? 'Progress');

        // Style header row
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E5E7EB']
            ]
        ];
        $summarySheet->getStyle('A1:I1')->applyFromArray($headerStyle);

        $row = 2;
        foreach ($students as $student) {
            $enrollment = $student->pivot;
            $lessonsCompleted = $student->lessonProgress()
                ->whereHas('lesson', function ($q) use ($course) {
                    $q->where('course_id', $course->id);
                })
                ->where('is_completed', true)
                ->count();
            $totalLessons = $course->lessons()->count();
            $assignmentsSubmitted = $student->submissions()
                ->whereHas('assignment', function ($q) use ($course) {
                    $q->where('course_id', $course->id);
                })
                ->count();
            $totalAssignments = $course->assignments()->count();
            $averageGrade = $student->submissions()
                ->whereHas('assignment', function ($q) use ($course) {
                    $q->where('course_id', $course->id);
                })
                ->whereNotNull('grade')
                ->avg('grade');
            $progress = $totalLessons > 0 ? round(($lessonsCompleted / $totalLessons) * 100) : 0;

            $summarySheet->setCellValue('A' . $row, $student->name);
            $summarySheet->setCellValue('B' . $row, $student->email);
            $summarySheet->setCellValue('C' . $row, optional($enrollment->created_at)->format('Y-m-d'));
            $summarySheet->setCellValue('D' . $row, $lessonsCompleted);
            $summarySheet->setCellValue('E' . $row, $totalLessons);
            $summarySheet->setCellValue('F' . $row, $assignmentsSubmitted);
            $summarySheet->setCellValue('G' . $row, $totalAssignments);
            $summarySheet->setCellValue('H' . $row, $averageGrade ? number_format($averageGrade, 1) : '');
            $summarySheet->setCellValue('I' . $row, $progress . '%');
            $row++;
        }

        // Auto-size columns for summary sheet
        foreach (range('A', 'I') as $col) {
            $summarySheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Create one sheet per assignment
        foreach ($assignments as $assignment) {
            // Clean sheet name (Excel has a 31 character limit and doesn't allow certain characters)
            $sheetName = mb_substr(preg_replace('/[\\\\\/\?\*\[\]]/', '', $assignment->title), 0, 31);
            if (empty($sheetName)) {
                $sheetName = 'Assignment_' . $assignment->id;
            }

            $sheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, $sheetName);
            $spreadsheet->addSheet($sheet);

            $currentRow = 1;

            // Assignment info rows
            $sheet->setCellValue('A' . $currentRow, __('professor.assignment') ?? 'Assignment:');
            $sheet->setCellValue('B' . $currentRow, $assignment->title);
            $sheet->mergeCells('B' . $currentRow . ':G' . $currentRow);
            $sheet->getStyle('A' . $currentRow . ':G' . $currentRow)->getFont()->setBold(true);
            $currentRow++;

            if ($assignment->description) {
                $sheet->setCellValue('A' . $currentRow, __('professor.description') ?? 'Description:');
                $sheet->setCellValue('B' . $currentRow, $assignment->description);
                $sheet->mergeCells('B' . $currentRow . ':G' . $currentRow);
                $currentRow++;
            }

            // Add a blank row for spacing
            $currentRow++;

            // Headers
            $headerRow = $currentRow;
            $sheet->setCellValue('A' . $headerRow, __('professor.student_name') ?? 'Student Name');
            $sheet->setCellValue('B' . $headerRow, __('professor.email') ?? 'Email');
            $sheet->setCellValue('C' . $headerRow, __('professor.submitted') ?? 'Submitted');
            $sheet->setCellValue('D' . $headerRow, __('professor.grade') ?? 'Grade');
            $sheet->setCellValue('E' . $headerRow, __('professor.max_grade') ?? 'Max Grade');
            $sheet->setCellValue('F' . $headerRow, __('professor.feedback') ?? 'Feedback');
            $sheet->setCellValue('G' . $headerRow, __('professor.graded_at') ?? 'Graded At');

            // Style header row
            $sheet->getStyle('A' . $headerRow . ':G' . $headerRow)->applyFromArray($headerStyle);

            $row = $currentRow + 1;

            // Add all students with their submission data
            foreach ($students as $student) {
                $submission = $student->submissions()
                    ->where('assignment_id', $assignment->id)
                    ->first();

                $sheet->setCellValue('A' . $row, $student->name);
                $sheet->setCellValue('B' . $row, $student->email);
                $sheet->setCellValue('C' . $row, $submission && $submission->submitted_at 
                    ? $submission->submitted_at->format('Y-m-d H:i') 
                    : __('professor.not_submitted') ?? 'Not Submitted');
                $sheet->setCellValue('D' . $row, $submission && $submission->grade !== null 
                    ? number_format($submission->grade, 1) 
                    : '');
                $sheet->setCellValue('E' . $row, $assignment->max_grade);
                $sheet->setCellValue('F' . $row, $submission ? ($submission->feedback ?? '') : '');
                $sheet->setCellValue('G' . $row, $submission && $submission->graded_at 
                    ? $submission->graded_at->format('Y-m-d H:i') 
                    : '');

                $row++;
            }

            // Auto-size columns
            foreach (range('A', 'G') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Set column F (feedback) to wrap text
            if ($row > ($currentRow + 1)) {
                $sheet->getStyle('F' . ($currentRow + 1) . ':F' . ($row - 1))->getAlignment()->setWrapText(true);
            }
        }

        // Set active sheet to summary
        $spreadsheet->setActiveSheetIndex(0);

        // Create writer and save to temporary file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'excel_export_');
        $writer->save($tempFile);

        // Return file as download
        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Render the component
     */
    public function render()
    {
        // Ensure course is loaded with all necessary relationships
        if ($this->course && ! $this->course->relationLoaded('lessons')) {
            $this->course->load([
                'lessons.assignments.submissions.student', 
                'students',
                'lessons.progress',
                'professors',
                'modules.professors',
                'modules.lessons.assignments',
                'modules.materials',
                'materials',
            ]);
        }
        
        // Always ensure assignments are loaded with lesson relationship for tab counts
        if ($this->course && (! $this->course->relationLoaded('assignments') || 
            ($this->course->relationLoaded('assignments') && 
             $this->course->assignments->isNotEmpty() && 
             ! $this->course->assignments->first()->relationLoaded('lesson')))) {
            $this->course->load('assignments.lesson');
        }

        // Keep access scope fresh
        $this->refreshAccessScope();

        $stats = $this->getCourseStats();

        return view('livewire.professor.course-management', [
            'course' => $this->course,
            'stats' => $stats,
            'accessibleModuleIds' => $this->accessibleModuleIds,
        ]);
    }
}
