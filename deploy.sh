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

COMPOSER_PATH=""

if [ -x "$COMPOSER_BIN" ]; then
    COMPOSER_PATH="$COMPOSER_BIN"
elif command -v "$COMPOSER_BIN" >/dev/null 2>&1; then
    COMPOSER_PATH="$(command -v "$COMPOSER_BIN")"
else
    for candidate in         /usr/local/bin/composer         /opt/cpanel/composer/bin/composer         /opt/alt/php84/usr/bin/composer; do
        if [ -x "$candidate" ]; then
            COMPOSER_PATH="$candidate"
            break
        fi
    done
fi

if [ -z "$COMPOSER_PATH" ]; then
    echo "Erreur : Composer introuvable ($COMPOSER_BIN)." >&2
    exit 1
fi

echo "==> [$(date '+%Y-%m-%d %H:%M:%S')] Déploiement de la branche $BRANCH dans $APP_DIR"

git fetch --prune origin
REMOTE_REV="$(git rev-parse "origin/$BRANCH")"
LAST_DEPLOY_FILE="$APP_DIR/storage/framework/last_deploy_commit"
LAST_DEPLOY_REV="$(cat "$LAST_DEPLOY_FILE" 2>/dev/null || true)"

if [ -z "${FORCE_DEPLOY:-}" ] && [ "$REMOTE_REV" = "$LAST_DEPLOY_REV" ]; then
    echo "==> Déjà à jour ($REMOTE_REV), rien à déployer."
    exit 0
fi

git checkout "$BRANCH"
git reset --hard "$REMOTE_REV"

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

mkdir -p "$(dirname "$LAST_DEPLOY_FILE")"
echo "$REMOTE_REV" > "$LAST_DEPLOY_FILE"

echo "==> [$(date '+%Y-%m-%d %H:%M:%S')] Déploiement terminé ($REMOTE_REV)"
