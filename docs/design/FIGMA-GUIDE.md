# AUREA — Figma reference kit

**Design direction:** an independent digital museum and curation studio. Editorial serif typography and museum-white space meet a restrained, task-focused exhibition editor. Ivory, olive and antique gold make the artwork the focus. This is a visual product design, not a complete functional application.

## 1. Set up your Figma file

Create a new design file called **AUREA — The Art of Curation**. Add pages:
- **01 Foundations** — colour variables, text styles, spacing and logo.
- **02 Components** — navigation, buttons, inputs, filters, art tiles, exhibition cards, status chips, tool panels.
- **03 Desktop** — application screens.
- **04 Mobile** — responsive design.
- **05 Prototype** — connect core user flows.

Install the included Cormorant Garamond and Inter TTF fonts if needed; both are distributed under the included OFL license files. Figma may already offer these typefaces.

### Reference frames

Open `reference.html` locally to switch between the eleven mock-up artboards. The full separate downloadable design kit contains the PNG references; those generated screenshots are intentionally not duplicated in Git. You can capture an artboard at 100% scale using `reference.html?screen=home&render=1` (the screen identifiers are home, archive, detail, collection, atelier, publics, exhibition, signin, admin, mobile and system). Lock any reference image in Figma and recreate the UI elements using editable text, shapes, Auto Layout and component instances. Use the original WebP art assets from `assets/` in the final layers.

| Frame | Size (px) | Reference kit filename |
|---|---:|---|
| 01 Home | 1440 × 1170 | 01-Home.png |
| 02 Archive | 1440 × 1130 | 02-Archive.png |
| 03 Artwork detail | 1440 × 1000 | 03-Artwork-Detail.png |
| 04 My collection | 1440 × 1050 | 04-My-Collection.png |
| 05 Atelier editor | 1440 × 1000 | 05-Atelier.png |
| 06 Discover exhibitions | 1440 × 1100 | 06-Discover-Exhibitions.png |
| 07 Exhibition viewer | 1440 × 1000 | 07-Exhibition-Viewer.png |
| 08 Sign in | 1440 × 950 | 08-Sign-In.png |
| 09 Admin moderation | 1440 × 1000 | 09-Admin.png |
| 10 Mobile home | 390 × 1100 | 10-Mobile-Home.png |
| 11 Design system | 1440 × 1050 | 11-Design-System.png |

Frame heights represent full-page reference artboards; real web pages will scroll and adapt.

## 2. Design tokens

Create colour variables, ideally with light and exhibition-dark modes.

| Variable | HEX | Use |
|---|---|---|
| paper | #F3F0E7 | Page background |
| cream | #FBF9F2 | Panels, fields, card surfaces |
| ink | #272921 | Primary text |
| muted | #626558 | Secondary text |
| olive | #505943 | Primary CTA, selected states, italics |
| olive-dark | #363F30 | Dark footer and art canvas |
| exhibition-dark | #323C2F | Public exhibition viewport |
| gold | #AA8D58 | Thin accents, frames and focus |
| stone | #D9CFBB | Artwork mats, wall option |
| line | #D7D1C2 | 1 px separators and borders |
| success | #E1E5D6 | Published status fill |
| draft | #EDE2CF | Draft status fill |
| pending | #F1E3CD | Review status fill |

Gold is an accent, not a small body-text colour on white. Use Ink or Olive for text requiring contrast.

### Typography

- Display: Cormorant Garamond Regular, 116 px, 88% line height, −4% tracking (mobile 68 px). Italic accents in Olive.
- H1: Cormorant Garamond Regular, 82 px, 93% line height, −3.5% tracking; 66 px on compact dashboards.
- H2: Cormorant Garamond, 35–48 px, 100% line height.
- Artwork title: Cormorant Garamond, 29 px, 95% line height, −2% tracking.
- Brand: Cormorant Garamond, 39 px, +10% tracking, with a Gold period. Mobile 32 px.
- Body: Inter Regular, 15 px, 175% line height.
- UI labels and buttons: Inter Regular or Bold, 13 px, 140–150% line height.
- Caption: Inter Regular, 12 px, 150% line height.
- Eyebrow: Inter Regular, 11 px, uppercase, +16% tracking.
- Do not use the display serif for small controls; reserve it for titles that need editorial character.

### Layout & spacing

