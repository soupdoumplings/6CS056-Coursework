# MySQL and account dashboards

## Local integration (no reset)

The authentication controllers already use Laravel's Eloquent user model. Selecting MySQL changes the database connection for registration, login, session storage, and rate-limit cache; no external authentication service is needed.

Install or start a local MySQL server (8.4 tested). Enable `pdo_mysql` in PHP. Confirm `php -m` lists it. For an existing Laravel project, **commit or back up current work first** and review the overlay delta from `feature/authentication`. Do not overwrite the entire existing project or replace its APP_KEY.

1. In MySQL Workbench or the MySQL command line, create an empty database named `aurea` if it does not already exist. Create a dedicated limited user (not root) with privileges on that schema for development migrations and application reads/writes. If existing data must be preserved, use the existing database and take a backup before running migrations. Do not paste a database password into chat or commit it.
2. Merge the settings in `starter/.env.mysql.example` into your local Laravel `.env`. Use your actual database username and password. Preserve APP_KEY. Remove a stale DB_URL or DB_SOCKET override if it points to another server.
3. Run these commands at the Laravel project root:

```sh
php artisan config:clear
php artisan migrate
php artisan aurea:check-database
npm install
npm run build
php artisan serve
```

The check command verifies the driver, connection and authentication schema without writing data. Migrations are additive; do not use `migrate:fresh` or `migrate:reset` on an existing database. Register at `/register` and check the `users` table. Passwords are hashed, and all new accounts are curators. Login uses the configured database; logout invalidates the session.

To grant administrator access to an already registered user, the trusted application operator runs:

```sh
php artisan aurea:make-admin your-admin@example.com
```

Confirm the email at the prompt. No default credentials are included.

## Dashboard scope

- **Curator (/collection):** personal name, email, role and membership date from the authenticated account; actions link to the existing archive and atelier. Device-only saved artwork and exhibition draft counts are labelled as such; they are not shared across browsers.
- **Administrator (/admin):** database-backed total users, curators and administrators; read-only directory of registered users (name, email, role and creation date), ordered newest first, paginated ten per page. No hashes or tokens are selected or exposed. Guests redirect to login; curators receive HTTP 403.
- Exhibition CRUD, cross-device favourites, email verification, account recovery and actual moderation actions remain planned.

## Safe automated testing

Laravel's standard test suite can use SQLite. The separate `phpunit.mysql.xml` config forces the test schema name `aurea_test` and clears DB_URL. **RefreshDatabase rebuilds the test database**; never repoint it at the real database. Create a dedicated MySQL test account with privileges only on `aurea_test`. Copy your local `.env` to a private `.env.testing`, set DB_USERNAME/DB_PASSWORD to that restricted account and provide the correct host/port. Keep both environment files out of Git.

```sh
php artisan config:clear
php artisan test --configuration=phpunit.mysql.xml
php artisan test
```

Verified in a fresh Laravel 12 app using PHP 8.4.27 and MySQL Community Server 8.4.13: migrations succeeded, the database check passed, 22 tests / 118 assertions passed against MySQL and against SQLite; Vite compiled. Chromium verified registration, saved account, sign-in, browser-scoped counts, role denial, confirmed admin promotion, database-backed admin listing, mobile layout and missing-CSRF rejection. Real Windows-server configuration still needs to be applied locally.
