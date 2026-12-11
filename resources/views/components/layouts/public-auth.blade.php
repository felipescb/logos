@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#f8c34f] text-[#2a2320] antialiased flex flex-col min-h-screen">
        @include('partials.gtm-body')
        @include('partials.home-navbar')

        <main class="bg-[#f8c34f] text-[#2a2320] flex-1 pt-[57px]">
            <div class="mx-auto flex max-w-7xl items-center justify-center px-4 py-12 md:px-8 md:py-16">
                {{ $slot }}
            </div>
        </main>

        @include('partials.home-footer')

        @fluxScripts
        @livewireScripts
    </body>
</html>
