#!/usr/bin/env bash
set -euo pipefail
cd -- "$(dirname -- "$0")"
test -f src/index.php
while IFS= read -r -d '' file; do
    php -l "$file" >/dev/null
done < <(find src -type f -name '*.php' -print0)
php -l build-links.php >/dev/null
rm -rf -- dist
mkdir -p dist
cp -a src/. dist/
while IFS= read -r -d '' file; do
    relative="${file#src/}"
    for lang in pl en szl; do
        prefix=""
        if [[ "$lang" != pl ]]; then prefix="$lang/"; fi
        target="dist/$prefix${relative%.php}.html"
        mkdir -p -- "$(dirname -- "$target")"
        SITE_LANG="$lang" php -d display_errors=stderr -d error_reporting=32767 "$file" > "$target"
        test -s "$target"
        printf 'Generated: %s\n' "$target"
    done
done < <(find src -type f -name index.php -print0)
for lang in pl en szl; do
    prefix=""
    if [[ "$lang" != pl ]]; then prefix="$lang/"; fi
    for script in lab/atlas/atlas.js lab/decipher/app.js; do
        target="dist/$prefix$script"
        mkdir -p -- "$(dirname -- "$target")"
        SITE_LANG="$lang" php -d display_errors=stderr -d error_reporting=32767 -r 'require "src/lang/bootstrap.php"; echo site_compile_js(file_get_contents($argv[1]));' "src/$script" > "$target"
        test -s "$target"
    done
done
find dist -type f -name '*.php' -delete
rm -rf -- dist/lang
php -d display_errors=stderr -d error_reporting=32767 build-links.php
touch dist/.nojekyll
test -s dist/index.html
