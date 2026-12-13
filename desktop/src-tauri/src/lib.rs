//! ARK Desktop — janela nativa que carrega o rpgark.com.br.
//!
//! - Abre a splash local (dist/index.html), que confere a internet e vai para
//!   https://rpgark.com.br/?source=desktop (o servidor entrega a versão WEB).
//! - Links para fora do Ark (GitHub, Google...) abrem no navegador padrão.
//! - Mesma conta, mesmo banco e mesmas fichas do site: nada é duplicado.

use tauri::{webview::NewWindowResponse, WebviewUrl, WebviewWindowBuilder};
use tauri_plugin_opener::OpenerExt;

const SITE_HOST: &str = "rpgark.com.br";

fn is_ark_url(url: &tauri::Url) -> bool {
    match url.scheme() {
        // splash local do próprio app
        "tauri" | "asset" | "about" | "data" | "blob" => true,
        "http" | "https" => url
            .host_str()
            .map(|h| h == SITE_HOST || h.ends_with(&format!(".{SITE_HOST}")) || h == "tauri.localhost" || h == "localhost")
            .unwrap_or(false),
        _ => false,
    }
}

#[cfg_attr(mobile, tauri::mobile_entry_point)]
pub fn run() {
    tauri::Builder::default()
        .plugin(tauri_plugin_opener::init())
        .setup(|app| {
            let handle = app.handle().clone();
            let handle_popup = app.handle().clone();

            WebviewWindowBuilder::new(app, "main", WebviewUrl::App("index.html".into()))
                .title("ARK RPG")
                .inner_size(1366.0, 860.0)
                .min_inner_size(1024.0, 640.0)
                .center()
                .resizable(true)
                // Navegação: páginas do Ark ficam no app; o resto vai para o navegador.
                .on_navigation(move |url| {
                    if is_ark_url(url) {
                        true
                    } else {
                        let _ = handle.opener().open_url(url.as_str(), None::<&str>);
                        false
                    }
                })
                // target="_blank" / window.open → navegador padrão
                .on_new_window(move |url, _features| {
                    let _ = handle_popup.opener().open_url(url.as_str(), None::<&str>);
                    NewWindowResponse::Deny
                })
                .build()?;

            Ok(())
        })
        .run(tauri::generate_context!())
        .expect("erro ao iniciar o ARK Desktop");
}
