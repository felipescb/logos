<footer
    id="contato"
    class="bg-[#f0552a] text-white"
    style="min-height: 120px;"
>
    <div class="mx-auto max-w-7xl px-4 py-12">
        {{-- Mobile: same partner pattern as home hero --}}
        <div class="w-full text-[#2a2320] lg:hidden">
            <!-- <div>
                <div class="mb-2 grid grid-cols-2 gap-4 px-1">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-[#2a2320]">Apoio</h3>
                    <h3 class="text-sm font-bold uppercase tracking-wide text-[#2a2320]">Apoio Financeiro</h3>
                </div>
                <div class="rounded-xl bg-white px-4 py-4">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="home-partner-logo-box flex h-[44px] w-[30px] items-center justify-center shrink-0">
                                <x-logos.partners.ufba svg />
                            </div>
                            <div class="home-partner-logo-box flex h-[34px] w-[84px] items-center justify-center shrink-0">
                                <x-logos.partners.facom svg />
                            </div>
                            <div class="home-partner-logo-box flex h-[30px] w-[92px] items-center justify-center shrink-0">
                                <x-logos.partners.logos-cultura svg />
                            </div>
                        </div>
                        <div class="flex items-center justify-end">
                            <div class="home-partner-logo-box flex h-[34px] w-[98px] items-center justify-center shrink-0">
                                <x-logos.partners.governo-bahia svg />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <h3 class="mb-2 px-1 text-sm font-bold uppercase tracking-wide text-[#2a2320]">Realização</h3>
                <div class="rounded-xl bg-white px-4 py-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="home-partner-logo-box flex h-[54px] w-[64px] items-center justify-center shrink-0">
                            <x-logos.partners.snc svg />
                        </div>
                        <div class="home-partner-logo-box flex h-[34px] w-[118px] items-center justify-center shrink-0">
                            <x-logos.partners.aldir-blanc svg />
                        </div>
                        <div class="home-partner-logo-box flex h-[48px] w-[106px] items-center justify-center shrink-0">
                            <x-logos.partners.ministerio-cultura-brasil svg />
                        </div>
                    </div>
                </div>
            </div> -->
            @include('partials.home-partner-logos-svg', ['partnerLogosSvgId' => 'footer'])
        </div>

        {{-- Desktop footer --}}
        <div class="hidden lg:flex lg:flex-col lg:gap-6 xl:flex-row xl:items-center xl:gap-14">
            <div class="md:w-[220px] md:shrink-0">
                <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-white/90">Contato</h3>
                <p class="mt-4 text-xl font-bold leading-tight">logos.ufba@gmail.com</p>
                <p class="text-xl font-bold leading-tight">(75) 9 9854-8767</p>
            </div>

            <div class="min-w-0 w-full flex-1">
                <div class="w-full overflow-hidden rounded-xl border border-[#2a2320]/10 bg-white px-4 py-5 text-[#2a2320] shadow-sm home-partner-logos-mobile">
                    <div class="grid grid-cols-1 gap-6 md:flex md:items-start md:justify-start md:gap-5">
                        <div class="md:min-w-0 md:shrink-0">
                            <h3 class="mb-3 text-[10px] font-bold uppercase tracking-wide text-[#2a2320] md:mb-4 md:text-sm">Apoio</h3>
                            <div class="flex flex-wrap items-center gap-4 md:min-h-[76px] md:flex-nowrap md:items-center md:justify-start md:gap-3">
                                <div class="home-partner-logo-box flex h-[31px] w-[20px] items-center justify-center shrink-0 md:h-[77px] md:w-[50px]">
                                    <x-logos.partners.ufba svg />
                                </div>
                                <div class="home-partner-logo-box flex h-[25px] w-[59px] items-center justify-center shrink-0 md:h-[55px] md:w-[132px]">
                                    <x-logos.partners.facom svg />
                                </div>
                                <div class="home-partner-logo-box flex h-[23px] w-[68px] items-center justify-center shrink-0 md:h-[41px] md:w-[122px]">
                                    <x-logos.partners.logos-cultura svg />
                                </div>
                            </div>
                        </div>

                        <div class="md:min-w-0 md:shrink-0">
                            <h3 class="mb-3 text-[10px] font-bold uppercase tracking-wide text-[#2a2320] md:mb-4 md:text-sm">Apoio Financeiro</h3>
                            <div class="flex items-center gap-4 md:min-h-[76px] md:flex-nowrap md:items-center md:justify-start md:gap-3">
                                <div class="home-partner-logo-box flex h-[26px] w-[72px] items-center justify-center shrink-0 md:h-[43px] md:w-[132px]">
                                    <x-logos.partners.governo-bahia svg />
                                </div>
                            </div>
                        </div>

                        <div class="md:min-w-0 md:shrink-0">
                            <h3 class="mb-3 text-[10px] font-bold uppercase tracking-wide text-[#2a2320] md:mb-4 md:text-sm">Realização</h3>
                            <div class="flex flex-wrap items-center gap-4 md:min-h-[76px] md:flex-nowrap md:items-center md:justify-start md:gap-3">
                                <div class="home-partner-logo-box flex h-[42px] w-[50px] items-center justify-center shrink-0 md:h-[67px] md:w-[79px]">
                                    <x-logos.partners.snc svg />
                                </div>
                                <div class="home-partner-logo-box flex h-[27px] w-[96px] items-center justify-center shrink-0 md:h-[43px] md:w-[154px]">
                                    <x-logos.partners.aldir-blanc svg />
                                </div>
                                <div class="home-partner-logo-box flex h-[31px] w-[96px] items-center justify-center shrink-0 md:h-[67px] md:w-[127px]">
                                    <x-logos.partners.ministerio-cultura-brasil svg />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
