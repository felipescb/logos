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
        // Check if the column already exists
        if (!Schema::hasColumn('assignments', 'course_id')) {
            // First add the column without foreign key constraint
            Schema::table('assignments', function (Blueprint $table) {
                $table->foreignId('course_id')->after('lesson_id')->nullable();
            });
        }

        // Update existing assignments to have the correct course_id
        // Get all assignments and update their course_id based on their lesson's course
        $assignments = DB::table('assignments')
            ->join('lessons', 'assignments.lesson_id', '=', 'lessons.id')
            ->select('assignments.id', 'lessons.course_id')
            ->get();

        foreach ($assignments as $assignment) {
            DB::table('assignments')
                ->where('id', $assignment->id)
                ->update(['course_id' => $assignment->course_id]);
        }

        // Now make the column not nullable if it was just added
        if (!Schema::hasColumn('assignments', 'course_id')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->foreignId('course_id')->nullable(false)->change();
            });
        }
        
        // Try to add foreign key constraint (ignore if it already exists)
        try {
            Schema::table('assignments', function (Blueprint $table) {
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            });
        } catch (\Exception $e) {
            // Foreign key constraint might already exist, continue
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropColumn('course_id');
        });
    }
};
