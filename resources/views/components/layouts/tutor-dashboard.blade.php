@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#373737] md:bg-[#373435] text-white antialiased">
        @include('partials.gtm-body')

        <header class="relative z-50 border-b border-black/5 bg-white/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 md:px-8">
                <a href="{{ route('tutor.dashboard') }}" class="flex items-center gap-2 font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white">
                        <span class="sr-only">{{ config('app.name') }}</span>
                        <x-brand.logo class="h-8 w-8" />
                    </span>
                    <span class="text-[22px] font-bold text-black md:text-[38px]">CursosEad</span>
                </a>

                <div class="hidden items-center gap-3 md:flex">
                    <a href="{{ route('tutor.dashboard') }}"
                       class="text-sm font-medium text-[#2a2320] transition-colors hover:text-[#f0552a] {{ request()->routeIs('tutor.dashboard') ? 'text-[#f0552a]' : '' }}">
                        {{ __('tutor.nav_dashboard') }}
                    </a>
                    <a href="{{ route('settings.profile') }}"
                       class="inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-200"
                       style="background: linear-gradient(to right, #FD4047, #FFAF35);">
                        {{ __('professor.my_profile') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-full text-[#2a2320] transition-colors hover:bg-black/5 hover:text-[#f0552a]" title="{{ __('Log Out') }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        @include('partials.impersonation-banner')

        <main id="main-content" class="relative min-h-screen bg-[#373737] transition-all duration-300 md:bg-[#373435]">
            <div class="relative z-10">
                {{ $slot }}
            </div>
        </main>

        <div class="relative w-full bg-[#373737] md:bg-[#373435]">
            <img src="/images/lay/background_student_filler.png"
                 alt=""
                 class="h-auto w-full object-cover"
                 style="display: block;">
        </div>

        @fluxScripts
        @livewireScripts
        @include('partials.vlibras-widget')
    </body>
</html>
