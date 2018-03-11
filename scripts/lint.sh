#!/usr/bin/env bash
# Lint every PHP file in the project with the PHP CLI.
set -euo pipefail

cd "$(dirname "$0")/.."

status=0
while IFS= read -r -d '' file; do
    if php -l "$file" >/dev/null; then
        echo "OK  $file"
    else
        status=1
    fi
done < <(find . -path ./.git -prune -o -name '*.php' -print0 | sort -z)

if [ "$status" -ne 0 ]; then
    echo "PHP lint failed." >&2
fi
exit "$status"
