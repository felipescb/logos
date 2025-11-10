<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the foreign key constraint first
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['lesson_id']);
        });

        // Make lesson_id nullable
        Schema::table('assignments', function (Blueprint $table) {
            $table->foreignId('lesson_id')->nullable()->change();
        });

        // Re-add the foreign key constraint (nullable foreign keys are allowed)
        Schema::table('assignments', function (Blueprint $table) {
            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // First, check if there are any assignments with null lesson_id that can't be assigned to a lesson
        $assignmentsWithoutLessons = DB::table('assignments')
            ->whereNull('lesson_id')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('lessons')
                    ->whereColumn('lessons.course_id', 'assignments.course_id');
            })
            ->count();
        
        if ($assignmentsWithoutLessons > 0) {
            throw new \Exception(
                "Cannot rollback migration: {$assignmentsWithoutLessons} course-wide assignment(s) exist in courses with no lessons. " .
                "Please either delete these assignments or create lessons in the courses before rolling back."
            );
        }
        
        // Update any null lesson_id values to prevent constraint violation
        // Set them to the first lesson of their course
        DB::statement('
            UPDATE assignments 
            SET lesson_id = (
                SELECT id FROM lessons 
                WHERE lessons.course_id = assignments.course_id 
                ORDER BY lessons.order ASC 
                LIMIT 1
            )
            WHERE lesson_id IS NULL
        ');

        // Drop the foreign key constraint
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['lesson_id']);
        });

        // Make lesson_id not nullable
        Schema::table('assignments', function (Blueprint $table) {
            $table->foreignId('lesson_id')->nullable(false)->change();
        });

        // Re-add the foreign key constraint
        Schema::table('assignments', function (Blueprint $table) {
            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');
        });
    }
};
