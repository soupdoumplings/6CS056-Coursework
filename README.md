# AUREA — The Art of Curation

**6CS056 Advanced Full Stack Development coursework**

AUREA is an interactive digital art exhibition and curation platform. Discover public-domain museum artworks, build personal collections, and arrange artworks into expressive digital exhibitions.

## Project status

This branch adds MySQL-tested authentication and functional curator/admin account dashboards to the design baseline. The source in `starter/overlay/` is designed to extend a fresh Laravel 12 installation; **it is not a complete Laravel application**. The overlay has been installed and tested on a fresh Laravel 12 application; it has not been applied to your existing Windows project.

## Repository layout

| Path | Purpose |
| --- | --- |
| [starter/](starter/) | Reproducible Laravel starter overlay and Windows setup script |
| [docs/design/](docs/design/) | Complete 11-artboard HTML UI reference, design tokens, Figma guide, artwork assets and font licenses |
| [docs/COURSEWORK-ROADMAP.md](docs/COURSEWORK-ROADMAP.md) | Assessment-aligned implementation priorities and status |
| [docs/AUTHENTICATION.md](docs/AUTHENTICATION.md) | Authentication setup, route and permission matrix, verification |
| [docs/MYSQL-DASHBOARDS.md](docs/MYSQL-DASHBOARDS.md) | MySQL configuration, safe test schema and dashboard scope |
| [docs/design/week-08-mobile.html](docs/design/week-08-mobile.html) | Interactive mobile design reference for Week 8 (Figma handoff) |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Proposed database relationships, backend boundaries and security |
| [docs/DEVELOPMENT-WORKFLOW.md](docs/DEVELOPMENT-WORKFLOW.md) | Git conventions, environment and validation checklist |

## Technology

- Laravel 12 / PHP 8.2+
- Blade templates and Tailwind CSS 4
- MySQL and Eloquent (user accounts implemented; exhibition data planned)
- Vite + JavaScript; React reserved for complex interactive editor features if justified
- Art Institute of Chicago public API: https://api.artic.edu/docs/

## View the design

Clone or download the repository and open `docs/design/reference.html` with the `assets/` folder intact. For Week 8, open the interactive mobile design reference at `docs/design/week-08-mobile.html`. It uses sample artwork and simulated registration; recreate the frames in Figma and connect the prototype before submission. The artboards are visual mock-ups: navigation works, but sample user data, authentication, moderation and other controls do not represent implemented features.

## Run the starter

Follow [starter/README.md](starter/README.md) for prerequisites, installation and MySQL configuration. The Windows setup script creates a fresh project in a different directory (default `C:\Developer\FYP\aurea`) and refuses to overwrite an existing folder. **Do not run it inside an existing Laravel project or replace your current app.** Review the source and selectively integrate it into your current app.

## Implementation status

- [x] Initial visual direction and responsive design concept
- [x] Ten application UI artboards and design system
- [x] Initial Blade template and responsive stylesheet
- [x] Client-side featured artwork search, saved favourites and 2D draft editor prototype
- [x] Museum search controller/service, rate-limited route and test source prepared
- [x] Login, registration, logout, and curator/admin route authorization
- [ ] Integrate the actual local Windows Laravel project
- [x] User role migration and role checks
- [x] Verify authentication and role dashboards against MySQL 8.4
- [x] Curator overview and database-backed read-only admin account directory
- [ ] Configure MySQL on the actual Windows app and implement exhibition ownership policies
- [ ] Persistent artwork collections and exhibition CRUD
- [ ] Full editor, publication, public discovery and moderation
- [ ] End-to-end backend verification, accessibility and deployment

The overlay was installed on Laravel 12 with PHP 8.4.27. All 22 tests (118 assertions) passed against MySQL 8.4.13 and SQLite, the Vite build succeeded, and browser authentication/dashboard smoke tests passed. Apply the MySQL setup to the actual Windows application and verify live museum API access before merging.

## Git policy

Keep `main` stable. Start a feature branch for each task, make focused commits and open a pull request with validation evidence. Do not commit dependencies, .env secrets, database dumps, generated design ZIPs or private assessment material.

## Credits

Artwork sources and licenses are documented in [starter/README.md](starter/README.md) and [docs/design/FIGMA-GUIDE.md](docs/design/FIGMA-GUIDE.md). Cormorant Garamond and Inter font licenses accompany their font files.
