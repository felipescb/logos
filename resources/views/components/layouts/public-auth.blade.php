@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#f8c34f] text-[#2a2320] antialiased flex flex-col min-h-screen">
        @include('partials.home-navbar')

        <main class="bg-[#f8c34f] text-[#2a2320] flex-1 pt-[57px]">
            <div class="mx-auto flex max-w-7xl items-center justify-center px-4 py-12 md:px-8 md:py-16">
                {{ $slot }}
            </div>
        </main>

        @include('partials.home-footer')

        @fluxScripts
        @livewireScripts
        
        {{-- Fallback to CDN if local Livewire route fails (production server issue) --}}
        @if(app()->environment('production'))
        <script>
            // Check if Livewire loaded, if not, load from CDN
            (function() {
                function loadLivewireFromCDN() {
                    if (typeof window.Livewire === 'undefined') {
                        console.warn('Livewire not loaded from local route, trying CDN fallback...');
                        var script = document.createElement('script');
                        script.type = 'text/javascript';
                        script.src = 'https://unpkg.com/livewire@3.6.4/dist/livewire.min.js';
                        script.crossOrigin = 'anonymous';
                        script.onerror = function() {
                            console.error('Failed to load Livewire from CDN. Please configure your server to route /livewire/* through Laravel.');
                        };
                        script.onload = function() {
                            console.log('Livewire loaded successfully from CDN fallback');
                            // Re-initialize Livewire if needed
                            if (window.Livewire && typeof window.Livewire.start === 'function') {
                                window.Livewire.start();
                            }
                        };
                        document.head.appendChild(script);
                    }
                }
                
                // Check immediately
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        setTimeout(loadLivewireFromCDN, 500);
                    });
                } else {
                    setTimeout(loadLivewireFromCDN, 500);
                }
            })();
        </script>
        @endif
    </body>
</html>
