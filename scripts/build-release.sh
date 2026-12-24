#!/usr/bin/env bash
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
version="$1"
[[ "$version" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]]
grep -Fxq " * Version: $version" "$root/mgd-eu-label-woocommerce.php"

package=mgd-eu-label-woocommerce
stage="$root/.tmp/release-$version"
mkdir -p "$stage/$package" "$root/dist"
cp -R "$root/mgd-eu-label-woocommerce.php" "$root/src" "$root/assets" "$root/README.md" "$root/LICENSE" "$root/MGD-HINWEISE.md" "$stage/$package/"
zipfile="$root/dist/$package-$version.zip"
test ! -e "$zipfile"
(cd "$stage" && zip -X -qr "$zipfile" "$package")
(cd "$root/dist" && shasum -a 256 "$package-$version.zip" > "$package-$version.zip.sha256")
unzip -tq "$zipfile"
