<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        @include('partials.home-navbar')

        <main
            class="bg-[#f8c34f] text-[#2a2320] bg-no-repeat"
            style="background-image: url('/images/home/rainbow_down.png'); background-position: right bottom;"
        >
            <div class="mx-auto flex min-h-[640px] max-w-6xl items-center justify-center px-4 py-16 md:px-8 md:py-20">
                {{ $slot }}
            </div>
        </main>

        @include('partials.home-footer')
    </body>
</html>
