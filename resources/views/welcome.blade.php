<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-black/5">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 md:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-[#f0552a] text-white">L</span>
                    <span class="text-sm uppercase tracking-[0.2em]">Logos</span>
                </a>

                <nav class="hidden items-center gap-6 text-sm font-medium md:flex">
                    <a href="#home" class="hover:text-[#f0552a]">Home</a>
                    <a href="#sobre" class="hover:text-[#f0552a]">Sobre</a>
                    <a href="#curso" class="hover:text-[#f0552a]">Curso</a>
                    <a href="#contato" class="hover:text-[#f0552a]">Contato</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="hidden text-sm font-semibold text-[#2a2320] hover:text-[#f0552a] md:inline">
                        Entrar
                    </a>
                    <a href="#curso" class="inline-flex items-center rounded-full bg-[#f0552a] px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white shadow-sm">
                        Comece aqui
                    </a>
                </div>
            </div>
        </header>

        <main id="home">
            <section class="bg-[#e54a2a] text-white">
                <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 md:grid-cols-[1.1fr_0.9fr] md:px-8 md:py-16">
                    <div class="space-y-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">Formação</p>
                        <h1 class="text-3xl font-bold leading-tight md:text-4xl">
                            Formação em Economia Criativa e Gestão de Projetos Culturais
                        </h1>
                        <p class="text-sm leading-relaxed text-white/90">
                            Um curso voltado para a capacitação de agentes culturais universitários, articulando teoria e
                            prática no desenvolvimento de projetos culturais reais conectados aos territórios da Bahia.
                        </p>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="flex h-10 w-24 items-center justify-center rounded bg-white/20 text-xs font-semibold uppercase">
                                Logo 1
                            </div>
                            <div class="flex h-10 w-24 items-center justify-center rounded bg-white/20 text-xs font-semibold uppercase">
                                Logo 2
                            </div>
                            <div class="flex h-10 w-24 items-center justify-center rounded bg-white/20 text-xs font-semibold uppercase">
                                Logo 3
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="aspect-[4/3] w-full rounded-2xl border border-white/30 bg-white/10">
                            <div class="flex h-full items-center justify-center text-xs uppercase tracking-[0.2em] text-white/70">
                                Imagem de destaque
                            </div>
                        </div>
                        <div class="absolute -bottom-6 -left-6 hidden h-16 w-16 rounded-full bg-[#f8c34f] md:block"></div>
                    </div>
                </div>
            </section>

            <section id="sobre" class="bg-[#f8c34f] text-[#2a2320]">
                <div class="mx-auto max-w-4xl px-4 py-12 text-center md:px-8 md:py-16">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#2a2320]/70">Nosso curso</p>
                    <h2 class="mt-4 text-2xl font-bold md:text-3xl">Economia Criativa e Elaboração/Gestão de Projetos Culturais</h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#2a2320]/80">
                        O curso reúne participantes de quatro territórios da Bahia com conteúdos teóricos e atividades
                        práticas, permitindo que os estudantes desenvolvam projetos culturais conectados às identidades
                        dos seus territórios de origem.
                    </p>
                </div>
            </section>

            <section id="curso" class="bg-[#2f2a2a] text-white">
                <div class="mx-auto max-w-6xl px-4 py-12 md:px-8 md:py-16">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold md:text-3xl">Nossos professores</h2>
                        <div class="hidden items-center gap-2 md:flex">
                            <button class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30">
                                <span class="text-xl">&larr;</span>
                            </button>
                            <button class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30">
                                <span class="text-xl">&rarr;</span>
                            </button>
                        </div>
                    </div>

                    <div class="mt-8 grid gap-6 md:grid-cols-3">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="aspect-[4/3] rounded-xl bg-white/10">
                                <div class="flex h-full items-center justify-center text-xs uppercase tracking-[0.2em] text-white/60">
                                    Foto
                                </div>
                            </div>
                            <p class="mt-4 text-sm font-semibold">Professora Nome</p>
                            <p class="mt-2 text-xs text-white/70">Especialidade e território de atuação</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="aspect-[4/3] rounded-xl bg-white/10">
                                <div class="flex h-full items-center justify-center text-xs uppercase tracking-[0.2em] text-white/60">
                                    Foto
                                </div>
                            </div>
                            <p class="mt-4 text-sm font-semibold">Professor Nome</p>
                            <p class="mt-2 text-xs text-white/70">Especialidade e território de atuação</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="aspect-[4/3] rounded-xl bg-white/10">
                                <div class="flex h-full items-center justify-center text-xs uppercase tracking-[0.2em] text-white/60">
                                    Foto
                                </div>
                            </div>
                            <p class="mt-4 text-sm font-semibold">Professor Nome</p>
                            <p class="mt-2 text-xs text-white/70">Especialidade e território de atuação</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#f8c34f] text-[#2a2320]">
                <div class="mx-auto max-w-6xl px-4 py-12 md:px-8 md:py-16">
                    <h2 class="text-center text-2xl font-bold md:text-3xl">Vantagens</h2>
                    <div class="mt-8 grid gap-6 text-center sm:grid-cols-2 md:grid-cols-4">
                        <div class="space-y-3">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white/70 text-xs font-semibold">
                                100%
                            </div>
                            <p class="text-sm font-semibold">100% online</p>
                            <p class="text-xs text-[#2a2320]/70">Acesse de qualquer lugar e em todos os dispositivos.</p>
                        </div>
                        <div class="space-y-3">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white/70 text-xs font-semibold">
                                Docente
                            </div>
                            <p class="text-sm font-semibold">Corpo docente qualificado</p>
                            <p class="text-xs text-[#2a2320]/70">Especialistas com experiência prática.</p>
                        </div>
                        <div class="space-y-3">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white/70 text-xs font-semibold">
                                Currículo
                            </div>
                            <p class="text-sm font-semibold">Fortalecimento profissional</p>
                            <p class="text-xs text-[#2a2320]/70">Conteúdo alinhado ao mercado cultural.</p>
                        </div>
                        <div class="space-y-3">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white/70 text-xs font-semibold">
                                Acesso
                            </div>
                            <p class="text-sm font-semibold">Acesso ampliado</p>
                            <p class="text-xs text-[#2a2320]/70">Material e suporte durante todo o curso.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer id="contato" class="bg-[#f0552a] text-white">
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-2 md:px-8">
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">Contato</h3>
                    <p class="mt-4 text-sm">logos.ufba@gmail.com</p>
                    <p class="text-sm">(75) 9 9854-8767</p>
                </div>

                <div class="md:text-right">
                    <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">Realização</h3>
                    <div class="mt-4 flex flex-wrap items-center gap-3 md:justify-end">
                        <div class="flex h-10 w-24 items-center justify-center rounded bg-white/20 text-xs font-semibold uppercase">
                            Logo A
                        </div>
                        <div class="flex h-10 w-24 items-center justify-center rounded bg-white/20 text-xs font-semibold uppercase">
                            Logo B
                        </div>
                        <div class="flex h-10 w-24 items-center justify-center rounded bg-white/20 text-xs font-semibold uppercase">
                            Logo C
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
