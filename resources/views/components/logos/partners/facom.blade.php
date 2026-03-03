@props(['svg' => false])

@if($svg)
    @include('components.logos.partners.svg.facom')
@else
    <img src="{{ asset('images/brands/facom.png') }}" alt="FACOM" class="w-full h-full object-contain" loading="lazy" />
@endif
