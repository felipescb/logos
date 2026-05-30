<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function start(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        if (! $actor || ! $actor->canImpersonateUsers()) {
            abort(403);
        }

        if ($actor->id === $user->id) {
            return back()->with('error', __('admin.impersonation_cannot_impersonate_self'));
        }

        if (session()->has('impersonator_id')) {
            return back()->with('error', __('admin.impersonation_already_active'));
        }

        session(['impersonator_id' => $actor->id]);
        Auth::login($user);

        return redirect()->route('dashboard')->with('message', __('admin.impersonation_started', ['name' => $user->name]));
    }

    public function stop(Request $request): RedirectResponse
    {
        $impersonatorId = (int) session('impersonator_id');

        if (! $impersonatorId) {
            return back()->with('error', __('admin.impersonation_not_active'));
        }

        $impersonator = User::find($impersonatorId);

        if (! $impersonator || ! $impersonator->canImpersonateUsers()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', __('admin.impersonation_original_admin_unavailable'));
        }

        session()->forget('impersonator_id');
        Auth::login($impersonator);

        return redirect()->route('admin.dashboard')->with('message', __('admin.impersonation_stopped'));
    }
}

