# Playbox-style frontend (ibody.live)

Parsed from https://www.playbox.com/ and rebuilt as a static frontend.

## What is included

- Faithful dark UI: header, blue banner, Explore/Collection/Train tabs, filter pills, masonry grid, badges, pagination, footer, 18+ gate.
- 8 API categories and 8 filter chips, search, favorites, tag filter, video player modal.
- 233 catalog items from the first page of every category plus the ranked feed.
- 203 local MP4 files + 233 local poster images (`media/`, ~910 MB, excluded from git).
- Data snapshot: `data.json`.

## Source API

- `https://api.playbox.com/api/model/categories`
- `https://api.playbox.com/api/feed/ranked?limit=30`
- `https://api.playbox.com/api/model/explore/{categoryId}?page=1`

## Run locally

```bash
cd playbox && python3 -m http.server 8088
# open http://127.0.0.1:8088/index.html
```

## Deploy to ibody.live

Requires write access to `/var/www/ibody.live` (root or www-data group):

```bash
sudo bash playbox/deploy.sh
```

Then point `/` to the clone (nginx `location = /` → `playbox/index.html`, or change the
redirect in `router.php` from `/en/` to `/playbox/`).
