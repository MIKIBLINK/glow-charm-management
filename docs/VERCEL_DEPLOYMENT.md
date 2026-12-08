# Glow & Charm: Vercel Hobby Deployment

This project is Laravel 12.70.1 with PHP `^8.2`, Vite 5, and MySQL. It is a server-rendered Laravel application; all requests are routed through Laravel's `public/index.php`. Vercel's container-backed Functions run it in FrankenPHP/PHP 8.4. The container is stateless, so production database state and uploaded files must live outside the container.

## What is configured

- `Dockerfile.vercel` installs PHP 8.4 with `pdo_mysql`, image, internationalization, ZIP, EXIF, and OPcache extensions; installs Composer production dependencies; runs the Vite build; and serves only `public/` through FrankenPHP.
- `Caddyfile` routes real files (including the Vite build) as static assets and all other paths to Laravel.
- `vercel.json` selects Vercel's Container framework preset. The root `Dockerfile.vercel` builds and runs the Laravel application.
- Public uploads use a configurable local disk for development and an S3-compatible disk for production. Private payment proofs use a separate private disk and remain behind the admin download route.
- Sessions and shared Laravel cache use MySQL in production. A new additive migration creates the `cache` and `cache_locks` tables.
- PHP upload settings and payment proof validation remain below Vercel's request-body limit.

## Before connecting GitHub

1. Commit the intended changes to `main`; this checkout currently reports branch `naga`, so confirm or merge the correct branch before connecting the deployment.
2. Vercel Hobby cannot connect to repositories owned by GitHub organizations. If `MIKIBLINK` is an organization, use a personal-owned mirror or a Vercel paid team for this repository.
3. Import the repository and set the project Root Directory to the Laravel repository root (`.`). Set Framework Preset to **Container**. Turn off custom Build Command, Install Command, and Output Directory overrides; do not set `public`, `dist`, or `public/build` as Vercel's output directory.
4. The Dockerfile installs Node dependencies with `npm ci`, runs `npm run build`, then installs Composer dependencies and serves Laravel through FrankenPHP/Caddy. Confirm a deployment is building the commit that contains `vercel.json` and `Dockerfile.vercel`; older commits will not use this configuration.
5. Build locally with Docker and Vercel CLI if available (`vercel dev` / `vercel build`) before production.

## External services to provision

1. **MySQL:** use a managed MySQL 8-compatible database with TLS and a public endpoint reachable by Vercel containers. Prefer a provider with connection pooling. Container images do not currently support Vercel Secure Compute or static outbound IPs, so do not depend on an IP allowlist that requires fixed Vercel egress.
2. **Object storage:** provision S3-compatible storage (AWS S3, Cloudflare R2, or equivalent). Use a public bucket or public media prefix for avatars, products, and services, and a private bucket for payment proofs. Scope credentials to only those buckets. Copy existing local uploads to the remote storage using the same relative object keys before switching traffic.
3. **Email:** configure an SMTP provider for Laravel's password reset emails and notifications.
4. **SMS:** this checkout currently uses Laravel's email password-reset broker (`email`), not the requested phone/PIN flow. No SMS provider or PIN recovery implementation is present; configure that feature separately before claiming phone recovery is available.

## Vercel environment variables

Set these in **Vercel Project → Settings → Environment Variables**. Use separate values for Production and Preview, and do not commit them to `.env` files.

