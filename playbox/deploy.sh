#!/usr/bin/env bash
# Deploy the parsed Playbox-style frontend and make it the ibody.live homepage.
# Run as root: sudo bash /home/ibody/ibody-repo/playbox/deploy.sh
set -euo pipefail
SRC="${1:-/home/ibody/ibody-repo/playbox}"
DST=/var/www/ibody.live/playbox
ROUTER=/var/www/ibody.live/router.php

install -d -m 755 "$DST"
cp -a "$SRC"/. "$DST"/
chown -R www-data:www-data "$DST"
find "$DST" -type f -exec chmod 644 {} +
find "$DST" -type d -exec chmod 755 {} +

if grep -Fq "header('Location: /en/', true, 302);" "$ROUTER"; then
  cp -a "$ROUTER" "$ROUTER.bak-preplaybox-$(date +%Y%m%d-%H%M%S)"
  python3 - "$ROUTER" <<'PY'
import pathlib, sys
p = pathlib.Path(sys.argv[1])
s = p.read_text(encoding='utf-8')
old = "header('Location: /en/', true, 302);"
new = "header('Location: /playbox/', true, 302);"
assert s.count(old) == 1, f'expected one redirect, got {s.count(old)}'
p.write_text(s.replace(old, new), encoding='utf-8')
PY
  echo "router.php: / -> /playbox/ (backup saved)"
else
  echo "router.php: already switched or changed; left untouched"
fi

echo "Deployed to $DST"
