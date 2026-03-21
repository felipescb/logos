@props(['svg' => false])

@if($svg)
    @include('components.logos.partners.svg.aldir-blanc')
@else
    <img src="{{ asset('images/brands/aldir_blanc.png') }}" alt="Aldir Blanc" class="w-full h-full object-contain" loading="lazy" />
@endif
