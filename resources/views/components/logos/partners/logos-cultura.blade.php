@props(['svg' => false])

@if($svg)
    @include('components.logos.partners.svg.logos-cultura')
@else
    <img src="{{ asset('images/brands/logos.png') }}" alt="Logos Cultura" class="w-full h-full object-contain" loading="lazy" />
@endif
