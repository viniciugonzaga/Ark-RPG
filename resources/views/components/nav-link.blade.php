@props(['active' => false])

{{--
    Link da navbar (desktop) — paleta do Ark.
    Antes usava as classes padrão do Breeze (borda indigo/roxa e texto
    gray-900 no item ativo), o que deixava a página atual roxa e ESCURA.
--}}
@php
    $classes = 'ark-nav-link' . ($active ? ' is-active' : '');
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if($active) aria-current="page" @endif>
    <span class="ark-nav-link-label">{{ $slot }}</span>
</a>
