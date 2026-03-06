<footer
    id="contato"
    class="bg-[#f0552a] text-white"
    style="min-height: 120px;"
>
    <div class="mx-auto grid max-w-7xl px-4 py-12 md:grid-cols-12">
        <div class="md:col-span-2">
            {{-- <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">Contato</h3>
            <p class="mt-4 text-sm">logos.ufba@gmail.com</p>
            <p class="text-sm">(75) 9 9854-8767</p> --}}
        </div>

        <div class="md:col-span-10 min-w-0">
            {{-- Mobile: same structure as welcome page partner logos --}}
            <div class="block md:hidden relative bg-white py-5 px-4 text-[#2a2320] rounded-lg border border-[#2a2320]/10 shadow-sm w-full home-partner-logos-mobile overflow-visible">
                <div class="flex flex-col gap-8" >
                    <!-- REALIZAÇÃO -->
                    <div>
                        <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Realização</h3>
                        <div class="flex flex-wrap items-center justify-center" >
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

            {{-- Desktop: original rounded-3xl layout --}}
            <div class="hidden md:block relative bg-white px-4 py-4 text-[#2a2320] rounded-3xl overflow-hidden">
                <div class="flex flex-row gap-0">
                    <!-- REALIZAÇÃO -->
                    <div class="off-flex-1 min-w-0 mr-[70px]">
                        <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Realização</h3>
                        <div class="flex flex-row items-center" style="gap: 40px;">
                            <div class="flex shrink-0 w-[56px] h-[86px] items-center justify-center mr-[10px]">
                                <x-logos.partners.ufba />
                            </div>
                            <div class="flex shrink-0 w-[158px] h-[66px] items-center justify-center">
                                <x-logos.partners.facom />
                            </div>
                            <div class="flex shrink-0 w-[146px] h-[49px] items-center justify-center">
                                <x-logos.partners.logos-cultura />
                            </div>
                        </div>
                    </div>
                    <!-- APOIO FINANCEIRO -->
                    <div class="off-flex-1 min-w-0">
                        <h3 class="text-sm font-bold uppercase mb-4 text-[#2a2320]">Apoio Financeiro</h3>
                        <div class="flex flex-row items-center gap-6" style="margin-left: -25px;">
                            <div class="flex shrink-0 w-[134px] h-[75px] items-center justify-center">
                                <x-logos.partners.pnab-aldir-blanc />
                            </div>
                            <div class="flex shrink-0 w-[163px] h-[86px] items-center justify-center">
                                <x-logos.partners.ministerio-cultura-brasil />
                            </div>
                            <div class="flex shrink-0 w-[153px] h-[50px] items-center justify-center">
                                <x-logos.partners.governo-bahia />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
