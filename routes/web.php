<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Redirect home to login page
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
    
    // Admin routes
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        
        Route::get('/users', function () {
            return view('admin.users');
        })->name('users');
        
        Route::get('/courses', function () {
            return view('admin.courses');
        })->name('courses');
    });
    
    // Student routes
    Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', function () {
            return view('student.dashboard');
        })->name('dashboard');
        
        Route::get('/course/{courseId}', function ($courseId) {
            return view('student.course', ['courseId' => $courseId]);
        })->name('course.view');
    });
    
    // Professor routes
    Route::middleware(['auth', 'professor'])->prefix('professor')->name('professor.')->group(function () {
        Route::get('/dashboard', function () {
            return view('professor.dashboard');
        })->name('dashboard');
        
        Route::get('/course/{course}', function (App\Models\Course $course) {
            return view('professor.course-management', compact('course'));
        })->name('course.management');
        
        Route::get('/student-tracking', function () {
            return view('professor.student-tracking');
        })->name('student-tracking');
    });
});

require __DIR__.'/auth.php';
