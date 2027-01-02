# AUREA authentication

## Scope

The first authentication increment delivers real Laravel session authentication using Blade forms and Eloquent users. It does not require React or a third-party authentication service. Login uses Mary Cassatt artwork; registration uses Monet, with the existing ivory, olive and gold design language.

## Routes

| Method | URL | Access / behaviour |
| --- | --- | --- |
| GET | /login | Guest sign-in form |
| POST | /login | Validated credentials, optional remember me, account/IP throttling |
| GET | /register | Guest registration form |
| POST | /register | Validated name, unique normalized email, confirmed password; creates curator |
| GET | /collection | Signed-in curator landing; admins redirect to admin |
| GET | /admin | Signed-in administrators only; curator requests receive 403 |
| POST | /logout | Signed-in users; invalidate session and regenerate CSRF token |

## Local setup

For a fresh app, follow [starter/README.md](../starter/README.md); the setup script refuses to overwrite an existing project. For an existing Laravel 12 app, back it up or create a Git branch first, then review and integrate the overlay's changed files without blindly overwriting custom work. Configure MySQL in your local .env (keep credentials untracked), create an empty development database if necessary, and run:

```sh
php artisan migrate
npm install
npm run build
php artisan test
php artisan serve
```

Open http://127.0.0.1:8000/register. Create an ordinary account. The default role is curator regardless of any role value sent from the browser.

To create an administrator, sign up the desired account first, then as a trusted application operator run:

```sh
php artisan aurea:make-admin your-admin@example.com
```

Confirm the displayed email when prompted. No default admin account or password is shipped. A curator cannot use a web request to grant themselves admin access.

## Security and validation

- Laravel's session guard, web middleware and CSRF-protected POST forms.
- Password hashing through Laravel, minimum 12 characters, confirmed on registration, maximum 72 bytes for bcrypt.
- Normalized emails, Laravel validation and database uniqueness; generic invalid credential response.
- Five failed sign-in attempts per email/IP per minute and additional request-level throttles (30 login requests and 5 registrations per minute per IP).
- Session ID renewed on authentication, session invalidated and CSRF token refreshed on logout.
- Auth middleware for protected pages and a server-side administrator role guard. Operator-only promotion command.
- Browser draft keys are separated by user ID. Local Storage is still visible to anyone with local browser access and is not a replacement for database ownership.

## Verification

Fresh Laravel 12 + PHP 8.4.29, SQLite: 18 tests passed (95 assertions), including 14 authentication tests (85 assertions). Vite production build succeeded. The feature tests cover credential validation, duplicate emails, password hashing, registration role injection, login lockout/expiry, remember-me, role access and logout. 

Chromium smoke tests on the running Laravel app passed: registration, password visibility, logout/re-login, curator admin denial, CSRF rejection (419), artwork/font loading and 390px mobile layout checks.

MySQL 8.4.13 was subsequently verified with 22 passing tests (118 assertions), including the dashboard tests; see [MySQL and dashboards](MYSQL-DASHBOARDS.md). Applying settings to the user’s Windows machine and live API verification remain outstanding. Exhibition CRUD, ownership authorization, database-backed favourites, email verification, password reset and actual admin moderation are future increments. Use a separate testing database and review environment/session settings before deploying.
