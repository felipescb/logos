<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Stores student activity events for scalable, paginated history (lesson views/completions, submissions, grades).
     */
    public function up(): void
    {
        Schema::create('student_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // student
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('type', 32); // lesson_completed, lesson_viewed, submission_submitted, submission_graded
            $table->string('detail', 500); // e.g. lesson title, or "Assignment title — 8/10"
            $table->timestamp('occurred_at');
            $table->timestamps();
        });

        Schema::table('student_activities', function (Blueprint $table) {
            $table->index(['course_id', 'occurred_at']);
            $table->index(['user_id', 'occurred_at']);
            $table->index('occurred_at'); // for "all courses" order by occurred_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_activities');
    }
};
