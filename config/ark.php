<?php

return [
    /*
    | Versão exibida no rodapé e usada para "quebrar" o cache dos arquivos
    | em public/css e public/js (?v=...). Troque a cada atualização.
    */
    'version' => env('ARK_VERSION', '3.0.0'),
    'asset_version' => env('ARK_ASSET_VERSION', '300'),

    /*
    | Link do instalador do Ark Desktop (Tauri). Por padrão aponta para a
    | última Release do GitHub, gerada automaticamente pelo workflow
    | .github/workflows/desktop.yml
    */
    'desktop_download_url' => env('ARK_DESKTOP_URL', 'https://github.com/viniciugonzaga/Ark-RPG/releases/latest'),
];
