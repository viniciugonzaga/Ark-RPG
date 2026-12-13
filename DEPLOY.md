# ARK RPG — Publicação na Hostinger pelo Git

O site é instalado pela Hostinger direto do GitHub, **sem terminal**. O banco (MySQL),
o `.env` e as fotos dos jogadores (`storage/app/public`) ficam só no servidor e nunca são
apagados por uma atualização.

```
push no main ──► GitHub Actions (composer + npm build) ──► branch "producao"
                                                              │ webhook
                                                              ▼
                                         Hostinger: public_html (Git)
```

## Configuração inicial (uma vez)

### GitHub
1. **Settings → Actions → General → Workflow permissions → Read and write permissions → Save.**
2. Faça o merge da atualização no `main`. Em **Actions**, espere **Produção (Hostinger)** ficar verde.
3. Confira que o branch `producao` apareceu.

### Hostinger
1. **Arquivos → Backups:** gere um backup completo. **phpMyAdmin → Exportar** o banco.
2. **Avançado → Configuração do PHP:** versão **8.3**. **Segurança → SSL:** ligue **Forçar HTTPS**.
3. **Gerenciador de Arquivos:** crie `domains/rpgark.com.br/ark-backup` (ao lado do `public_html`)
   e **mova** todo o conteúdo do `public_html` para lá, inclusive `.env` e `.htaccess`.
4. **Avançado → Git:** repositório `https://github.com/viniciugonzaga/Ark-RPG.git`,
   branch **`producao`**, diretório em branco → **Criar** → **Implantar**.
5. **Copie** (não mova) do `ark-backup` para o `public_html`:
   - `.env`
   - todo o conteúdo de `storage/app/public/`
   - se `public/storage/` for uma pasta real com imagens, o conteúdo dela também vai para `storage/app/public/`
6. No `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://rpgark.com.br`.
   **Não altere a `APP_KEY`.**
7. **Avançado → Git → Implantação automática:** copie a URL do webhook e cadastre em
   GitHub → **Settings → Webhooks → Add webhook** (`application/json`, *Just the push event*).

### Banco e caches (logado como mestre)
1. `https://rpgark.com.br/manutencao/status` — confira as migrations pendentes.
2. `https://rpgark.com.br/manutencao/migrar` — aplica as migrations (não apaga dados).
3. `https://rpgark.com.br/manutencao/otimizar` — recria os caches.

## Atualizações seguintes

1. Envie para o `main` (ou faça merge de um pull request).
2. Espere o Actions ficar verde. A Hostinger baixa sozinha pelo webhook
   (ou **hPanel → Git → Implantar**).
3. Se houve migration nova: `/manutencao/migrar` e depois `/manutencao/otimizar`.

Nunca edite arquivos direto na Hostinger: a próxima implantação sobrescreve.

## Comandos de terminal → equivalente sem terminal

| Terminal | Agora |
| --- | --- |
| `composer install` / `npm run build` | GitHub Actions (automático) |
| `git pull` | Webhook da Hostinger (automático) |
| `php artisan migrate --force` | `/manutencao/migrar` |
| `php artisan migrate:status` | `/manutencao/status` |
| `php artisan optimize:clear` | `/limpar-cache` |
| `config:cache` + `route:cache` + `view:cache` | `/manutencao/otimizar` |
| `php artisan storage:link` | `/criar-link-storage` (opcional) |

Com acesso SSH, o arquivo `deploy.sh` faz tudo isso num comando.

## Desfazer

Apague o conteúdo do `public_html` e mova de volta o conteúdo de `ark-backup`.

## Ark Desktop

**Actions → ARK Desktop → Run workflow** (branch `main`). Em 15–25 min a Release com
`.exe`, `.msi`, `.dmg`, `.AppImage` e `.deb` fica pronta; o botão *Baixar para PC* do site
aponta para a última Release. Só gere de novo se mudar algo em `desktop/` (aumente a versão em
`desktop/src-tauri/tauri.conf.json` e `desktop/package.json`).