| Variable | Production value |
|---|---|
| `APP_NAME` | `Glow & Charm Beauty Clinic` |
| `APP_ENV` | `production` |
| `APP_KEY` | Generate once with `php artisan key:generate --show`; keep stable for this environment |
| `APP_DEBUG` | `false` |
| `APP_URL` | The final HTTPS domain, e.g. `https://glowcharm.example` |
| `APP_TIMEZONE` | `Asia/Phnom_Penh` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | Managed MySQL hostname |
| `DB_PORT` | Provider's MySQL port, normally `3306` |
| `DB_DATABASE` | Production schema name |
| `DB_USERNAME` | Restricted application account |
| `DB_PASSWORD` | Secret from the provider |
| `MYSQL_ATTR_SSL_CA` | Optional provider CA file path only if the provider requires a CA bundle in the image |
| `SESSION_DRIVER` | `database` |
| `SESSION_LIFETIME` | `120` |
| `SESSION_SECURE_COOKIE` | `true` |
| `SESSION_SAME_SITE` | `lax` |
| `CACHE_STORE` | `database` |
| `CACHE_PREFIX` | `glow_charm_prod_` |
| `FILESYSTEM_DISK` | `public` |
| `PUBLIC_DISK_DRIVER` | `s3` |
| `PUBLIC_DISK_VISIBILITY` | `public` for AWS S3 ACL-enabled buckets; `private` for R2 |
| `PRIVATE_DISK_DRIVER` | `s3` |
| `AWS_ACCESS_KEY_ID` | Restricted object storage access key |
| `AWS_SECRET_ACCESS_KEY` | Object storage secret |
| `AWS_DEFAULT_REGION` | Provider region (R2 uses `auto`) |
| `AWS_PUBLIC_BUCKET` | Public media bucket name |
| `AWS_PRIVATE_BUCKET` | Private payment-proof bucket name |
| `AWS_ENDPOINT` | S3-compatible endpoint (required for R2 and other compatible providers) |
| `AWS_PUBLIC_URL` | Public base URL for the public bucket/CDN, with no object key appended |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` if required by the provider; otherwise `false` |
| `LOG_CHANNEL` | `stderr` |
| `LOG_LEVEL` | `warning` |
| `QUEUE_CONNECTION` | `sync` |
| `MAIL_MAILER` | `smtp` |
| `MAIL_HOST` | SMTP hostname |
| `MAIL_PORT` | Provider's SMTP port |
| `MAIL_USERNAME` | SMTP username |
| `MAIL_PASSWORD` | SMTP password |
| `MAIL_SCHEME` | `tls` or `smtps`, as required by the provider |
| `MAIL_FROM_ADDRESS` | Verified sender address |
| `MAIL_FROM_NAME` | `Glow & Charm Beauty Clinic` |

For AWS S3, set the endpoint to blank if not needed and use a CDN or bucket URL for `AWS_PUBLIC_URL`. For R2, use its S3 endpoint, `AWS_DEFAULT_REGION=auto`, `PUBLIC_DISK_VISIBILITY=private`, and a public custom domain for `AWS_PUBLIC_URL`; configure public read through the R2 public bucket/custom-domain settings because its S3 API does not support ACLs. Keep private payment proofs in a private bucket; the application streams them only through the admin-authorized endpoint.

## Build and deploy

1. Run `npm install` and commit the generated `package-lock.json`. `Dockerfile.vercel` then uses `npm ci` and `npm run build` for a reproducible asset build.
2. Vercel builds the OCI image from `Dockerfile.vercel`; no static Vite-only output is deployed. Laravel serves `public/build/manifest.json` through `@vite` and Caddy serves the built CSS/JS.
3. Set all environment variables above before the first request. Keep `APP_KEY` stable across redeployments. Do not set `APP_DEBUG=true`.
4. Configure and test Preview with a separate database and object-store credentials first. Confirm login, customer registration, profile/photo updates, product/service images, checkout, and private payment-proof downloads.
5. Back up the destination database. Check `php artisan migrate:status` against that database and compare it with the repository's migration history before running any migration. Do not run `migrate:fresh`, `db:wipe`, or migrations automatically during container startup.
6. The added cache-table migration is additive. After taking a backup and reviewing migration status, run `php artisan migrate --force` once as a release operation against the production DB. Vercel runtime startup does not run migrations.
7. Deploy to Production only after Preview passes. Configure the final custom domain and HTTPS, update `APP_URL`, then redeploy.

## Persistent media and existing files

The app stores public avatar/service/product object keys through the `public` disk and private proof keys through `private`. The production container cannot keep writes to its local filesystem across instances. Before cutover, copy `storage/app/public/` objects into the public bucket and `storage/app/private/` objects into the private bucket, preserving each relative path. The database path values then remain unchanged. Verify representative image URLs and payment-proof downloads before switching traffic. Do not put private payment proofs in the public bucket.

Vercel Function request bodies are limited to 4.5 MB for container-backed functions. This app now caps a payment-proof file at 4 MB to leave room for multipart form overhead; profile photos are limited to 2 MB and service/product images to 3 MB. Do not increase the PHP or Laravel limits beyond the platform cap. Larger uploads need direct-to-object-store upload flows.

## Database backup and restore

Before migration, create and retain a backup outside the Vercel deployment. For MySQL, an operator with authorized database access can use:

```sh
mysqldump --single-transaction --routines --triggers --events --no-tablespaces \
  -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" -p "$DB_DATABASE" > glow-charm-predeploy.sql
```

Restore to a target database only after verifying the target host/schema and that the target contains no data that must be preserved:

```sh
mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" -p "$DB_DATABASE" < glow-charm-predeploy.sql
```

Keep the dump encrypted and access-controlled. Never put it in Git or Vercel's static deployment files. If a migration fails, stop deployment, preserve the failed migration output, and restore the backup to a separate recovery database or use the provider's point-in-time restore; do not drop or recreate tables to force deployment.

## Known release checks

- Production database credentials, database network reachability, SMTP, and object-store credentials must be supplied by the owner; none are stored in this repository.
- No production database is available in this workspace, so migration status and existing records were not inspected. Do not run production migrations until the database owner checks status and takes a backup.
- Phone/PIN password recovery and treatment-image uploads are not present in the code inspected for this deployment task. Current password recovery is email-based, and treatment records have no image upload field/controller.
- Container deployment on Vercel is newly supported; verify the Hobby project can connect to the selected GitHub repository and external services before production cutover.
