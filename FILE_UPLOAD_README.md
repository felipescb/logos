# File Upload Functionality for Course Assignments

This document describes the new file upload functionality that has been implemented for the course assignment system.

## Features

### For Teachers/Professors
- **Upload files to assignments**: Teachers can attach exercise pages, PDFs, images, or any other relevant files to assignments
- **File management**: View, download, and delete files attached to assignments
- **Multiple file support**: Upload up to 5 files per assignment
- **File type restrictions**: Support for PDF, Word documents, text files, and images
- **File size limits**: Maximum 10MB per file

### For Students
- **Submit files with answers**: Students can attach supporting documents, images, or PDFs to their submissions
- **File management**: Add, remove, or replace files attached to submissions
- **View assignment files**: Students can download and view files attached by teachers to assignments
- **Multiple file support**: Upload up to 5 files per submission

## File Types Supported
- **Documents**: PDF (.pdf), Word (.doc, .docx), Text (.txt)
- **Images**: JPG (.jpg, .jpeg), PNG (.png), GIF (.gif)

## File Size Limits
- **Maximum file size**: 10MB per file
- **Maximum files per upload**: 5 files
- **Total storage**: Files are stored in the `storage/app/public/attachments/` directory

## How to Use

### Teachers - Adding Files to Assignments

1. Navigate to your course management page
2. Click on the "Assignments" tab
3. Find the assignment you want to add files to
4. Click the green file icon (📎) next to the assignment
5. In the modal that opens, click "Upload Files"
6. Select your files and click "Upload Files"
7. Files will be immediately available to students

### Students - Submitting Files with Assignments

1. Navigate to an assignment
2. Write your answer in the text area
3. Scroll down to the "Attach Files (Optional)" section
4. Click "Upload Files"
5. Select your files and click "Upload Files"
6. Submit your assignment

### Students - Managing Files on Existing Submissions

1. Navigate to an assignment you've already submitted
2. Scroll down to the "Manage Attached Files" section
3. Click "Upload Files" to add more files
4. Use the delete button (🗑️) to remove unwanted files

## Technical Implementation

### Database
- New `file_attachments` table stores file metadata
- Polymorphic relationship with assignments and submissions
- Tracks file size, MIME type, and upload information

### Models
- `FileAttachment` model handles file operations
- `Assignment` and `Submission` models have `fileAttachments()` relationship
- Automatic file cleanup when attachments are deleted

### Components
- `FileUpload` Livewire component handles all file operations
- Reusable across assignments and submissions
- Built-in validation and error handling

### Storage
- Files stored in `storage/app/public/attachments/`
- Organized by model type (Assignment/Submission)
- Public storage link created for file access

## Security Features

- **File type validation**: Only allowed file types can be uploaded
- **File size limits**: Prevents large file uploads
- **User permissions**: Users can only delete their own files (teachers can delete any file)
- **Secure file names**: Random filenames prevent path traversal attacks
- **MIME type checking**: Server-side validation of file types

## File Management

### Viewing Files
- Click the eye icon (👁️) to view/download files
- Files open in a new tab/window
- File size and upload information displayed

### Deleting Files
- Click the trash icon (🗑️) to delete files
- Confirmation dialog prevents accidental deletion
- Files are permanently removed from storage

## Troubleshooting

### Common Issues

1. **Files not uploading**
   - Check file size (must be under 10MB)
   - Verify file type is supported
   - Ensure storage directory is writable

2. **Files not displaying**
   - Run `php artisan storage:link` to create public storage link
   - Check file permissions in storage directory
   - Verify database relationships are correct

3. **Upload errors**
   - Check PHP upload limits in `php.ini`
   - Verify disk space availability
   - Check Laravel storage configuration

### Maintenance

- **Storage cleanup**: Old files are automatically removed when attachments are deleted
- **Database cleanup**: Orphaned file records can be cleaned up with artisan commands
- **Backup**: Include storage directory in regular backups

## Future Enhancements

- **File preview**: In-browser preview for common file types
- **Bulk file operations**: Upload/delete multiple files at once
- **File categories**: Organize files by type or purpose
- **Version control**: Track file changes and updates
- **Cloud storage**: Support for external storage providers (AWS S3, Google Cloud, etc.)

## Support

For technical support or questions about the file upload functionality, please refer to the development team or create an issue in the project repository.
