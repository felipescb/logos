<?php

use App\Livewire\Admin\CourseManagement as AdminCourseManagement;
use App\Livewire\Professor\CourseManagement as ProfessorCourseManagement;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use Livewire\Livewire;

test('core professor has course admin-like access only for modular courses', function () {
    $coreProfessor = User::factory()->professor()->create();
    $otherProfessor = User::factory()->professor()->create();

    $modularCourse = Course::create([
        'name' => 'Modular Course',
        'description' => 'Course description',
        'structure' => 'modular',
        'core_professor_id' => $coreProfessor->id,
    ]);

    $singleCourse = Course::create([
        'name' => 'Single Course',
        'description' => 'Course description',
        'structure' => 'single',
        'core_professor_id' => $coreProfessor->id,
    ]);

    expect($modularCourse->hasAdminAccess($coreProfessor))->toBeTrue();
    expect($modularCourse->hasAdminAccess($otherProfessor))->toBeFalse();
    expect($singleCourse->hasAdminAccess($coreProfessor))->toBeFalse();
});

test('admin can configure core professor for modular course settings', function () {
    $admin = User::factory()->admin()->create();
    $professor = User::factory()->professor()->create();
    $course = Course::create([
        'name' => 'Configurable Modular Course',
        'description' => 'Course description',
        'structure' => 'modular',
    ]);

    $course->users()->attach($professor->id, ['role' => 'professor']);

    $this->actingAs($admin);

    Livewire::test(AdminCourseManagement::class, ['course' => $course])
        ->set('courseCoreProfessorId', (string) $professor->id)
        ->call('saveCourseSettings')
        ->assertHasNoErrors();

    expect($course->fresh()->core_professor_id)->toBe($professor->id);
});

test('core professor can manage any module in the course', function () {
    $coreProfessor = User::factory()->professor()->create();
    $moduleProfessor = User::factory()->professor()->create();

    $course = Course::create([
        'name' => 'Core Professor Modular Access',
        'description' => 'Course description',
        'structure' => 'modular',
        'core_professor_id' => $coreProfessor->id,
    ]);

    $course->users()->attach($coreProfessor->id, ['role' => 'professor']);
    $course->users()->attach($moduleProfessor->id, ['role' => 'professor']);

    $module = Module::create([
        'course_id' => $course->id,
        'title' => 'Assigned to another professor',
        'description' => 'Module description',
        'order' => 1,
        'primary_professor_id' => $moduleProfessor->id,
    ]);

    $this->actingAs($coreProfessor);

    Livewire::test(ProfessorCourseManagement::class, ['course' => $course])
        ->call('showCreateLessonForModule', $module->id)
        ->assertSet('lessonModuleId', $module->id)
        ->assertSet('showLessonModal', true);
});

test('core professor sees own and other assignments separated', function () {
    $coreProfessor = User::factory()->professor()->create();
    $otherProfessor = User::factory()->professor()->create();

    $course = Course::create([
        'name' => 'Separated Assignments Course',
        'description' => 'Course description',
        'structure' => 'modular',
        'core_professor_id' => $coreProfessor->id,
    ]);

    $course->users()->attach($coreProfessor->id, ['role' => 'professor']);
    $course->users()->attach($otherProfessor->id, ['role' => 'professor']);

    Assignment::create([
        'course_id' => $course->id,
        'title' => 'Core assignment',
        'description' => 'Owned by core professor',
        'max_grade' => 10,
        'responsible_teacher_id' => $coreProfessor->id,
    ]);

    Assignment::create([
        'course_id' => $course->id,
        'title' => 'Peer assignment',
        'description' => 'Owned by another professor',
        'max_grade' => 10,
        'responsible_teacher_id' => $otherProfessor->id,
    ]);

    $this->actingAs($coreProfessor);

    $this->get(route('professor.course.management', $course).'?tab=assignments')
        ->assertOk()
        ->assertSee('Core assignment')
        ->assertSee('Peer assignment')
        ->assertSee('Outras Tarefas (1)');
});
