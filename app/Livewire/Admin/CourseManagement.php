<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Module;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Rule;

class CourseManagement extends Component
{
    use WithPagination, WithFileUploads;

    public Course $course;
    public string $layout = 'default';

    public function mount(Course $course)
    {
        \Log::info('CourseManagement component mounted with course: ' . $course->id);
        $this->course = $course;
        $this->lessonOrder = $this->course->lessons()->count() + 1;
        // Initialize settings form fields
        $this->courseName = $this->course->name;
        $this->courseDescription = $this->course->description;
    }

    public $activeTab = 'overview'; // overview, lessons, modules, assignments, users, analytics

    // Form properties
    public $showLessonModal = false;
    public $showAssignmentModal = false;
    public $editingLessonId = null;
    public $editingAssignmentId = null;

    // Lesson form properties
    #[Rule('required|string|max:255')]
    public $lessonTitle = '';

    #[Rule('required|string')]
    public $lessonContent = '';

    #[Rule('nullable|image|max:2048')]
    public $lessonImage;

    #[Rule('nullable|url')]
    public $lessonVideoUrl = '';

    #[Rule('nullable|integer|min:1|max:480')]
    public $lessonDurationMinutes = '';


    public $lessonOrder = 0;
    public $lessonModuleId = '';

    // Assignment form properties
    #[Rule('required|string|max:255')]
    public $assignmentTitle = '';

    public $assignmentDescription = '';

    public $assignmentDueDate = '';
    public $assignmentMaxGrade = 10;
    public $selectedLessonId = '';
    public $selectedTeacherId = '';
    public $showAssignmentFilesModal = false;
    public $editingAssignmentForFiles = null;

    public $showMaterialsModal = false;
    public $materialTargetType = null;
    public $materialTargetId = null;
    public $materialTargetTitle = '';

    protected $listeners = ['users-assigned' => 'refreshCourse'];



    // Module management properties
    public $showModuleModal = false;
    public $editingModuleId = null;
    public $moduleTitle = '';
    public $moduleDescription = '';
    public $moduleOrder = 0;
    public $moduleProfessorSelect = [];
    public $activeModuleId = null;
    public $modulePrimaryProfessorId = '';
    public $moduleImage;

    // Settings form properties
    public $courseName = '';
    public $courseDescription = '';
    public $courseImage;

    /**
     * Reset lesson form
     */
    public function resetLessonForm()
    {
        $this->reset(['lessonTitle', 'lessonContent', 'lessonImage', 'lessonVideoUrl', 'lessonDurationMinutes', 'lessonOrder']);
        $this->resetValidation();
    }

    /**
     * Reset module form
     */
    public function resetModuleForm()
    {
        $this->reset(['moduleTitle', 'moduleDescription', 'moduleOrder', 'moduleImage', 'modulePrimaryProfessorId']);
        $this->editingModuleId = null;
        $this->resetValidation();
    }

    /**
     * Reset assignment form
     */
    public function resetAssignmentForm()
    {
        $this->reset(['assignmentTitle', 'assignmentDescription', 'assignmentDueDate', 'assignmentMaxGrade', 'selectedLessonId', 'selectedTeacherId']);
        $this->resetValidation();
    }

    /**
     * Set active tab
     */
    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    /**
     * Show create lesson modal
     */
    public function showCreateLesson()
    {
        $this->resetLessonForm();
        $this->lessonOrder = $this->course->lessons()->count() + 1;
        $this->showLessonModal = true;
    }

    /**
     * Open create lesson modal for a specific module (modular courses)
     */
    public function showCreateLessonForModule(int $moduleId): void
    {
        if (! $this->course->isModular()) {
            $this->showCreateLesson();
            return;
        }
        $this->resetLessonForm();
        $this->lessonModuleId = $moduleId;
        $module = $this->course->modules()->where('id', $moduleId)->first();
        $this->lessonOrder = $module ? ($module->lessons()->count() + 1) : 1;
        $this->showLessonModal = true;
    }

