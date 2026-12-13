@props(['active' => false])

{{-- Link do menu mobile da navbar — paleta do Ark (sem indigo/roxo do Breeze) --}}
@php
    $classes = 'ark-nav-mlink' . ($active ? ' is-active' : '');
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if($active) aria-current="page" @endif>
    {{ $slot }}
</a>
