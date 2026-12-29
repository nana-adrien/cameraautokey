#!/bin/sh
# Met le site à jour sur LWS.
#   sh deploy-lws.sh        à la main, dans le Terminal web : installe la branche main.
#   sh deploy-lws.sh auto   tâche planifiée : installe la branche production (main dont les
#                           tests ont réussi) s'il y a du nouveau. Journal : storage/logs/deploy.log
set -eu

fail() {
    echo "ARRÊT : $1" >&2
    exit 1
}

# PHP 8.4.1 minimum. Dans les tâches planifiées LWS, « php » désigne une version plus ancienne.
find_php() {
    for candidate in ${PHP:-} php php84 php85 php8.4 php8.5; do
        if command -v "$candidate" >/dev/null 2>&1 && "$candidate" -r 'exit(PHP_VERSION_ID >= 80401 ? 0 : 1);' >/dev/null 2>&1; then
            command -v "$candidate"
            return
        fi
    done
}

run_composer() {
    if [ "$PHP" = "$(command -v php)" ]; then
        composer "$@"
    else
        "$PHP" "$(command -v composer)" "$@"
    fi
}

unlock() {
    rmdir "$LOCK" 2>/dev/null || "$PHP" -r 'rmdir($argv[1]);' "$LOCK" || true
}

finish() {
    status=$?
    unlock
    if [ "$status" -ne 0 ] && [ "$STARTED" = 1 ]; then
        echo "ÉCHEC : site en maintenance. Corrigez puis relancez sh deploy-lws.sh" >&2
    fi
}

# Tout est dans une fonction : sh l'a lue en entier avant que Git ne remplace ce fichier.
main() {
    # Sans dirname ni find : ces commandes n'existent pas dans l'environnement LWS.
    case $0 in */*) cd "${0%/*}" ;; esac
    [ -d .git ] || fail "lancez ce script depuis le dossier du site."
    MODE=${1:-}
    BRANCH=main
    STARTED=0
    LOCK=.git/lws-deploy.lock
    DONE=.git/lws-deployed

    if [ "$MODE" = auto ]; then
        BRANCH=production
        mkdir -p storage/logs
        exec >>storage/logs/deploy.log 2>&1
    fi

    PHP=$(find_php)
    [ -n "$PHP" ] || fail "PHP 8.4.1 minimum introuvable (actuel : $(php -r 'echo PHP_VERSION;' 2>/dev/null || echo aucun))."

    # Verrou oublié par une mise à jour interrompue (LWS coupe les tâches à 4 minutes).
    if [ -d "$LOCK" ] && "$PHP" -r 'exit(time() - filemtime($argv[1]) > 600 ? 0 : 1);' "$LOCK"; then
        unlock
    fi
    if ! mkdir "$LOCK" 2>/dev/null; then
        [ "$MODE" = auto ] && exit 0
        fail "une mise à jour est déjà en cours (réessayez dans 10 minutes)."
    fi
    trap finish EXIT
    trap 'exit 1' HUP INT TERM

    git fetch -q origin "$BRANCH" || fail "GitHub est injoignable ou la branche $BRANCH n'existe pas."
    installed=$(cat "$DONE" 2>/dev/null || true)

    # Rien à faire si cette version est déjà contenue dans celle qui est complètement installée.
    if [ "$MODE" = auto ] && [ "$installed" = "$(git rev-parse HEAD)" ] && git merge-base --is-ancestor FETCH_HEAD HEAD; then
        exit 0
    fi

    echo "--- $(date '+%Y-%m-%d %H:%M:%S') Mise à jour depuis $BRANCH"
    [ -f .env ] || fail "le fichier .env est absent."
    grep -q '^APP_KEY=..*' .env || fail "APP_KEY est vide dans .env."
    grep -q '^APP_ENV=production' .env || fail "mettez APP_ENV=production dans .env."
    grep -q '^APP_DEBUG=false' .env || fail "mettez APP_DEBUG=false dans .env."
    command -v composer >/dev/null 2>&1 || fail "composer est introuvable."
    export COMPOSER_HOME="${COMPOSER_HOME:-${HOME:-$PWD/storage}/.composer}"

    echo "1/4 Récupération de $BRANCH"
    git merge --ff-only FETCH_HEAD || fail "des fichiers ont été modifiés sur le serveur (voir git status)."

    # En cas d'échec après ce point, le site reste en maintenance jusqu'à une relance réussie.
    STARTED=1
    rm -f "$DONE"
    if [ -f vendor/autoload.php ]; then
        "$PHP" artisan down --retry=60 || true
    fi

    echo "2/4 Dépendances"
    if [ -n "$installed" ] && [ -f vendor/autoload.php ] && git diff --quiet "$installed" HEAD -- composer.json composer.lock 2>/dev/null; then
        run_composer dump-autoload --no-dev --optimize --no-interaction
    else
        run_composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
    fi

    echo "3/4 Base de données"
    "$PHP" artisan migrate --force --no-interaction

    echo "4/4 Caches"
    "$PHP" artisan optimize:clear
    "$PHP" artisan optimize
    "$PHP" artisan up

    git rev-parse HEAD >"$DONE"
    echo "Site à jour : $(git log -1 --format='%h %s')"
}

main "$@"
exit
