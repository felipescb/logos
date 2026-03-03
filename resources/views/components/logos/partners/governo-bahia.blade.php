@props(['svg' => false])

@if($svg)
    @include('components.logos.partners.svg.governo-bahia')
@else
    <img src="{{ asset('images/brands/secult.png') }}" alt="Governo da Bahia" class="w-full h-full object-contain" loading="lazy" />
@endif
