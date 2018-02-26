# Tour'by

A web application that helps prospective tourists find and hire local guides in St. John's, Newfoundland and Labrador.

Tour'by was built as a university course project in 2018 by Prasanga Dhakal, Anuj, and Ray.

## Features

- **Tourist and guide accounts** — separate sign-up flows for tourists and local guides, with login and profile pages.
- **Guide discovery** — browse local guides and filter them by the places they serve:
  - Signal Hill
  - Cape Spear
  - Johnson Geo Centre
- **Guide profiles** — view a guide's bio, languages spoken, whether they own a car, their rate, and their photo.
- **Bookings** — tourists propose a date and place; guides accept or decline the request and reply with a message.
- **Tours and reviews** — tourists can track their booked tours and leave a review for a completed tour.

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

2. Create the database tables used by the app (`users`, `servedplaces`, and `tours`). See [SETUP.md](SETUP.md) for the columns each table needs.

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
| `index.php` | Login page |
| `signUpTourist.php`, `signUpGuide.php` | Registration forms for tourists and guides |
| `touristAccount.php`, `guideAccount.php` | Account creation, login, and logout handling |
| `getplaces.php`, `getguide.php`, `getprofile.php` | Welcome dashboard, destination list, and guide profiles |
| `hireguide.php`, `confirmation.php`, `myTours.php` | Booking flow and tour listings |
| `review.php`, `getReviews.php`, `js/getReviews.js` | Tour reviews |
| `user.php` | `User` class for reading and inserting user records |
| `config.php`, `localdb.php`, `config.sample.php` | Database connection configuration |
| `css/`, `js/`, `img/`, `fonts/` | Stylesheets, scripts, images, and fonts |

## Authors

- Prasanga Dhakal
- Anuj
- Ray
