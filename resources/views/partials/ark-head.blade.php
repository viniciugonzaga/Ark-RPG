{{-- Cabeçalho comum (web + mobile): PWA, fontes, CSS núcleo, detector de tela --}}
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

<link rel="manifest" href="/manifest.webmanifest">
<meta name="theme-color" content="#050708">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="ARK RPG">
<link rel="apple-touch-icon" href="/icons/apple-icon-180.png">
<link rel="icon" type="image/png" sizes="192x192" href="/icons/manifest-icon-192.maskable.png">

{{-- Fontes: um único carregamento com preconnect (antes cada página fazia @import próprio) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Orbitron:wght@400;700&family=Rajdhani:wght@300;500;700&display=swap" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Orbitron:wght@400;700&family=Rajdhani:wght@300;500;700&display=swap"></noscript>

<link rel="stylesheet" href="{{ asset('css/ark-core.css') }}?v={{ config('ark.asset_version') }}">
<style>html.ark-returning #global-loader{display:none!important}</style>

@include('partials.ark-device')
