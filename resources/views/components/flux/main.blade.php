@props([
    'container' => null,
])

@php
$classes = Flux::classes('[grid-area:main]')
    ->add('!p-0 lg:!p-0 !px-0')
    ->add('no-padding')
    ->add('[[data-flux-container]_&]:px-0') // If there is a wrapping container, let the container handle x padding
    ->add($container ? 'mx-auto w-full [:where(&)]:max-w-7xl' : '')
    ;
@endphp

<div class="no-padding" {{ $attributes->class($classes) }} data-flux-main>
    {{ $slot }}
</div>
