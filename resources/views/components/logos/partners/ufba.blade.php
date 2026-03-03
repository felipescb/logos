@props(['svg' => false])

@if($svg)
    @include('components.logos.partners.svg.ufba')
@else
    <img src="{{ asset('images/brands/Brasão_da_UFBA.png') }}" alt="UFBA" class="w-full h-full object-contain" loading="lazy" />
@endif
