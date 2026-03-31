<?php

namespace App\Livewire\Components;

use App\Models\FileAttachment;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUpload extends Component
{
    use WithFileUploads;

    private const ALLOWED_ATTACHABLE_TYPES = [
        'App\\Models\\Assignment',
        'App\\Models\\Submission',
        'App\\Models\\Course',
        'App\\Models\\Module',
        'App\\Models\\Lesson',
    ];

    public $files = [];
    public $attachments = [];
    public $attachableType;
    public $attachableId;
    public $uploadedBy;
    public $maxFiles = 5;
    public $maxFileSize = 10240; // 10MB in KB
    public $allowedTypes = ['pdf', 'doc', 'docx', 'txt', 'jpg', 'jpeg', 'png', 'gif', 'xls', 'xlsx', 'csv'];
    public $showUploadModal = false;

    public $isUploading = false;
    public $isDeleting = false;
    public $isValidating = false;
    public $deletingFileId = null;
    public $uploadProgress = 0;

    protected $rules = [
        'files.*' => 'max:10240|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif,xls,xlsx,csv',
    ];

    protected $messages = [
        'files.*.max' => 'Each file must be less than 10MB.',
        'files.*.mimes' => 'Only PDF, Word documents, Excel files, text files, and images are allowed.',
    ];

    public function mount($attachableType, $attachableId, $uploadedBy = null)
    {
        abort_unless(in_array($attachableType, self::ALLOWED_ATTACHABLE_TYPES, true), 403);

        $attachable = $attachableType::findOrFail($attachableId);
        $this->authorizeAttachable($attachable);

        $this->attachableType = $attachableType;
        $this->attachableId = $attachableId;
        $this->uploadedBy = $uploadedBy ?? auth()->id();

        $this->loadAttachments();
    }

    protected function authorizeAttachable($attachable): void
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return;
        }

        $course = $this->resolveCourse($attachable);

        if (! $course) {
            abort(403);
        }

        // Submissions: the submitting student or any professor teaching the course may manage files
        if ($attachable instanceof \App\Models\Submission) {
            $isOwner = $attachable->user_id === $user->id;
            $isTeacher = $user->isProfessor() && $course->isTeaching($user);
            abort_unless($isOwner || $isTeacher, 403);

            return;
        }

        // All other attachable types (Assignment, Course, Module, Lesson):
        // only professors teaching the course may manage files
        abort_unless($user->isProfessor() && $course->isTeaching($user), 403);
    }

    protected function resolveCourse($attachable): ?\App\Models\Course
    {
        if ($attachable instanceof \App\Models\Course) {
            return $attachable;
        }

        if ($attachable instanceof \App\Models\Module) {
            return $attachable->course;
        }

        if ($attachable instanceof \App\Models\Assignment) {
            return $attachable->course;
        }

        if ($attachable instanceof \App\Models\Submission) {
            return $attachable->assignment->course ?? null;
        }

        if ($attachable instanceof \App\Models\Lesson) {
            return $attachable->course ?? null;
        }
        return null;
    }

    /**
     * Listen for file upload events
     */
    protected $listeners = [
        'files-uploaded' => 'refresh',
        'file-deleted' => 'refresh'
    ];

    public function updatedFiles()
    {
        $this->isValidating = true;
        $this->validate();
        $this->isValidating = false;
    }

    public function uploadFiles()
    {
        $this->validate();

        abort_unless(in_array($this->attachableType, self::ALLOWED_ATTACHABLE_TYPES, true), 403);
        $attachable = $this->attachableType::findOrFail($this->attachableId);
        $this->authorizeAttachable($attachable);

        $this->isUploading = true;
        $this->uploadProgress = 0;

        try {
            $totalFiles = count($this->files);
            $currentFile = 0;

            foreach ($this->files as $file) {
                $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
                $pathPrefix = 'attachments/' . str_replace('\\', '/', $this->attachableType);
                $filePath = $file->storeAs($pathPrefix, $filename, 'local');
                $filePath = str_replace('\\', '/', $filePath);

                FileAttachment::create([
                    'filename' => $filename,
                    'original_filename' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'attachable_type' => $this->attachableType,
                    'attachable_id' => $this->attachableId,
                    'uploaded_by' => $this->uploadedBy,
                ]);

                $currentFile++;
                $this->uploadProgress = ($currentFile / $totalFiles) * 100;
            }

            $this->files = [];
            $this->loadAttachments();
            $this->dispatch('files-uploaded');
            
            // Show success message
            session()->flash('message', 'Files uploaded successfully!');
            
            // Close the modal after successful upload
            $this->showUploadModal = false;
            $this->files = [];
            $this->isValidating = false;
            $this->isUploading = false;
            $this->uploadProgress = 0;
            
            // Force a refresh of the component
            $this->dispatch('$refresh');
            
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while uploading files. Please try again.');
        } finally {
            $this->isUploading = false;
            $this->uploadProgress = 0;
        }
    }

    public function deleteFile($attachmentId)
    {
        $this->isDeleting = true;
        $this->deletingFileId = $attachmentId;
        
        try {
            $attachment = FileAttachment::findOrFail($attachmentId);

            abort_unless(
                $attachment->attachable_type === $this->attachableType
                && (int) $attachment->attachable_id === (int) $this->attachableId,
                403
            );

            if ($attachment->uploaded_by !== auth()->id() && ! auth()->user()->isAdmin() && ! auth()->user()->isProfessor()) {
                abort(403);
            }

            $attachment->delete();
            $this->loadAttachments();
            $this->dispatch('file-deleted');
            
            // Show success message
            session()->flash('message', 'File deleted successfully!');
            
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while deleting the file. Please try again.');
        } finally {
            $this->isDeleting = false;
            $this->deletingFileId = null;
        }
    }

    public function loadAttachments()
    {
        $this->attachments = FileAttachment::where('attachable_type', $this->attachableType)
            ->where('attachable_id', $this->attachableId)
            ->with('uploader')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function showUpload()
    {
        $this->showUploadModal = true;
    }

    public function closeUpload()
    {
        $this->showUploadModal = false;
        $this->files = [];
        $this->isValidating = false;
        $this->isUploading = false;
        $this->uploadProgress = 0;
    }

    /**
     * Clear flash messages
     */
    public function clearMessages()
    {
        session()->forget(['message', 'error']);
    }

    /**
     * Refresh the component state
     */
    public function refresh()
    {
        $this->loadAttachments();
        $this->files = [];
        $this->isValidating = false;
        $this->isUploading = false;
        $this->uploadProgress = 0;
        $this->clearMessages();
    }

    public function render()
    {
        return view('livewire.components.file-upload');
    }
}
