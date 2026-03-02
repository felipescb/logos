<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur border-b border-black/5" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 md:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white">
                <span class="sr-only">CursosEad</span>
                <x-brand.logo class="h-8 w-8" />
            </span>
            <span class="text-[38px] font-bold off-tracking-[0.2em]">CursosEad</span>
        </a>

        {{-- Desktop nav --}}
        <nav class="hidden items-center gap-6 text-sm font-medium md:flex">
            <a href="{{ route('sobre') }}" class="hover:text-[#f0552a]">sobre</a>
            <a href="{{ route('home') }}#curso" class="hover:text-[#f0552a]">cursos</a>
            <a href="{{ route('home') }}#contato" class="hover:text-[#f0552a]">contato</a>
            <a href="{{ route('login') }}" class="hover:text-[#f0552a]">login</a>
        </nav>

        {{-- Mobile hamburger button --}}
        <button type="button"
            class="inline-flex items-center justify-center rounded-md p-2 text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a] md:hidden"
            aria-label="Abrir menu"
            aria-expanded="false"
            :aria-expanded="menuOpen"
            @click="menuOpen = !menuOpen"
        >
            <svg class="h-6 w-6" x-show="!menuOpen" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <svg class="h-6 w-6" x-show="menuOpen" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" x-cloak>
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Mobile menu panel --}}
    <div class="md:hidden"
        x-show="menuOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="menuOpen = false"
    >
        <nav class="border-t border-black/5 bg-white/98 px-4 py-4 shadow-lg">
            <div class="flex flex-col gap-1">
                <a href="{{ route('sobre') }}" class="rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]" @click="menuOpen = false">sobre</a>
                <a href="{{ route('home') }}#curso" class="rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]" @click="menuOpen = false">cursos</a>
                <a href="{{ route('home') }}#contato" class="rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]" @click="menuOpen = false">contato</a>
                <a href="{{ route('login') }}" class="rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]" @click="menuOpen = false">login</a>
            </div>
        </nav>
    </div>
</header>
