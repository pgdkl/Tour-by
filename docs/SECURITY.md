# Security Policy

Tour'by is a small PHP/MySQL web application. This document describes the
security controls currently in place, how to report a problem privately, and
what still needs work before an internet-facing deployment.

## Supported versions

| Version | Supported |
| --- | --- |
| 1.x | Yes |
| < 1.0 | No |

Security fixes are applied to the latest 1.x line only. Older snapshots and
the original course-project code are not maintained.

## Reporting a vulnerability

Please do not open a public issue for security problems.

- **Preferred:** open a private security advisory through the repository's
  **Security** tab ("Report a vulnerability").
- **Alternative:** contact the maintainer directly through the maintainer
  details listed on the repository or GitHub profile.

Include the affected file or endpoint, steps to reproduce, the impact you
expect, and a suggested fix if you have one. Please allow reasonable time for
a fix before any public disclosure.

## Implemented controls

- **SQL injection:** database access uses `mysqli` prepared statements with
  bound parameters.
- **Password storage:** new passwords are hashed with `password_hash()` and
  checked with `password_verify()`. Legacy MD5 hashes from the original code
  still verify once and are rehashed on the next successful login.
- **Output escaping:** dynamic values printed into HTML pass through the
  `e()` helper (a wrapper around `htmlspecialchars()` with UTF-8).
- **Sessions and headers:** `includes/bootstrap.php` starts the session with
  an `HttpOnly`, `SameSite=Lax` cookie and sends baseline security headers
  (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`) on each
  response. Set `session.cookie_secure=1` when serving over HTTPS.
- **File uploads:** guide profile photos are verified as real images,
  restricted to JPG/JPEG/PNG, capped at 5 MB, and saved under unique
  generated filenames so uploads cannot overwrite existing files.
- **Configuration:** database credentials come from `TOURBY_DB_*`
  environment variables with local-only fallbacks; no credentials are
  committed to the repository.

## Known limitations and future work

- **No CSRF tokens.** State-changing forms and endpoints rely on session
  authentication alone.
- **No login rate limiting or account lockout.** Repeated login attempts are
  not throttled.
- **Legacy registration prototype.** `register.php` and `localdb.php` are
  kept for reference only and are not linked from the UI. `register.php`
  still uses older SHA-256 hashing and direct query-string construction; it
  should be removed or rewritten before any production use.
- **Email depends on the host.** Booking and confirmation messages use PHP's
  `mail()`, which relies on the host's mail transfer agent. The booking and
  confirmation pages report when `mail()` returns false, but delivery still
  depends on a working MTA and properly configured sender domain (SPF/DKIM);
  the `From` address should be fixed to a domain address in production.
- **Legacy MD5 hashes at rest.** Accounts that have not logged in since the
  upgrade keep their MD5 hash in `users.password` until the next successful
  login rehashes it. Consider expiring inactive accounts.
- **Reviews render client side.** `js/getReviews.js` builds DOM nodes and
  assigns review text with `textContent`; keep this pattern on any change to
  the widget. `getReviews.php` validates input, requires a logged-in session,
  and only updates reviews for tours booked by that tourist.

## Deployment guidance

- Serve Tour'by over HTTPS only, and set `TOURBY_DB_*` variables in the web
  server or PHP-FPM environment rather than in source files.
- Use a dedicated MySQL user with only the privileges the app needs
  (`SELECT`, `INSERT`, `UPDATE`, `DELETE` on the application database).
- Keep `display_errors` off and `log_errors` on in production, review logs,
  and keep regular database and upload backups.
- Make `img/` writable for uploads, but disable script execution there at
  the web-server level.
- Run supported PHP and MySQL/MariaDB releases and apply security updates.
