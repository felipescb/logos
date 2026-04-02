<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php $loadAppJs = false; @endphp
        @include('partials.head')
        <style>
            .manual-content h1 { font-size: 1.75rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; scroll-margin-top: 80px; }
            .manual-content h1:first-child { margin-top: 0; }
            .manual-content h2 { font-size: 1.35rem; font-weight: 600; margin-top: 1.75rem; margin-bottom: 0.75rem; scroll-margin-top: 80px; }
            .manual-content h3 { font-size: 1.15rem; font-weight: 600; margin-top: 1.25rem; margin-bottom: 0.5rem; scroll-margin-top: 80px; }
            .manual-content h4 { font-size: 1rem; font-weight: 600; margin-top: 1rem; margin-bottom: 0.5rem; scroll-margin-top: 80px; }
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
            .manual-content blockquote { border-left: 4px solid #f0552a; padding-left: 1rem; margin: 1rem 0; color: #6b7280; }
            .manual-content a { color: #f0552a; text-decoration: underline; }
            .manual-content a:hover { color: #d94a22; }
            .manual-nav a.active { background-color: #fef3e2; color: #f0552a; font-weight: 600; }
        </style>
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        @include('partials.gtm-body')
        @include('partials.home-navbar')

        <main class="pt-[57px]">
            <div class="mx-auto max-w-6xl px-4 py-8 md:px-8 md:py-12">
                <div class="flex flex-col gap-8 lg:flex-row lg:gap-12">
                    {{-- Navegação lateral do manual --}}
                    <aside class="lg:w-56 shrink-0">
                        <nav class="sticky top-20 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Manual</h3>
                            <ul class="space-y-1 text-sm manual-nav">
                                <li>
                                    <a href="{{ route('manual') }}" class="block rounded-md px-3 py-2 hover:bg-gray-100 {{ $currentPage === '' ? 'active' : '' }}">Índice</a>
                                </li>
                                <li>
                                    <a href="{{ route('manual.page', 'estudante') }}" class="block rounded-md px-3 py-2 hover:bg-gray-100 {{ $currentPage === 'estudante' ? 'active' : '' }}">Estudante</a>
                                </li>
                                <li>
                                    <a href="{{ route('manual.page', 'professor') }}" class="block rounded-md px-3 py-2 hover:bg-gray-100 {{ $currentPage === 'professor' ? 'active' : '' }}">Professor</a>
                                </li>
                                <li>
                                    <a href="{{ route('manual.page', 'configuracoes') }}" class="block rounded-md px-3 py-2 hover:bg-gray-100 {{ $currentPage === 'configuracoes' ? 'active' : '' }}">Configurações</a>
                                </li>
                                <li>
                                    <a href="{{ route('manual.page', 'faq') }}" class="block rounded-md px-3 py-2 hover:bg-gray-100 {{ $currentPage === 'faq' ? 'active' : '' }}">Dúvidas Frequentes</a>
                                </li>
                            </ul>
                            <p class="mt-4 border-t border-gray-100 pt-3 text-xs text-gray-500">
                                <a href="{{ route('home') }}" class="hover:text-[#f0552a]">← Voltar ao site</a>
                            </p>
                        </nav>
                    </aside>

                    {{-- Conteúdo --}}
                    <article class="min-w-0 flex-1">
                        <div class="rounded-xl bg-white p-6 shadow-sm md:p-10 manual-content">
                            {!! $content !!}
                        </div>
                    </article>
                </div>
            </div>
        </main>

        @include('partials.home-footer')
        @include('partials.vlibras-widget')

        {{-- Scroll suave para âncoras e âncora na carga da página --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Scroll para âncora ao carregar (ex: /manual/estudante#enviando-tarefas)
                if (window.location.hash) {
                    var target = document.querySelector(window.location.hash);
                    if (target) {
                        setTimeout(function() { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 100);
                    }
                }
                // Scroll suave ao clicar em links âncora na mesma página
                document.querySelectorAll('.manual-content a[href^="#"]').forEach(function(anchor) {
                    anchor.addEventListener('click', function(e) {
                        var targetId = this.getAttribute('href');
                        if (targetId === '#') return;
                        var target = document.querySelector(targetId);
                        if (target) {
                            e.preventDefault();
                            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    });
                });
            });
        </script>
    </body>
</html>
