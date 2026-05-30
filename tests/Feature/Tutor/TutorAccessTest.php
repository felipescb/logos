<?php

use App\Livewire\Tutor\CourseManagement;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\User;
use Livewire\Livewire;

test('user with tutor course assignment can access tutor dashboard', function () {
    $user = User::factory()->student()->create();
    $course = Course::create([
        'name' => 'Tutor Course',
        'description' => 'Course description',
    ]);

    $course->users()->attach($user->id, ['role' => 'tutor']);

    $response = $this->actingAs($user)->get('/tutor/dashboard');

    $response->assertOk();
});

test('user without tutor assignment cannot access tutor dashboard', function () {
    $user = User::factory()->student()->create();

    $response = $this->actingAs($user)->get('/tutor/dashboard');

    $response->assertForbidden();
});

test('tutor can access assigned tutor course management page', function () {
    $user = User::factory()->student()->create();
    $course = Course::create([
        'name' => 'Assigned Tutor Course',
        'description' => 'Course description',
    ]);

    $course->users()->attach($user->id, ['role' => 'tutor']);

    $response = $this->actingAs($user)->get('/tutor/course/'.$course->slug);

    $response->assertOk();
});

test('tutor cannot access non assigned tutor course management page', function () {
    $assignedUser = User::factory()->student()->create();
    $otherUser = User::factory()->student()->create();
    $course = Course::create([
        'name' => 'Restricted Tutor Course',
        'description' => 'Course description',
    ]);

    $course->users()->attach($assignedUser->id, ['role' => 'tutor']);

    $response = $this->actingAs($otherUser)->get('/tutor/course/'.$course->slug);

    $response->assertForbidden();
});

test('tutor can open assignment management actions', function () {
    $user = User::factory()->student()->create();
    $course = Course::create([
        'name' => 'Tutor Assignment Actions Course',
        'description' => 'Course description',
    ]);

    $course->users()->attach($user->id, ['role' => 'tutor']);

    $this->actingAs($user);

    Livewire::test(CourseManagement::class, ['course' => $course])
        ->call('showCreateAssignment')
        ->assertSet('showAssignmentModal', true);
});

test('tutor cannot open reports tab', function () {
    $user = User::factory()->student()->create();
    $course = Course::create([
        'name' => 'Tutor Tab Restrictions Course',
        'description' => 'Course description',
    ]);

    $course->users()->attach($user->id, ['role' => 'tutor']);

    $this->actingAs($user);

    Livewire::test(CourseManagement::class, ['course' => $course])
        ->call('setActiveTab', 'reports')
        ->assertForbidden();
});

test('tutor can manage lessons in any module of an assigned modular course', function () {
    $tutor = User::factory()->student()->create();
    $professor = User::factory()->professor()->create();

    $course = Course::create([
        'name' => 'Tutor Modular Course',
        'description' => 'Course description',
        'structure' => 'modular',
    ]);

    $course->users()->attach($professor->id, ['role' => 'professor']);
    $course->users()->attach($tutor->id, ['role' => 'tutor']);

    $moduleOne = Module::create([
        'course_id' => $course->id,
        'title' => 'Module One',
        'description' => 'First module',
        'order' => 1,
        'primary_professor_id' => $professor->id,
    ]);

    $moduleTwo = Module::create([
        'course_id' => $course->id,
        'title' => 'Module Two',
        'description' => 'Second module',
        'order' => 2,
        'primary_professor_id' => $professor->id,
    ]);

    $lessonInModuleTwo = Lesson::create([
        'course_id' => $course->id,
        'module_id' => $moduleTwo->id,
        'title' => 'Lesson in module two',
        'content' => 'Sample content',
        'order' => 1,
    ]);

    $this->actingAs($tutor);

    Livewire::test(CourseManagement::class, ['course' => $course])
        ->call('showCreateLessonForModule', $moduleOne->id)
        ->assertSet('lessonModuleId', $moduleOne->id)
        ->assertSet('showLessonModal', true)
        ->call('closeModal')
        ->call('showCreateLessonForModule', $moduleTwo->id)
        ->assertSet('lessonModuleId', $moduleTwo->id)
        ->assertSet('showLessonModal', true)
        ->call('closeModal')
        ->call('showEditLesson', $lessonInModuleTwo->id)
        ->assertSet('editingLessonId', $lessonInModuleTwo->id)
        ->assertSet('showLessonModal', true);
});

test('tutor can create assignment scoped to lesson module context', function () {
    $tutor = User::factory()->student()->create();
    $professor = User::factory()->professor()->create();

    $course = Course::create([
        'name' => 'Tutor Assignment Scope Course',
        'description' => 'Course description',
        'structure' => 'modular',
    ]);

    $course->users()->attach($professor->id, ['role' => 'professor']);
    $course->users()->attach($tutor->id, ['role' => 'tutor']);

    $module = Module::create([
        'course_id' => $course->id,
        'title' => 'Scoped Module',
        'description' => 'Module description',
        'order' => 1,
        'primary_professor_id' => $professor->id,
    ]);

    $lesson = Lesson::create([
        'course_id' => $course->id,
        'module_id' => $module->id,
        'title' => 'Scoped Lesson',
        'content' => 'Lesson content',
        'order' => 1,
    ]);

    $this->actingAs($tutor);

    Livewire::test(CourseManagement::class, ['course' => $course])
        ->call('showCreateAssignmentForLesson', $lesson->id)
        ->assertSet('selectedLessonId', $lesson->id)
        ->set('assignmentTitle', 'Tutor scoped assignment')
        ->set('assignmentDescription', 'Description')
        ->set('assignmentMaxGrade', 10)
        ->call('saveAssignment')
        ->assertHasNoErrors();

    expect(Assignment::where('course_id', $course->id)->where('title', 'Tutor scoped assignment')->exists())->toBeTrue();
    expect(Assignment::where('course_id', $course->id)->where('title', 'Tutor scoped assignment')->value('lesson_id'))->toBe($lesson->id);
});

test('professor dashboard lists courses where user is tutor', function () {
    $professor = User::factory()->professor()->create();
    $tutorCourse = Course::create([
        'name' => 'Tutor Visibility Course',
        'description' => 'Course description',
    ]);

    $tutorCourse->users()->attach($professor->id, ['role' => 'tutor']);

    $response = $this->actingAs($professor)->get('/professor/dashboard');

    $response->assertOk();
    $response->assertSee('Tutor Visibility Course');
});
