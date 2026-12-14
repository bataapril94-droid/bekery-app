<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Bakery booking system

Customers can create an account and sign in at `/login`. Customers and administrators use the same sign-in form; administrators are redirected to the dashboard and customers to the booking page. Customer accounts cannot access the administrator dashboard. The catalog and booking flow use the existing MySQL tables.

Administrators can manage cakes at `/admin/cakes`, update order status and review bookings at `/dashboard`, and manually verify reported payments. The site does not process online payments; deposits remain pending until an administrator confirms receipt.

The customer homepage, cake details, and booking flow are built in React and TypeScript (`.tsx`) with shadcn/ui-style components. Laravel continues to provide page data, authentication, and booking validation; login and admin pages remain Blade views.

## Local setup

Configure `.env` to connect to a MySQL-compatible server (`DB_CONNECTION=mysql`, host, port, database, username, and password). Create the configured database on that server, then run:

```bash
composer install
php artisan config:clear
php artisan migrate
php artisan db:seed --class="Database\Seeders\CakeProductSeeder"
npm ci
npm run build
```

To configure the admin, set `ADMIN_NAME`, `ADMIN_EMAIL`, and a strong `ADMIN_PASSWORD` in `.env`, then run:

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
```

The seeder creates or updates the admin account from those environment values and adds the starter cake catalog. No default admin password is provided.

## Testing

Run the application with `php artisan serve`, then open `http://127.0.0.1:8000`. Customers can browse cakes and submit bookings; the configured administrator can sign in and manage cakes, bookings, and manual payment verification.

Run the automated suite with:

```bash
php artisan test
```

## Railway deployment

Railway builds this project with the included Dockerfile. It uses PHP 8.4, installs the Composer production dependencies and MySQL PDO extension, builds the Vite assets, and runs Apache against Laravel's `public` directory. The entrypoint binds Apache to Railway's `PORT`, applies only pending migrations with `php artisan migrate --force`, then caches Laravel config, routes, and views. It never runs `migrate:fresh`.

1. Push this repository to GitHub and create a Railway project from it. Let Railway use the checked-in `railway.json` and Dockerfile.
2. Add a Railway MySQL service to the project. In the Laravel web service, add these variables and adjust `MySQL` if your database service has a different name:

   ```text
   APP_KEY=<output of php artisan key:generate --show>
   APP_URL=https://${{RAILWAY_PUBLIC_DOMAIN}}
   APP_ENV=production
   APP_DEBUG=false
   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
   ```

   Generate the key in a local terminal with `php artisan key:generate --show`; put its output in Railway's `APP_KEY` variable only. Do not commit the key or put database credentials in source control. The app can also read Railway's `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD`, and `MYSQL_URL` variables directly.
3. If this Railway MySQL database already has application data, take a backup before deploying. The startup command applies unapplied migrations only; confirm that the `migrations` table accurately represents which migrations have already run.
4. Deploy. Wait for `/up` to pass its health check. For a new empty database, seed the starter catalog once from the Railway service shell:

   ```bash
   php artisan db:seed --class="Database\Seeders\CakeProductSeeder" --force
   ```

   To create or update the administrator, first set `ADMIN_NAME`, `ADMIN_EMAIL`, and a strong `ADMIN_PASSWORD` in Railway. Then run the idempotent project seeder once from the Railway service shell:

   ```bash
   php artisan db:seed --force
   ```

The cake photos are hosted on Unsplash. The Railway container filesystem is ephemeral; do not store future customer uploads on the container disk. Use persistent object storage if uploads are added.

## Deploying on Railway

The Railway configuration builds the Vite assets, runs migrations and seeders before deployment, and checks Laravel's `/up` health endpoint. Railway's automatic Laravel runtime handles serving the app.

Before deploying, add production variables in the Railway service settings. Connect a Railway MySQL service and set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` using that database service's private variables. Also set:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` to the Railway public URL
- `APP_KEY` to a newly generated Laravel application key
- `ADMIN_NAME`, `ADMIN_EMAIL`, and a strong `ADMIN_PASSWORD`

Keep production secrets in Railway's Variables panel; do not commit them or copy your local `.env` file. The pre-deploy commands require the database and admin variables to be configured before the first deployment.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