- Desktop 1440 px: 72 px outer margins, suggested 12 stretch columns, 24 px gutters. Core content width 1296 px.
- Mobile 390 px: 20 px outer margins, 4 columns and 12 px gutters. Core content width 350 px.
- Global navigation height 84 px desktop, 72 px mobile.
- Archive: 3-column grid with 26 px horizontal and 28 px vertical gaps; image cards 236 px tall.
- Atelier: full width 3-column layout; left 276 px, center 882 px, right 282 px. Workspace top bar 84 px. The gallery canvas is 514 px tall in the reference.
- Account sidebar: 246 px, separated by a 1 px border, 48 px gap to main content.
- Admin sidebar: 240 px; main content has 42 px horizontal padding.
- Spacing system: 4, 8, 12, 16, 24, 32, 48, 64 px. Adjust for optical alignment from the screenshots.
- Radius: 0 px on app controls, 50% only for avatars and circular icons. Thin strokes, not chunky shadows.
- Art frames: antique gold, 1 px outer border with 5–11 px inner frame; soft drop shadow. Keep complete painting visible in artwork detail and viewer.

## 3. Components in Figma

Use variants and Auto Layout instead of drawing separate versions repeatedly.

| Component | Suggested variants |
|---|---|
| Navbar | guest / signed-in, desktop / mobile |
| Button | primary / secondary / text; default / hover / focus / disabled |
| Field | empty / filled / focused / error; search / text / select |
| Filter chip | default / selected |
| Artwork card | unsaved / saved, not in exhibition / added |
| Exhibition card | draft / published |
| Status chip | draft / pending / published / rejected |
| Gallery artwork | unselected / selected / dragging |
| Wall swatch | normal / selected |
| Table row | default / hovered / selected, with moderation action |

Use actual text labels for important controls; icon-only controls should have tooltips and accessible names. For mobile, target at least 44 × 44 px hit areas even where visual icon strokes are smaller. The mock-up uses compact visual controls as references, not production touch-target measurements.

## 4. Prototype user journeys

- Visitor: Home → Archive → Artwork detail → Sign in.
- Curator: Sign in → My collection → New exhibition → Atelier → Preview → Publish → Public exhibition.
- Explorer: Home → Discover exhibitions → Exhibition viewer.
- Administrator: Admin overview → Review exhibition → Approve, reject or remove (design review dialog next).
- Mobile: Home → Archive (create the corresponding mobile archive/details and editor variants during implementation).

Add Figma prototype connections to screen transitions. The HTML reference's nav and key CTA links switch mock-up screens, but search, auth, gallery arranging and admin actions are only represented visually in this design kit. The prototype names, numbers and publication states are illustrative sample data and represent different possible app states, not a live account or database.

## 5. Implementation alignment

Keep Laravel + Blade + Tailwind CSS as the default. Use the colour variables and typography as Tailwind theme tokens. The exhibition editor can become a small interactive React component when needed; the other screens do not need a single-page application. These reference designs show richer future UI states than the current basic Laravel starter. Prioritise the archive, CRUD, role-based access and 2D exhibition editor for the coursework deadline. Increased editor features (zoom/undo/individual sizing or layout presets) are visual proposals, not delivered features.

## 6. Art assets and credits

All six original artworks are in the public-domain collections of the Art Institute of Chicago. This kit uses public-domain reproductions from Wikimedia Commons; their source links are below. Artwork images are resized for reference use; no painting content was invented.

- Gustave Caillebotte, *Paris Street; Rainy Day* (1877): https://commons.wikimedia.org/wiki/File:Gustave_Caillebotte_-_Paris_Street%3B_Rainy_Day_-_Google_Art_Project.jpg
- Claude Monet, *Water Lilies* (1906): https://commons.wikimedia.org/wiki/File:Monet_-_Seerosen_1906.jpg
- Vincent van Gogh, *The Bedroom* (1889): https://commons.wikimedia.org/wiki/File:Vincent_van_Gogh_-_The_Bedroom_-_Google_Art_Project.jpg
- Georges Seurat, *A Sunday on La Grande Jatte* (1884–86): https://commons.wikimedia.org/wiki/File:Un_dimanche_apr%C3%A8s-midi_%C3%A0_l%27%C3%8Ele_de_la_Grande_Jatte.jpg
- Mary Cassatt, *The Child's Bath* (1893): https://commons.wikimedia.org/wiki/File:Mary_Cassatt_-_The_Child%27s_Bath_-_1910.2_-_Art_Institute_of_Chicago.jpg
- Winslow Homer, *The Herring Net* (1885): https://commons.wikimedia.org/wiki/File:Winslow_Homer_-_The_Herring_Net.jpg

Use the real museum API for live discovery and artwork metadata. Museum API documentation: https://api.artic.edu/docs/. Retain appropriate credit for third-party images and licensed metadata. The Water Lilies interpretation and exhibition copy in the mock-ups are original sample text.

## 7. Verification

All reference artboards were rendered in Chromium at their stated dimensions. Images and fonts were loaded locally, and artboards were checked for overflow and visible clipping. The HTML preview has no server requirement. This repository's design reference has relative paths to the included assets; keep the folder intact.
