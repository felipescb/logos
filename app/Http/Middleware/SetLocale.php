<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param (\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip locale setting for Livewire asset routes (they need to return JavaScript, not HTML)
        if (str_starts_with($request->path(), 'livewire/')) {
            return $next($request);
        }
        
        $originalLocale = app()->getLocale() ?? 'en';
        
        // Check if user has a preferred language in session
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
            \Log::info('SetLocale: Set from session', ['locale' => Session::get('locale')]);
        }
        // Check if user has a preferred language in their profile
        elseif (auth()->check() && auth()->user()->locale) {
            App::setLocale(auth()->user()->locale);
            \Log::info('SetLocale: Set from user profile', ['locale' => auth()->user()->locale]);
        }
        // Check Accept-Language header - but only if it's Portuguese
        elseif ($request->header('Accept-Language')) {
            $locale = $this->getLocaleFromHeader($request->header('Accept-Language'));
            if ($locale === 'pt_BR') {
                App::setLocale('pt_BR');
                \Log::info('SetLocale: Set from Accept-Language header', ['locale' => 'pt_BR']);
            } else {
                // Default to Portuguese for all other cases
                App::setLocale('pt_BR');
                \Log::info('SetLocale: Defaulted to Portuguese (Accept-Language was not Portuguese)', [
                    'accept_language' => $request->header('Accept-Language'),
                    'parsed_locale' => $locale
                ]);
            }
        } else {
            // Default to Portuguese for all users
            App::setLocale('pt_BR');
            \Log::info('SetLocale: Defaulted to Portuguese (no Accept-Language header)');
        }
        
        $newLocale = app()->getLocale();
        if ($originalLocale !== $newLocale) {
            \Log::info('SetLocale: Locale changed', [
                'from' => $originalLocale,
                'to' => $newLocale,
                'url' => $request->url()
            ]);
        }
        
        // Set Carbon's locale to match app locale
        Carbon::setLocale($newLocale);

        return $next($request);
    }

    /**
     * Get locale from Accept-Language header
     */
    private function getLocaleFromHeader(string $header): ?string
    {
        $locales = ['pt_BR', 'en'];
        $preferredLocales = explode(',', $header);
        
        foreach ($preferredLocales as $locale) {
            $locale = trim(explode(';', $locale)[0]);
            $locale = str_replace('-', '_', $locale);
            
            if (in_array($locale, $locales)) {
                return $locale;
            }
            
            // Check for language only (e.g., 'pt' from 'pt-BR')
            $language = explode('_', $locale)[0];
            if ($language === 'pt') {
                return 'pt_BR';
            }
        }
        
        return null;
    }
}
