# Changelog

All notable changes to Tour'by are documented in this file.

The format is based on Keep a Changelog, and this project adheres to
Semantic Versioning.

## [Unreleased]

### Added
- Environment-based database configuration via `TOURBY_DB_HOST`,
  `TOURBY_DB_USER`, `TOURBY_DB_PASSWORD`, and `TOURBY_DB_NAME`, with
  `config.sample.php` and updated setup notes in `SETUP.md`.
- `includes/bootstrap.php` with hardened session cookie settings and
  baseline security headers, loaded by the application pages and endpoints.
- `e()` output-escaping helper used when rendering dynamic values in HTML.
- `database/schema.sql` and `database/seed.sql` for creating and seeding the
  `users`, `servedplaces`, and `tours` tables.
- Project documentation: `docs/ARCHITECTURE.md`, `docs/USER_GUIDE.md`,
  `docs/DEPLOYMENT.md`, `docs/TESTING.md`, `docs/PAGE_REFERENCE.md`,
  `docs/SECURITY.md`, `docs/PRIVACY.md`, `docs/CHANGELOG.md`,
  `CONTRIBUTING.md`, `NOTICE`, and troubleshooting notes in `README.md`.
- `scripts/lint.sh`, `.editorconfig`, and Apache hardening rules
  (`.htaccess`).

### Changed
- Database queries in the main application now use prepared statements.
- Account passwords are hashed with `password_hash()`. Legacy MD5 hashes
  still verify on login and are transparently upgraded to a modern hash.
- Guide photo uploads are validated as real JPG/JPEG/PNG images up to 5 MB
  and saved under unique filenames instead of the original upload name.
- Database credentials are no longer stored in the repository.
- The review widget (`review.php`, `js/getReviews.js`, `getReviews.php`) uses
  data attributes instead of a cookie, validates input, and renders reviews
  with DOM APIs instead of string-built HTML.
- Guide list supports case-insensitive name search combined with destination
  filters; guide profiles show served places and readable vehicle and rate
  values; My Tours shows review status.
- `README.md` and `SETUP.md` updated for the schema, environment variables,
  and project structure.

### Removed
- Unused prototype files: `upload.html`, `upload.php`, `places.html`,
  `footer.html`, `landing.php`, and `navigationbar.php`.

### Notes
- Legacy `register.php` and `localdb.php` are still present but are not
  linked from the UI; `register.php` is kept for reference only and uses
  older SHA-256 hashing.

## [0.1.0] - 2018

### Added
- Initial course-project release: separate sign-up and login flows for
  tourists and local guides.
- Destination browsing for Signal Hill, Cape Spear, and the Johnson Geo
  Centre.
- Guide profiles with bio, languages, car ownership, rate, photo, and
  reviews.
- Booking flow: tourists propose a date and message, guides accept or
  decline, and both sides receive email notifications via `mail()`.
- "My Tours" listing and tourist reviews loaded over AJAX.
