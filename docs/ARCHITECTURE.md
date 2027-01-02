# Proposed Laravel architecture

The initial application uses Laravel MVC with Blade, Tailwind CSS and JavaScript. React may be introduced as an isolated editor component; it is not required for the rest of the site.

## Entity relationships

```mermaid
erDiagram
    USER ||--o{ EXHIBITION : owns
    EXHIBITION ||--o{ EXHIBITION_ITEM : contains
    ARTWORK ||--o{ EXHIBITION_ITEM : displayed_in
    USER ||--o{ FAVOURITE : saves
    ARTWORK ||--o{ FAVOURITE : saved_as
```

Entity fields (users and role migration implemented; remaining tables proposed):

- users: id, name, email unique, password hash, role, timestamps.
- artworks: id, source, external_id, title, artist, image_id, is_public_domain; unique source/external_id.
- exhibitions: id, user_id, slug unique, title, description, wall_colour, layout, visibility, moderation_status, timestamps.
- exhibition_items: id, exhibition_id, artwork_id, display_order, normalized position and dimensions (when supported).
- favourites: id, user_id, artwork_id; unique user_id/artwork_id.

Use foreign keys with appropriate delete behaviour and database transactions when updating an entire exhibition layout.

## Request boundaries

- Implemented starter route source: `GET /artworks/search?q=...` → controller → Art Institute service → validated public-domain JSON response.
- Implemented session routes: login, registration, POST logout, protected curator collection landing and role-protected admin dashboard (database account totals and paginated read-only user directory).
- Proposed authenticated routes: favourites index/store/destroy; exhibitions index/create/store/show/edit/update/destroy; exhibition layout save; publish/unpublish.
- Proposed public routes: exhibition discovery and public slug-based viewer.
- Proposed admin routes: moderation review actions, user management, featured exhibitions.
- External API handling: restrict to public-domain works with images; cache metadata; validate requests; keep useful fallbacks for timeouts and service downtime.

## Security boundaries

Authentication uses Laravel sessions and hashed passwords, with session regeneration on successful sign-in/registration and invalidation on logout; apply verified role checks and policies on server-side routes; validate ownership and every layout item; escape untrusted artwork metadata in Blade and DOM; never use raw untrusted HTML; protect form writes with CSRF. Derive role assignments from authorized backend operations, not user-submitted registration fields. Public viewers must not reveal drafts, rejected or private exhibitions.

The local browser draft is a convenience cache, not the source of truth for a signed-in user's exhibition. MySQL persistence and dashboard permissions passed integration tests in an isolated test schema; the actual Windows database must still be configured and checked.
