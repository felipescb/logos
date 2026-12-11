<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\FileAttachment;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Submission;
use Illuminate\Support\Facades\Storage;

class FileAttachmentController extends Controller
{
    /**
     * Download or display a file attachment.
     * Requires both a valid signed URL and an authenticated, authorized user.
     */
    public function download(FileAttachment $fileAttachment)
    {
        $user = auth()->user();

        if (! $this->isAuthorized($user, $fileAttachment)) {
            abort(403);
        }

        $normalizedPath = $fileAttachment->normalized_file_path;

        $disk = Storage::disk('local')->exists($normalizedPath) ? 'local' : 'public';

        if (! Storage::disk($disk)->exists($normalizedPath)) {
            abort(404);
        }

        $filePath = Storage::disk($disk)->path($normalizedPath);

        $filename = $fileAttachment->original_filename;

        $asciiFilename = preg_replace('/[^\x20-\x7E]/', '_', $filename);
        if (empty($asciiFilename)) {
            $asciiFilename = 'file';
        }

        $disposition = 'inline; filename="'.addcslashes($asciiFilename, '"\\').'"';
        if ($filename !== $asciiFilename) {
            $utf8Filename = rawurlencode($filename);
            $disposition .= '; filename*=UTF-8\'\''.$utf8Filename;
        }

        return response()->file($filePath, [
            'Content-Type' => $fileAttachment->mime_type,
            'Content-Disposition' => $disposition,
        ]);
    }

    protected function isAuthorized($user, FileAttachment $fileAttachment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $attachable = $fileAttachment->attachable;

        if (! $attachable) {
            return false;
        }

        if ($attachable instanceof Assignment) {
            return $this->isAuthorizedForAssignment($user, $attachable);
        }

        if ($attachable instanceof Submission) {
            return $this->isAuthorizedForSubmission($user, $attachable);
        }

        if ($attachable instanceof Course) {
            return $this->isAuthorizedForCourse($user, $attachable);
        }

        if ($attachable instanceof Module) {
            return $this->isAuthorizedForModule($user, $attachable);
        }

        if ($attachable instanceof Lesson) {
            return $this->isAuthorizedForLesson($user, $attachable);
        }

        return false;
    }

    protected function isAuthorizedForAssignment($user, Assignment $assignment): bool
    {
        $course = $assignment->course;

        if (! $course) {
            return false;
        }

        if ($user->isStudent() && $course->isEnrolled($user)) {
            return true;
        }

        if ($user->isProfessor() && $course->isTeaching($user)) {
            return true;
        }

        return false;
    }

    protected function isAuthorizedForSubmission($user, Submission $submission): bool
    {
        $course = $submission->assignment->course ?? null;

        if (! $course) {
            return false;
        }

        if ($user->isStudent() && $submission->user_id === $user->id) {
            return true;
        }

        if ($user->isProfessor() && $course->isTeaching($user)) {
            return true;
        }

        return false;
    }

    protected function isAuthorizedForCourse($user, Course $course): bool
    {
        return $course->hasAccess($user);
    }

    protected function isAuthorizedForModule($user, Module $module): bool
    {
        $course = $module->course;

        if (! $course) {
            return false;
        }

        return $course->hasAccess($user);
    }

    protected function isAuthorizedForLesson($user, Lesson $lesson): bool
    {
        // For modular courses, lesson->course_id may be null; resolve via module
        $course = $lesson->course ?? $lesson->module?->course ?? null;

        if (! $course) {
            return false;
        }

        return $course->hasAccess($user);
    }
}
