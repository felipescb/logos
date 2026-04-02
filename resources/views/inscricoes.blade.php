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
                    <x-brand.logo class="mx-auto h-32 w-32" />
                    <p class="mt-6 text-base leading-relaxed md:text-lg">
                        {{ __('auth.registrations_intro') }}
                    </p>
                </div>
            </section>

            <section class="bg-[#f6f6f6] px-4 py-10 md:px-8 md:py-14">
                <div class="mx-auto w-full max-w-4xl">
                    @php
                        $tallyEmbedDefaults = [
                            'alignLeft' => '1',
                            'hideTitle' => '1',
                            'transparentBackground' => '1',
                            'dynamicHeight' => '1',
                        ];
                        $tallySrc = 'https://tally.so/embed/xX2b9r?' . http_build_query(
                            array_merge(request()->query(), $tallyEmbedDefaults)
                        );
                    @endphp
                    <iframe
                        data-tally-src="{{ $tallySrc }}"
                        loading="lazy"
                        width="100%"
                        height="1914"
                        style="border: 0"
                        title="{{ __('auth.registrations_form_a11y_title') }}"
                    ></iframe>
                </div>
            </section>
        </main>

        @include('partials.home-footer')
        @include('partials.vlibras-widget')

        <script>
            var d = document,
                w = 'https://tally.so/widgets/embed.js',
                v = function () {
                    'undefined' != typeof Tally
                        ? Tally.loadEmbeds()
                        : d.querySelectorAll('iframe[data-tally-src]:not([src])').forEach(function (e) {
                              e.src = e.dataset.tallySrc;
                          });
                };
            if ('undefined' != typeof Tally) v();
            else if (d.querySelector('script[src="' + w + '"]') == null) {
                var s = d.createElement('script');
                s.src = w;
                s.onload = v;
                s.onerror = v;
                d.body.appendChild(s);
            }
        </script>
    </body>
</html>
