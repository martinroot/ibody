#!/usr/bin/env bash
# Deploy the parsed Playbox-style frontend to ibody.live
# Run as root (or as a user who can write to /var/www/ibody.live)
set -euo pipefail
SRC="${1:-/home/ibody/ibody-repo/playbox}"
DST=/var/www/ibody.live/playbox
install -d -m 755 "$DST"
cp -a "$SRC"/. "$DST"/
chown -R www-data:www-data "$DST"
find "$DST" -type f -exec chmod 644 {} +
find "$DST" -type d -exec chmod 755 {} +
# Show how to make it the main page (router.php root currently redirects to /en/):
echo "Deployed to $DST"
echo "To make it the homepage, point nginx 'location = /' at $DST/index.html"
echo "or change the redirect in /var/www/ibody.live/router.php from /en/ to /playbox/"
