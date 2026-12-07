#!/usr/bin/env bash
# Tefxia Outdoors: update the live site from GitHub.
#
#   cd ~/test.kibokogroup.com && bash deploy.sh
#
# Pulls the latest code, installs PHP packages, runs database migrations (which also carry
# content updates such as the rebrand), refreshes caches. Your .env, uploads in storage/ and
# everything the admin changed in the database are kept.
# Use `bash deploy.sh --no-pull` when cPanel's Git tool has already pulled the code.
set -euo pipefail
cd "$(dirname "$0")"

# Use PHP 8.3+ (Laravel 13). cPanel's EasyApache path is tried first.
PHP=${PHP:-php}
for p in /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php; do
    if [ -x "$p" ]; then PHP="$p"; break; fi
done
echo "Using $($PHP -r 'echo PHP_VERSION;') at $PHP"

if [ "${1:-}" != "--no-pull" ]; then
    echo "==> Pulling latest code"
    git pull --ff-only origin main
fi

echo "==> Composer packages"
if [ -f "$HOME/composer.phar" ]; then
    $PHP "$HOME/composer.phar" install --no-dev --optimize-autoloader --no-interaction
elif command -v composer >/dev/null 2>&1; then
    composer install --no-dev --optimize-autoloader --no-interaction
else
    echo "Composer not found. Run once: cd ~ && $PHP -r \"copy('https://getcomposer.org/installer','composer-setup.php');\" && $PHP composer-setup.php --filename=composer.phar && rm composer-setup.php"
    exit 1
fi

echo "==> Maintenance mode on"
$PHP artisan down --retry=10 || true

echo "==> Database migrations (schema + content updates)"
$PHP artisan migrate --force

echo "==> Storage link, permissions, caches"
[ -L public/storage ] || $PHP artisan storage:link || true
chmod -R 775 storage bootstrap/cache || true
$PHP artisan optimize:clear
$PHP artisan optimize

echo "==> Maintenance mode off"
$PHP artisan up
echo "Deployed $(git log -1 --format='%h %s')"
