<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Module;
use Illuminate\Console\Command;

class ConvertCourseToModular extends Command
{
    protected $signature = 'courses:convert-to-modular {course_id : The ID of the course} {--assign= : Primary professor user ID for the default module}';

    protected $description = 'Convert a single-structure course into modular by creating a default module and assigning lessons';

    public function handle(): int
    {
        $courseId = (int) $this->argument('course_id');
        $course = Course::with(['professors', 'lessons'])->find($courseId);
        if (! $course) {
            $this->error('Course not found');

            return Command::FAILURE;
        }

        if ($course->structure === 'modular') {
            $this->info('Course is already modular.');

            return Command::SUCCESS;
        }

        $primaryId = $this->option('assign');
        if (! $primaryId) {
            $primaryId = $course->professors()->value('users.id');
        }

        $course->update(['structure' => 'modular']);

        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Module 1',
            'description' => null,
            'order' => 1,
            'primary_professor_id' => $primaryId,
        ]);

        // Attach professor in pivot
        if ($primaryId) {
            $module->professors()->syncWithoutDetaching([$primaryId => ['role' => 'professor']]);
        }

        // Assign existing lessons to this module, maintaining order
        $position = 1;
        foreach ($course->lessons()->orderBy('order')->get() as $lesson) {
            $lesson->update(['module_id' => $module->id, 'order' => $position]);
            $position++;
        }

        $this->info('Course converted to modular with a default module and lessons assigned.');

        return Command::SUCCESS;
    }
}
