@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#373737] md:bg-[#373435] text-white antialiased">
        @include('partials.gtm-body')
        <header class="relative z-50 bg-white/95 backdrop-blur border-b border-black/5">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 md:px-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white">
                        <span class="sr-only">CursosEad</span>
                        <x-brand.logo class="h-8 w-8" />
                    </span>
                    <span class="text-[22px] font-bold text-black md:text-[38px]">CursosEad</span>
                </a>

                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-[#2a2320] hover:text-[#f0552a] transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-[#f0552a]' : '' }}">
                        Painel principal
                    </a>
                    <a href="{{ route('admin.users') }}" class="text-sm font-medium text-[#2a2320] hover:text-[#f0552a] transition-colors {{ request()->routeIs('admin.users') ? 'text-[#f0552a]' : '' }}">
                        {{ __('admin.user_filters') }}
                    </a>
                    <a href="{{ route('admin.courses') }}" class="text-sm font-medium text-[#2a2320] hover:text-[#f0552a] transition-colors {{ request()->routeIs('admin.courses') ? 'text-[#f0552a]' : '' }}">
                        {{ __('admin.course_management') }}
                    </a>
                    <a href="{{ route('settings.profile') }}" class="inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-200"
                       style="background: linear-gradient(to right, #FD4047, #FFAF35);">
                        Meu perfil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-full text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a] transition-colors" title="{{ __('Log Out') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        </button>
                    </form>
                </div>

                <button type="button"
                    id="admin-navbar-toggle"
                    class="inline-flex items-center justify-center rounded-md p-2 text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a] md:hidden"
                    aria-label="Abrir menu"
                    aria-expanded="false"
                >
                    <svg class="h-6 w-6 admin-navbar-icon-open" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg class="h-6 w-6 admin-navbar-icon-close hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="md:hidden hidden transition ease-out duration-200" id="admin-navbar-menu">
                <nav class="border-t border-black/5 bg-white/98 px-4 py-4 shadow-lg">
                    <div class="flex flex-col gap-1">
                        <a href="{{ route('admin.dashboard') }}" class="admin-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            {{ __('ui.navigation.administration') }}
                        </a>
                        <a href="{{ route('admin.users') }}" class="admin-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            {{ __('admin.user_filters') }}
                        </a>
                        <a href="{{ route('admin.courses') }}" class="admin-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            {{ __('admin.course_management') }}
                        </a>
                        <a href="{{ route('settings.profile') }}" class="admin-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Meu perfil
                        </a>
                        <a href="{{ route('settings.password') }}" class="admin-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            Alterar senha
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="admin-navbar-link w-full flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a] text-left">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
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
            const toggle = document.getElementById('admin-navbar-toggle');
            const menu = document.getElementById('admin-navbar-menu');
            const iconOpen = document.querySelector('.admin-navbar-icon-open');
            const iconClose = document.querySelector('.admin-navbar-icon-close');
            const links = document.querySelectorAll('.admin-navbar-link');

            if (!toggle || !menu) return;

            function openMenu() {
                menu.classList.remove('hidden');
                if (iconOpen) iconOpen.classList.add('hidden');
                if (iconClose) iconClose.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            }

            function closeMenu() {
                menu.classList.add('hidden');
                if (iconOpen) iconOpen.classList.remove('hidden');
                if (iconClose) iconClose.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            }

            function toggleMenu() {
                const isOpen = !menu.classList.contains('hidden');
                if (isOpen) closeMenu();
                else openMenu();
            }

            toggle.addEventListener('click', toggleMenu);

            links.forEach(function(link) {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeMenu();
            });

            document.addEventListener('click', function(e) {
                if (!menu.classList.contains('hidden') && !toggle.contains(e.target) && !menu.contains(e.target)) {
                    closeMenu();
                }
            });
        })();
        </script>

        <main id="main-content" class="bg-[#373737] md:bg-[#373435] min-h-screen relative bg-no-repeat transition-all duration-300">
            <div class="relative z-10">
                {{ $slot }}
            </div>
        </main>

        <div class="relative w-full bg-[#373737] md:bg-[#373435]">
            <img src="/images/lay/background_student_filler.png" 
                 alt="" 
                 class="w-full h-auto object-cover"
                 style="display: block;">
        </div>

        @fluxScripts
        @livewireScripts
        
        @if(app()->environment('production'))
        <script>
            (function() {
                function loadLivewireFromCDN() {
                    if (typeof window.Livewire === 'undefined') {
                        console.warn('Livewire not loaded from local route, trying CDN fallback...');
                        var script = document.createElement('script');
                        script.type = 'text/javascript';
                        script.src = 'https://unpkg.com/livewire@3.6.4/dist/livewire.min.js';
                        script.crossOrigin = 'anonymous';
                        script.onerror = function() {
                            console.error('Failed to load Livewire from CDN. Please check server configuration.');
                        };
                        script.onload = function() {
                            console.log('Livewire loaded successfully from CDN fallback');
                            if (window.Livewire && typeof window.Livewire.start === 'function') {
                                window.Livewire.start();
                            }
                        };
                        document.head.appendChild(script);
                    }
                }
                
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        setTimeout(loadLivewireFromCDN, 1000);
                    });
                } else {
                    setTimeout(loadLivewireFromCDN, 1000);
                }
            })();
        </script>
        @endif
        @include('partials.vlibras-widget')
    </body>
</html>
