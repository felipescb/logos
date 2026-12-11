<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ProfessorMiddleware;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TutorMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'student' => StudentMiddleware::class,
            'professor' => ProfessorMiddleware::class,
            'tutor' => TutorMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            $message = __('errors.session_expired_feedback');

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 419);
            }

            if ($request->isMethod('GET')) {
                return response()->view('errors.419', ['message' => $message], 419);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('status', $message);
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($e->getStatusCode() !== 403 || config('app.debug') || $request->expectsJson()) {
                return null;
            }

            $user = $request->user();
            if (! $user) {
                return null;
            }

            $dashboardRoute = match (true) {
                $user->isAdmin() => 'admin.dashboard',
                $user->isProfessor() => 'professor.dashboard',
                $user->isTutorInAnyCourse() => 'tutor.dashboard',
                $user->isStudent() => 'student.dashboard',
                default => 'dashboard',
            };

            return redirect()->route($dashboardRoute);
        });
    })->create();
