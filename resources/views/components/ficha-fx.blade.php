{{-- Camada de efeitos temáticos da peculiaridade (atrás do conteúdo) --}}
@props(['tema'])
<div class="ark-fx ark-fx--{{ $tema['fx'] }}" data-fx="{{ $tema['fx'] }}" data-pec="{{ $tema['slug'] }}"
     style="{{ \App\Support\ArkTheme::cssVars($tema) }}" aria-hidden="true">
    <div class="ark-fx-layer ark-fx-a"></div>
    <div class="ark-fx-layer ark-fx-b"></div>
    <canvas class="ark-fx-canvas"></canvas>
</div>
@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/ark-ficha.css') }}?v={{ config('ark.asset_version') }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('js/ark-fx.js') }}?v={{ config('ark.asset_version') }}" defer></script>
    @endpush
@endonce
