@props(['svg' => false])

@if($svg)
    @include('components.logos.partners.svg.snc')
@else
    <img src="{{ asset('images/brands/snc.png') }}" alt="SNC" class="w-full h-full object-contain" loading="lazy" />
@endif
