# BhadaBinaDalal — Chrome extension

Drop a "+ Send to BhadaBinaDalal" button onto every Facebook group / Hamrobazar post.
Click it → the post text + URL ships to `/api/admin/intake/capture` on your server →
appears as a pending capture on `/admin/intake/bulk` for you (or a VA) to Claude-parse and publish.

## What it does

- **Content script** runs on `facebook.com` and `hamrobazar.com`, finds visible posts, injects a small green pill button in the top-right of each one.
- **Background service worker** receives capture events and POSTs to your server using a static bearer token (`INTAKE_API_TOKEN`).
- **Popup** lets the user set the base URL + token + (optional) their email for attribution. Includes a "Save &amp; test connection" button.

## Install (development / unpacked)

1. In your Laravel `.env`, set a strong token:
   ```
   INTAKE_API_TOKEN=$(php -r "echo bin2hex(random_bytes(24));")
   ```
   Run `php artisan config:clear`.

2. Open Chrome → `chrome://extensions` → enable **Developer mode** (top-right).

3. Click **Load unpacked** → pick this `chrome-extension/` folder.

4. Pin the extension. Click its icon → enter:
   - **Base URL**: `https://bhadabinadalal.com` (or `http://127.0.0.1:8000` for local dev)
   - **Intake token**: same string as `INTAKE_API_TOKEN` in `.env`
   - **Your email**: optional, used for capture attribution
   - Click **Save &amp; test connection**. You should see "✓ Auth OK. Endpoint reachable."

5. Browse a rental Facebook group (e.g. "Kathmandu Rooms & Flats"). Each post gets a green pill — click it. The pill turns to ✓ Sent.

6. On your laptop, log into BhadaBinaDalal as an admin → user dropdown → **⚡ Admin · Intake** → "Bulk mode" → click **📥 Load N pending captures** → review + publish.

## Distributing to VAs

- Zip the `chrome-extension/` folder and share it with your VA(s). They follow the same Install steps.
- Give each VA their own browser profile to avoid Facebook account cross-contamination. The token can be the same — captures are tagged by `captured_by_email` if they set it.

## Limitations of v0.1

- **No photo capture.** Facebook serves images behind signed short-lived URLs, so we can't reliably download them from the server side. Photos still need to be uploaded manually during the parse step.
- **FB DOM changes break selectors.** The button may stop appearing on FB feed posts when Meta ships a layout update. Update `POST_SELECTORS` in `content.js` to match the current markup.
- **No de-duplication of captures.** If you click the same post twice, two captures are created. The bulk-parse page lets you skip duplicates after parsing.
- **No icons shipped** — see `icons/README.txt` to add your own.

## Architecture

```
content.js  →  background.js  →  POST /api/admin/intake/capture  →  intake_captures row
   (DOM)        (fetch + auth)        (IntakeTokenAuth middleware)      (Eloquent)

then later, in your Laravel admin:

/admin/intake/bulk  →  loadFromCaptures()  →  ListingParser::parseMany (Http::pool → Claude)
                                                   ↓
                                   per-row [Publish] → posted-on-behalf Property
```

## Files

| File | Purpose |
|---|---|
| `manifest.json` | Manifest V3 declaration: permissions, content scripts, background worker, popup |
| `content.js` | DOM scraper. Walks `[role="article"]` and similar, injects the capture button |
| `content.css` | Pill button styling |
| `background.js` | Message handler, fetch wrapper for the API |
| `popup.html` + `popup.js` | Config form (base URL, token, email) + connection test |
| `icons/` | Extension icon placeholders |
