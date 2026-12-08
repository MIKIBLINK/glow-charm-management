# Glow & Charm Beauty Business Management System

Laravel and Blade application for beauty service scheduling, customer accounts, staff operations, product inventory, orders, manual payment recording, reviews, and reporting.

## Local setup on Windows / XAMPP

Run these commands from `C:\xampp\htdocs\clinic`. Keep the existing `.env` and database connection; do not replace them with the example file.

```powershell
composer install
npm install

# The inspected local configuration uses SQLite. Create the file only if it is absent.
if (!(Test-Path database\database.sqlite)) { New-Item database\database.sqlite -ItemType File | Out-Null }

php artisan key:generate   # only if APP_KEY is empty
php artisan migrate       # additive migrations; never use migrate:fresh or migrate:refresh
php artisan storage:link
npm run build
```

For local development, run `php artisan serve` and `npm run dev` in separate terminals. The existing Apache/XAMPP setup can also serve the `public` directory when its virtual-host and document-root settings point there.

Install the exact PHP dependencies recorded in `composer.lock` with `composer install`. PHP must meet the version constraint in `composer.json` (PHP 8.2 or newer). Do not copy production credentials into source control.

## First administrator and role walkthrough

Create the first administrator interactively. The command prompts for a unique email and a password without putting credentials in source code or command history:

```powershell
php artisan glowcharm:admin
```

Sign in at `/login` with that account. To verify the other roles:

1. Register a customer account at `/register`; customer registration always assigns the customer role.
2. In Admin → Users, create a staff user with a unique email and a temporary password. In Admin → Staff, create that user's staff profile, assign active services, and set the weekly schedule.
3. Sign in with the staff account at `/login`; it should open the staff dashboard. Change the temporary password in Profile.
4. Sign in as the registered customer, browse services, and request an available appointment. The customer sees only their own appointments and orders.

No sample users, credentials, transactions, or customer reviews are seeded. To enable bank transfer checkout, an administrator must enter the clinic's actual bank name, account name, and account number in Admin → Settings. Until all three are configured, checkout only offers cash. Transfer slips are private and require administrator access to download. A submitted slip remains unverified until an administrator records received funds.

## Mail and password resets

Password-reset pages use Laravel's password broker. Configure real mail transport settings in the deployment environment before expecting reset emails. No mail account or credentials are included in this repository. Appointment/order reminders are in-app only; no scheduler or queue worker is configured here.

## Tests and checks

Run the test suite after installing dependencies:

```powershell
php artisan test
php artisan route:list
```

The feature tests cover customer role assignment, customer appointment ownership, forged booking-time rejection, authoritative order totals and stock deduction, and negative-stock prevention.

## Deployment notes

- Back up the configured database and uploaded files before applying reviewed migrations.
- Set `APP_ENV=production`, `APP_DEBUG=false`, the real `APP_URL`, database, session, mail, and filesystem settings outside source control.
- Ensure `storage` and `bootstrap/cache` are writable by the web process, and serve only Laravel's `public` directory.
- Build frontend assets with `npm run build`; run `php artisan storage:link` for public service/product/profile images when using local storage.
- Local payment attachments use the private local disk. Vercel production must use the configured private S3-compatible disk; never expose payment proofs through a public storage link.
- Review and run additive migrations deliberately; this repository has not been deployed or migrated against a live database.

For Vercel's Laravel container deployment, MySQL, S3-compatible media, environment variables, migration safety, and backup/restore steps, follow [docs/VERCEL_DEPLOYMENT.md](docs/VERCEL_DEPLOYMENT.md).
