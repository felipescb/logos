<?php

namespace App\Livewire\Student;

use App\Livewire\Concerns\ThrottlesActions;
use App\Models\Assignment;
use App\Models\FileAttachment;
use App\Models\Submission;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class AssignmentDetail extends Component
{
    use ThrottlesActions;
    use WithFileUploads;

    public $assignment;

    public $submission = null;

    public $showSubmissionModal = false;

    public $user;

    // Submission form properties
    #[Rule('required|string|min:10')]
    public $content = '';

    // File upload properties
    public $files = [];

    public $showFileUpload = false;

    protected $rules = [
        'files.*' => 'max:25600|mimes:pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,gif,xls,xlsx,csv',
    ];

    protected $messages = [
        'files.*.max' => 'Each file must be less than 25MB.',
        'files.*.mimes' => 'Only PDF, Word, PowerPoint, Excel, text files, and images are allowed.',
    ];

    public function mount(Assignment $assignment)
    {
        $this->assignment = $assignment;
        $this->user = auth()->user();

        // Verify user is enrolled in this course
        if (! $this->assignment->course->isEnrolled($this->user)) {
            abort(403, 'You do not have access to this assignment.');
        }

        // Check if user already has a submission
        $this->submission = Submission::where([
            'user_id' => $this->user->id,
            'assignment_id' => $this->assignment->id,
        ])->first();

        if ($this->submission) {
            $this->content = $this->submission->content;
        }
    }

    public function submitAssignment()
    {
        $this->throttle(5, 60);
        // Validate that either content or files are provided
        $this->validate([
            'content' => 'nullable|string',
            'files.*' => 'nullable|max:25600|mimes:pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,gif,xls,xlsx,csv',
        ]);

        // Check if at least content or files are provided
        $hasContent = ! empty(trim($this->content ?? ''));
        $hasFiles = ! empty($this->files) && count($this->files) > 0;

        // Also check if there are existing files attached to the submission
        $hasExistingFiles = $this->submission && $this->submission->fileAttachments && $this->submission->fileAttachments->count() > 0;

        if (! $hasContent && ! $hasFiles && ! $hasExistingFiles) {
            $this->addError('content', 'Você deve fornecer pelo menos uma resposta em texto ou anexar pelo menos um arquivo.');

            return;
        }

        if ($this->submission) {
            // Update existing submission
            $this->submission->update([
                'content' => $this->content ?? '',
                'submitted_at' => now(),
            ]);
        } else {
            // Create new submission
            $this->submission = Submission::create([
                'assignment_id' => $this->assignment->id,
                'user_id' => $this->user->id,
                'content' => $this->content ?? '',
                'submitted_at' => now(),
            ]);
        }

        // Handle file uploads if any
        if ($hasFiles) {
            $this->uploadFiles();
        }

        $this->dispatch('assignment-submitted');
        session()->flash('message', __('student.assignment_submitted_successfully'));

        // Reload the page to show updated submission
        return $this->redirect(route('student.assignment.view', $this->assignment->id), navigate: true);
    }

    public function uploadFiles()
    {
        if (empty($this->files)) {
            return;
        }

        foreach ($this->files as $file) {
            $filename = Str::random(40).'.'.$file->getClientOriginalExtension();
            $filePath = $file->storeAs('attachments/Submission', $filename, 'local');

            FileAttachment::create([
                'filename' => $filename,
                'original_filename' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'attachable_type' => 'App\\Models\\Submission',
                'attachable_id' => $this->submission->id,
                'uploaded_by' => $this->user->id,
            ]);
        }

        $this->files = [];
        $this->showFileUpload = false;
    }

    public function removeFile($attachmentId)
    {
        $attachment = FileAttachment::find($attachmentId);
        if ($attachment && $attachment->uploaded_by === $this->user->id) {
            Storage::disk('local')->delete($attachment->file_path);
            $attachment->delete();
        }
    }

    public function showSubmission()
    {
        $this->showSubmissionModal = true;
    }

    public function closeSubmissionModal()
    {
        $this->showSubmissionModal = false;
    }

    public function getAssignmentStatus()
    {
        if (! $this->submission) {
            return 'not_started';
        }

        if ($this->submission->grade !== null) {
            return 'graded';
        }

        return 'submitted';
    }

    public function canSubmit()
    {
        if ($this->submission && $this->submission->grade !== null) {
            return false; // Already graded, cannot resubmit
        }

        return true;
    }

    public function render()
    {
        return view('livewire.student.assignment-detail');
    }
}
