# Architecture

Tour'by is a small server-rendered PHP application that helps tourists in St. John's, Newfoundland and Labrador find and hire local guides. Tourists register or log in, browse guides by destination or name, view guide profiles and reviews, and send booking requests. Guides register with a profile and the places they serve, then receive booking requests by email and accept or decline them through a confirmation link.

The project was originally built as a university course project in 2018 by Prasanga Dhakal, Anuj, and Ray. It uses PHP 7+ with `mysqli`, MySQL/MariaDB, Materialize CSS, jQuery, and a small amount of vanilla JavaScript. There is no framework, build step, or Composer dependency: files are served directly by Apache, Nginx, or PHP's built-in server.

## Directory layout

```text
.
├── index.php, signUpTourist.php, signUpGuide.php     # login and registration pages
├── touristAccount.php, guideAccount.php              # auth and registration controllers
├── getplaces.php, getguide.php, getprofile.php       # dashboard, guide list/search, profile
├── hireguide.php, confirmation.php, myTours.php      # booking, response, tour list
├── review.php, getReviews.php, js/getReviews.js      # review UI and JSON endpoint
├── header.php, navbar.php                            # shared layout partials
├── config.php, config.sample.php, user.php           # database config and User class
├── includes/
│   ├── bootstrap.php                                 # session start and security headers
│   ├── helpers.php                                   # e(), redirect(), require_login(), ...
│   ├── places.php                                    # destination catalog (keys and labels)
│   └── db.php                                        # prepared-statement helpers (db_all, db_one, db_exec)
├── database/schema.sql                               # tables: users, servedplaces, tours
├── scripts/lint.sh                                   # PHP syntax lint
├── css/, fonts/, img/                                # styles, fonts, images, uploaded guide photos
├── copied/, content/                                 # original coursework material, not used at runtime
├── docs/                                             # these documentation files
└── README.md, SETUP.md, LICENSE, .gitignore
```

Prototype files from early development (`upload.html`, `upload.php`, `places.html`, `footer.html`, `landing.php`, `navigationbar.php`) have been removed. `register.php` and its helper `localdb.php` are an older standalone registration experiment; they are not part of the flows described below.

## Request and page map

| Area | Entry points | Access |
| --- | --- | --- |
| Login and registration | `index.php`, `signUpTourist.php`, `signUpGuide.php` → `touristAccount.php`, `guideAccount.php` | Guests |
| Destination dashboard | `getplaces.php` | Logged-in users |
| Guide list, search and filter | `getguide.php?q=<name>&id=<place>` | Logged-in users |
| Guide profile and reviews | `getprofile.php?guide=<id>&pl=<place>` (embeds `review.php`) | Logged-in users |
| Booking request | `hireguide.php?guideId=<id>&pl=<place>` | Logged-in users |
| Guide response | `confirmation.php?pl=<place>&t=<touristId>&g=<guideId>&bD=<date>` | Anyone with the emailed link |
| My Tours and review form | `myTours.php`, `review.php?guide=<id>&tour=<number>` | Logged-in users |
| Review JSON endpoint | `getReviews.php` (POST only) | Review widget on logged-in pages |

## Authentication and sessions

- `includes/bootstrap.php` is loaded at the top of every page. It starts the PHP session with an `HttpOnly`, `SameSite=Lax` cookie and sends baseline security headers (`X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`).
- Login state lives in the session: login flag, user id, and one-shot flash messages for success and error banners (`take_flash()` in `includes/helpers.php`). `require_login()` redirects guests to `index.php`. The session id is regenerated on login.
- Tourists and guides are both rows in `users`, distinguished by `type` (`tourist` or `guide`). Only accounts with `status = 1` can log in. The login form on `index.php` posts to `touristAccount.php` for both account types.
- New passwords are stored with `password_hash()`. On login, `User::authenticate()` verifies modern hashes with `password_verify()` and also accepts legacy MD5 hashes; a matching legacy MD5 hash (or one needing a rehash) is transparently replaced with a `password_hash()` value.
- Logout is `touristAccount.php?logoutSubmit=1`: session data and the session cookie are cleared, a fresh session stores a flash message, and the visitor is redirected to `index.php`.
- `confirmation.php` is intentionally reachable without logging in, because guides open it from the link in the booking-request email. Its parameters are validated and all output is escaped.

## Data model

`database/schema.sql` is the canonical definition. The three tables are:

