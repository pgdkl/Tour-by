# Page and Script Reference

This reference covers every active page, controller, endpoint, include, and support file. "Auth" describes who may use each entry. Place keys are the canonical destination identifiers from `includes/places.php`: `signalhill` (Signal Hill), `capspear` (Cape Spear), and `geo` (Johnson Geo Centre).

## Pages and controllers

| File | Method | Key inputs | Auth | Purpose |
| --- | --- | --- | --- | --- |
| `index.php` | GET; form posts to `touristAccount.php` | `email`, `password` (form fields) | Public; logged-in users are redirected to `getplaces.php` | Login page. Shows one-shot flash messages and links to `signUpTourist.php` and `signUpGuide.php`. |
| `signUpTourist.php` | GET; form posts to `touristAccount.php` | `first_name`, `last_name`, `email`, `password`, `confirm_password` | Public | Tourist registration form. Shows one-shot flash messages. |
| `signUpGuide.php` | GET; multipart form posts to `guideAccount.php` | `first_name`, `last_name`, `email`, `password`, `confirm_password`, `description`, `rate`, `car`, `sp[]`, `languages`, `photo` (file) | Public | Guide registration form. Shows one-shot flash messages. |
| `touristAccount.php` | POST, GET | `signupSubmit` + tourist fields; `loginSubmit` + `email`, `password`; `logoutSubmit` (GET) | Public (creates the session); logout needs an active session | Creates tourist accounts (`password_hash()`, password of 8+ characters, unique email), logs in tourists and guides via `User::authenticate()` (upgrading legacy MD5 hashes), regenerates the session id, and logs users out. Redirects with a flash message; outputs no HTML. |
| `guideAccount.php` | POST, GET | `signupSubmit` + guide fields and `photo` upload; also `loginSubmit` and `logoutSubmit` branches | Public | Validates and creates a guide account: required fields, valid email, 8+ character matching passwords, numeric rate of 0 or more, `car` of `true`/`false`, at least one valid place in `sp[]`, and a required photo (real image, JPG/JPEG/PNG, max 5 MB). Stores the photo in `img/` as `guide_<unique id>.<ext>` and inserts the `users` row plus one `servedplaces` row per place. Redirects to `index.php` or back to `signUpGuide.php`. |
| `getplaces.php` | GET | — | Login required | Welcome dashboard ("Welcome, First Last") with destination cards from the catalog linking to `getguide.php?id=<key>`. The navbar links to My Tours and Logout. |
| `getguide.php` | GET | `q` (optional case-insensitive guide name search); `id` (optional destination key) | Login required | Guide list. Combines name search and destination filter; validates `id` against the catalog. Each entry shows photo, name link to `getprofile.php`, description, and a Hire Me link to `hireguide.php`. Shows an empty-state message when nothing matches. |
| `getprofile.php` | GET | `guide` (guide user id); `pl` (destination key, carried to the booking link) | Login required | Guide profile: photo (with a logo fallback), full name, description, places served, languages, vehicle ownership (Yes/No/Not specified), rate (`$<rate> per trip`), a Hire Me button, and the embedded review widget (`review.php`). Shows a not-found message for an unknown guide. |
| `hireguide.php` | GET, POST | GET `guideId`, `pl`; POST `propdate`, `message`, `submit` | Login required | Booking-request form (To: guide's email, proposed date, message). Rejects dates that are not after today (UTC). On success, emails the guide the message and a `confirmation.php` link via `mail()` and shows a sent confirmation. |
| `confirmation.php` | GET, POST | GET `pl`, `t` (tourist id), `g` (guide id), `bD` (proposed date); POST `offer` (`accept` or `reject`), `message`, `submit` | Public (opened from the emailed link) | Guide response page showing tourist name, proposed date, destination, and tourist email. Accept inserts a `tours` row (`touristId`, `guideId`, `tourDate`, `place`, `acceptedOn`); both accept and reject email the tourist the guide's message via `mail()` and show a result message. Invalid or missing parameters return an error page. |
| `myTours.php` | GET | — | Login required | Lists the logged-in tourist's tours, newest tour date first: tour number, place name, guide name, tour date, confirmed time (`acceptedOn`, or "Pending confirmation" when empty), and review status ("Reviewed" or a Write Review link to `review.php?guide=<guideId>&tour=<tour_number>`). With no tours, shows an empty state with a link to `getplaces.php`. |
| `review.php` | GET | `guide` (guide id); `tour` (tour number, write mode) | Login required (embedded in `getprofile.php` for logged-in users) | Review widget container. Without `tour` it only lists the guide's reviews; with `tour` it also shows the review form (`#comment`, `#submitReview`). Embedded in guide profiles without repeating the navigation bar; opened directly (for example from My Tours) it renders the shared navbar. |
| `getReviews.php` | POST | `command` (guide id); `comment` and `tournum` when saving a review | Logged-in session (same-origin XHR; 401 JSON otherwise) | JSON endpoint for the review widget (`application/json`). POST only (405 otherwise). Validates the guide id, tour number, and comment (non-empty, at most 1000 characters). Saves into `tours.review` only when the tour belongs to the logged-in tourist. Returns `{"reviews":[{comment, author, tourId, tourDate}, ...]}` newest first (max 30), or `{"error":"..."}` with a 4xx/5xx status. Never returns HTML. |

## Configuration and shared code

| File | Method | Key inputs | Auth | Purpose |
| --- | --- | --- | --- | --- |
| `config.php` | — | Env vars `TOURBY_DB_HOST`, `TOURBY_DB_USER`, `TOURBY_DB_PASSWORD`, `TOURBY_DB_NAME` (defaults: `localhost`, `root`, empty, `db_weguide`) | Not a web page | Opens the shared `mysqli` connection (`$db`), sets the `utf8mb4` charset, and stops with an error message if the connection fails. |
| `config.sample.php` | — | Same environment variables | Not a web page | Template documenting the connection settings. Copy it to `config.php` if you prefer editing values over using environment variables. |
| `user.php` | — | — | Internal class | `User` class built on the prepared-statement helpers: `getRows()`, `findByEmail()`, `authenticate()` (password verification plus legacy MD5 upgrade), `updatePasswordHash()`, and `insert()`. Used by account scripts and pages that load the logged-in user or guide details. |
| `includes/bootstrap.php` | — | — | Included by pages | Starts the session with an `HttpOnly`, `SameSite=Lax` cookie and sends `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, and `Referrer-Policy: strict-origin-when-cross-origin`. Must be included before any output. |
| `includes/helpers.php` | — | — | Included by pages | Shared helpers: `e()` (HTML escaping with `ENT_QUOTES` and UTF-8), `redirect()`, `is_logged_in()`, `current_user_id()`, `require_login()`, `take_flash()`, and `status_class()`. |
| `includes/places.php` | — | — | Included by pages | Destination catalog: `places_list()` maps `signalhill`, `capspear`, and `geo` to Signal Hill, Cape Spear, and Johnson Geo Centre; `is_valid_place()` validates keys and `place_label()` returns a display label (or "Unknown destination"). |
| `includes/db.php` | — | — | Included by pages | Prepared-statement helpers: `db_run_statement()`, `db_all()`, `db_one()`, and `db_exec()`. Values are always passed as bound parameters and failures are logged with `error_log()`. |

## Front-end, layout, tooling, and data

| File | Method | Key inputs | Auth | Purpose |
| --- | --- | --- | --- | --- |
| `js/getReviews.js` | POST via `XMLHttpRequest` | Reads guide and tour ids from `data-guide-id` / `data-tour-id` on `#commentSection`; sends `command` plus `tournum` and `comment` when submitting; form-urlencoded | Loaded on `review.php` | Review widget: fetches reviews from `getReviews.php`, renders them by creating DOM nodes and setting `textContent`, shows loading/empty/error status messages, validates comment length (1000) client-side, resets the textarea after posting, and shows "No reviews yet!" when none are returned. |
| `header.php`, `navbar.php` | — | — | Included by pages | Shared layout partials: `<head>` metadata, favicon, and assets (Materialize, jQuery, custom CSS) and the top navigation (dashboard logo, Destinations, My Tours, Logout, plus the mobile side navigation initializer). |
| `database/schema.sql` | — | — | Imported by an administrator | Defines the `users`, `servedplaces`, and `tours` tables. See `DEPLOYMENT.md` for import steps. |
| `scripts/lint.sh` | — | — | Run from the command line | Runs `php -l` on every `*.php` file outside `.git`, printing `OK <file>` per file, and exits non-zero if any file has a syntax error. No automated tests exist. |

## Notes

- `register.php` and `localdb.php` are a legacy standalone registration experiment and are not part of the flows above; login and logout are documented once, under `touristAccount.php`, because both account types share the same `users` row and session. `guideAccount.php` contains the same `loginSubmit`/`logoutSubmit` handling for requests posted directly to it.
- Removed prototype files (`upload.html`, `upload.php`, `places.html`, `footer.html`, `landing.php`, `navigationbar.php`) are no longer part of the application and should not be linked or restored.
- `css/`, `fonts/`, `img/`, and the vendored Materialize/jQuery assets are static content. Uploaded guide photos are stored in `img/` and referenced through `users.picURL`.
