<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\LanguageController;
use App\Http\Middleware\SetLocale;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\FileAttachmentController;

// Test route to verify Livewire routes work (remove after testing)
Route::get('test-livewire-route', function () {
    $livewireRoutes = collect(\Illuminate\Support\Facades\Route::getRoutes())
        ->filter(fn($route) => str_starts_with($route->uri(), 'livewire/'))
        ->map(fn($route) => [
            'uri' => $route->uri(),
            'methods' => $route->methods(),
            'name' => $route->getName(),
            'action' => $route->getActionName(),
        ])
        ->values()
        ->toArray();
    
    return response()->json([
        'livewire_routes_exist' => \Illuminate\Support\Facades\Route::has('livewire.update'),
        'livewire_js_url' => url('/livewire/livewire.js'),
        'livewire_js_route_exists' => collect($livewireRoutes)->contains(fn($r) => $r['uri'] === 'livewire/livewire.js'),
        'all_livewire_routes' => $livewireRoutes,
        'total_livewire_routes' => count($livewireRoutes),
    ], 200, ['Content-Type' => 'application/json']);
})->name('test.livewire.route');

// Apply SetLocale middleware to all web routes (Livewire routes are excluded in SetLocale middleware)
Route::middleware([SetLocale::class])->group(function () {
    // Language switching route
    Route::get('language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');
    
    // Debug route to check current locale
    Route::get('debug/locale', function () {
        return response()->json([
            'current_locale' => app()->getLocale(),
            'fallback_locale' => config('app.fallback_locale'),
            'session_locale' => session('locale'),
            'user_locale' => auth()->check() ? auth()->user()->locale : 'not authenticated',
            'accept_language' => request()->header('Accept-Language'),
        ]);
    })->name('debug.locale');

    // Public home page
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    // Public about page
    Route::get('/sobre', function () {
        return view('sobre');
    })->name('sobre');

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
        } elseif ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        }
        
        // Fallback to generic dashboard if role is not recognized
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware(['auth'])->group(function () {
        Route::redirect('settings', 'settings/profile');

        // New profile view (default)
        Route::get('settings/profile', function () {
            return view('settings.profile-new');
        })->name('settings.profile');
        // Old profile view (preserved at /settings/profile/old)
        Volt::route('settings/profile/old', 'settings.profile')->name('settings.profile.old');
        // New password view (default) - uses student dashboard layout
        Route::get('settings/password', function () {
            return view('settings.password-new');
        })->name('settings.password');
        // Old password view (preserved at /settings/password/old)
        Volt::route('settings/password/old', 'settings.password-old')->name('settings.password.old');
        Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
        // New notifications view (default) - uses student dashboard layout
        Route::get('settings/notifications', function () {
            return view('settings.notifications-new');
        })->name('settings.notifications');
        // Old notifications view (preserved at /settings/notifications/old)
        Volt::route('settings/notifications/old', 'settings.notifications-old')->name('settings.notifications.old');
        
        // File attachment download route (authorization handled in controller)
        Route::get('/attachments/{fileAttachment}/download', [FileAttachmentController::class, 'download'])
            ->name('attachments.download');
        
        // Admin routes
        Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');
            
            // Test route for debugging
            Route::get('/test', function () {
                return 'Admin test route working!';
            })->name('test');
            
            // Debug route to check user info
            Route::get('/debug', function () {
                $user = auth()->user();
                return response()->json([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_admin' => $user->isAdmin(),
                    'locale' => $user->locale ?? 'not set'
                ]);
            })->name('debug');
            
            // Route::get('/users', function () {
            //     return view('admin.users');
            // })->name('users');
            
            Route::get('/users', App\Livewire\Admin\UserTablePage::class)->name('users');
            Route::get('/user/{user}/profile', function (App\Models\User $user) {
                return view('admin.user-profile', compact('user'));
            })->name('user.profile');
            
            Route::get('/courses', function () {
                return view('admin.courses');
            })->name('courses');
            
            Route::get('/course/{course:slug}', function (App\Models\Course $course) {
                \Log::info('Admin course route accessed with course: ' . $course->id . ' - ' . $course->name);
                try {
                    return view('admin.course-management', compact('course'));
                } catch (\Exception $e) {
                    \Log::error('Error rendering admin course view: ' . $e->getMessage());
                    throw $e;
                }
            })->name('course.management');
            
            Route::get('/course/{course:slug}/student/{student}', function (App\Models\Course $course, App\Models\User $student) {
                abort_unless(
                    $course->students()->where('users.id', $student->id)->exists(),
                    404
                );
                return view('admin.course-student-detail', compact('course', 'student'));
            })->name('course.student.detail');
            
            // Debug route to check courses
            Route::get('/debug/courses', function () {
                $courses = \App\Models\Course::all(['id', 'name']);
                return response()->json($courses);
            })->name('admin.debug.courses');
            
            // Announcements management (removed - now course-specific)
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
            Route::get('/dashboard', function () {
                return view('professor.dashboard');
            })->name('dashboard');
            
            Route::get('/course/{course:slug}', function (App\Models\Course $course) {
                return view('professor.course-management', compact('course'));
            })->name('course.management');
            
            // Course-specific student tracking list
            Route::get('/course/{course:slug}/students', function (App\Models\Course $course) {
                return view('professor.course-students', compact('course'));
            })->name('course.students');
            
            // Legacy route for backward compatibility (redirects to course selection)
            Route::get('/student-tracking', function () {
                return redirect()->route('professor.dashboard');
            })->name('student-tracking');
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
    });
});
