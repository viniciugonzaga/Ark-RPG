#!/usr/bin/env bash
# =============================================================================
# ARK RPG — atualização na Hostinger (via SSH, depois de configurar o Git)
# Uso:  bash deploy.sh
# Não toca no banco de dados (só aplica migrations novas), no .env nem nos
# uploads em storage/app/public.
# =============================================================================
set -e
cd "$(dirname "$0")"

echo "▶ Baixando a versão mais recente do GitHub..."
git pull --ff-only origin main

echo "▶ Dependências PHP..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "▶ Migrations novas (não apaga dados)..."
php artisan migrate --force

echo "▶ Link do storage (ignora se já existir)..."
php artisan storage:link 2>/dev/null || true

echo "▶ Limpando e recriando caches..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

chmod -R 775 storage bootstrap/cache 2>/dev/null || true
echo "✅ ARK atualizado."
