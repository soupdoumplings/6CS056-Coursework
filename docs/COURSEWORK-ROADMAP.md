# Coursework development roadmap

This is the proposed project plan based on previously identified coursework requirements; use the official assessment guideline and tutor-approved proposal for exact marking criteria and deadlines. The internal submission target is 31 January 2027. Do not present prototypes as finished features.

| Requirement | Proposed implementation | Current evidence |
| --- | --- | --- |
| Laravel MVC | Models, controllers, Blade views, services, policies | Artwork controller/service, authentication controllers, middleware, Blade templates |
| MySQL | Users, artworks, exhibitions, exhibition items, favourites | User schema and role migration tested on MySQL 8.4 and SQLite; remaining tables pending |
| CRUD | User-owned exhibitions and favourites | Client-side draft prototype; persistence pending |
| Two user roles | Curator and administrator | Implemented curator registration, operator admin promotion and route-level authorization; database-backed administrator directory and 22 total passing tests |
| Third-party API | Art Institute of Chicago search and metadata | Request service, cache, public-domain filtering, error handling and test source; local live verification pending |
| Rich Internet Application | Debounced artwork search, async filters/favourites/saving | Prototype JavaScript and JSON search route source |
| Browser/device API | Local Storage drafts, Clipboard share, Fullscreen viewing | Local Storage prototype; Fullscreen implementation; Clipboard pending |
| Security | CSRF, validation, role middleware, policies and safe output | Search and login throttling, CSRF, session renewal, hashing and role guard; exhibition policies pending |
| Responsive UI | Editorial visual identity on desktop and mobile | Eleven design reference artboards and initial responsive Blade concept |
| Deployment | College environment with MySQL and outbound HTTPS | Host verification pending |

## Priorities

1. **Foundation and authentication:** synchronize the actual local Laravel project; set up MySQL, migrations, login and registration; enforce curator/admin roles; write tests.
2. **Core data workflows:** artwork import/cache, search plus favourites, exhibition ownership and CRUD, validation and pagination.
3. **Signature feature:** focused 2D exhibition editor, artwork reordering, wall colours and layouts; persist draft/publish states and prevent unauthorized edits. Defer 3D, collaborative editing, payment systems and unnecessary complexity.
4. **Public and admin workflows:** shareable public exhibitions, browsing, curator moderation, browser Clipboard/Fullscreen, accessible responsive design.
5. **Verification and deployment:** test valid/invalid inputs, permissions, API error states, empty data, mobile, accessibility, perform deployment smoke test and capture evidence for assessment.

## Definition of done

A feature is done only when the relevant server-side behaviour, user interface, authorization, validation, errors and tests have been reviewed in a pull request. Retain honest evidence of implementation and prepare to explain the code yourself.
