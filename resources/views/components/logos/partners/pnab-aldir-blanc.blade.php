@props(['svg' => false])

@if($svg)
    @include('components.logos.partners.svg.pnab-aldir-blanc')
@else
    <img src="{{ asset('images/brands/pnab.png') }}" alt="PNAB Aldir Blanc" class="w-full h-full object-contain" loading="lazy" />
@endif
