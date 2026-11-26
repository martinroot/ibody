#!/usr/bin/env bash
# Public-site acceptance test for the Playbox-style ibody.live replica.
# Run from anywhere: bash /home/ibody/ibody-repo/playbox/tests/verify_deploy.sh
set -uo pipefail
BASE=https://ibody.live
fail=0
ok(){ echo "PASS: $1"; }
bad(){ echo "FAIL: $1"; fail=1; }

html=$(curl -fsSL "$BASE/" 2>/dev/null || true)
grep -q 'id="grid"' <<<"$html" && ok "homepage serves replica (id=grid)" || bad "homepage still old redirect"

grep -q 'Custom Image to Video' <<<"$(curl -fsSL "$BASE/playbox/index.html" 2>/dev/null || true)" \
  && ok "replica index reachable at /playbox/" || bad "replica index missing at /playbox/"

curl -fsSL "$BASE/playbox/data.json" 2>/dev/null | python3 -c '
import json,sys
d=json.load(sys.stdin)
assert len(d["items"])==233, len(d["items"])
assert sum(1 for x in d["items"] if x["video"])==203
' && ok "data.json: 233 items / 203 videos" || bad "data.json missing or wrong counts"

code=$(curl -sS -o /dev/null -w '%{http_code}' -H 'Range: bytes=0-1023' \
  "$BASE/playbox/media/68e8ee8844453590ab10f429.mp4" 2>/dev/null || echo 000)
[ "$code" = 206 ] || [ "$code" = 200 ] \
  && ok "local MP4 served (HTTP $code)" || bad "MP4 not served (HTTP $code)"

code=$(curl -sS -o /dev/null -w '%{http_code}' \
  "$BASE/playbox/media/68e8ee8844453590ab10f429.jpg" 2>/dev/null || echo 000)
[ "$code" = 200 ] && ok "local poster served (HTTP $code)" || bad "poster not served (HTTP $code)"

exit $fail
