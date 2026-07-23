# BhadaBinaDalal

Rent a room or flat in Kathmandu — **without a broker**. A direct owner-to-renter
rental marketplace for Nepal. Owners list for free, renters search and reveal
contact directly. No middlemen, no finder's fees.

Live: https://bhadabinadalal.caffice.com.np

## Features

- Listings with photos, rent, location, and map (OpenStreetMap / Leaflet)
- Location-based search with distance ranking (Haversine)
- Contact-reveal after phone OTP verification
- Anti-broker measures: per-user listing cap, 60-day expiry, renter reports, duplicate detection
- Admin smart-paste intake to onboard listings from other sources
- Optional phone OTP auth and in-app chat (Firebase, feature-flagged)

## Tech stack

- Laravel + Livewire + Tailwind CSS
- MySQL
- OpenStreetMap (Leaflet) for maps
- Sparrow SMS for OTP

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# configure DB + service credentials in .env
php artisan migrate
npm run dev
php artisan serve
```

See [SETUP-CPANEL.md](SETUP-CPANEL.md) for shared-hosting deployment and
[SETUP-FIREBASE.md](SETUP-FIREBASE.md) for the optional phone-auth/chat setup.

## License

MIT