| Table | Key columns | Notes |
| --- | --- | --- |
| `users` | `id`, `first_name`, `last_name`, `email` (unique), `password`, `type`, `status`, `rate`, `owns_car`, `description`, `languages`, `picURL`, `served_places`, `username` | `password` stores a `password_hash()` value and is wide enough for modern hashes; legacy MD5 values are upgraded on login. `type` is `tourist` or `guide`; `status = 1` means active. Guide-only columns (`rate`, `owns_car`, `description`, `languages`, `picURL`, `served_places`) are unused for tourists. `username` is only used by the legacy `register.php`. |
| `servedplaces` | `id`, `place` | One row per destination a guide serves. `id` is the guide's `users.id`; `place` is a destination key: `signalhill`, `capspear`, or `geo`. |
| `tours` | `tour_number`, `touristId`, `guideId`, `tourDate`, `acceptedOn`, `place`, `review` | Created when a guide accepts a booking request. `acceptedOn` records when the booking was accepted; `review` is NULL until the tourist writes a review. |

`servedplaces` is the normalized source for destination filtering. The comma-separated `users.served_places` column is written at guide registration for convenience.

## Key request flows

1. **Login and tourist sign-up.** `index.php` forwards already logged-in users to `getplaces.php`. Guests submit email and password to `touristAccount.php` (`loginSubmit`). Tourists sign up via `signUpTourist.php` → `touristAccount.php` (`signupSubmit`): required fields, valid email, password of at least 8 characters matching the confirmation field, unique email, hashed password, `type = tourist`, then a redirect to `index.php` with a flash message.
2. **Guide sign-up.** `signUpGuide.php` posts multipart form data to `guideAccount.php` (`signupSubmit`). The controller validates all fields (valid email, password of at least 8 characters, numeric rate of 0 or more, `car` of `true` or `false`), requires at least one valid served place, validates the uploaded photo (real image, JPG/JPEG/PNG, max 5 MB) and stores it in `img/` under a generated unique filename (`guide_<unique id>.<ext>`). It inserts the `users` row and one `servedplaces` row per selected destination, then redirects to `index.php`.
3. **Browse, search and filter guides.** `getplaces.php` shows a destination card for Signal Hill, Cape Spear, and Johnson Geo Centre, each linking to `getguide.php?id=<key>`. `getguide.php` accepts an optional `q` (case-insensitive search on the guide's name) and an optional `id` (destination key validated against `includes/places.php`). The two filters combine, and when neither is given all guides are listed. Each entry shows photo, name (linking to `getprofile.php?guide=<id>&pl=<place>`), description, and a Hire Me link.
4. **Hire → confirm → tour → review.**
   - `hireguide.php` takes `guideId` and `pl`, and posts a proposed date and message. Dates that are not after today (UTC) are rejected. On success it emails the guide the tourist's message plus a `confirmation.php` link using `mail()`.
   - `confirmation.php` shows the tourist's name, proposed date, and email. Rejecting emails the tourist the guide's message and creates nothing. Accepting also inserts a `tours` row (`touristId`, `guideId`, `tourDate`, `place`, and `acceptedOn` set to the acceptance time) and then emails the tourist.
   - Accepted tours appear in `myTours.php` for the logged-in tourist with a Write Review link to `review.php?guide=<guideId>&tour=<tour_number>`.
   - Reviews are saved by `getReviews.php` over POST into `tours.review`. Existing reviews are fetched from the same endpoint and rendered by `review.php` on the guide's profile.

## Shared includes and security conventions

- `includes/db.php` — prepared-statement helpers (`db_run_statement()`, `db_all()`, `db_one()`, `db_exec()`) used for all application queries; SQL is never built by concatenating request data.
- `includes/helpers.php` — `e()` for HTML-escaping dynamic output, `redirect()`, `require_login()`, `is_logged_in()`, `current_user_id()`, `take_flash()`, and `status_class()`.
- `includes/places.php` — the destination catalog: `places_list()` maps keys (`signalhill`, `capspear`, `geo`) to labels, `is_valid_place()` validates keys, and `place_label()` returns a display name (or "Unknown destination").
- `includes/bootstrap.php` — session start and security headers; included before any output.
- `header.php` and `navbar.php` — shared `<head>` assets and the navigation bar.
- The review widget (`js/getReviews.js`) posts form-encoded data to `getReviews.php` and builds DOM nodes with `textContent`, so review text and author names are never interpreted as HTML.
