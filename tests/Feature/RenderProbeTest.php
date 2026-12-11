<?php

use App\Livewire\Professor\CourseManagement;
use App\Models\Course;
use App\Models\User;
use Livewire\Livewire;

test('probe: course management renders after blade surgery', function () {
    $professor = User::factory()->professor()->create();
    $course = Course::create(['name' => 'C', 'description' => 'd']);
    $course->users()->attach($professor->id, ['role' => 'professor']);

    $this->actingAs($professor);

    Livewire::test(CourseManagement::class, ['course' => $course])
        ->assertSee('C');
});
