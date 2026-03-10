@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#373737] md:bg-[#373435] text-white antialiased">
        {{-- White Header (matching home pattern) --}}
        <header class="relative z-50 bg-white/95 backdrop-blur border-b border-black/5">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 md:px-8">
                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2 font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white">
                        <span class="sr-only">CursosEad</span>
                        <x-brand.logo class="h-8 w-8" />
                    </span>
                    <span class="text-[22px] font-bold text-black off-tracking-[0.2em] md:text-[38px]">CursosEad</span>
                </a>

                {{-- Desktop nav --}}
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('student.dashboard') }}" class="text-sm font-medium text-[#2a2320] hover:text-[#f0552a] transition-colors">
                        meu aprendizado
                    </a>
                    <a href="{{ route('settings.profile') }}" class="inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-200"
                       style="background: linear-gradient(to right, #FD4047, #FFAF35);">
                        meu perfil
                    </a>
                    @livewire('student.notification-bell')
                </div>

                {{-- Mobile hamburger button --}}
                <button type="button"
                    id="student-navbar-toggle"
                    class="inline-flex items-center justify-center rounded-md p-2 text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a] md:hidden"
                    aria-label="Abrir menu"
                    aria-expanded="false"
                >
                    <svg class="h-6 w-6 student-navbar-icon-open" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg class="h-6 w-6 student-navbar-icon-close hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Mobile menu panel --}}
            <div class="md:hidden hidden transition ease-out duration-200" id="student-navbar-menu">
                <nav class="border-t border-black/5 bg-white/98 px-4 py-4 shadow-lg">
                    <div class="flex flex-col gap-1">
                        <a href="{{ route('student.dashboard') }}" class="student-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            Meu aprendizado
                        </a>
                        <a href="{{ route('settings.profile') }}" class="student-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Meu perfil
                        </a>
                        <a href="{{ route('settings.notifications') }}" class="student-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                            Notificações
                        </a>
                        <a href="{{ route('settings.password') }}" class="student-navbar-link flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            Alterar senha
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="student-navbar-link w-full flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a] text-left">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                Sair
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </header>

        {{-- Floating Menu (desktop only - hidden on mobile) --}}
        <x-student.floating-menu />

        <script>
        (function() {
            const toggle = document.getElementById('student-navbar-toggle');
            const menu = document.getElementById('student-navbar-menu');
            const iconOpen = document.querySelector('.student-navbar-icon-open');
            const iconClose = document.querySelector('.student-navbar-icon-close');
            const links = document.querySelectorAll('.student-navbar-link');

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

        {{-- Dark Gray Main Content with Orange Overlay Background --}}
        <main id="main-content" class="bg-[#373737] md:bg-[#373435] min-h-screen relative bg-no-repeat transition-all duration-300"
              style="off-background-image: url('/images/home/overlay_orange_bg.png'); background-position: center right; background-size: contain;">
            <div class="relative z-10">
                {{ $slot }}
            </div>
        </main>

        {{-- Background Filler Image (no footer on logged-in pages) --}}
        <div class="relative w-full bg-[#373737] md:bg-[#373435]">
            <img src="/images/lay/background_student_filler.png" 
                 alt="" 
                 class="w-full h-auto object-cover"
                 style="display: block;">
        </div>

        @fluxScripts
        @livewireScripts
        
        {{-- Fallback to CDN if local route fails (production server issue) --}}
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
