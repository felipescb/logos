@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#373737] md:bg-[#373435] text-white antialiased">
        @include('partials.gtm-body')
        {{-- White header — same pattern as student-dashboard & admin-dashboard --}}
        <header class="relative z-50 border-b border-black/5 bg-white/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 md:px-8">
                <a href="{{ route('professor.dashboard') }}" class="flex items-center gap-2 font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white">
                        <span class="sr-only">{{ config('app.name') }}</span>
                        <x-brand.logo class="h-8 w-8" />
                    </span>
                    <span class="text-[22px] font-bold text-black md:text-[38px]">CursosEad</span>
                </a>

                <div class="hidden items-center gap-3 md:flex">
                    <a href="{{ route('professor.submissions-to-correct') }}"
                       class="text-sm font-medium text-[#2a2320] transition-colors hover:text-[#f0552a] {{ request()->routeIs('professor.submissions-to-correct') ? 'text-[#f0552a]' : '' }}">
                        {{ __('professor.nav_submissions') }}
                    </a>
                    <a href="{{ route('professor.submission-history') }}"
                       class="text-sm font-medium text-[#2a2320] transition-colors hover:text-[#f0552a] {{ request()->routeIs('professor.submission-history') ? 'text-[#f0552a]' : '' }}">
                        {{ __('professor.nav_history') }}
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

                <button type="button"
                    id="professor-navbar-toggle"
                    class="inline-flex items-center justify-center rounded-md p-2 text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a] md:hidden"
                    aria-label="{{ __('ui.navigation.toggle_navigation') }}"
                    aria-expanded="false"
                >
                    <svg class="professor-navbar-icon-open h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg class="professor-navbar-icon-close hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div id="professor-navbar-menu" class="hidden transition duration-200 ease-out md:hidden">
                <nav class="border-t border-black/5 bg-white/98 px-4 py-4 shadow-lg">
                    <div class="flex flex-col gap-1">
                        <a href="{{ route('professor.submissions-to-correct') }}" class="professor-navbar-link rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            {{ __('professor.nav_submissions') }}
                        </a>
                        <a href="{{ route('professor.submission-history') }}" class="professor-navbar-link rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            {{ __('professor.nav_history') }}
                        </a>
                        <a href="{{ route('settings.profile') }}" class="professor-navbar-link rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            {{ __('professor.my_profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="professor-navbar-link w-full rounded-md px-3 py-2.5 text-left text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </header>

        @include('partials.impersonation-banner')

        <script>
        (function() {
            const toggle = document.getElementById('professor-navbar-toggle');
            const menu = document.getElementById('professor-navbar-menu');
            const iconOpen = document.querySelector('.professor-navbar-icon-open');
            const iconClose = document.querySelector('.professor-navbar-icon-close');
            const links = document.querySelectorAll('.professor-navbar-link');
            if (!toggle || !menu) return;
            function openMenu() {
                menu.classList.remove('hidden');
                iconOpen?.classList.add('hidden');
                iconClose?.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            }
            function closeMenu() {
                menu.classList.add('hidden');
                iconOpen?.classList.remove('hidden');
                iconClose?.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            }
            toggle.addEventListener('click', function() {
                menu.classList.contains('hidden') ? openMenu() : closeMenu();
            });
            links.forEach(function(link) { link.addEventListener('click', closeMenu); });
            document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeMenu(); });
            document.addEventListener('click', function(e) {
                if (!menu.classList.contains('hidden') && !toggle.contains(e.target) && !menu.contains(e.target)) {
                    closeMenu();
                }
            });
        })();
        </script>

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

        @if(app()->environment('production'))
        <script>
            (function() {
                function loadLivewireFromCDN() {
                    if (typeof window.Livewire === 'undefined') {
                        var script = document.createElement('script');
                        script.src = 'https://unpkg.com/livewire@3.6.4/dist/livewire.min.js';
                        script.crossOrigin = 'anonymous';
                        script.onload = function() {
                            if (window.Livewire && typeof window.Livewire.start === 'function') window.Livewire.start();
                        };
                        document.head.appendChild(script);
                    }
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() { setTimeout(loadLivewireFromCDN, 1000); });
                } else {
                    setTimeout(loadLivewireFromCDN, 1000);
                }
            })();
        </script>
        @endif
        @include('partials.vlibras-widget')
    </body>
</html>
