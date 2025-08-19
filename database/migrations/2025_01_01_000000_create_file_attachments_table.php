<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('file_attachments', function (Blueprint $table) {
            $table->id();
            $table->string('filename'); // Stored filename
            $table->string('original_filename'); // Original filename
            $table->string('file_path'); // Storage path
            $table->bigInteger('file_size'); // File size in bytes
            $table->string('mime_type'); // MIME type
            $table->string('attachable_type'); // Assignment or Submission
            $table->unsignedBigInteger('attachable_id'); // ID of the assignment or submission
            $table->unsignedBigInteger('uploaded_by'); // User who uploaded the file
            $table->string('description')->nullable(); // Optional description
            $table->timestamps();
            
            // Indexes
            $table->index(['attachable_type', 'attachable_id']);
            $table->index('uploaded_by');
            
            // Foreign key constraints
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_attachments');
    }
};
