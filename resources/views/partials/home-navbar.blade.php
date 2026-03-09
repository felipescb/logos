<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur border-b border-black/5" id="home-navbar">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 md:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-white">
                <span class="sr-only">CursosEad</span>
                <x-brand.logo class="h-8 w-8" />
            </span>
            <span class="text-[22px] font-bold off-tracking-[0.2em] md:text-[38px]">CursosEad</span>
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
            id="home-navbar-toggle"
            class="inline-flex items-center justify-center rounded-md p-2 text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a] md:hidden"
            aria-label="Abrir menu"
            aria-expanded="false"
        >
            <svg class="h-6 w-6 home-navbar-icon-open" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <svg class="h-6 w-6 home-navbar-icon-close hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Mobile menu panel --}}
    <div class="md:hidden hidden transition ease-out duration-200" id="home-navbar-menu">
        <nav class="border-t border-black/5 bg-white/98 px-4 py-4 shadow-lg">
            <div class="flex flex-col gap-1">
                <a href="{{ route('sobre') }}" class="home-navbar-link rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">sobre</a>
                <a href="{{ route('home') }}#curso" class="home-navbar-link rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">cursos</a>
                <a href="{{ route('home') }}#contato" class="home-navbar-link rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">contato</a>
                <a href="{{ route('login') }}" class="home-navbar-link rounded-md px-3 py-2.5 text-sm font-medium text-[#2a2320] hover:bg-black/5 hover:text-[#f0552a]">login</a>
            </div>
        </nav>
    </div>
</header>

<script>
(function() {
    const toggle = document.getElementById('home-navbar-toggle');
    const menu = document.getElementById('home-navbar-menu');
    const iconOpen = document.querySelector('.home-navbar-icon-open');
    const iconClose = document.querySelector('.home-navbar-icon-close');
    const links = document.querySelectorAll('.home-navbar-link');

    if (!toggle || !menu) return;

    function openMenu() {
        menu.classList.remove('hidden');
        if (iconOpen) iconOpen.classList.add('hidden');
        if (iconClose) iconClose.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');
    }

    function closeMenu() {
        menu.classList.add('hidden');
        if (iconOpen) iconOpen.classList.remove('hidden');
        if (iconClose) iconClose.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
    }

    function toggleMenu() {
        const isOpen = !menu.classList.contains('hidden');
        if (isOpen) closeMenu();
        else openMenu();
    }

    toggle.addEventListener('click', toggleMenu);

    links.forEach(function(link) {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeMenu();
    });

    document.addEventListener('click', function(e) {
        if (!menu.classList.contains('hidden') && !toggle.contains(e.target) && !menu.contains(e.target)) {
            closeMenu();
        }
    });
})();
</script>
