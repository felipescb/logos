<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php $loadAppJs = false; @endphp
        @include('partials.head')
        <meta name="description" content="{{ __('public_aprovados.economia_criativa_meta_description') }}">
    </head>
    <body class="bg-[#f6f6f6] text-[#2a2320] antialiased">
        @include('partials.gtm-body')
        @include('partials.home-navbar')

        <main class="pt-[57px]">
            <section
                class="bg-[#f8c34f] text-[#2a2320] bg-no-repeat pb-10"
                style="background-image: url('/images/home/rainbow_down.png'); background-position: right bottom;"
            >
                <div class="mx-auto max-w-4xl px-4 py-12 text-center md:px-8 md:py-16">
                    <h1 class="text-2xl font-bold uppercase tracking-wide md:text-3xl">
                        {{ __('public_aprovados.economia_criativa_heading') }}
                    </h1>
                    <p class="mt-3 text-lg font-semibold md:text-xl">
                        {{ __('public_aprovados.economia_criativa_course_name') }}
                    </p>
                    <p class="mt-4 text-base leading-relaxed md:text-lg">
                        {{ __('public_aprovados.economia_criativa_intro') }}
                    </p>
                    @if (count($approved) > 0)
                        <p class="mt-4 text-sm font-medium md:text-base">
                            {{ __('public_aprovados.total_count', ['count' => count($approved)]) }}
                        </p>
                    @endif
                </div>
            </section>

            <section class="mx-auto max-w-4xl px-4 py-10 md:px-8 md:py-14">
                @if (count($approved) === 0)
                    <p class="text-center text-base text-[#2a2320]/80">
                        {{ __('public_aprovados.empty_state') }}
                    </p>
                @else
                    <div class="overflow-hidden rounded-xl border border-black/10 bg-white shadow-sm">
                        <table class="w-full text-left text-sm md:text-base">
                            <thead class="border-b border-black/10 bg-black/[0.03]">
                                <tr>
                                    <th scope="col" class="px-4 py-3 font-semibold md:px-6 md:py-4">
                                        {{ __('public_aprovados.column_name') }}
                                    </th>
                                    <th scope="col" class="hidden px-4 py-3 font-semibold sm:table-cell md:px-6 md:py-4">
                                        {{ __('public_aprovados.column_university') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($approved as $row)
                                    <tr class="hover:bg-black/[0.02]">
                                        <td class="px-4 py-3 align-top md:px-6 md:py-3.5">
                                            {{ $row['name'] }}
                                            <div class="mt-1 text-sm text-[#2a2320]/75 sm:hidden">
                                                {{ $row['university'] }}
                                            </div>
                                        </td>
                                        <td class="hidden px-4 py-3 align-top sm:table-cell md:px-6 md:py-3.5">
                                            {{ $row['university'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </main>

        @include('partials.home-footer')
        @include('partials.vlibras-widget')
    </body>
</html>
