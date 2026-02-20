<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur border-b border-black/5">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 md:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white">
                <span class="sr-only">CursosEad</span>
                <x-brand.logo class="h-8 w-8" />
            </span>
            <span class="text-[38px] font-bold off-tracking-[0.2em]">CursosEad</span>
        </a>

        <nav class="hidden items-right gap-6 text-sm font-medium md:flex">
            {{-- <a href="{{ route('home') }}" class="hover:text-[#f0552a]">Home</a> --}}
            <a href="{{ route('sobre') }}" class="hover:text-[#f0552a]">sobre</a>
            <a href="{{ route('home') }}#curso" class="hover:text-[#f0552a]">cursos</a>
            <a href="{{ route('home') }}#contato" class="hover:text-[#f0552a]">contato</a>
            <a href="{{ route('login') }}" class="hover:text-[#f0552a]">login</a>
        </nav>

        {{-- <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="hidden text-sm font-semibold text-[#2a2320] hover:text-[#f0552a] md:inline">
                Entrar
            </a>
            <a href="{{ route('home') }}#curso" class="inline-flex items-center rounded-full bg-[#f0552a] px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white shadow-sm">
                Comece aqui
            </a>
        </div> --}}
    </div>
</header>
