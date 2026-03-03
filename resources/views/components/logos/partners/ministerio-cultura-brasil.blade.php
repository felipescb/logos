@props(['svg' => false])

@if($svg)
    @include('components.logos.partners.svg.ministerio-cultura-brasil')
@else
    <img src="{{ asset('images/brands/minc.png') }}" alt="Ministério da Cultura Brasil" class="w-full h-full object-contain" loading="lazy" />
@endif
