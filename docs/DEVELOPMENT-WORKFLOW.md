# Development workflow

## Repository policy

- Keep `main` stable. Never push unfinished work there.
- Create branches such as `feature/authentication`, `feature/artwork-api`, `feature/exhibition-editor` and `fix/private-exhibition-policy` from the latest approved baseline.
- Name commits after completed changes, e.g. `feat: add curator registration` or `test: reject unauthorized exhibition edits`.
- Open a pull request with scope, screenshots where relevant, test evidence and known limitations. Do not claim a test passed if it was not run.
- Branch protection is a GitHub repository setting; this document states policy, not an assertion that GitHub enforcement has been configured.

## Integrate the existing Windows project

The current local workspace may be `C:\Developer\Aavin-FYP` or another Laravel directory. It is not accessible to the authoring environment. Do not force-push or reset it to this repository. To preserve both histories, inspect `git status` and `git remote -v`, make a backup, then clone this repository into a separate temporary folder and copy reviewed application source there on a fresh feature branch from the chosen baseline. Do not copy the old `.git`, `.env`, `vendor/`, `node_modules/`, local database or generated build files. Review changes and conflicts, run tests, and open a PR. Alternatively, if you want to preserve local commit history, inspect the histories together before intentionally integrating them.

## Safe baseline verification

- PHP and Composer installed; Composer dependencies resolved with the appropriate lockfile.
- MySQL database uses local/hosting credentials stored in `.env`; include only `.env.example` in Git.
- `php artisan key:generate` only when the local app lacks a key; never rotate existing deployed keys casually.
- Run `php artisan migrate` against the correct database and `php artisan test` against the configured test database.
- Run `npm ci` if a lockfile exists (or `npm install` for initial setup), then `npm run build`.
- Check auth, role and ownership rejection cases, browser support, responsive layout, API success/error states, and the production server's outbound HTTPS.
- Verify `git status`, inspect the staged diff, and check for secrets or private coursework evidence before publishing.
