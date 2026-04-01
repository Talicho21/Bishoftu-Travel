### Purpose
This file gives AI coding agents focused, actionable guidance for working on the "Bishoftu-Travel" site (simple PHP + static front-end). Use only discoverable facts from the repo when making changes.

### Big picture
- Architecture: static HTML/CSS/JS front-end with minimal PHP backend handling form submissions and MySQL access via `mysqli`.
- Frontend assets: `css/`, `js/` (main behavior in [js/script.js](js/script.js)).
- Pages: top-level HTML pages (e.g. `Home.html`) and destination pages under `packages/`.
- Images are organized under `IMAGES/` and referenced directly from pages.

### Backend & data flow
- DB connection: credentials in [connect.php](connect.php) (`$host='localhost'`, `$username='root'`, `$password=''`). Agents should treat this as the single DB entrypoint.
- DB usage: `book.php` selects `bishoftu-travel` and inserts into `book_table` and `mail_table`. Example columns used in code: `RNo, User_Name, Email, Phone, Addr, Place_toVisit, NO_guster, tour_starts` (see [book.php](book.php)).
- Forms: `bookform.html` posts to `book.php` using POST fields: `Name`, `email`, `phone`, `address`, `place`, `number`, `date` (see [bookform.html](bookform.html)). When modifying backend, map exactly to these field names.

### Project-specific conventions & patterns
- No framework—plain PHP + procedural style. Follow existing file structure and minimal dependency approach.
- Filenames are case-sensitive on deployments; observed naming includes `Home.html` and `home.html` references—preserve casing when editing links.
- Frontend interactivity is minimal: `js/script.js` toggles nav/sidebar and adds a `navbar-fixed` class on scroll. Avoid introducing heavy JS frameworks.

### Integration points & external dependencies
- DB: MySQL/MariaDB via `mysqli`. Agents must not assume ORM or migrations are present.
- Icons: Font Awesome is vendored under `fontawesome-free-6.5.1-web/`—do not replace with CDN without confirming offline requirements.

### Developer workflows (how to run & debug locally)
- Quick local PHP server for development (in project root):

```powershell
php -S localhost:8000
```

- If using XAMPP/WAMP, place project folder under the web root and ensure MySQL/MariaDB is running and a database named `bishoftu-travel` exists.
- To reproduce form submissions, open `bookform.html` in the browser (via PHP server) and submit; `book.php` will run and produce success/error HTML output.

### Safe editing rules for agents
- Do not change `connect.php` credentials unless explicitly requested—this is the single DB config. If you must modify, note that deployments may rely on root/empty-password in this repo.
- Use the exact POST parameter names from `bookform.html` when adding fields or changing `book.php` SQL.
- Avoid introducing prepared statements or schema changes without tests or migration steps—document any such change clearly in the PR.

### Examples to reference in PRs
- When updating the booking flow, show diffs referencing [bookform.html](bookform.html#L1) (form fields) and [book.php](book.php#L1) (insert logic).
- For UI tweaks to navigation behavior, reference [js/script.js](js/script.js#L1).

### Tests & CI
- There are no automated tests or CI configs in the repo. Agents should not assume any test harness exists and must include manual verification steps in PR descriptions.

### What to ask the maintainer before making larger changes
- Confirm DB credentials and whether a migration is acceptable before changing table structure.
- Confirm whether Font Awesome should remain vendored or be moved to a CDN.
- Ask whether case-sensitive filename changes are allowed for deployed environments.

If anything here is unclear or you want the file tailored (more examples, SQL schema inference, or a checklist for PRs), tell me which section to expand. 
