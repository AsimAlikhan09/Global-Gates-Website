#!/usr/bin/env bash
# Global Gates Consultant - one-click launcher (macOS / Linux)
set -e
cd "$(dirname "$0")/app"

echo "============================================================"
echo "  Global Gates Consultant - starting the full website"
echo "============================================================"
echo

# ------------------------------------------------------------- PHP
if ! command -v php >/dev/null 2>&1; then
    echo "[!] PHP 8.2+ was not found in PATH."
    echo "    Install it, or just open preview/index.html in Chrome for the static preview."
    exit 1
fi
echo "[ok] PHP $(php -r 'echo PHP_VERSION;')"

# ------------------------------------- SQLite driver (demo db)
PHP_EXT=""
if ! php -r "exit(extension_loaded('pdo_sqlite')?0:1);" >/dev/null 2>&1; then
    echo "[..] pdo_sqlite not enabled - enabling it for this run"
    PHP_EXT="-d extension=pdo_sqlite -d extension=sqlite3"
fi

# ------------------------------------------------------------ .env
if [ ! -f .env ]; then
    echo "[..] creating .env from .env.example"
    cp .env.example .env
    php $PHP_EXT artisan key:generate --force
fi

# -------------------------------------------------------- Composer
if [ ! -f vendor/autoload.php ]; then
    if ! command -v composer >/dev/null 2>&1; then
        echo "[!] Composer is required. Install it from https://getcomposer.org/download/"
        exit 1
    fi
    echo "[..] composer install"
    composer install --no-interaction
fi

# ------------------------------------------------- Node + assets
if ! command -v npm >/dev/null 2>&1; then
    echo "[!] Node.js is required to build the assets. Install it from https://nodejs.org/"
    exit 1
fi
[ -d node_modules ] || { echo "[..] npm install"; npm install; }
echo "[..] npm run build"
npm run build

# -------------------------------------------------------- Database
echo "[..] migrate + seed (demo data)"
php $PHP_EXT artisan migrate:fresh --seed --force

# ---------------------------------------------------- Serve + browser
echo
echo "============================================================"
echo "  Server starting on http://127.0.0.1:8000"
echo "  Admin demo login:  admin@globalgates.test / password"
echo "  Press Ctrl+C to stop."
echo "============================================================"
echo

(
    sleep 3
    if command -v google-chrome >/dev/null 2>&1; then
        google-chrome http://127.0.0.1:8000
    elif command -v open >/dev/null 2>&1; then
        open http://127.0.0.1:8000
    elif command -v xdg-open >/dev/null 2>&1; then
        xdg-open http://127.0.0.1:8000
    fi
) &

php $PHP_EXT artisan serve --host=127.0.0.1 --port=8000
