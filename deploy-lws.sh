#!/bin/sh
# Met le site à jour depuis la branche main de GitHub.
# À lancer dans le Terminal web LWS, depuis le dossier du site : sh deploy-lws.sh
set -eu

fail() {
    echo "ARRÊT : $1" >&2
    exit 1
}

# Tout est dans une fonction : sh l'a lue en entier avant que Git ne remplace ce fichier.
main() {
    cd "$(dirname "$0")"

    [ -f .env ] || fail "le fichier .env est absent."
    grep -q '^APP_KEY=..*' .env || fail "APP_KEY est vide dans .env."
    grep -q '^APP_ENV=production' .env || fail "mettez APP_ENV=production dans .env."
    grep -q '^APP_DEBUG=false' .env || fail "mettez APP_DEBUG=false dans .env."
    php -r 'exit(PHP_VERSION_ID >= 80401 ? 0 : 1);' || fail "PHP 8.4.1 minimum (actuel : $(php -r 'echo PHP_VERSION;'))."

    echo "1/4 Récupération de main"
    git fetch origin main
    git merge --ff-only origin/main || fail "des fichiers ont été modifiés sur le serveur (voir git status)."

    # En cas d'échec après ce point, le site reste en maintenance jusqu'à une relance réussie.
    trap '[ $? -eq 0 ] || echo "ÉCHEC : site en maintenance. Corrigez puis relancez sh deploy-lws.sh" >&2' EXIT
    if [ -f vendor/autoload.php ]; then
        php artisan down --retry=60 || true
    fi

    echo "2/4 Dépendances"
    composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

    echo "3/4 Base de données"
    php artisan migrate --force --no-interaction

    echo "4/4 Caches"
    php artisan optimize:clear
    php artisan optimize
    php artisan up

    echo "Site à jour : $(git log -1 --format='%h %s')"
}

main "$@"
exit
