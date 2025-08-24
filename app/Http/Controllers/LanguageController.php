<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;

class LanguageController extends Controller
{
    /**
     * Switch the application language
     */
    public function switch($locale)
    {
        // Validate the locale
        $availableLocales = ['en', 'pt_BR'];
        
        if (!in_array($locale, $availableLocales)) {
            abort(400, 'Invalid locale');
        }
        
        // Set the locale in session
        Session::put('locale', $locale);
        
        // Set the locale for the current request
        App::setLocale($locale);
        
        // If user is authenticated, save their preference (only if locale field exists)
        if (auth()->check()) {
            try {
                $user = auth()->user();
                if (Schema::hasColumn('users', 'locale')) {
                    $user->update(['locale' => $locale]);
                }
            } catch (\Exception $e) {
                // Log the error but don't fail the request
                \Log::warning('Could not update user locale: ' . $e->getMessage());
            }
        }
        
        // Redirect back to the previous page
        return Redirect::back()->with('success', 'Language changed successfully');
    }
}