    /**
     * Show create module modal
     */
    public function showCreateModule()
    {
        $this->resetModuleForm();
        $this->moduleOrder = $this->course->modules()->count() + 1;
        $this->modulePrimaryProfessorId = (string)($this->course->professors()->value('users.id') ?? '');
        $this->showModuleModal = true;
    }

    /**
     * Show edit lesson modal
     */
    public function showEditLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $this->editingLessonId = $lessonId;
        $this->lessonTitle = $lesson->title;
        $this->lessonContent = $lesson->content;
        $this->lessonImage = null; // Reset image for new upload
        $this->lessonVideoUrl = $lesson->video_url;
        $this->lessonDurationMinutes = $lesson->duration_minutes;
        $this->lessonOrder = $lesson->order;
        $this->lessonModuleId = $lesson->module_id ?? '';
        $this->showLessonModal = true;
    }

    /**
     * Show edit module modal
     */
    public function showEditModule($moduleId)
    {
        $module = Module::where('course_id', $this->course->id)->findOrFail($moduleId);
        $this->editingModuleId = $moduleId;
        $this->moduleTitle = $module->title;
        $this->moduleDescription = $module->description;
        $this->moduleOrder = $module->order;
        $this->modulePrimaryProfessorId = (string)($module->primary_professor_id ?? '');
        $this->moduleImage = null; // reset file input for edit
        $this->showModuleModal = true;
    }

    /**
     * Show create assignment modal
     */
    public function showCreateAssignment()
    {
        $this->resetAssignmentForm();
        // Ensure lesson_id is null for new assignments (course-wide only)
        $this->selectedLessonId = null;
        $this->showAssignmentModal = true;
    }

    /**
     * Open create assignment modal for a specific lesson (nested under module)
     * Note: This method is kept for backward compatibility but now creates course-wide assignments
     */
    public function showCreateAssignmentForLesson(int $lessonId): void
    {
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
        $this->editingAssignmentId = $assignmentId;
        $this->assignmentTitle = $assignment->title;
        $this->assignmentDescription = $assignment->description;
        $this->assignmentDueDate = optional($assignment->due_date)->format('Y-m-d');
        $this->assignmentMaxGrade = $assignment->max_grade;
        // Don't set selectedLessonId - lesson association is hidden from UI
        // Existing lesson_id will be preserved when saving if it exists
        $this->selectedLessonId = null;
        $this->selectedTeacherId = $assignment->responsible_teacher_id;
        $this->showAssignmentModal = true;
    }



    /**
     * Save lesson (create or update)
     */
    public function saveLesson()
    {
        $this->validate([
            'lessonTitle' => 'required|string|max:255',
            'lessonContent' => 'required|string',
            'lessonImage' => 'nullable|image|max:2048',
            'lessonVideoUrl' => 'nullable|url',
            'lessonOrder' => 'required|integer|min:1',
        ]);

        if ($this->editingLessonId) {
            // Update existing lesson
            $lesson = Lesson::findOrFail($this->editingLessonId);
            
            // Handle image upload
            $imagePath = $lesson->image; // Keep existing image by default
            if ($this->lessonImage) {
                // Delete old image if it exists
                if ($lesson->image && \Storage::disk('public')->exists($lesson->image)) {
                    \Storage::disk('public')->delete($lesson->image);
                }
                $imagePath = $this->lessonImage->store('lessons', 'public');
            }
            
            $lesson->update([
                'title' => $this->lessonTitle,
                'content' => $this->lessonContent,
                'image' => $imagePath,
                'video_url' => $this->lessonVideoUrl,
                'duration_minutes' => null,
                'order' => $this->lessonOrder,
                'module_id' => $this->course->isModular() ? ($this->lessonModuleId ?: null) : null,
            ]);
        } else {
            // Create new lesson
            $imagePath = null;
            if ($this->lessonImage) {
                $imagePath = $this->lessonImage->store('lessons', 'public');
            }
            
            $this->course->lessons()->create([
                'module_id' => $this->course->isModular() ? ($this->lessonModuleId ?: null) : null,
                'title' => $this->lessonTitle,
                'content' => $this->lessonContent,
                'image' => $imagePath,
                'video_url' => $this->lessonVideoUrl,
                'duration_minutes' => null,
                'order' => $this->lessonOrder,
            ]);
        }

        $this->showLessonModal = false;
        $this->resetLessonForm();
        $this->course->refresh();
    }

    /**
     * Save module (create or update)
     */
    public function saveModule()
    {
        // Debug: Log module creation attempt
        \Log::info('Module creation attempt', [
            'title' => $this->moduleTitle,
            'description' => $this->moduleDescription,
            'order' => $this->moduleOrder,
            'professor_id' => $this->modulePrimaryProfessorId,
            'image' => $this->moduleImage ? 'File selected' : 'No file',
            'editing_module_id' => $this->editingModuleId
        ]);

        try {
            $this->validate([
                'moduleTitle' => 'required|string|max:255',
                'moduleDescription' => 'nullable|string',
                'moduleOrder' => 'required|integer|min:1',
                'modulePrimaryProfessorId' => 'required|exists:users,id',
                'moduleImage' => 'nullable|image|max:4096',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log validation errors for debugging
            \Log::error('Module validation failed', ['errors' => $e->errors()]);
            throw $e;
        }

        // Ensure selected user is a professor in this course
        if ($this->modulePrimaryProfessorId && !$this->course->professors()->where('users.id', $this->modulePrimaryProfessorId)->exists()) {
            $this->addError('modulePrimaryProfessorId', __('admin.selected_user_not_course_professor') ?? 'Selected user is not a professor in this course.');
            return;
        }

        try {
            if ($this->editingModuleId) {
                $module = Module::where('course_id', $this->course->id)->findOrFail($this->editingModuleId);
                $oldImagePath = $module->image;
                $imagePath = $module->image;
                
                \Log::info('Module update attempt', [
                    'module_id' => $this->editingModuleId,
                    'old_image_path' => $oldImagePath,
                    'new_image_provided' => $this->moduleImage ? 'Yes' : 'No'
                ]);
                
                if ($this->moduleImage) {
                    \Log::info('New image details', [
                        'file_name' => $this->moduleImage->getClientOriginalName(),
                        'file_size' => $this->moduleImage->getSize(),
                        'mime_type' => $this->moduleImage->getMimeType()
                    ]);
                    
                    // Delete old image if it exists
                    if ($module->image && \Storage::disk('public')->exists($module->image)) {
                        \Storage::disk('public')->delete($module->image);
                        \Log::info('Old image deleted', ['path' => $module->image]);
                    }
                    
                    $imagePath = $this->moduleImage->store('modules', 'public');
                    \Log::info('New image uploaded', ['path' => $imagePath]);
                } else {
                    \Log::info('No new image provided, keeping existing', ['existing_path' => $imagePath]);
                }
                
                $updateData = [
                    'title' => $this->moduleTitle,
                    'description' => $this->moduleDescription,
                    'order' => $this->moduleOrder,
                    'primary_professor_id' => $this->modulePrimaryProfessorId ?: null,
                    'image' => $imagePath,
                ];
                
                \Log::info('Updating module with data', $updateData);
                
                $module->update($updateData);
                
                \Log::info('Module updated successfully', [
                    'module_id' => $module->id,
                    'new_image_path' => $module->fresh()->image,
                    'image_url' => $module->fresh()->image_url
                ]);
                if ($this->modulePrimaryProfessorId) {
                    $module->professors()->syncWithoutDetaching([$this->modulePrimaryProfessorId => ['role' => 'professor']]);
                }
            } else {
                $imagePath = null;
                if ($this->moduleImage) {
                    \Log::info('Attempting to upload module image', [
                        'file_name' => $this->moduleImage->getClientOriginalName(),
                        'file_size' => $this->moduleImage->getSize(),
                        'mime_type' => $this->moduleImage->getMimeType()
                    ]);
                    $imagePath = $this->moduleImage->store('modules', 'public');
                    \Log::info('Module image uploaded successfully', ['path' => $imagePath]);
                } else {
                    \Log::info('No module image provided for creation');
                }
                
                $moduleData = [
                    'title' => $this->moduleTitle,
                    'description' => $this->moduleDescription,
                    'order' => $this->moduleOrder,
                    'primary_professor_id' => $this->modulePrimaryProfessorId ?: null,
                    'image' => $imagePath,
                ];
                
                \Log::info('Creating module with data:', $moduleData);
                
                $module = $this->course->modules()->create($moduleData);
                
                \Log::info('Module created successfully', [
                    'module_id' => $module->id,
                    'image_path' => $module->image
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Module save failed', ['error' => $e->getMessage()]);
            $this->addError('general', 'An error occurred while saving the module. Please try again.');
            return;
        }

        $this->showModuleModal = false;
        $this->resetModuleForm();
        
        // Clear any cached data
        $this->course->refresh();
        $this->course->load('modules'); // Ensure modules are reloaded
        
        // Clear view cache to ensure fresh data
        \Artisan::call('view:clear');
        
        \Log::info('Module modal closed and form reset', [
            'editing_module_id' => $this->editingModuleId,
            'course_refreshed' => true,
            'view_cache_cleared' => true
        ]);
        session()->flash('message', $this->editingModuleId ? __('admin.module_updated_successfully') : __('admin.module_created_successfully'));
    }

    /**
     * Save assignment (create or update)
     */
    public function saveAssignment()
    {
        try {
            $this->validate([
                'assignmentTitle' => 'required|string|max:255',
                'assignmentDescription' => 'nullable|string',
                'assignmentDueDate' => 'nullable|date',
                'assignmentMaxGrade' => 'required|integer|min:1|max:10',
                'selectedLessonId' => 'nullable|exists:lessons,id',
                'selectedTeacherId' => 'required|exists:users,id',
            ]);

            // Normalize empty due_date to null
            $dueDate = !empty($this->assignmentDueDate) ? $this->assignmentDueDate : null;

            // Verify the selected teacher is a professor in this course
            // Admin users can assign any teacher, so skip this check for admins
            $user = auth()->user();
            if (!$this->course->hasAdminAccess($user)) {
                $isCourseProfessor = $this->course->professors()->where('users.id', $this->selectedTeacherId)->exists();
                if (!$isCourseProfessor) {
                    $this->addError('selectedTeacherId', __('admin.selected_teacher_not_in_course'));
                    return;
                }
            }

            // Verify the selected teacher exists and is a professor role
            $teacher = \App\Models\User::find($this->selectedTeacherId);
            if (!$teacher) {
                $this->addError('selectedTeacherId', __('admin.selected_teacher_not_found'));
                return;
            }

            if ($this->editingAssignmentId) {
                // Update existing assignment
                // Preserve existing lesson_id if it exists, otherwise set to null (course-wide)
                $assignment = Assignment::findOrFail($this->editingAssignmentId);
                $assignment->update([
                    'title' => $this->assignmentTitle,
                    'description' => $this->assignmentDescription ?: null,
                    'due_date' => $dueDate,
                    'max_grade' => $this->assignmentMaxGrade,
                    // Keep existing lesson_id if it exists, otherwise null (course-wide)
                    // Since UI doesn't allow setting lesson, we preserve existing value
                    'lesson_id' => $assignment->lesson_id ?? null,
                    'course_id' => $this->course->id,
                    'responsible_teacher_id' => $this->selectedTeacherId,
                ]);
            } else {
                // Create new assignment - always course-wide (lesson_id = null)
                Assignment::create([
                    'title' => $this->assignmentTitle,
                    'description' => $this->assignmentDescription ?: null,
                    'due_date' => $dueDate,
                    'max_grade' => $this->assignmentMaxGrade,
                    'lesson_id' => null, // All new assignments are course-wide
                    'course_id' => $this->course->id,
                    'responsible_teacher_id' => $this->selectedTeacherId,
                ]);
            }

            $this->showAssignmentModal = false;
            $this->resetAssignmentForm();
            $this->course->refresh();
            session()->flash('message', $this->editingAssignmentId ? __('admin.assignment_updated_successfully') : __('admin.assignment_created_successfully'));
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Re-throw validation exceptions so they display properly
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Assignment save failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'assignment_title' => $this->assignmentTitle ?? null,
                'course_id' => $this->course->id ?? null,
            ]);
            $this->addError('general', __('admin.assignment_save_error') ?? 'An error occurred while saving the assignment. Please try again.');
        }
    }

    /**
     * Delete lesson
     */
    public function deleteLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $lesson->delete();
        $this->course->refresh();
    }

    /**
     * Delete module
     */
    public function deleteModule($moduleId)
    {
        $module = Module::where('course_id', $this->course->id)->findOrFail($moduleId);
        $module->delete();
        $this->course->refresh();
    }

    /**
     * Delete assignment
     */
    public function deleteAssignment($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $assignment->delete();
        $this->course->refresh();
    }

    /**
     * Show assignment files management modal
     */
    public function showAssignmentFiles($assignmentId)
    {
        $this->editingAssignmentForFiles = Assignment::findOrFail($assignmentId);
        $this->showAssignmentFilesModal = true;
    }

    /**
     * Assign a professor to a module
     */
    public function assignProfessorToModule($moduleId)
    {
        $module = Module::where('course_id', $this->course->id)->findOrFail($moduleId);
        $professorId = $this->moduleProfessorSelect[$moduleId] ?? null;
        if (!$professorId) {
            return;
        }
        $isCourseProfessor = $this->course->professors()->where('users.id', $professorId)->exists();
        if (!$isCourseProfessor) {
            return;
        }
        $module->professors()->syncWithoutDetaching([$professorId => ['role' => 'professor']]);
        $this->moduleProfessorSelect[$moduleId] = null;
        $this->course->refresh();
    }

    /**
     * Remove a professor from a module
     */
    public function removeProfessorFromModule($moduleId, $professorId)
    {
        $module = Module::where('course_id', $this->course->id)->findOrFail($moduleId);
        $module->professors()->detach($professorId);
        $this->course->refresh();
    }

    /**
     * Show materials modal for a course (non-modular)
     */
    public function showCourseMaterials()
    {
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
        $module = Module::where('course_id', $this->course->id)->findOrFail($moduleId);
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
        $this->showModuleModal = false;
        $this->showAssignmentFilesModal = false;
        $this->showMaterialsModal = false;
        $this->resetLessonForm();
        $this->resetAssignmentForm();
        $this->resetModuleForm();
        $this->editingLessonId = null;
        $this->editingAssignmentId = null;
        $this->editingAssignmentForFiles = null;
        $this->materialTargetType = null;
        $this->materialTargetId = null;
        $this->materialTargetTitle = '';
    }

    /**
     * Refresh course data
     */
    public function refreshCourse()
    {
        $this->course->refresh();
    }

    /**
     * Render the component
     */
    public function render()
    {
        if ($this->course) {
            $this->course->loadMissing([
                'modules.professors',
                'modules.primaryProfessor',
                'modules.lessons.assignments',
                'modules.materials',
                'lessons.assignments',
                'materials',
            ]);
        }

        $view = $this->layout === 'new'
            ? 'livewire.admin.course-management-new'
            : 'livewire.admin.course-management';

        return view($view);
    }

    /**
     * Save general course settings (image, title, description)
     */
    public function saveCourseSettings(): void
    {
        $this->validate([
            'courseName' => 'required|string|max:255',
            'courseDescription' => 'nullable|string',
            'courseImage' => 'nullable|image|max:2048',
        ]);

        $imagePath = $this->course->image; // Keep existing image by default
        if ($this->courseImage) {
            // Delete old image if it exists
            if ($this->course->image && \Storage::disk('public')->exists($this->course->image)) {
                \Storage::disk('public')->delete($this->course->image);
            }
            $imagePath = $this->courseImage->store('courses', 'public');
        }

        $this->course->update([
            'name' => $this->courseName,
            'description' => $this->courseDescription,
            'image' => $imagePath,
        ]);

        $this->courseImage = null;
        $this->course->refresh();
        session()->flash('message', __('admin.course_updated_successfully') ?? 'Course updated successfully!');
    }

    /**
     * Reorder modules by an ordered list of module IDs
     * @param array<int> $orderedIds
     */
    public function reorderModules($orderedIds)
    {
        if (!$this->course->isModular()) {
            return;
        }
        $position = 1;
        foreach ($orderedIds as $moduleId) {
            $module = $this->course->modules()->where('id', $moduleId)->first();
            if ($module) {
                $module->update(['order' => $position]);
                $position++;
            }
        }
        $this->course->refresh();
    }

    /**
     * Reorder lessons within a module
     * @param int $moduleId
     * @param array<int> $orderedIds
     */
    public function reorderModuleLessons($moduleId, $orderedIds)
    {
        if (!$this->course->isModular()) {
            return;
        }
        $module = $this->course->modules()->where('id', $moduleId)->firstOrFail();
        $position = 1;
        foreach ($orderedIds as $lessonId) {
            $lesson = $module->lessons()->where('id', $lessonId)->first();
            if ($lesson) {
                $lesson->update(['order' => $position]);
                $position++;
            }
        }
        $this->course->refresh();
    }

    /**
     * Reorder lessons for single-structure courses
     * @param array<int> $orderedIds
     */
    public function reorderLessons($orderedIds)
    {
        if ($this->course->isModular()) {
            return;
        }
        $position = 1;
        foreach ($orderedIds as $lessonId) {
            $lesson = $this->course->lessons()->where('id', $lessonId)->first();
            if ($lesson) {
                $lesson->update(['order' => $position]);
                $position++;
            }
        }
        $this->course->refresh();
    }

    /**
     * Delete course
     */
    public function deleteCourse($courseId)
    {
        $course = Course::findOrFail($courseId);
        
        // Delete course image if it exists
        if ($course->image && \Storage::disk('public')->exists($course->image)) {
            \Storage::disk('public')->delete($course->image);
        }
        
        // Delete the course (cascade will handle related data)
        $course->delete();
        
        // Redirect to courses list
        return redirect()->route('admin.courses')->with('message', __('admin.course_deleted_successfully'));
    }

    /**
     * Export student data to CSV
     */
    public function exportStudentData()
    {
        $course = $this->course;
        $students = $course->students()->with(['submissions.assignment', 'lessonProgress.lesson'])->get();
        
        $filename = 'course_' . $course->id . '_students_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($students, $course) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                __('admin.student_name'),
                __('admin.email'),
                __('admin.enrolled_date'),
                __('admin.lessons_completed'),
                __('admin.total_lessons'),
                __('admin.assignments_submitted'),
                __('admin.total_assignments'),
                __('admin.average_grade'),
                __('admin.progress_percentage')
            ]);
            
            foreach ($students as $student) {
                $enrollment = $student->pivot;
                $lessonsCompleted = $student->lessonProgress()
                    ->whereHas('lesson', function($q) use ($course) { 
                        $q->where('course_id', $course->id); 
                    })
                    ->where('is_completed', true)
                    ->count();
                $totalLessons = $course->lessons()->count();
                $assignmentsSubmitted = $student->submissions()
                    ->whereHas('assignment', function($q) use ($course) { 
                        $q->where('course_id', $course->id); 
                    })
                    ->count();
                $totalAssignments = $course->assignments()->count();
                $averageGrade = $student->submissions()
                    ->whereHas('assignment', function($q) use ($course) { 
                        $q->where('course_id', $course->id); 
                    })
                    ->whereNotNull('grade')
                    ->avg('grade');
                $progress = $totalLessons > 0 ? round(($lessonsCompleted / $totalLessons) * 100) : 0;
                
                fputcsv($file, [
                    $student->name,
                    $student->email,
                    $enrollment->created_at->format('Y-m-d'),
                    $lessonsCompleted,
                    $totalLessons,
                    $assignmentsSubmitted,
                    $totalAssignments,
                    $averageGrade ? number_format($averageGrade, 2) : '',
                    $progress . '%'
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
        $course = $this->course;
        $students = $course->students()->orderBy('name')->get();
        $assignments = $course->assignments()->orderBy('created_at')->get();

        $filename = 'course_' . $course->id . '_complete_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->removeSheetByIndex(0); // Remove default sheet

        // Create a summary sheet first
        $summarySheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, __('admin.summary') ?? __('professor.summary') ?? 'Summary');
        $spreadsheet->addSheet($summarySheet, 0);
        $summarySheet->setCellValue('A1', __('admin.student_name') ?? 'Student Name');
        $summarySheet->setCellValue('B1', __('admin.email') ?? 'Email');
        $summarySheet->setCellValue('C1', __('admin.enrolled_date') ?? 'Enrolled Date');
        $summarySheet->setCellValue('D1', __('admin.lessons_completed') ?? 'Lessons Completed');
        $summarySheet->setCellValue('E1', __('admin.total_lessons') ?? 'Total Lessons');
        $summarySheet->setCellValue('F1', __('admin.assignments_submitted') ?? 'Assignments Submitted');
        $summarySheet->setCellValue('G1', __('admin.total_assignments') ?? 'Total Assignments');
        $summarySheet->setCellValue('H1', __('admin.average_grade') ?? 'Average Grade');
        $summarySheet->setCellValue('I1', __('admin.progress') ?? 'Progress');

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
            $summarySheet->setCellValue('C' . $row, $enrollment->created_at->format('Y-m-d'));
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
            $sheet->setCellValue('A' . $currentRow, __('admin.assignment') ?? 'Assignment:');
            $sheet->setCellValue('B' . $currentRow, $assignment->title);
            $sheet->mergeCells('B' . $currentRow . ':G' . $currentRow);
            $sheet->getStyle('A' . $currentRow . ':G' . $currentRow)->getFont()->setBold(true);
            $currentRow++;

            if ($assignment->description) {
                $sheet->setCellValue('A' . $currentRow, __('admin.description') ?? __('professor.description') ?? 'Description:');
                $sheet->setCellValue('B' . $currentRow, $assignment->description);
                $sheet->mergeCells('B' . $currentRow . ':G' . $currentRow);
                $currentRow++;
            }

            // Add a blank row for spacing
            $currentRow++;

            // Headers
            $headerRow = $currentRow;
            $sheet->setCellValue('A' . $headerRow, __('admin.student_name') ?? 'Student Name');
            $sheet->setCellValue('B' . $headerRow, __('admin.email') ?? 'Email');
            $sheet->setCellValue('C' . $headerRow, __('admin.submitted') ?? 'Submitted');
            $sheet->setCellValue('D' . $headerRow, __('admin.grade') ?? 'Grade');
            $sheet->setCellValue('E' . $headerRow, __('admin.max_grade') ?? 'Max Grade');
            $sheet->setCellValue('F' . $headerRow, __('admin.feedback') ?? 'Feedback');
            $sheet->setCellValue('G' . $headerRow, __('admin.graded_at') ?? __('professor.graded_at') ?? 'Graded At');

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
                    : __('admin.not_submitted') ?? __('professor.not_submitted') ?? 'Not Submitted');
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
}
