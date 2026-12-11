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
find "$src" -type f -name '*.php' -exec php -l {} \;
# Check every PHP file individually and stop on any failed lint.
while IFS= read -r -d '' file; do php -l "$file" >/dev/null || exit 1; done < <(find "$src" -type f -name '*.php' -print0)
mkdir -p -- "$dest"
cp -R -- "$src/." "$dest/"
printf 'SDC theme deployed: %s\n' "$(git -C "$repo" rev-parse --short HEAD)"
