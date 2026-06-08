<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\FileAttachmentController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PublicCourseApprovedController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Apply SetLocale middleware to all web routes (Livewire routes are excluded in SetLocale middleware)
Route::middleware([SetLocale::class])->group(function () {
    // Language switching route
    Route::get('language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

    // Public home page
    Route::get('/', function () {
        return view('welcome', ['title' => __('auth.home')]);
    })->name('home');

    // Public about page
    Route::get('/sobre', function () {
        return view('sobre', ['title' => __('auth.about')]);
    })->name('sobre');

    // Public registrations (Tally embed)
    Route::get('/inscricoes', function () {
        return view('inscricoes', ['title' => __('auth.registrations')]);
    })->name('inscricoes');

    Route::get('/aprovados-formacao-economia-criativa-gestao-projetos', [PublicCourseApprovedController::class, 'economiaCriativaGestaoProjetos'])
        ->name('public.aprovados.economia_criativa_gestao_projetos');

    // Manual do usuário (páginas não vinculadas no menu - acessíveis por URL)
    Route::get('/manual', [App\Http\Controllers\ManualController::class, 'index'])->name('manual');
    Route::get('/manual/{slug}', [App\Http\Controllers\ManualController::class, 'page'])
        ->where('slug', 'estudante|professor|configuracoes|faq')
        ->name('manual.page');

    // Auth routes (guest)
    Route::middleware('guest')->group(function () {
        Volt::route('login', 'auth.login')
            ->name('login');

        // Registration route - only available if enabled in config
        if (config('app.registration_enabled', false)) {
            Volt::route('register', 'auth.register')
                ->name('register');
        }

        Volt::route('forgot-password', 'auth.forgot-password')
            ->name('password.request');

        Volt::route('reset-password/{token}', 'auth.reset-password')
            ->name('password.reset');
    });

    // Auth routes (authenticated)
    Route::middleware('auth')->group(function () {
        Volt::route('verify-email', 'auth.verify-email')
            ->name('verification.notice');

        Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
            ->middleware(['signed', 'throttle:6,1'])
            ->name('verification.verify');

        Volt::route('confirm-password', 'auth.confirm-password')
            ->name('password.confirm');
    });

    Route::post('logout', App\Livewire\Actions\Logout::class)
        ->name('logout');

    Route::get('dashboard', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isProfessor()) {
            return redirect()->route('professor.dashboard');
        } elseif ($user->isTutorInAnyCourse()) {
            return redirect()->route('tutor.dashboard');
        } elseif ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        }

        // Fallback to generic dashboard if role is not recognized
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::get('/attachments/{fileAttachment}/download', [FileAttachmentController::class, 'download'])
        ->middleware(['auth', 'signed'])
        ->name('attachments.download');

    Route::middleware(['auth'])->group(function () {
        Route::post('impersonation/stop', [ImpersonationController::class, 'stop'])
            ->name('impersonation.stop');

        Route::redirect('settings', '/settings/profile');

        Route::get('settings/profile', function () {
            return view('settings.profile-new');
        })->name('settings.profile');
        Volt::route('settings/profile/old', 'settings.profile')->name('settings.profile.old');

        Route::get('settings/password', function () {
            return view('settings.password-new');
        })->name('settings.password');
        Volt::route('settings/password/old', 'settings.password-old')->name('settings.password.old');

        Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

        Route::get('settings/notifications', function () {
            return view('settings.notifications-new');
        })->name('settings.notifications');
        Volt::route('settings/notifications/old', 'settings.notifications-old')->name('settings.notifications.old');

        // Admin routes
        Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', function () {
                return view('admin.dashboard-new');
            })->name('dashboard');

            Route::get('/dashboard/old', function () {
                return view('admin.dashboard');
            })->name('dashboard.old');

            Route::get('/system-overview', function () {
                return view('admin.system-overview');
            })->name('system-overview');

            Route::get('/teachers-grading-history', function () {
                return view('admin.teachers-grading-history-new');
            })->name('teachers-grading-history');

            Route::get('/teachers-grading-history/old', function () {
                return view('admin.teachers-grading-history');
            })->name('teachers-grading-history.old');

            Route::get('/student-activity-history', function () {
                return view('admin.student-activity-history-new');
            })->name('student-activity-history');

            Route::get('/student-activity-history/old', function () {
                return view('admin.student-activity-history');
            })->name('student-activity-history.old');

            Route::get('/notification-log', function () {
                return view('admin.notification-log-new');
            })->name('notification-log');

            Route::get('/notification-log/old', function () {
                return view('admin.notification-log');
            })->name('notification-log.old');

            Route::get('/users', function () {
                return view('admin.users-new');
            })->name('users');

            Route::get('/users/old', App\Livewire\Admin\UserTablePage::class)->name('users.old');
            Route::get('/user/{user}/profile', function (App\Models\User $user) {
                return view('admin.user-profile', compact('user'));
            })->name('user.profile');

            Route::get('/user/{user}/profile/old', function (App\Models\User $user) {
                return view('admin.user-profile-old', compact('user'));
            })->name('user.profile.old');

            Route::post('/user/{user}/impersonate', [ImpersonationController::class, 'start'])
                ->name('user.impersonate');

            Route::delete('/user/{user}', function (App\Models\User $user) {
                if ($user->id === auth()->id()) {
                    return redirect()
                        ->route('admin.user.profile', $user)
                        ->with('error', __('admin.cannot_delete_own_account'));
                }

                if ($user->isAdmin() && App\Models\User::where('role', 'admin')->count() <= 1) {
                    return redirect()
                        ->route('admin.user.profile', $user)
                        ->with('error', __('admin.cannot_delete_last_admin'));
                }

                try {
                    $userName = $user->name;
                    $userId = $user->id;

                    $user->delete();

                    \Log::info('Admin soft deleted user from profile page', [
                        'admin_id' => auth()->id(),
                        'user_id' => $userId,
                    ]);

                    return redirect()
                        ->route('admin.users')
                        ->with('message', __('admin.user_soft_deleted_successfully', ['name' => $userName]));
                } catch (\Throwable $e) {
                    \Log::error('Failed to soft delete user from profile page', [
                        'admin_id' => auth()->id(),
                        'user_id' => $user->id,
                        'error' => $e->getMessage(),
                    ]);

                    return redirect()
                        ->route('admin.user.profile', $user)
                        ->with('error', __('admin.user_soft_delete_failed'));
                }
            })->name('user.destroy');

            Route::get('/courses', function () {
                return view('admin.courses-new');
            })->name('courses');

            Route::get('/courses/old', function () {
                return view('admin.courses');
            })->name('courses.old');

            Route::get('/course/{course:slug}', function (App\Models\Course $course) {
                return view('admin.course-management-new', compact('course'));
            })->name('course.management');

            Route::get('/course/{course:slug}/old', function (App\Models\Course $course) {
                return view('admin.course-management', compact('course'));
            })->name('course.management.old');

            Route::get('/course/{course:slug}/student/{student}', function (App\Models\Course $course, App\Models\User $student) {
                abort_unless(
                    $course->students()->where('users.id', $student->id)->exists(),
                    404
                );

                return view('admin.course-student-detail', compact('course', 'student'));
            })->name('course.student.detail');

            Route::get('/course/{course:slug}/preview', function (App\Models\Course $course) {
                abort_unless($course->hasAdminAccess(auth()->user()), 403);

                return view('admin.course-preview', compact('course'));
            })->name('course.preview');

            Route::get('/lesson/{lesson}/preview', function (App\Models\Lesson $lesson) {
                abort_unless($lesson->course->hasAdminAccess(auth()->user()), 403);

                return view('admin.lesson-preview', compact('lesson'));
            })->name('lesson.preview');
        });

        // Student routes
        Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
            // New dashboard design (default)
            Route::get('/dashboard', function () {
                return view('student.dashboard-new');
            })->name('dashboard');

            // Old dashboard design (preserved at /dashboard/old)
            Route::get('/dashboard/old', function () {
                return view('student.dashboard');
            })->name('dashboard.old');

            // New course view (default)
            Route::get('/course/{course:slug}', function (App\Models\Course $course) {
                return view('student.course-new', ['course' => $course]);
            })->name('course.view');

            // Old course view (preserved at /course/{course}/old)
            Route::get('/course/{course:slug}/old', function (App\Models\Course $course) {
                return view('student.course', ['courseId' => $course->id]);
            })->name('course.view.old');

            Route::get('/course/{course:slug}/exercises', function (App\Models\Course $course) {
                return view('student.course-assignments', compact('course'));
            })->name('course.assignments');

            // Course assignments list page
            Route::get('/course/{course:slug}/assignments', function (App\Models\Course $course) {
                return view('student.assignments', compact('course'));
            })->name('course.assignments.list');

            // Single assignment detail view (default)
            Route::get('/assignment/{assignment}', function (App\Models\Assignment $assignment) {
                return view('student.assignment', compact('assignment'));
            })->name('assignment.view');

            // Old assignment view (preserved at /assignment/{assignment}/old)
            Route::get('/assignment/{assignment}/old', function (App\Models\Assignment $assignment) {
                return view('student.assignment', compact('assignment'));
            })->name('assignment.view.old');

            // New lesson view (default)
            Route::get('/lesson/{lesson}', function (App\Models\Lesson $lesson) {
                return view('student.lesson-new', compact('lesson'));
            })->name('lesson.view');

            // Old lesson view (preserved at /lesson/{lesson}/old)
            Route::get('/lesson/{lesson}/old', function (App\Models\Lesson $lesson) {
                return view('student.lesson', compact('lesson'));
            })->name('lesson.view.old');
        });

        // Professor routes (professor-only)
        Route::middleware(['auth', 'professor'])->prefix('professor')->name('professor.')->group(function () {
            Route::get('/dashboard/old', function () {
                return view('professor.dashboard-old');
            })->name('dashboard.old');

            Route::get('/dashboard', function () {
                return view('professor.dashboard');
            })->name('dashboard');

            Route::get('/submissions-to-correct', function () {
                return view('professor.submissions-to-correct');
            })->name('submissions-to-correct');

            Route::get('/submissions-to-correct/old', function () {
                return view('professor.submissions-to-correct-old');
            })->name('submissions-to-correct.old');

            Route::get('/submission-history', function () {
                return view('professor.submission-history');
            })->name('submission-history');

            Route::get('/submission-history/old', function () {
                return view('professor.submission-history-old');
            })->name('submission-history.old');

            Route::get('/course/{course:slug}', function (App\Models\Course $course) {
                return view('professor.course-management-new', compact('course'));
            })->name('course.management');

            // Legacy course management (preserved at /old)
            Route::get('/course/{course:slug}/old', function (App\Models\Course $course) {
                return view('professor.course-management', compact('course'));
            })->name('course.management.old');

            // Course-specific student tracking list
            Route::get('/course/{course:slug}/students/old', function (App\Models\Course $course) {
                return view('professor.course-students-old', compact('course'));
            })->name('course.students.old');

            Route::get('/course/{course:slug}/students', function (App\Models\Course $course) {
                return view('professor.course-students', compact('course'));
            })->name('course.students');

            // Legacy route for backward compatibility (redirects to course selection)
            Route::get('/student-tracking', function () {
                return redirect()->route('professor.dashboard');
            })->name('student-tracking');
        });

        // Tutor routes (course-scoped role via course_user pivot)
        Route::middleware(['auth', 'tutor'])->prefix('tutor')->name('tutor.')->group(function () {
            Route::get('/dashboard', function () {
                return view('tutor.dashboard');
            })->name('dashboard');

            Route::get('/course/{course:slug}', function (App\Models\Course $course) {
                return view('tutor.course-management', compact('course'));
            })->name('course.management');
        });

        // Shared course-specific student profile (admins & professors)
        Route::middleware(['auth'])->get('/professor/course/{course:slug}/student/{student}', function (App\Models\Course $course, App\Models\User $student) {
            $user = auth()->user();
            if (! $user->isAdmin() && ! $user->isProfessor()) {
                abort(403);
            }

            if (! $course->students()->where('users.id', $student->id)->exists()) {
                abort(404);
            }

            return view('professor.student-detail', compact('course', 'student'));
        })->name('professor.course.student.detail');

        // Legacy student detail (preserved at /old)
        Route::middleware(['auth'])->get('/professor/course/{course:slug}/student/{student}/old', function (App\Models\Course $course, App\Models\User $student) {
            $user = auth()->user();
            if (! $user->isAdmin() && ! $user->isProfessor()) {
                abort(403);
            }

            if (! $course->students()->where('users.id', $student->id)->exists()) {
                abort(404);
            }

            return view('professor.student-detail-old', compact('course', 'student'));
        })->name('professor.course.student.detail.old');
    });
});
