# Deploying BhadaBinaDalal to cPanel shared hosting (Nepal)

Target hosting: **Prabhu Host MCLOUD P1/P2** (Rs 499/mo) or similar with cPanel + MySQL + SSH access. This guide assumes shared hosting, not a VPS.

> If your host **doesn't have SSH**, the `composer install` and `php artisan migrate` steps are harder — you'll either need to upload `vendor/` directly and use a web-based migration runner, or upgrade to a plan with SSH.

---

## 1. Pre-flight: confirm the host can run this app

Before purchasing, verify with the provider:

- [ ] **PHP 8.3+** available via cPanel MultiPHP Manager. (Laravel 13 requires this.)
- [ ] **MySQL 5.7+ or MariaDB 10.5+** (we use standard SQL, nothing fancy).
- [ ] **SSH access** enabled or available on request (for Composer + artisan).
- [ ] **Outbound HTTPS** allowed (needed for Firebase, OpenStreetMap tiles, image uploads).
- [ ] **Cron jobs** allowed (for the sitemap regen, queue if you add it later).
- [ ] **Document root** can be pointed to a subdirectory (we need `/public` to be the docroot, not the project root).

## 2. Build assets locally

cPanel hosts don't run npm. You build on your laptop and upload the compiled output.

```bash
# On your local machine
git pull origin main          # (when you have a repo)
composer install --no-dev --optimize-autoloader
npm ci
npm run build                 # writes to public/build/
```

Don't commit `public/build/` to git — it's regenerated every deploy. But for upload, you need it.

## 3. Create the production database

In cPanel → **MySQL® Databases**:

1. Create a database (e.g. `cpaneluser_bhada`).
2. Create a user (e.g. `cpaneluser_dev`) with a strong password.
3. Add the user to the database with **ALL PRIVILEGES**.
4. Note the values — cPanel typically prefixes both DB and user with your cPanel username.

## 4. Upload the project

Two routes — choose one:

### Option A: SSH + git (preferred)

```bash
# On the server, via cPanel terminal
cd ~
git clone https://github.com/yourname/bhadabinadalal.git
cd bhadabinadalal
composer install --no-dev --optimize-autoloader
```

Then upload the locally-built `public/build/` folder via SFTP/cPanel File Manager into `bhadabinadalal/public/build/`.

### Option B: Zip + upload via File Manager

```bash
# On your laptop
composer install --no-dev --optimize-autoloader
npm ci && npm run build
zip -r bhadabinadalal-deploy.zip . -x ".git/*" "node_modules/*" "storage/logs/*" ".env"
```

Upload the zip via cPanel File Manager, extract to `~/bhadabinadalal/`.

## 5. Configure `.env`

Copy `.env.example` to `.env` (or upload your `.env` directly — **never** into a public-accessible folder). At minimum:

```dotenv
APP_NAME=BhadaBinaDalal
APP_ENV=production
APP_KEY=                  # generate with php artisan key:generate
APP_DEBUG=false
APP_URL=https://bhadabinadalal.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cpaneluser_bhada
DB_USERNAME=cpaneluser_dev
DB_PASSWORD=your_db_password

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
FILESYSTEM_DISK=public

MAIL_MAILER=smtp           # use cPanel's mail SMTP
MAIL_HOST=mail.bhadabinadalal.com
MAIL_PORT=465
MAIL_USERNAME=noreply@bhadabinadalal.com
MAIL_PASSWORD=...
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=noreply@bhadabinadalal.com
MAIL_FROM_NAME="${APP_NAME}"

FIREBASE_ENABLED=true       # once you've followed SETUP-FIREBASE.md
FIREBASE_PROJECT_ID=...
# ... (see SETUP-FIREBASE.md)
```

Run via cPanel terminal:

```bash
cd ~/bhadabinadalal
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=AmenitySeeder --force      # seeds the amenity catalog only
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 6. Point the domain to the `public/` folder

cPanel won't serve from `public/` by default. Two options:

### Option A (recommended): point document root via cPanel

In **Domains** → **Manage** → set Document Root to `bhadabinadalal/public`. Save.

### Option B: move `public/` contents into `public_html/`

If your host won't change the document root, move everything in `public/` into `public_html/`, then edit `public_html/index.php` to fix the two relative paths:

```php
require __DIR__.'/../bhadabinadalal/vendor/autoload.php';
$app = require_once __DIR__.'/../bhadabinadalal/bootstrap/app.php';
```

## 7. File permissions

Via cPanel File Manager or SSH:

```bash
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/app/public storage/framework storage/logs
```

If `storage/` is owned by a different user (e.g. `nobody`), set ownership accordingly.

## 8. Schedule cron jobs

In cPanel → **Cron Jobs**:

```
* * * * * cd /home/cpaneluser/bhadabinadalal && php artisan schedule:run >> /dev/null 2>&1
```

Laravel's scheduler will then run any future scheduled tasks (sitemap regen, OTP expiry cleanup, etc.).

## 9. SSL certificate

cPanel hosts include **Let's Encrypt** SSL — enable it in **SSL/TLS Status**. After enabling, force HTTPS in `.htaccess` (already configured in our Laravel app via `AppServiceProvider::boot()` when `APP_ENV=production`).

## 10. Smoke-test

- [ ] Visit your domain — homepage loads with the Kathmandu hero
- [ ] `/rentals` — listings render
- [ ] `/sitemap.xml` — XML returns 200
- [ ] `/register` — form works, user is created in MySQL
- [ ] `/verify-phone` — Firebase reCAPTCHA appears (if `FIREBASE_ENABLED=true`)
- [ ] Submit a property → photo uploads to `storage/app/public/property-photos/`
- [ ] `/dashboard` shows your account stats

## 11. Deploy updates later

```bash
# Local
git push origin main
npm run build

# Server (via SSH)
cd ~/bhadabinadalal
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan view:cache
php artisan route:cache
```

Upload the fresh `public/build/` after `npm run build` locally.

## Known shared-hosting limitations

- **No long-running processes** — if you add queues, you'll need a Cron-based queue worker rather than `php artisan queue:work --daemon`. Use `php artisan queue:work --stop-when-empty` on a 1-minute cron instead.
- **Limited memory & CPU** — image-heavy property listings can hit memory limits. The `intervention/image` package we use defaults to ~256MB; raise `memory_limit` via `php.ini` in cPanel if you need.
- **No Redis by default** — we configured `database` driver for sessions/cache/queues, which works on MySQL.

## When to upgrade to VPS

Move to **Prabhu VPS CL11 (Rs 1,500/mo)** once any of these hits:

- More than ~5,000 listings (Haversine queries start to lag on shared CPU)
- More than ~1,000 monthly active users (session table grows)
- You need to bring back PostgreSQL + PostGIS for advanced geo queries
- You want a queue worker that's not cron-driven

The codebase is set up so you can flip back to PostgreSQL by changing `DB_CONNECTION=pgsql` + re-running migrations — no app-code changes needed.
