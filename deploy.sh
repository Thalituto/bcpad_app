#!/usr/bin/env bash
#
# Déploiement BCPAD sur o2switch depuis la branche main.
# À exécuter depuis cPanel Terminal (ou via une tâche cron) dans le dossier de l'application.
#
# Usage :
#   cd ~/bcpad_app && ./deploy.sh
#   PHP_BIN=/opt/cpanel/ea-php84/root/usr/bin/php ./deploy.sh

set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$APP_DIR"

BRANCH="${DEPLOY_BRANCH:-main}"
PHP_BIN="${PHP_BIN:-}"
COMPOSER_BIN="${COMPOSER_BIN:-composer}"

# Détermine un binaire PHP >= 8.3 (Laravel 13).
if [ -z "$PHP_BIN" ]; then
    for candidate in \
        php \
        /usr/local/bin/ea-php84 \
        /opt/cpanel/ea-php84/root/usr/bin/php \
        /opt/alt/php84/usr/bin/php \
        /usr/local/bin/php84 \
        /usr/local/bin/ea-php83 \
        /opt/cpanel/ea-php83/root/usr/bin/php; do
        if command -v "$candidate" >/dev/null 2>&1 \
            && "$candidate" -r 'exit(version_compare(PHP_VERSION, "8.3.0", ">=") ? 0 : 1);' >/dev/null 2>&1; then
            PHP_BIN="$candidate"
            break
        fi
    done
fi

PHP_BIN="${PHP_BIN:-php}"

if ! "$PHP_BIN" -r 'exit(version_compare(PHP_VERSION, "8.3.0", ">=") ? 0 : 1);'; then
    echo "Erreur : PHP 8.3 ou supérieur est requis (actuel : $("$PHP_BIN" -r 'echo PHP_VERSION;'))." >&2
    echo "Définissez PHP_BIN=/chemin/vers/php84 ./deploy.sh" >&2
    exit 1
fi

COMPOSER_PATH="$(command -v "$COMPOSER_BIN" || true)"

if [ -z "$COMPOSER_PATH" ]; then
    echo "Erreur : Composer introuvable ($COMPOSER_BIN)." >&2
    exit 1
fi

echo "==> Déploiement de la branche $BRANCH dans $APP_DIR"

git fetch --prune origin
git checkout "$BRANCH"
git reset --hard "origin/$BRANCH"

MAINTENANCE_ON=0
cleanup() {
    if [ "$MAINTENANCE_ON" -eq 1 ]; then
        "$PHP_BIN" artisan up || true
    fi
}
trap cleanup EXIT

if [ -f artisan ] && [ -f vendor/autoload.php ]; then
    if "$PHP_BIN" artisan down --render=errors.503 --retry=60; then
        MAINTENANCE_ON=1
        echo "==> Mode maintenance activé"
    fi
fi

echo "==> Installation des dépendances (production)"
"$PHP_BIN" "$COMPOSER_PATH" install --no-dev --optimize-autoloader --no-interaction --prefer-dist --no-progress

echo "==> Migrations"
"$PHP_BIN" artisan migrate --force

echo "==> Publication des assets Filament"
"$PHP_BIN" artisan filament:assets

echo "==> Optimisation des caches"
"$PHP_BIN" artisan optimize

if [ "$MAINTENANCE_ON" -eq 1 ]; then
    "$PHP_BIN" artisan up
    MAINTENANCE_ON=0
    echo "==> Site remis en ligne"
fi

trap - EXIT
echo "==> Déploiement terminé"
