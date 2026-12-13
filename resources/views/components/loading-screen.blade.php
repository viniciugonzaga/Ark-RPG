{{--
    Tela de carregamento (somente no 1º acesso da sessão).
    - Some assim que o HTML fica pronto (DOMContentLoaded), não espera imagens
    - Nas próximas páginas não aparece: a troca de página usa a barra de progresso
    Lógica em public/js/ark-core.js · estilos em public/css/ark-core.css
--}}
<div id="global-loader" role="status" aria-label="Carregando">
    <div class="ark-loader-logo">
        <img src="{{ asset('images/Icone_ark_v4_sum_fundo.png') }}" alt="" width="96" height="96" fetchpriority="high">
        <div class="ark-loader-ring"></div>
        <div class="ark-loader-ring r2"></div>
    </div>
    <p class="ark-loader-text">Sincronizando dados do Ark</p>
    <div class="ark-loader-bar"><span></span></div>
</div>
<noscript><style>#global-loader{display:none!important}</style></noscript>
