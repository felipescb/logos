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

    public $files = [];
    public $attachments = [];
    public $attachableType;
    public $attachableId;
    public $uploadedBy;
    public $maxFiles = 5;
    public $maxFileSize = 10240; // 10MB in KB
    public $allowedTypes = ['pdf', 'doc', 'docx', 'txt', 'jpg', 'jpeg', 'png', 'gif', 'xls', 'xlsx', 'csv'];
    public $showUploadModal = false;
    
    // Loading states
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
        $this->attachableType = $attachableType;
        $this->attachableId = $attachableId;
        $this->uploadedBy = $uploadedBy ?? auth()->id();
        
        // Load existing attachments
        $this->loadAttachments();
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
        $this->isUploading = true;
        $this->uploadProgress = 0;

        try {
            $totalFiles = count($this->files);
            $currentFile = 0;

            foreach ($this->files as $file) {
                $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
                $pathPrefix = 'attachments/' . str_replace('\\', '/', $this->attachableType);
                $filePath = $file->storeAs($pathPrefix, $filename, 'public');
                $filePath = str_replace('\\', '/', $filePath); // Ensure forward slashes for Linux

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
            
            // Check if user can delete this file
            if ($attachment->uploaded_by !== auth()->id() && !auth()->user()->isAdmin() && !auth()->user()->hasRole('professor')) {
                abort(403, 'You can only delete your own files.');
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
