#!/bin/bash
# Later deploys. Pulls the latest main branch, migrates, and republishes public_html.
# Does not seed, so demo passwords are not reset.
#
# From the clone:
#   ./scripts/deploy-to-public-html.sh

set -euo pipefail

source "$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/lib/hostinger.sh"
hostinger_init
require_php
require_app_root

cd "$APP_ROOT"

echo "Deploying SecureWatch from $APP_ROOT"
echo "Web root: $PUBLIC_HTML"

if [ -d "$APP_ROOT/.git" ]; then
    git pull --ff-only
fi

require_database
require_committed_build
install_php_dependencies
prepare_storage

"$PHP_BIN" artisan migrate --force
"$PHP_BIN" artisan optimize:clear

publish_public_html

echo
echo "Deploy finished."
