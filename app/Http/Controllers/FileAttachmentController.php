<?php

namespace App\Http\Controllers;

use App\Models\FileAttachment;
use Illuminate\Support\Facades\Storage;

class FileAttachmentController extends Controller
{
    /**
     * Download or display a file attachment
     */
    public function download(FileAttachment $fileAttachment)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            abort(401, 'Unauthorized');
        }

        $user = auth()->user();

        // Load the attachable relationship for authorization check
        // For Assignment: load course
        // For Submission: load assignment and course
        $fileAttachment->load([
            'attachable' => function ($morphTo) {
                $morphTo->morphWith([
                    \App\Models\Assignment::class => ['course'],
                    \App\Models\Submission::class => ['assignment.course'],
                ]);
            }
        ]);

        // Check authorization based on attachment type
        if (!$this->isAuthorized($user, $fileAttachment)) {
            abort(403, 'You do not have permission to access this file');
        }

        // Check if file exists in storage
        if (!Storage::disk('public')->exists($fileAttachment->file_path)) {
            abort(404, 'File not found');
        }

        // Get the file path
        $filePath = Storage::disk('public')->path($fileAttachment->file_path);

        // Check if file exists on disk (double check)
        if (!file_exists($filePath)) {
            abort(404, 'File not found on disk');
        }

        // Return file response with proper headers
        // Using 'inline' so files open in browser, change to 'attachment' to force download
        $filename = $fileAttachment->original_filename;
        
        // Properly handle filename for Content-Disposition header
        // Use both ASCII and UTF-8 encoded filename for better browser compatibility
        $asciiFilename = preg_replace('/[^\x20-\x7E]/', '_', $filename);
        if (empty($asciiFilename)) {
            $asciiFilename = 'file';
        }
        
        // Build Content-Disposition header with both ASCII and UTF-8 versions
        $disposition = 'inline; filename="' . addcslashes($asciiFilename, '"\\') . '"';
        if ($filename !== $asciiFilename) {
            // Add UTF-8 encoded filename for browsers that support it
            $utf8Filename = rawurlencode($filename);
            $disposition .= '; filename*=UTF-8\'\'' . $utf8Filename;
        }
        
        return response()->file($filePath, [
            'Content-Type' => $fileAttachment->mime_type,
            'Content-Disposition' => $disposition,
        ]);
    }

    /**
     * Check if user is authorized to access the file
     */
    protected function isAuthorized($user, FileAttachment $fileAttachment): bool
    {
        // Admins can access all files
        if ($user->isAdmin()) {
            return true;
        }

        // Get the attachable model (Assignment or Submission)
        $attachable = $fileAttachment->attachable;

        if (!$attachable) {
            return false;
        }

        // Handle Assignment attachments
        if ($attachable instanceof \App\Models\Assignment) {
            $assignment = $attachable;
            $course = $assignment->course;

            if (!$course) {
                return false;
            }

            // Check if user is enrolled as a student
            if ($user->isStudent() && $course->isEnrolled($user)) {
                return true;
            }

            // Check if user is a professor teaching the course
            if ($user->isProfessor() && $course->isTeaching($user)) {
                return true;
            }

            return false;
        }

        // Handle Submission attachments
        if ($attachable instanceof \App\Models\Submission) {
            $submission = $attachable;
            $assignment = $submission->assignment;
            $course = $assignment->course ?? null;

            if (!$course) {
                return false;
            }

            // Student can access their own submission files
            if ($user->isStudent() && $submission->user_id === $user->id) {
                return true;
            }

            // Student enrolled in course can access other students' submission files (for peer review, etc.)
            // Actually, let's restrict this - students should only see their own submissions
            // But professors need to see all submissions in their courses

            // Professor teaching the course can access submission files
            if ($user->isProfessor() && $course->isTeaching($user)) {
                return true;
            }

            return false;
        }

        return false;
    }
}

