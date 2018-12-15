# Contributing

Tour'by began as a university course project in 2018 by Prasanga Dhakal, Anuj, and Ray and is maintained as a small open-source PHP application. Contributions are welcome: bug fixes, security hardening, accessibility and UI improvements, documentation, and small features that fit the existing flow. Keep changes focused and consistent with the surrounding code.

## Ground rules

- Do not commit credentials, API keys, database passwords, `.env` files, logs, or uploaded test images. Use the `TOURBY_DB_*` environment variables and keep `config.sample.php` as placeholders only.
- Do not restore removed prototype files (`upload.html`, `upload.php`, `places.html`, `footer.html`, `landing.php`, `navigationbar.php`). Delete dead code rather than commenting it out.
- Keep the app dependency-free: plain PHP 7+, `mysqli`, Materialize, jQuery, and vanilla JavaScript. Do not add Composer packages or a build step without prior discussion.
- Update the relevant docs (`README.md`, `SETUP.md`, and `docs/`) whenever behavior, setup steps, or page inputs change.

## Coding conventions

### PHP

- Target PHP 7.0+ syntax and follow the existing style (brace on the same line for classes/functions, existing naming in the touched file) and the `.editorconfig` settings: UTF-8, LF line endings, 4-space indentation (2 spaces for Markdown, YAML, and JSON), no trailing whitespace, final newline.
- Start pages with `includes/bootstrap.php` before any output, then use shared helpers from `includes/helpers.php` (`e()`, `redirect()`, `require_login()`, `is_logged_in()`, `current_user_id()`, `take_flash()`, `status_class()`).
- Escape every dynamic value at the point of output with `e(...)`, including inside attributes. Never echo request data, database text, or user names raw. Use `urlencode()`/`rawurlencode()` for query-string values.
- Put business logic and database access before HTML output; controllers such as `touristAccount.php` and `guideAccount.php` redirect with flash messages and print nothing.
- Do not echo database error messages or stack traces to visitors; fail with a friendly message and log details with `error_log()`.
- Use the destination catalog in `includes/places.php` (`places_list()`, `is_valid_place()`, `place_label()`) instead of hardcoding keys or labels elsewhere.

### Database

- Prepared statements only. Pass every value as a bound parameter through the helpers in `includes/db.php` (`db_run_statement()`, `db_all()`, `db_one()`, `db_exec()`) or the `User` class; never concatenate or interpolate request data into SQL, including `ORDER BY`, `LIMIT`, and `IN` lists.
- Return early on invalid input; validate ids as positive integers, destination keys with `is_valid_place()`, and enum-like values (`offer`, `car`, `type`) against explicit allowlists.

### Authentication and passwords

- Call `require_login()` on every page that shows account data or accepts a booking or review, and take the current user's id from the session with `current_user_id()`, never from a query or form field.
- Hash new passwords with `password_hash()` and verify with `password_verify()` (see `User::authenticate()`). Keep the 8-character minimum and the transparent upgrade of legacy MD5 hashes working; never introduce MD5 or SHA-256 for new passwords.
- Keep `confirmation.php` reachable from emailed links, but validate all link parameters and escape all output.

### Uploads and front-end

- Guide photos: require an uploaded file, verify it is a real image (`getimagesize()`), allow only JPG/JPEG/PNG, enforce the 5 MB limit, and save it in `img/` as `guide_<unique id>.<ext>`. Never trust the client's filename or extension.
- In JavaScript, build DOM nodes with `document.createElement()` and assign untrusted text with `textContent`. Do not use `innerHTML`, `insertAdjacentHTML()`, or string-built HTML for server data.
- Keep `getReviews.php` a POST-only JSON endpoint and keep the review widget's request format in sync between `review.php`, `js/getReviews.js`, and `getReviews.php`.

## Branch and commit style

- Create a topic branch from the default branch, for example `feature/guide-search`, `fix/booking-date-validation`, or `docs/deployment-notes`.
- Write commit messages in the imperative mood and follow Conventional Commits:

  ```text
  <type>(<optional scope>): <short summary>
  ```

  Common types are `feat`, `fix`, `docs`, `refactor`, `test`, `chore`, `style`, and `perf`. Keep the summary under about 72 characters and use the body to explain what changed and why.

- Examples:

  ```text
  feat(getguide): add case-insensitive guide name search
  fix(auth): upgrade legacy MD5 hashes on login
  docs(deploy): document Nginx rules for img/
  ```

- Keep each commit buildable and lint-clean, and avoid mixing unrelated formatting or refactoring into a focused change.

## Before opening a pull request

1. Run the lint script from the repository root and fix every reported error; it runs `php -l` on every `*.php` file outside `.git` and exits non-zero if any file fails:

   ```bash
   ./scripts/lint.sh    # or: bash scripts/lint.sh
   ```

2. There is no automated test suite, so manually verify the flows you touched using `TESTING.md`. For most changes that means at least: lint passes, sign-up/login works, the affected page renders without notices, and invalid input shows a friendly error.
3. For booking, email, or database changes, test against a disposable database and confirm the affected email content and `tours` rows; for review UI changes, include an XSS-style input check.
4. In the pull request description, state what changed, why, how it was tested (browser, PHP/MySQL versions), and any setup or schema notes. Include screenshots for visual changes.

## Reporting issues

When reporting a bug, include steps to reproduce, expected and actual behavior, PHP and MySQL/MariaDB versions, web server, and any error-log lines (with secrets removed). For security vulnerabilities, avoid posting exploit details publicly; contact the maintainers so a fix can be prepared first.
