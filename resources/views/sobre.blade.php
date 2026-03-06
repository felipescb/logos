<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php $loadAppJs = false; @endphp
        @include('partials.head')
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        @include('partials.home-navbar')

        <main class="pt-[57px]">
            <section
                class="bg-[#f8c34f] text-[#2a2320] bg-no-repeat"
                style="background-image: url('/images/home/rainbow_down.png'); background-position: right bottom;"
            >
                <div class="mx-auto max-w-4xl px-4 py-16 text-center md:px-8 md:py-20">
                    <h1 class="text-3xl font-bold uppercase tracking-wide md:text-4xl">Propósito</h1>

                    <p class="mt-6 text-base leading-relaxed md:text-lg">
                        O site tem como foco a oferta de cursos na modalidade EAD, voltados às áreas de comunicação e cultura,
                        articulados à Plataforma de Financiamento Colaborativo Rede Logos. A proposta nasce do interesse em
                        democratizar o acesso à formação qualificada, integrando diferentes públicos e promovendo parcerias
                        com universidades, coletivos, instituições de ensino e organizações que atuam no campo cultural.
                    </p>

                    <p class="mt-6 text-base leading-relaxed md:text-lg">
                        Os cursos são pensados a partir de uma abordagem formativa que valoriza a experiência prática como eixo
                        central do processo de aprendizagem. Por meio da metodologia do aprender fazendo, os estudantes são
                        estimulados a desenvolver projetos reais, desde a concepção da ideia até o planejamento, captação e
                        execução, sempre em diálogo com seus territórios de atuação e contextos socioculturais.
                    </p>

                    <p class="mt-6 text-base leading-relaxed md:text-lg">
                        Dessa forma, a plataforma busca articular teoria e prática de maneira consistente, incentivando uma
                        formação crítica e aplicada, que considera não apenas os aspectos conceituais, mas também a viabilidade
                        técnica, operacional e financeira das propostas. O site se consolida, assim, como um espaço de formação,
                        experimentação e fortalecimento de iniciativas no campo da comunicação e da cultura, contribuindo para
                        o desenvolvimento de projetos sustentáveis e socialmente engajados.
                    </p>
                </div>
            </section>
        </main>

        @include('partials.home-footer')
        @include('partials.vlibras-widget')
    </body>
</html>
