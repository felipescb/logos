<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php $loadAppJs = false; @endphp
        @include('partials.head')
        <style>
            .manual-content h1 { font-size: 1.75rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; }
            .manual-content h1:first-child { margin-top: 0; }
            .manual-content h2 { font-size: 1.35rem; font-weight: 600; margin-top: 1.75rem; margin-bottom: 0.75rem; }
            .manual-content h3 { font-size: 1.15rem; font-weight: 600; margin-top: 1.25rem; margin-bottom: 0.5rem; }
            .manual-content p { margin-bottom: 1rem; line-height: 1.6; }
            .manual-content ul, .manual-content ol { margin-bottom: 1rem; padding-left: 1.5rem; }
            .manual-content li { margin-bottom: 0.25rem; }
            .manual-content table { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
            .manual-content th, .manual-content td { border: 1px solid #e5e7eb; padding: 0.5rem 0.75rem; text-align: left; }
            .manual-content th { background-color: #f3f4f6; font-weight: 600; }
            .manual-content tr:nth-child(even) { background-color: #f9fafb; }
            .manual-content hr { border: none; border-top: 1px solid #e5e7eb; margin: 2rem 0; }
            .manual-content strong { font-weight: 600; }
            .manual-content code { background-color: #f3f4f6; padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-size: 0.875em; }
        </style>
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        @include('partials.gtm-body')
        @include('partials.home-navbar')

        <main class="pt-[57px]">
            <div class="mx-auto max-w-4xl px-4 py-12 md:px-8 md:py-16">
                <div class="rounded-xl bg-white p-6 shadow-sm md:p-10 manual-content">
                    {!! $content !!}
                </div>
                <p class="mt-6 text-center text-sm text-gray-500">
                    <a href="{{ route('home') }}" class="hover:text-[#f0552a]">← Voltar ao início</a>
                </p>
            </div>
        </main>

        @include('partials.home-footer')
        @include('partials.vlibras-widget')
    </body>
</html>
