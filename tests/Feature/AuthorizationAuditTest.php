<?php

use App\Livewire\Professor\GradeAssignment;
use App\Livewire\Student\AssignmentSubmission;
use App\Livewire\Student\LessonDetailNew;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Submission;
use App\Models\User;
use Livewire\Livewire;

function makeCourseWithAssignment(string $name = 'Course'): array
{
    $course = Course::create([
        'name' => $name,
        'description' => 'Course description',
    ]);

    $assignment = Assignment::create([
        'course_id' => $course->id,
        'title' => 'Assignment',
        'description' => 'Description',
        'max_grade' => 10,
    ]);

    return [$course, $assignment];
}

test('professor cannot grade submission of a course they do not teach', function () {
    $professor = User::factory()->professor()->create();
    $student = User::factory()->student()->create();

    [$ownCourse] = makeCourseWithAssignment('Own Course');
    $ownCourse->users()->attach($professor->id, ['role' => 'professor']);

    [$victimCourse, $victimAssignment] = makeCourseWithAssignment('Victim Course');
    $victimCourse->users()->attach($student->id, ['role' => 'student']);

    $victimSubmission = Submission::create([
        'assignment_id' => $victimAssignment->id,
        'user_id' => $student->id,
        'content' => 'Victim work',
        'submitted_at' => now(),
    ]);

    $this->actingAs($professor);

    Livewire::test(GradeAssignment::class, ['submission' => $victimSubmission])
        ->set('grade', 9)
        ->set('feedback', 'hacked')
        ->call('saveGrade');

    expect($victimSubmission->fresh()->grade)->toBeNull();
});

test('professor can grade submission of a course they teach', function () {
    $professor = User::factory()->professor()->create();
    $student = User::factory()->student()->create();

    [$course, $assignment] = makeCourseWithAssignment();
    $course->users()->attach($professor->id, ['role' => 'professor']);
    $course->users()->attach($student->id, ['role' => 'student']);

    $submission = Submission::create([
        'assignment_id' => $assignment->id,
        'user_id' => $student->id,
        'content' => 'Work',
        'submitted_at' => now(),
    ]);

    $this->actingAs($professor);

    Livewire::test(GradeAssignment::class)
        ->call('showGrading', $submission->id)
        ->set('grade', 8)
        ->set('feedback', 'good')
        ->call('saveGrade')
        ->assertHasNoErrors();

    expect((float) $submission->fresh()->grade)->toBe(8.0);
});

test('student cannot submit to assignment after enrollment is revoked', function () {
    $student = User::factory()->student()->create();

    [$course, $assignment] = makeCourseWithAssignment('Enrolled');
    $course->users()->attach($student->id, ['role' => 'student']);

    $this->actingAs($student);

    $component = Livewire::test(AssignmentSubmission::class, ['assignment' => $assignment])
        ->set('content', 'late submission');

    $course->users()->detach($student->id);

    $component->call('submitAssignment');

    expect(Submission::where('assignment_id', $assignment->id)->where('user_id', $student->id)->exists())->toBeFalse();
});

test('student cannot mark lesson complete after enrollment is revoked', function () {
    $student = User::factory()->student()->create();

    [$course] = makeCourseWithAssignment('Enrolled');
    $course->users()->attach($student->id, ['role' => 'student']);

    $lesson = Lesson::create([
        'course_id' => $course->id,
        'title' => 'Lesson',
        'content' => 'Content',
        'order' => 1,
    ]);

    $this->actingAs($student);

    $component = Livewire::test(LessonDetailNew::class, ['lesson' => $lesson]);

    $course->users()->detach($student->id);

    $component->call('markLessonComplete');

    expect(LessonProgress::where('user_id', $student->id)->where('lesson_id', $lesson->id)->where('is_completed', true)->exists())->toBeFalse();
});

test('professor cannot view student detail of a course they do not teach', function () {
    $professor = User::factory()->professor()->create();
    $student = User::factory()->student()->create();

    [$ownCourse] = makeCourseWithAssignment('Own');
    $ownCourse->users()->attach($professor->id, ['role' => 'professor']);

    [$otherCourse] = makeCourseWithAssignment('Other');
    $otherCourse->users()->attach($student->id, ['role' => 'student']);

    $response = $this->actingAs($professor)->get("/professor/course/{$otherCourse->slug}/student/{$student->id}");

    $response->assertForbidden();
});

test('core professor can view student detail in their modular course', function () {
    $coreProfessor = User::factory()->professor()->create();
    $student = User::factory()->student()->create();

    $course = Course::create([
        'name' => 'Modular Course',
        'description' => 'Description',
        'structure' => 'modular',
        'core_professor_id' => $coreProfessor->id,
    ]);
    $course->users()->attach($student->id, ['role' => 'student']);

    $response = $this->actingAs($coreProfessor)->get("/professor/course/{$course->slug}/student/{$student->id}");

    $response->assertOk();
});

test('admin course student detail page renders', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->create();

    [$course] = makeCourseWithAssignment();
    $course->users()->attach($student->id, ['role' => 'student']);

    $response = $this->actingAs($admin)->get("/admin/course/{$course->slug}/student/{$student->id}");

    $response->assertOk();
});
