<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php $loadAppJs = false; @endphp
        @include('partials.head')
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        @include('partials.home-navbar')

        <main id="home" class="pt-[57px]">
            @php
                $professors = [
                    [
                        'name' => 'Prof. Adriano Sampaio',
                        'image' => '/images/prof/adriano.png',
                        'expertise_line1' => 'Produção e Gestão Cultural | UFBA / Bahia',
                        'expertise_line2' => '',
                    ],
                    [
                        'name' => 'Profª Lourivânia Soares',
                        'image' => '/images/prof/lourivania.png',
                        'expertise_line1' => 'Politicas Públicas, Cultura, Gênero e Meio Ambiente | UFSB / Bahia',
                        'expertise_line2' => 'Meio Ambiente | UFSB / Bahia',
                    ],
                    [
                        'name' => 'Prof. Fábio Neves',
                        'image' => '/images/prof/fabio.png',
                        'expertise_line1' => 'Comunicação Estratégica e Gestão de Marcas | UFBA / Bahia',
                        'expertise_line2' => 'de Marcas | UFBA / Bahia',
                    ],
                    [
                        'name' => 'Prof. Ronei Souza',
                        'image' => '/images/prof/ronei.png',
                        'expertise_line1' => 'Comunicação, Marca e Cultura | Recôncavo da Bahia',
                        'expertise_line2' => '',
                    ],
                    [
                        'name' => 'Profª Gislene Moreira',
                        'image' => '/images/prof/gislene.png',
                        'expertise_line1' => 'Comunicação, Cultura e Conflitos Socioambientais | Chapada Diamantina',
                        'expertise_line2' => '',
                    ],
                ];
            @endphp
            <section
                class="bg-[#e54a2a] text-white bg-no-repeat"
                style="background-image: url('/images/home/overlay_orange_bg.png'); background-position: center right; min-height: 527px;"
            >
                <div class="mx-auto max-w-7xl px-4 py-12 md:px-8 md:py-16">
                    <div class="space-y-6 mt-8">
                        <h1 class="text-4xl font-bold uppercase leading-10">
                            Formação em Economia Criativa <br /> e Gestão de Projetos Culturais
                        </h1>
                        <p class="text-lg leading-relaxed text-white/90">
                            Um curso voltado para a capacitação de agentes culturais <br /> universitários, articulando teoria e
                            prática no desenvolvimento de <br /> projetos culturais reais conectados aos territórios da Bahia.
                        </p>
                        {{-- Desktop: constrained width + negative margin + yellow wedge --}}
                        <div class="relative hidden md:block ml-[-450px] bg-white px-4 md:px-8 py-4 text-[#2a2320] max-w-[1431px]">
                            <div class="absolute right-[-13px] top-0 h-full w-6 bg-[#f8c34f]" style="clip-path: polygon(0 0, 60% 0, 100% 100%, 40% 100%);"></div>
                            <div class="flex flex-col-reverse md:flex-row-reverse">
                                
                                <!-- APOIO FINANCEIRO -->
                                <div class="off-flex-1">
                                    <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Apoio Financeiro</h3>
                                    <div class="flex flex-wrap items-center gap-6">
                                        <div class="flex w-[153px] h-[50px] items-center justify-center">
                                            <x-logos.partners.governo-bahia  svg/>
                                        </div>
                                        <div class="flex w-[134px] h-[75px]  items-center justify-center">
                                            <x-logos.partners.pnab-aldir-blanc svg />
                                        </div>
                                        <div class="flex w-[163px] h-[86px]  items-center justify-center">
                                            <x-logos.partners.ministerio-cultura-brasil svg />
                                        </div>
                                    </div>
                                </div>
                                <!-- REALIZAÇÃO -->
                                <div class="off-flex-1 mr-[45px]">
                                    <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Realização</h3>
                                    <div class="flex flex-wrap items-center gap-6">
                                        <div class="flex w-[56px] h-[86px] items-center justify-center">
                                            <x-logos.partners.ufba svg />
                                        </div>
                                        <div class="flex w-[158px] h-[66px]  items-center justify-center">
                                            <x-logos.partners.facom svg />
                                        </div>
                                        <div class="flex w-[146px] h-[49px]  items-center justify-center">
                                            <x-logos.partners.logos-cultura svg />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Mobile: full-width box, all logos scale to fit their boxes --}}
                        <div class="block md:hidden relative bg-white py-5 px-4 text-[#2a2320] rounded-lg border border-[#2a2320]/10 shadow-sm w-full home-partner-logos-mobile overflow-visible">
                            <div class="flex flex-col gap-8">
                                <!-- REALIZAÇÃO -->
                                <div>
                                    <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Realização</h3>
                                    <div class="flex flex-wrap items-center justify-center gap-6">
                                        <div class="home-partner-logo-box flex w-[70px] h-[90px] items-center justify-center shrink-0">
                                            <x-logos.partners.ufba />
                                        </div>
                                        <div class="home-partner-logo-box flex w-[120px] h-[60px] items-center justify-center shrink-0">
                                            <x-logos.partners.facom />
                                        </div>
                                        <div class="home-partner-logo-box flex w-[140px] h-[50px] items-center justify-center shrink-0">
                                            <x-logos.partners.logos-cultura />
                                        </div>
                                    </div>
                                </div>
                                <!-- APOIO FINANCEIRO -->
                                <div>
                                    <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Apoio Financeiro</h3>
                                    <div class="flex flex-wrap items-center justify-center gap-6">
                                        <div class="home-partner-logo-box flex w-[140px] h-[50px] items-center justify-center shrink-0">
                                            <x-logos.partners.governo-bahia />
                                        </div>
                                        <div class="home-partner-logo-box flex w-[120px] h-[70px] items-center justify-center shrink-0">
                                            <x-logos.partners.pnab-aldir-blanc />
                                        </div>
                                        <div class="home-partner-logo-box flex w-[160px] h-[50px] items-center justify-center shrink-0">
                                            <x-logos.partners.ministerio-cultura-brasil />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="sobre" class="bg-[#f8c34f] text-[#2a2320] bg-no-repeat sobre-section"
            style="background-image: url('/images/home/rainbow_top.png'), url('/images/home/rainbow_down.png'); background-position: left top, right bottom;"
            >
                <div class="mx-auto max-w-4xl px-4 py-12 text-center md:px-8 md:py-16">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#2a2320]/70">Nosso curso</p>
                    {{-- Subtitle: hidden on mobile --}}
                    <h2 class="hidden md:block mt-4 text-2xl font-bold md:text-3xl">Economia Criativa e Elaboração/Gestão de Projetos Culturais</h2>
                    {{-- Desktop text --}}
                    <p class="hidden md:block mt-4 text-sm leading-relaxed text-[#2a2320]/80">
                        O Curso de Formação em Economia Criativa e Elaboração/Gestão de Projetos  Culturais é uma ação na modalidade EAD, 
                        voltada à capacitação de agentes  culturais universitários residentes em quatro territórios de identidade da Bahia:
                        Metropolitano de Salvador, Recôncavo, Chapada Diamantina e Litoral Sul. Com duração de seis meses e carga horária 
                        total de 200 horas, o curso articula  conteúdos teóricos e atividades práticas, permitindo que os participantes 
                        desenvolvam projetos culturais em diferentes linguagens artísticas. Os projetos  são concebidos, planejados, 
                        captados e executados por meio da Plataforma de  Financiamento Colaborativo Rede Logos, em diálogo com os
                        territórios de origem  dos estudantes. Trata-se de uma iniciativa que visa formar uma rede de agentes 
                        culturais a partir da formação e elaboração de projetos por discentes de IES públicas do Estado da Bahia.
                    </p>
                    {{-- Mobile text: shorter, no title --}}
                    <p class="block md:hidden mt-4 text- leading-relaxed text-[#2a2320]/80 text-center px-10">
                        O curso de Formação em Economia Criativa e Gestão de Projetos Culturais é uma iniciativa EAD com carga horária de 200 horas, voltada à capacitação de agentes culturais universitários de quatro territórios da Bahia. A formação articula teoria e prática, promovendo a elaboração, captação e execução de projetos culturais em diálogo com os territórios de origem dos estudantes, com o objetivo de fortalecer uma rede de agentes culturais das instituições públicas de ensino superior do estado.
                    </p>
                </div>
            </section>

            <!-- Carousel Section -->
            <section class="bg-[#2a2320] min-h-[500px] relative flex items-center py-12">
                <div class="mx-auto max-w-7xl w-full px-4 md:px-8 relative">
                    <div class="relative">
                        <!-- Navigation Arrow Left -->
                        <button id="carousel-prev" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 hidden lg:flex h-12 w-12 items-center justify-center rounded-full bg-[#2a2320] border-2 border-white/20 hover:border-white/40 transition-colors">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        
                        <!-- Carousel Container -->
                        <div id="professors-carousel" class="overflow-hidden touch-pan-y" style="margin: 0 auto;">
                            <div id="professors-track" class="flex gap-6 transition-transform duration-300 ease-in-out">
                                @foreach($professors ?? [] as $professor)
                                <div class="bg-white rounded-2xl shadow-lg flex flex-col flex-shrink-0" style="width: calc(((100% - 96px) / 5) * 0.7); min-width: 320px;">
                                    <div class="flex justify-center pt-10 pb-5">
                                        <img src="{{ $professor['image'] ?? 'https://via.placeholder.com/150x150?text=' . urlencode($professor['name'] ?? 'Professor') }}" 
                                             alt="{{ $professor['name'] ?? 'Professor' }}" 
                                             class="w-64 h-64 rounded-none object-cover">
                                    </div>
                                    <div class="flex justify-center mb-5 px-4">
                                        <div class="bg-[#f8c34f] px-3 py-2 rounded-tl-2xl rounded-br-2xl min-w-[90%] text-center">
                                            <h3 class="text-[#2a2320] font-bold text-normal whitespace-nowrap text-center">{{ $professor['name'] ?? 'Professor' }}</h3>
                                        </div>
                                    </div>
                                    <div class="px-6 pb-8 text-center">
                                        <p class="text-[#2a2320] text-left text-[14px] font-bold">{{ $professor['expertise_line1'] ?? '' }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Navigation Arrow Right -->
                        <button id="carousel-next" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 hidden lg:flex h-12 w-12 items-center justify-center rounded-full bg-[#2a2320] border-2 border-white/20 hover:border-white/40 transition-colors">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </section>
            
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const track = document.getElementById('professors-track');
                    const carousel = document.getElementById('professors-carousel');
                    const prevBtn = document.getElementById('carousel-prev');
                    const nextBtn = document.getElementById('carousel-next');
                    
                    if (!track || !carousel || !prevBtn || !nextBtn) return;
                    
                    const gap = 24; // gap-6 = 1.5rem = 24px
                    let maxVisibleCards = 3;
                    let currentIndex = 0;
                    const cards = track.children;
                    const totalCards = cards.length;
                    
                    if (totalCards === 0) return;
                    
                    // Set container width and visible cards count (responsive for mobile)
                    function setContainerWidth() {
                        const firstCard = cards[0];
                        if (!firstCard) return;
                        const availableWidth = carousel.parentElement?.offsetWidth ?? window.innerWidth - 32;
                        const cardMinWidth = 320;
                        maxVisibleCards = Math.max(1, Math.min(3, Math.floor((availableWidth + gap) / (cardMinWidth + gap))));
                        const cardWidth = firstCard.offsetWidth;
                        carousel.style.maxWidth = `${maxVisibleCards * (cardWidth + gap) - gap}px`;
                        currentIndex = Math.min(currentIndex, Math.max(0, totalCards - maxVisibleCards));
                    }
                    
                    function updateCarousel() {
                        const firstCard = cards[0];
                        const cardWidth = firstCard.offsetWidth;
                        const translateX = -currentIndex * (cardWidth + gap);
                        track.style.transform = `translateX(${translateX}px)`;
                    }
                    
                    function goPrev() {
                        if (currentIndex <= 0) {
                            currentIndex = totalCards - maxVisibleCards;
                        } else {
                            currentIndex = Math.max(0, currentIndex - 1);
                        }
                        updateCarousel();
                    }
                    
                    function goNext() {
                        if (currentIndex >= totalCards - maxVisibleCards) {
                            currentIndex = 0;
                        } else {
                            currentIndex = Math.min(totalCards - maxVisibleCards, currentIndex + 1);
                        }
                        updateCarousel();
                    }
                    
                    prevBtn.addEventListener('click', goPrev);
                    nextBtn.addEventListener('click', goNext);
                    
                    // Touch/swipe support for mobile
                    let touchStartX = 0;
                    let touchStartY = 0;
                    let touchEndX = 0;
                    const swipeThreshold = 50;
                    
                    carousel.addEventListener('touchstart', (e) => {
                        touchStartX = e.touches[0].screenX;
                        touchStartY = e.touches[0].screenY;
                    }, { passive: true });
                    
                    carousel.addEventListener('touchend', (e) => {
                        touchEndX = e.changedTouches[0].screenX;
                        const diff = touchStartX - touchEndX;
                        if (Math.abs(diff) > swipeThreshold) {
                            if (diff > 0) goNext();
                            else goPrev();
                        }
                    }, { passive: true });
                    
                    // Prevent vertical scroll when swiping horizontally
                    carousel.addEventListener('touchmove', (e) => {
                        const deltaX = Math.abs(e.touches[0].screenX - touchStartX);
                        const deltaY = Math.abs(e.touches[0].screenY - touchStartY);
                        if (deltaX > deltaY && deltaX > 10) {
                            e.preventDefault();
                        }
                    }, { passive: false });
                    
                    // Initial setup
                    setContainerWidth();
                    updateCarousel();
                    
                    // Handle window resize
                    let resizeTimeout;
                    window.addEventListener('resize', () => {
                        clearTimeout(resizeTimeout);
                        resizeTimeout = setTimeout(() => {
                            setContainerWidth();
                            updateCarousel();
                        }, 250);
                    });
                });
            </script>

            <!-- Enrollment Form Section -->
            <section
                class="bg-[#e54a2a] text-white relative overflow-hidden"
                style="background-image: url('/images/home/overlay_side.png'), url('/images/home/overlay_orange_bg.png'); 
                background-position: left center, right center; background-repeat: no-repeat, no-repeat; background-size: 70%, auto; min-height: 50px;"
            >
                <div class="mx-auto max-w-7xl px-4 py-12 md:px-8 md:py-16">
                    <h2 class="text-center text-3xl font-bold uppercase mb-8">Formulário de Inscrição</h2>
                    <div class="flex justify-center">
                        <div class="relative w-full max-w-xl bg-white rounded-tl-2xl rounded-br-2xl p-8 shadow-xl border-t-[6px] border-r-[6px] border-[#e54a2a] overflow-hidden"
                             style="border-top-right-radius: 0; border-bottom-left-radius: 0;"
                        >
                            <div class="absolute top-0 right-0 w-[60px] h-full bg-no-repeat bg-right-top opacity-100" 
                                 style="background-image: url('/images/home/rainbow_top.png'); background-size: 60px auto; transform: scaleX(-1); z-index: 1;"
                            ></div>
                            <h3 class="text-[#2a2320] text-2xl font-bold uppercase text-left mb-8 leading-tight relative z-10">
                                Formação em Economia Criativa e<br />Gestão de Projetos Culturais
                            </h3>
                            <button class="w-auto bg-gradient-to-r from-[#e54a2a] to-[#f8c34f] text-white font-bold py-3 px-3 rounded-xl hover:opacity-90 transition-opacity uppercase text-sm relative z-10">
                                Inscrições
                            </button>
                        </div>
                    </div>
                </div>
            </section>  

            <section id="vantagens" class="bg-[#f8c34f] text-[#2a2320] bg-no-repeat min-h-[450px]"
            style="background-image: url('/images/home/rainbow_top.png'), url('/images/home/rainbow_down.png'); background-position: left top, right bottom;"
            >
                <div class="mx-auto max-w-7xl px-4 py-12 md:px-8 md:py-16">
                    <h2 class="text-center text-2xl font-bold uppercase md:text-3xl text-[#2a2320] mb-12">Vantagens</h2>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-8 md:gap-10 justify-items-center">
                        {{-- GRATIS 100% --}}
                        <div class="flex flex-col items-center text-center w-full max-w-[180px]">
                            <div class="w-28 h-28 md:w-32 md:h-32 mb-3 flex items-center justify-center rounded-full bg-[#2a2320] text-white text-sm font-bold uppercase leading-tight px-2 shrink-0">
                                Gratis 100%
                            </div>
                            <span class="text-sm font-medium text-[#2a2320]">Gratis 100%</span>
                        </div>
                        {{-- 100% online --}}
                        <div class="flex flex-col items-center text-center w-full max-w-[180px]">
                            <div class="w-28 h-28 md:w-32 md:h-32 mb-3 flex items-center justify-center text-[#2a2320] shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-full h-full">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-[#2a2320]">100% online</span>
                        </div>
                        {{-- Corpo docente qualificado --}}
                        <div class="flex flex-col items-center text-center w-full max-w-[180px]">
                            <div class="w-28 h-28 md:w-32 md:h-32 mb-3 flex items-center justify-center text-[#2a2320] shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-full h-full">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-[#2a2320]">Corpo docente qualificado</span>
                        </div>
                        {{-- Fortalecimento do currículo --}}
                        <div class="flex flex-col items-center text-center w-full max-w-[180px]">
                            <div class="w-28 h-28 md:w-32 md:h-32 mb-3 flex items-center justify-center text-[#2a2320] shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-full h-full">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.926.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.452 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-[#2a2320]">Fortalecimento do currículo acadêmico e profissional</span>
                        </div>
                        {{-- Acesso em todos os dispositivos --}}
                        <div class="flex flex-col items-center text-center w-full max-w-[180px]">
                            <div class="w-28 h-28 md:w-32 md:h-32 mb-3 flex items-center justify-center text-[#2a2320] shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-full h-full">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-[#2a2320]">Acesso em todos os dispositivos</span>
                        </div>
                    </div>
                </div>
            </section>

            
        </main>

        @include('partials.home-footer')
        @include('partials.vlibras-widget')
    </body>
</html>
