# BhadaBinaDalal

> _बहाल बिना दलाल_ — **rent without a broker.**

A direct owner-to-renter rental marketplace for Kathmandu. Owners list rooms and
flats for free, renters search on a map and contact owners directly. No
middlemen, no "just to see the room" fees, no finder's cut.

Most flat-hunting in Kathmandu runs through a chain of agents who each take a
cut and add no real value. BhadaBinaDalal removes them from the loop — and is
built from the ground up to keep them out.

![BhadaBinaDalal — find your next home in Kathmandu without a broker](docs/screenshot.png)

## Features

**For renters**
- Map-based search with marker clustering and distance ranking (Haversine)
- Locality landing pages (`/rentals-in/{area}`) for SEO and local discovery
- Save listings, and get rental alerts when nothing matches your search yet
- Reveal an owner's contact directly — rate-limited and phone-verified
- Make and negotiate rent offers (bid / counter / accept) with owners

**For owners**
- List a property with photos, rent, amenities, and map location — free
- Dashboard for listings, offers received, saved renters, and conversations
- Listings auto-expire after 60 days with one-click renew (keeps stock fresh)

**Anti-broker measures** (stacked, so no single trick gets a middleman through)
- Per-user listing cap + phone-OTP verification
- Renter reports that can shadow-ban abusive posters
- Duplicate detection via geohash + perceptual image hashing
- 60-day listing expiry

**Admin / operations**
- Smart-paste intake: paste a listing from anywhere, get structured fields to
  review and publish on the owner's behalf (owners later claim via OTP)
- Bulk intake pipeline fed by a companion Chrome extension → token-authed API

## Tech stack

- **Backend:** Laravel 13, PHP 8.3, Livewire 4, Sanctum
- **Frontend:** Tailwind CSS 4, Alpine.js, Vite
- **Database:** MySQL (Haversine distance, geohash indexing — no PostGIS needed)
- **Maps:** OpenStreetMap via Leaflet + markercluster
- **Media:** intervention/image (processing), jenssegers/imagehash (dedupe)
- **Auth / chat:** phone OTP (Sparrow SMS); optional Firebase phone-auth and
  in-app chat, feature-flagged via `FIREBASE_ENABLED`

## Project layout

```
app/
  Http/Controllers/    Property, owner, dashboard, reveal, intake API
  Livewire/            PropertyBrowser, BidForm, RentalAlertForm, admin intake…
  Models/              Property, Bid, Conversation, RentalAlert, PropertyReport…
  Services/            ListingParser (smart-paste), image/dedupe helpers
chrome-extension/      Scrapes listing sources → posts to the intake API
database/migrations/   Schema
resources/views/       Blade + Livewire views
routes/web.php         All routes
```

## Local setup

Requires PHP 8.3+, Composer, Node 18+, and MySQL.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate

# set DB_* and service credentials (Sparrow SMS, Firebase, intake token) in .env
php artisan migrate

npm run dev          # Vite dev server
php artisan serve    # app at http://127.0.0.1:8000
```

## Deployment

- **[SETUP-CPANEL.md](SETUP-CPANEL.md)** — shared-hosting (cPanel) deployment
- **[SETUP-FIREBASE.md](SETUP-FIREBASE.md)** — optional phone-auth and chat setup

## License

MIT
