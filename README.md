# Tour'by

A web application that helps prospective tourists find and hire local guides in St. John's, Newfoundland and Labrador.

Tour'by was built as a university course project in 2018 by Prasanga Dhakal, Anuj, and Ray.

## Features

- **Tourist and guide accounts** — separate sign-up flows for tourists and local guides, with login and profile pages.
- **Guide discovery** — browse local guides, filter them by destination (Signal Hill, Cape Spear, Johnson Geo Centre), and search by name.
- **Guide profiles** — view a guide's bio, places served, languages spoken, whether they own a car, their rate, and their photo.
- **Bookings** — tourists propose a date and place; guides accept or decline the request and reply with a message.
- **Tours and reviews** — tourists can track their booked tours, see review status, and leave a review for a completed tour.

## Built with

- **Backend:** PHP with `mysqli` and MySQL
- **Frontend:** HTML, CSS (Materialize), and vanilla JavaScript (AJAX for reviews)
- **Assets:** custom styles in `css/`, scripts in `js/`, and images in `img/`

## Getting started

### Requirements

- PHP 7+ with the `mysqli` extension
- MySQL or MariaDB

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/pgdkl/Tour-by.git
   cd Tour-by
   ```

2. Create the database and import the schema (`users`, `servedplaces`, and `tours`). See [SETUP.md](SETUP.md) for details and optional demo data:

   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS db_weguide CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   mysql -u root -p db_weguide < database/schema.sql
   ```

3. Configure the database connection. The app reads the following environment variables and falls back to local defaults (`localhost`, user `root`, empty password, database `db_weguide`):

   | Variable | Description |
   | --- | --- |
   | `TOURBY_DB_HOST` | MySQL host |
   | `TOURBY_DB_USER` | MySQL user |
   | `TOURBY_DB_PASSWORD` | MySQL password |
   | `TOURBY_DB_NAME` | Database name |

   Alternatively, edit `config.php` and `localdb.php` directly; `config.sample.php` shows the expected connection settings.

4. Start the built-in PHP server and open <http://localhost:8000>:

   ```bash
   php -S localhost:8000
   ```

## Project structure

| Path | Purpose |
| --- | --- |
| `index.php`, `signUpTourist.php`, `signUpGuide.php` | Login and registration pages |
| `touristAccount.php`, `guideAccount.php` | Account creation, login, and logout handling |
| `getplaces.php`, `getguide.php`, `getprofile.php` | Destination dashboard, guide search/list, and guide profiles |
| `hireguide.php`, `confirmation.php`, `myTours.php` | Booking request, guide response, and tour listings |
| `review.php`, `getReviews.php`, `js/getReviews.js` | Review widget and JSON endpoint |
| `user.php` | `User` class for user lookup, authentication, and insertion |
| `config.php`, `config.sample.php`, `localdb.php` | Database connection configuration |
| `includes/` | Shared bootstrap, helpers, destination catalog, and database helpers |
| `database/` | MySQL schema (`schema.sql`) and optional demo data (`seed.sql`) |
| `scripts/lint.sh` | PHP syntax check for all project files |
| `css/`, `js/`, `img/`, `fonts/` | Stylesheets, scripts, images, and fonts |
| `docs/` | Architecture, page reference, deployment, testing, security, and privacy notes |

## Documentation

- [SETUP.md](SETUP.md) — local setup, environment variables, and database reference
- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) — request flows, data model, and shared code
- [docs/PAGE_REFERENCE.md](docs/PAGE_REFERENCE.md) — every page, endpoint, and script
- [docs/USER_GUIDE.md](docs/USER_GUIDE.md) — how tourists and guides use the app
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) — Apache/Nginx, HTTPS, and mail configuration
- [docs/TESTING.md](docs/TESTING.md) — manual QA checklist
- [docs/SECURITY.md](docs/SECURITY.md) — security controls, limitations, and reporting
- [CONTRIBUTING.md](CONTRIBUTING.md) — conventions and workflow

## Authors

- Prasanga Dhakal
- Anuj
- Ray

## Troubleshooting

### Database connection error

`Failed to connect with MySQL ...` or `Unable to establish database
connection` means PHP cannot reach MySQL:

- Confirm `TOURBY_DB_HOST`, `TOURBY_DB_USER`, `TOURBY_DB_PASSWORD`, and
  `TOURBY_DB_NAME` are set in the environment that runs PHP (`export` in your
  terminal will not reach PHP-FPM or Apache).
- Test the credentials with `mysql -u USER -p DB_NAME` and confirm the
  `mysqli` extension is enabled (`php -m | grep mysqli`).
- If the database does not exist yet, create it and import
  `database/schema.sql`.

### Blank page or HTTP 500 error

- Enable error logging (`display_errors=Off`, `log_errors=On` in `php.ini`)
  and check the PHP error log, or run `php -d display_errors=1 -S localhost:8000`
  locally.
- Check `php -v` (PHP 7+ with `mysqli` is required) and run `php -l file.php`
  on edited files to catch syntax errors.

### Guide photo upload fails

- The `img/` directory must be writable by the web server user.
- Photos must be real JPG, JPEG, or PNG images up to 5 MB. Ensure PHP's
  `upload_max_filesize` and `post_max_size` are at least `5M`.

### Booking emails are not sent

- The app uses PHP's `mail()`, which needs a configured mail transfer agent
  (`sendmail_path` or SMTP relay in `php.ini`). Many local PHP setups have
  none, so sending fails silently. Check the host's mail logs and spam folder.

### Reviews do not load

- Inspect the POST request to `getReviews.php` in the browser Network tab.
  It must return valid JSON; a PHP warning or HTML before the JSON breaks
  `JSON.parse()` in `js/getReviews.js`.
- Make sure cookies are enabled so your session stays active; the widget
  reads the guide and tour ids from data attributes on the `#commentSection`
  container and posts them to `getReviews.php`.

### MySQL 8 authentication errors

- MySQL 8 defaults to `caching_sha2_password`, which older PHP `mysqli` builds
  may reject ("The server requested authentication method unknown to the
  client"). Update PHP, or run
  `ALTER USER 'tourby'@'localhost' IDENTIFIED WITH mysql_native_password BY 'secret';`

### Port 8000 is already in use

- Start the built-in server on another port: `php -S localhost:8001`, then
  open <http://localhost:8001>.
