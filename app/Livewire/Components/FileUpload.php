<?php

namespace App\Livewire\Components;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\FileAttachment;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Submission;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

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

    public $maxFileSize = 25600; // 25MB in KB

    public $allowedTypes = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt', 'jpg', 'jpeg', 'png', 'gif', 'xls', 'xlsx', 'csv'];

    public $showUploadModal = false;

    public $isUploading = false;

    public $isDeleting = false;

    public $isValidating = false;

    public $deletingFileId = null;

    public $uploadProgress = 0;

    protected $rules = [
        'files.*' => 'max:25600|mimes:pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,gif,xls,xlsx,csv',
    ];

    /** @var array<string, string> */
    protected array $messages = [];

    public function mount($attachableType, $attachableId, $uploadedBy = null)
    {
        abort_unless(in_array($attachableType, self::ALLOWED_ATTACHABLE_TYPES, true), 403);

        $attachable = $attachableType::findOrFail($attachableId);
        $this->authorizeAttachable($attachable);

        $this->attachableType = $attachableType;
        $this->attachableId = $attachableId;
        $this->uploadedBy = $uploadedBy ?? auth()->id();

        $this->messages = [
            'files.*.max' => __('file_upload.validation_max'),
            'files.*.mimes' => __('file_upload.validation_mimes'),
        ];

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
        if ($attachable instanceof Submission) {
            $isOwner = $attachable->user_id === $user->id;
            $isTeacher = $course->canManageContent($user);
            abort_unless($isOwner || $isTeacher, 403);

            return;
        }

        // All other attachable types (Assignment, Course, Module, Lesson):
        // users with course content-management permissions may manage files.
        abort_unless($course->canManageContent($user), 403);
    }

    protected function resolveCourse($attachable): ?Course
    {
        if ($attachable instanceof Course) {
            return $attachable;
        }

        if ($attachable instanceof Module) {
            return $attachable->course;
        }

        if ($attachable instanceof Assignment) {
            return $attachable->course;
        }

        if ($attachable instanceof Submission) {
            return $attachable->assignment->course ?? null;
        }

        if ($attachable instanceof Lesson) {
            return $attachable->course ?? null;
        }

        return null;
    }

    /**
     * Listen for file upload events
     */
    protected $listeners = [
        'files-uploaded' => 'refresh',
        'file-deleted' => 'refresh',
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
                $extension = $file->getClientOriginalExtension()
                    ?: $file->guessExtension()
                    ?: 'bin';
                $filename = Str::random(40).'.'.strtolower($extension);
                $pathPrefix = 'attachments/'.str_replace('\\', '/', $this->attachableType);
                $filePath = $file->storeAs($pathPrefix, $filename, 'local');

                if ($filePath === false || $filePath === '') {
                    Log::error('file_upload.store_failed', [
                        'attachable_type' => $this->attachableType,
                        'attachable_id' => $this->attachableId,
                        'user_id' => auth()->id(),
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                    session()->flash('error', __('file_upload.storage_failed'));

                    return;
                }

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
            session()->flash('message', __('file_upload.upload_success'));

            // Close the modal after successful upload
            $this->showUploadModal = false;
            $this->files = [];
            $this->isValidating = false;
            $this->isUploading = false;
            $this->uploadProgress = 0;

            // Force a refresh of the component
            $this->dispatch('$refresh');

        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('file_upload.upload_exception', [
                'attachable_type' => $this->attachableType,
                'attachable_id' => $this->attachableId,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'exception' => $e::class,
            ]);
            session()->flash('error', __('file_upload.upload_failed'));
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

            if ($attachment->uploaded_by !== auth()->id() && ! auth()->user()->isAdmin()) {
                abort(403);
            }

            $attachment->delete();
            $this->loadAttachments();
            $this->dispatch('file-deleted');

            // Show success message
            session()->flash('message', __('file_upload.delete_success'));

        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('file_upload.delete_exception', [
                'attachment_id' => $attachmentId,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'exception' => $e::class,
            ]);
            session()->flash('error', __('file_upload.delete_failed'));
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
