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
        
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        } elseif (auth()->check() && auth()->user()->locale) {
            App::setLocale(auth()->user()->locale);
        } elseif ($request->header('Accept-Language')) {
            $locale = $this->getLocaleFromHeader($request->header('Accept-Language'));
            App::setLocale($locale === 'pt_BR' ? 'pt_BR' : 'pt_BR');
        } else {
            App::setLocale('pt_BR');
        }

        Carbon::setLocale(app()->getLocale());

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
