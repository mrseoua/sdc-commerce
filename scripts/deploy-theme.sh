#!/usr/bin/env bash
# Run manually from the staging checkout; does not activate the theme.
set -euo pipefail
repo="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd -P)"
base="$(dirname -- "$repo")"
src="$repo/themes/sdc-premium"
wp="$base/www"
themes="$wp/wp-content/themes"
dest="$themes/sdc-premium"
[[ -f "$wp/wp-config.php" && -f "$wp/wp-includes/version.php" && -f "$src/style.css" && -f "$src/index.php" ]]
[[ "$(realpath "$themes")" == "$themes" && "$(realpath "$src")" == "$src" ]]
[[ ! -L "$dest" ]]
if [[ -e "$dest" ]]; then
  [[ -d "$dest" && "$(realpath "$dest")" == "$dest" ]]
  [[ -z "$(find "$dest" -type l -print -quit)" ]]
fi
[[ -z "$(find "$src" -type l -print -quit)" ]]
# Batch lint without process substitution (/dev/fd is unavailable on some shared hosts).
# GNU find returns nonzero if any batched -exec invocation fails.
find "$src" -type f -name '*.php' -exec bash -c '
  for file in "$@"; do
    php -l "$file" || exit 1
  done
' bash {} +
# Upgrade the existing local CLI importer, without editing the Cron wrapper.
# Only the explicitly managed staging file is replaced, atomically.
[[ "$base" == "/home/fv630979/sdc-dev.mrseo.com.ua" ]]
importer="$repo/scripts/import-catalog-v2.php"
[[ -f "$importer" && ! -L "$importer" && ! -L "$base/catalog-import.php" ]]
php -l "$importer"
mkdir -p -- "$dest"
cp -R -- "$src/." "$dest/"
if ! cmp -s "$importer" "$base/catalog-import.php"; then
  tmp="$(mktemp "$base/.catalog-import.XXXXXX")"
  trap 'rm -f -- "$tmp"' EXIT
  install -m 700 -- "$importer" "$tmp"
  mv -f -- "$tmp" "$base/catalog-import.php"
fi
printf 'SDC theme deployed: %s\n' "$(git -C "$repo" rev-parse --short HEAD)"
