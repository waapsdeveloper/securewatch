#!/bin/bash
# First-time install on Hostinger.
#
# Expected layout:
#   securewatch.guardwatch.pro/public_html
#   securewatch.guardwatch.pro/securewatch
#
# From the clone:
#   chmod +x scripts/setup.sh scripts/deploy-to-public-html.sh
#   ./scripts/setup.sh
#
# Create the MySQL database in hPanel first. Put DB_DATABASE, DB_USERNAME,
# and DB_PASSWORD in .env, or pass them for this run:
#   DB_DATABASE=name DB_USERNAME=user DB_PASSWORD=secret ./scripts/setup.sh

set -euo pipefail

source "$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/lib/hostinger.sh"
hostinger_init
require_php
require_app_root

cd "$APP_ROOT"

echo "Setting up SecureWatch in $APP_ROOT"
echo "Web root: $PUBLIC_HTML"

prepare_env
require_database
require_committed_build
install_php_dependencies
ensure_app_key
prepare_storage

"$PHP_BIN" artisan migrate --force
"$PHP_BIN" artisan db:seed --force
"$PHP_BIN" artisan optimize:clear

publish_public_html

echo
echo "Setup finished."
echo "Company admin: companyadmin@email.com / admin123$"
echo "Next deploy: ./scripts/deploy-to-public-html.sh"
