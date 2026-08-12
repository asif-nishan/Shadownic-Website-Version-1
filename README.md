# Shadownic Soft — Laravel 12 Dynamic CMS

## Requirements
- PHP 8.2+
- MySQL 8+ (or compatible MySQL/MariaDB)
- Composer
- PHP extensions required by Laravel and the installed packages, including PDO MySQL, Mbstring, OpenSSL, Fileinfo, XML/DOM, Ctype, JSON and Tokenizer.

## Local installation

1. Create a MySQL database named `lar`.
2. Copy `.env.example` to `.env` if needed.
3. Set the database credentials in `.env`.
4. Generate the application key:
   ```bash
   php artisan key:generate
   ```
5. Install dependencies:
   ```bash
   composer install
   ```
6. Run migrations and seed demo/admin data:
   ```bash
   php artisan migrate --seed
   ```
   For a completely new development database:
   ```bash
   php artisan migrate:fresh --seed
   ```
7. Link storage if needed:
   ```bash
   php artisan storage:link
   ```
8. Clear cached configuration/views:
   ```bash
   php artisan optimize:clear
   ```
9. Start the application:
   ```bash
   php artisan serve
   ```

## Admin

URL:
`/admin/login`

Seeded administrator:
- Email: `admin@shadownicsoft.com`
- Password: `ChangeMe123!`

Change the password before production use.

## Important fixes included

- Prevented `site_settings` queries from running before the table exists, allowing migrations to run normally.
- Fixed portfolio/case-study route data so homepage and portfolio links resolve to the correct named routes.
- Added safe route fallbacks in portfolio views.
- Fixed admin content form serialization for scalar structured fields such as `case_study_route`.
- Repaired and verified Blade syntax in the admin layout and other views.
- Updated local `.env` defaults for MySQL and lightweight file/sync/cache drivers.
- Added dynamic company/site settings, logo/favicon upload, SEO fields, social links and AdSense field.
- Preserved dynamic Services, Solutions, Portfolio and Blog management.

## Production notes

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Use a strong unique `APP_KEY`.
- Configure real database credentials.
- Configure mail and queue infrastructure if required.
- Review privacy policy, terms, contact information and AdSense content before publishing.
