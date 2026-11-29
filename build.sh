#!/usr/bin/env bash
set -euo pipefail
cd -- "$(dirname -- "$0")"
test -f src/index.php
rm -rf -- dist
mkdir -p dist
cp -a src/. dist/
rm -rf -- dist/dodatki/lancuchy
rm -f -- dist/papers/2027optimizing.pdf dist/papers/2027quantitative.pdf
while IFS= read -r -d '' file; do
    php -d display_errors=stderr -d error_reporting=32767 "$file" > "${file%.php}.html"
    test -s "${file%.php}.html"
    printf 'Generated: %s\n' "${file%.php}.html"
done < <(find dist -type f -name index.php -print0)
find dist -type f -name '*.php' -delete
touch dist/.nojekyll
test -s dist/index.html
