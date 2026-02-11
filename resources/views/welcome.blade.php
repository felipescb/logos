<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        @include('partials.home-navbar')

        <main id="home">
            <section
                class="bg-[#e54a2a] text-white bg-no-repeat"
                style="background-image: url('/images/home/overlay_orange_bg.png'); background-position: center right; min-height: 527px;"
            >
                <div class="mx-auto max-w-6xl px-4 py-12 md:px-8 md:py-16">
                    <div class="space-y-6 mt-8">
                        <h1 class="text-4xl font-bold uppercase leading-10">
                            Formação em Economia Criativa <br /> e Gestão de Projetos Culturais
                        </h1>
                        <p class="text-lg leading-relaxed text-white/90">
                            Um curso voltado para a capacitação de agentes culturais <br /> universitários, articulando teoria e
                            prática no desenvolvimento de <br /> projetos culturais reais conectados aos territórios da Bahia.
                        </p>
                        <div class="relative -ml-4 md:-ml-8 bg-white px-4 md:px-8 py-4 text-[#2a2320]">
                            <div class="absolute -right-6 top-0 h-full w-6 bg-[#f8c34f]" style="clip-path: polygon(0 0, 100% 50%, 0 100%);"></div>
                            <div class="flex flex-col md:flex-row">
                                <!-- REALIZAÇÃO -->
                                <div class="flex-1">
                                    <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Realização</h3>
                                    <div class="flex flex-wrap items-center gap-6 md:gap-8">
                                        <div class="flex w-[35px] h-[54px] items-center justify-center">
                                            <x-logos.partners.ufba />
                                        </div>
                                        <div class="flex w-[96px] h-[41px]  items-center justify-center">
                                            <x-logos.partners.facom />
                                        </div>
                                        <div class="flex w-[91px] h-[30px]  items-center justify-center">
                                            <x-logos.partners.logos-cultura />
                                        </div>
                                    </div>
                                </div>
                                <!-- APOIO FINANCEIRO -->
                                <div class="flex-1">
                                    <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Apoio Financeiro</h3>
                                    <div class="flex flex-wrap items-center gap-6 md:gap-8">
                                        <div class="flex w-[133px] h-[47px]  items-center justify-center">
                                            <x-logos.partners.pnab-aldir-blanc />
                                        </div>
                                        <div class="flex w-[102px] h-[80px]  items-center justify-center">
                                            <x-logos.partners.ministerio-cultura-brasil />
                                        </div>
                                        <div class="flex w-[191px] h-[62px] items-center justify-center">
                                            <x-logos.partners.governo-bahia />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                </div>
                            </div>
            </section>

            <section id="sobre" class="bg-[#f8c34f] text-[#2a2320] bg-no-repeat"
            style="background-image: url('/images/home/rainbow_top.png'), url('/images/home/rainbow_down.png'); background-position: left top, right bottom;"
            >
                <div class="mx-auto max-w-4xl px-4 py-12 text-center md:px-8 md:py-16">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#2a2320]/70">Nosso curso</p>
                    <h2 class="mt-4 text-2xl font-bold md:text-3xl">Economia Criativa e Elaboração/Gestão de Projetos Culturais</h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#2a2320]/80">
                        O Curso de Formação em Economia Criativa e Elaboração/Gestão de Projetos  Culturais é uma ação na modalidade EAD, 
                        voltada à capacitação de agentes  culturais universitários residentes em quatro territórios de identidade da Bahia:
                        Metropolitano de Salvador, Recôncavo, Chapada Diamantina e Litoral Sul. Com duração de seis meses e carga horária 
                        total de 200 horas, o curso articula  conteúdos teóricos e atividades práticas, permitindo que os participantes 
                        desenvolvam projetos culturais em diferentes linguagens artísticas. Os projetos  são concebidos, planejados, 
                        captados e executados por meio da Plataforma de  Financiamento Colaborativo Rede Logos, em diálogo com os
                        territórios de origem  dos estudantes. Trata-se de uma iniciativa que visa formar uma rede de agentes 
                        culturais a partir da formação e elaboração de projetos por discentes de IES públicas do Estado da Bahia.
                    </p>
                </div>
            </section>

            <!-- Carousel Section -->
            <section class="bg-[#2a2320] min-h-[500px] relative flex items-center">
                <div class="mx-auto max-w-6xl w-full px-4 py-12 md:px-8 md:py-16 relative">
                    <!-- Carousel content placeholder -->
                    <div class="w-full h-[400px] bg-[#2a2320]">
                        <!-- Carousel items would go here -->
                        </div>
                    <!-- Navigation arrow -->
                    <div class="absolute right-8 top-1/2 -translate-y-1/2">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-[#2a2320] border-2 border-white/20 hover:border-white/40 transition-colors">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Enrollment Form Section -->
            <section
                class="bg-[#e54a2a] text-white bg-no-repeat relative overflow-hidden"
                style="background-image: url('/images/home/overlay_orange_bg.png'); background-position: center right; min-height: 400px;"
            >
                <div class="mx-auto max-w-6xl px-4 py-12 md:px-8 md:py-16">
                    <h2 class="text-center text-3xl font-bold uppercase mb-8">Formulário de Inscrição</h2>
                    <div class="flex justify-center">
                        <div class="w-full max-w-md bg-white rounded-2xl p-6 shadow-xl">
                            <h3 class="text-[#2a2320] text-xl font-bold uppercase text-center mb-6">
                                Formação em Economia Criativa e Gestão de Projetos Culturais
                            </h3>
                            <button class="w-full bg-[#e54a2a] text-white font-semibold py-3 px-6 rounded-lg hover:bg-[#d43e20] transition-colors uppercase">
                                Inscrições
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section id="yelllow" class="bg-[#f8c34f] text-[#2a2320] bg-no-repeat min-h-[450px]"
            style="background-image: url('/images/home/rainbow_top.png'), url('/images/home/rainbow_down.png'); background-position: left top, right bottom;"
            >
                <div class="mx-auto max-w-4xl px-4 py-12 text-center md:px-8 md:py-16">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#2a2320]/70"></p>
                    <h2 class="mt-4 text-2xl font-bold md:text-3xl"></h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#2a2320]/80">
                    </p>
                </div>
            </section>

            
        </main>

        @include('partials.home-footer')
    </body>
</html>
