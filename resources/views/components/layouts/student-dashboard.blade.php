@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#2a2320] text-white antialiased">
        {{-- White Header (matching home pattern) --}}
        <header class="relative z-50 bg-white/95 backdrop-blur border-b border-black/5">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 md:px-8">
                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2 font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white">
                        <span class="sr-only">CursosEad</span>
                        <x-brand.logo class="h-8 w-8" />
                    </span>
                    <span class="text-[38px] font-bold text-black off-tracking-[0.2em]">CursosEad</span>
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('student.dashboard') }}" class="text-sm font-medium text-[#2a2320] hover:text-[#f0552a] transition-colors">
                        meu aprendizado
                    </a>
                    <a href="{{ route('settings.profile') }}" class="inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-200"
                       style="background: linear-gradient(to right, #FD4047, #FFAF35);">
                        meu perfil
                    </a>
                    @livewire('student.notification-bell')
                </div>
            </div>
        </header>

        {{-- Floating Menu --}}
        <x-student.floating-menu />

        {{-- Dark Gray Main Content with Orange Overlay Background --}}
        <main id="main-content" class="bg-[#2a2320] min-h-screen relative bg-no-repeat transition-all duration-300"
              style="off-background-image: url('/images/home/overlay_orange_bg.png'); background-position: center right; background-size: contain;">
            <div class="relative z-10">
                {{ $slot }}
            </div>
        </main>

        {{-- Background Filler Image Before Footer --}}
        <div class="relative w-full bg-[#2a2320]">
            <img src="/images/lay/background_student_filler.png" 
                 alt="" 
                 class="w-full h-auto object-cover"
                 style="display: block;">
        </div>

        {{-- Orange Footer --}}
        @include('partials.home-footer')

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
