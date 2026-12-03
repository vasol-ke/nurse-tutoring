#!/usr/bin/env bash
# Builds dist/everwell-deploy.zip for hosting with only a web File Manager.
# Usage: bash deploy/build.sh   (run from the repository root, needs PHP + Composer)
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="${OUT:-$ROOT/dist}"
STAGE="$(mktemp -d)"
APP="$STAGE/everwell-app"
PUB="$STAGE/public_html"

echo "Staging in $STAGE"
mkdir -p "$APP"
( cd "$ROOT" && tar -cf - \
  --exclude='./.git' --exclude='./vendor' --exclude='./node_modules' --exclude='./dist' \
  --exclude='./.env' --exclude='./.env.backup' --exclude='./database/*.sqlite' \
  --exclude='./tests' --exclude='./.github' --exclude='./phpunit.xml' --exclude='./.phpunit.result.cache' \
  --exclude='./storage/logs/*.log' --exclude='./storage/framework/sessions/[!.]*' --exclude='./storage/framework/views/*.php' \
  --exclude='./storage/framework/cache/data/*' --exclude='./storage/app/private/documents' --exclude='./storage/installed.lock' \
  --exclude='./bootstrap/cache/*.php' --exclude='./deploy' --exclude='./.editorconfig' --exclude='./.styleci.yml' \
  . ) | tar -xf - -C "$APP"

# Production dependencies only. Reuse the local vendor folder (minus git data) to avoid re-downloading.
if [ -d "$ROOT/vendor" ]; then
  ( cd "$ROOT" && tar -cf - --exclude='.git' vendor ) | tar -xf - -C "$APP"
fi
( cd "$APP" && composer install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction --no-progress --no-scripts \
  && composer dump-autoload --no-dev --classmap-authoritative --no-interaction --no-scripts >/dev/null \
  && cp .env.production.example .env && php artisan package:discover --ansi >/dev/null && rm .env )
find "$APP/vendor" -type d \( -name '.git' -o -name 'tests' -o -name 'Tests' -o -name 'docs' \) -prune -exec rm -rf {} + 2>/dev/null || true

# The production template becomes the only .env.example.
mv "$APP/.env.production.example" "$APP/.env.example"

# Block web access if the app folder ever ends up inside the web root.
printf 'Require all denied\n' > "$APP/.htaccess"

# Layout B: public files for a fixed public_html folder, pointing at ../everwell-app
cp -a "$APP/public" "$PUB"
sed -i "s#__DIR__.'/../#__DIR__.'/../everwell-app/#g" "$PUB/index.php"
sed -i "s#\$app->handleRequest(Request::capture());#\$app->usePublicPath(__DIR__);\n\$app->handleRequest(Request::capture());#" "$PUB/index.php"
sed -i "s#^\$appPath = __DIR__.'/..';#\$appPath = __DIR__.'/../everwell-app';#" "$PUB/install.php"

cp "$ROOT/DEPLOY.md" "$STAGE/DEPLOY.md"

mkdir -p "$OUT"
rm -f "$OUT/everwell-deploy.zip"
( cd "$STAGE" && zip -qr -X "$OUT/everwell-deploy.zip" everwell-app public_html DEPLOY.md )
echo "Built $OUT/everwell-deploy.zip ($(du -h "$OUT/everwell-deploy.zip" | cut -f1))"
grep -o "PHP_VERSION_ID >= [0-9]*" "$APP/vendor/composer/platform_check.php" || true
rm -rf "$STAGE"
