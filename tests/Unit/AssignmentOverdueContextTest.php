<?php

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Carbon;
use Tests\TestCase;

uses(TestCase::class);

afterEach(function () {
    Carbon::setTestNow();
});

it('does not show overdue in student context when submitted before the due day ends', function () {
    Carbon::setTestNow(Carbon::parse('2026-03-17 12:00:00', 'America/Sao_Paulo'));

    $assignment = Assignment::make(['due_date' => '2026-03-06']);

    $submission = Submission::make([
        'submitted_at' => Carbon::parse('2026-03-05 16:20:00', 'America/Sao_Paulo'),
    ]);

    expect($assignment->wasSubmittedLate($submission))->toBeFalse()
        ->and($assignment->isOverdueInStudentContext($submission))->toBeFalse();
});

it('shows overdue in student context when submission is after the due day', function () {
    Carbon::setTestNow(Carbon::parse('2026-03-17 12:00:00', 'America/Sao_Paulo'));

    $assignment = Assignment::make(['due_date' => '2026-03-06']);

    $submission = Submission::make([
        'submitted_at' => Carbon::parse('2026-03-08 10:00:00', 'America/Sao_Paulo'),
    ]);

    expect($assignment->wasSubmittedLate($submission))->toBeTrue()
        ->and($assignment->isOverdueInStudentContext($submission))->toBeTrue();
});

it('shows overdue in student context when there is no submission and deadline has passed', function () {
    Carbon::setTestNow(Carbon::parse('2026-03-17 12:00:00', 'America/Sao_Paulo'));

    $assignment = Assignment::make(['due_date' => '2026-03-06']);

    expect($assignment->isOverdueInStudentContext(null))->toBeTrue();
});
