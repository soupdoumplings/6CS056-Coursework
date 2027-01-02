# AUREA — Concept 01: The Art of Curation

A first design and development pass for a Laravel-based digital exhibition platform.

## Visual direction

An independent museum, not a generic dashboard. Ivory paper, moss-green ink, restrained antique gold and oversized Cormorant Garamond type. Real art leads; controls are quiet. The experience is responsive and supports reduced motion.

## Included in this iteration

- Blade landing page, archive and early 2D atelier.
- Tailwind CSS 4 entrypoint and design tokens, custom editorial layout styles, and Vite JavaScript.
- Public-domain featured artworks bundled locally; source credits below.
- Search and filter featured art, favourite artwork, add/remove art from the exhibition, drag or use arrows to rearrange, change title/wall, and view fullscreen.
- Local Storage draft and favourites (prototype only; guest and signed-in account keys are separated on the same browser).
- Laravel controller, cached museum service, input validation, public-domain filtering, throttled JSON search route, and feature-test source.
- Session-based login, registration, logout, password hashing, role migration and curator/admin protected landing pages. Persistent artwork and exhibition data are next sprint features. MySQL 8.4 and SQLite authentication/dashboard verification passed. A curator overview and read-only database-backed admin account directory are included.

## Windows setup

Requirements: PHP 8.2+ with Laravel's required extensions (including PDO), Composer, Node.js compatible with the installed Vite version, npm, Git, and MySQL.

1. Clone this repository and check out the `feature/mysql-dashboards` branch (or use the merged revision when approved).
2. Open PowerShell in the `starter/` directory. Run:

   ```powershell
   powershell -ExecutionPolicy Bypass -File .\setup.ps1
   ```

   This creates a **fresh** project at `C:\Developer\FYP\aurea`. It refuses to write if that folder already exists. The execution-policy override applies only to this process. Inspect the script before running. Composer and npm need internet access.

3. Open `C:\Developer\FYP\aurea\.env`. Create an empty database called `aurea` in your local MySQL server and configure:

   ```dotenv
   APP_NAME=AUREA
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=aurea
   DB_USERNAME=aurea
   DB_PASSWORD=
   ```

   Create a dedicated MySQL user with privileges only on the application schema; use your actual username and password. Do not commit your .env. Laravel's scaffold initially uses SQLite if installed, so use MySQL before building persistent project functionality.

4. Run:

   ```powershell
   cd C:\Developer\FYP\aurea
   php artisan config:clear
   php artisan migrate
   php artisan aurea:check-database
   php artisan test
   php artisan serve
   ```

   Open http://127.0.0.1:8000. For CSS/JS development, run `npm run dev` in a second terminal. In your IDE open the project folder.

## Stack and approach

Laravel 12 + Blade (server-rendered pages), Tailwind CSS 4 + custom CSS, Vite and JavaScript. Use Eloquent/MySQL for persistent users, art metadata, exhibitions, exhibition items and favourites. React is intentionally deferred: introduce a small React component for the advanced atelier when the design/interaction requirements justify it. The rest of the site stays Blade. Do not add a separate React SPA.

## Git (after verifying the local site)

Run `git init` if the project is not already a repository. Review `git status` and confirm `.env` and `vendor/` remain ignored before committing the initial baseline. Keep the main branch stable and create feature branches for each new task.

## What ships next

1. Integrate authentication into the actual local Laravel app, verify MySQL and add server-side exhibition ownership policies.
2. Persist artwork favourites and exhibition CRUD with proper ownership checks.
3. Build the full editor (responsive layout records, keyboard support, autosave, publishing).
4. Public exhibitions, moderation, accessibility, caching, deployment and tests.

## Art and API

Museum: https://api.artic.edu/docs/ (no API key). The first three featured artworks use public-domain reproductions sourced separately through Wikimedia Commons for reliability; live search uses the museum API. Live images may be blocked or unavailable; the archive handles failed thumbnails and gracefully falls back to sample search if the API cannot answer. Metadata/search are served through Laravel, not direct browser calls.

- Gustave Caillebotte, *Paris Street; Rainy Day* (1877), Art Institute of Chicago: https://commons.wikimedia.org/wiki/File:Gustave_Caillebotte_-_Paris_Street%3B_Rainy_Day_-_Google_Art_Project.jpg
- Claude Monet, *Water Lilies* (1906), Art Institute of Chicago: https://commons.wikimedia.org/wiki/File:Monet_-_Seerosen_1906.jpg
- Vincent van Gogh, *The Bedroom* (1889), Art Institute of Chicago: https://commons.wikimedia.org/wiki/File:Vincent_van_Gogh_-_The_Bedroom_-_Google_Art_Project.jpg

Mary Cassatt, *The Child’s Bath* (1893), Art Institute of Chicago: https://commons.wikimedia.org/wiki/File:Mary_Cassatt_-_The_Child%27s_Bath_-_1910.2_-_Art_Institute_of_Chicago.jpg

Cormorant Garamond and Inter are distributed under the SIL Open Font License, included in public/fonts. 

## Verification

This is a source overlay, not a complete Laravel vendor tree. The standalone HTML preview uses bundled images and sample search without a backend. The standalone preview was tested in Chromium on desktop and mobile, including three artwork images, search, favourites, adding artwork, reordering, wall/title changes, local draft persistence and reset. The Tailwind CSS 4 stylesheet also compiled successfully. Authentication and dashboard tests passed on fresh Laravel 12 with PHP 8.4.27, MySQL 8.4.13 and SQLite (22 tests, 118 assertions per run). The Vite build and browser smoke tests passed. Apply the MySQL configuration to the actual Windows project and verify live museum API access locally. For testing MySQL, use a dedicated `aurea_test` database/user and `php artisan test --configuration=phpunit.mysql.xml`; never run destructive test migrations against real development data.
