#!/bin/bash
# Shared Hostinger layout for this app:
#   securewatch.guardwatch.pro/public_html
#   securewatch.guardwatch.pro/securewatch   (this repository)

hostinger_init() {
    local caller="${BASH_SOURCE[1]}"
    local caller_dir
    caller_dir=$(cd "$(dirname "$caller")" && pwd)
    APP_ROOT=$(cd "$caller_dir/.." && pwd)
    DOMAIN_ROOT=$(cd "$APP_ROOT/.." && pwd)
    APP_DIR_NAME=$(basename "$APP_ROOT")
    PUBLIC_HTML="${PUBLIC_HTML_PATH:-$DOMAIN_ROOT/public_html}"
    PHP_BIN="${PHP_BIN:-php}"
}

require_php() {
    if ! command -v "$PHP_BIN" >/dev/null 2>&1; then
        echo "PHP was not found. On Hostinger, select PHP 8.2 for SSH or run:"
        echo "  PHP_BIN=/opt/alt/php82/usr/bin/php ./scripts/setup.sh"
        exit 1
    fi

    local version major minor
    version=$("$PHP_BIN" -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
    major=${version%%.*}
    minor=${version#*.}
    if [ "$major" -lt 8 ] || { [ "$major" -eq 8 ] && [ "$minor" -lt 2 ]; }; then
        echo "PHP $version is too old. This app needs PHP 8.2 or newer."
        echo "  PHP_BIN=/opt/alt/php82/usr/bin/php ./scripts/setup.sh"
        exit 1
    fi
}

require_app_root() {
    if [ ! -f "$APP_ROOT/artisan" ] || [ ! -d "$APP_ROOT/public" ]; then
        echo "Laravel app not found at $APP_ROOT"
        exit 1
    fi
    if [ ! -d "$PUBLIC_HTML" ]; then
        echo "public_html was not found at:"
        echo "  $PUBLIC_HTML"
        echo "Run this from the clone that sits next to public_html."
        exit 1
    fi
}

prepare_env() {
    local created=0
    if [ ! -f "$APP_ROOT/.env" ]; then
        cp "$APP_ROOT/.env.example" "$APP_ROOT/.env"
        created=1
        echo "Created .env from .env.example"
    fi

    "$PHP_BIN" "$APP_ROOT/scripts/lib/env.php" prepare "$APP_ROOT/.env" "$created" "$(basename "$DOMAIN_ROOT")"
}

require_database() {
    "$PHP_BIN" "$APP_ROOT/scripts/lib/env.php" check "$APP_ROOT/.env"
}

ensure_app_key() {
    if ! grep -q '^APP_KEY=base64:' "$APP_ROOT/.env"; then
        (cd "$APP_ROOT" && "$PHP_BIN" artisan key:generate --force)
    fi
}

install_php_dependencies() {
    if ! command -v composer >/dev/null 2>&1; then
        echo "composer was not found on this server."
        exit 1
    fi
    (cd "$APP_ROOT" && composer install --no-dev --optimize-autoloader --no-interaction)
}

require_committed_build() {
    if [ ! -f "$APP_ROOT/public/build/manifest.json" ]; then
        echo "public/build is missing. Run npm run build, commit public/build, and pull again."
        exit 1
    fi
    echo "Using committed frontend build in public/build."
}

prepare_storage() {
    mkdir -p \
        "$APP_ROOT/storage/framework/cache/data" \
        "$APP_ROOT/storage/framework/sessions" \
        "$APP_ROOT/storage/framework/views" \
        "$APP_ROOT/storage/logs" \
        "$APP_ROOT/storage/app/public" \
        "$APP_ROOT/bootstrap/cache"
    chmod -R ug+rwx "$APP_ROOT/storage" "$APP_ROOT/bootstrap/cache"
}

write_front_controller() {
    local destination="$PUBLIC_HTML/index.php"
    local temporary="$PUBLIC_HTML/index.php.new"
    local relative="../$APP_DIR_NAME"

    sed \
        -e "s#__DIR__.'/../storage#__DIR__.'/${relative}/storage#g" \
        -e "s#__DIR__.'/../vendor#__DIR__.'/${relative}/vendor#g" \
        -e "s#__DIR__.'/../bootstrap#__DIR__.'/${relative}/bootstrap#g" \
        "$APP_ROOT/public/index.php" > "$temporary"

    if [ -f "$destination" ] && cmp -s "$destination" "$temporary"; then
        rm -f "$temporary"
        echo "public_html/index.php already points at ../$APP_DIR_NAME"
        return
    fi

    if [ -f "$destination" ]; then
        cp "$destination" "$destination.backup.$(date +%Y%m%d_%H%M%S)"
    fi
    mv "$temporary" "$destination"
    echo "Wrote public_html/index.php -> ../$APP_DIR_NAME"
}

link_storage() {
    local link="$PUBLIC_HTML/storage"
    local target="$APP_ROOT/storage/app/public"
    mkdir -p "$target"
    if [ -e "$link" ] && [ ! -L "$link" ]; then
        echo "public_html/storage exists and is not a symlink. Left it in place."
        return
    fi
    ln -sfn "$target" "$link"
}

publish_public_html() {
    echo "Publishing public/ to $PUBLIC_HTML"

    if [ -f "$PUBLIC_HTML/index.html" ] && [ ! -f "$APP_ROOT/public/index.html" ]; then
        mv "$PUBLIC_HTML/index.html" "$PUBLIC_HTML/index.html.hostinger-default"
        echo "Moved the default index.html aside so index.php is served."
    fi

    if command -v rsync >/dev/null 2>&1; then
        rsync -a --exclude 'index.php' --exclude 'storage' --exclude 'hot' \
            "$APP_ROOT/public/" "$PUBLIC_HTML/"
    else
        (cd "$APP_ROOT/public" && find . -type f ! -name 'index.php' ! -name 'hot' ! -path './storage/*' -print0) |
            while IFS= read -r -d '' file; do
                mkdir -p "$PUBLIC_HTML/$(dirname "$file")"
                cp "$APP_ROOT/public/$file" "$PUBLIC_HTML/$file"
            done
    fi

    publish_vite_build
    write_front_controller
    link_storage
}

publish_vite_build() {
    local source="$APP_ROOT/public/build"
    local destination="$PUBLIC_HTML/build"

    if [ ! -f "$source/manifest.json" ]; then
        echo "public/build/manifest.json was not found. The Vite build must be in git before deploy."
        exit 1
    fi

    rm -rf "$destination"
    mkdir -p "$destination"

    if command -v rsync >/dev/null 2>&1; then
        rsync -a "$source/" "$destination/"
    else
        cp -a "$source/." "$destination/"
    fi

    echo "Copied public/build to $destination"
}
