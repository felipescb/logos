<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php $loadAppJs = false; @endphp
        @include('partials.head')
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        @include('partials.gtm-body')
        @include('partials.home-navbar')

        <main class="pt-[57px]">
            <section
                class="bg-[#f8c34f] text-[#2a2320] bg-no-repeat"
                style="background-image: url('/images/home/rainbow_down.png'); background-position: right bottom;"
            >
                <div class="mx-auto max-w-4xl px-4 py-16 text-center md:px-8 md:py-20">
                    {{-- <h1 class="text-3xl font-bold uppercase tracking-wide md:text-4xl">Propósito</h1> --}}
                    <x-brand.logo class="mx-auto h-32 w-32" />
                    <p class="mt-6 text-base leading-relaxed md:text-lg">
                        A Plataforma Rede Logos contempla a oferta de cursos gratuitos 
                        na modalidade Educação a Distância (EAD), voltados às áreas de 
                        comunicação e cultura. Trata-se de um ambiente de formação
                        que reúne diferentes públicos e estabelece articulações com
                        universidades, coletivos, instituições de ensino e organizações
                        atuantes no campo cultural, compondo um espaço diverso de
                        circulação de saberes e práticas.

                    </p>

                    <p class="mt-6 text-base leading-relaxed md:text-lg">
                        Os cursos são estruturados a partir de uma abordagem formativa
                        que toma a prática como eixo central do processo de aprendizagem.
                        Por meio de métodos e técnicas orientadas pelo "aprender fazendo",
                        os participantes desenvolvem projetos ao longo do percurso formativo, 
                        passando por etapas como concepção, planejamento e execução. 
                        Esse desenho pedagógico articula dimensões conceituais e 
                        operacionais, situando o aprendizado em experiências concretas 
                        vinculadas aos contextos de atuação dos participantes.
                    </p>
                </div>
            </section>
        </main>

        @include('partials.home-footer')
        @include('partials.vlibras-widget')
    </body>
</html>
