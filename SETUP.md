# Tour'by setup notes

## Requirements

- PHP 7+ with the `mysqli` extension
- MySQL or MariaDB

## Database configuration

Database settings are read from environment variables, falling back to the local defaults below:

| Variable | Default | Description |
| --- | --- | --- |
| `TOURBY_DB_HOST` | `localhost` | MySQL server host |
| `TOURBY_DB_USER` | `root` | MySQL user |
| `TOURBY_DB_PASSWORD` | *(empty)* | MySQL password |
| `TOURBY_DB_NAME` | `db_weguide` | Database name |

`config.php` and `user.php` use these settings for the main application, while `localdb.php` uses them for the legacy registration script (`register.php`). For example:

```bash
export TOURBY_DB_HOST=localhost
export TOURBY_DB_USER=tourby
export TOURBY_DB_PASSWORD=secret
export TOURBY_DB_NAME=tourby
php -S localhost:8000
```

## Database tables

The application expects three tables. The columns below are the ones referenced by the PHP code.

### `users`

| Column | Used for |
| --- | --- |
| `id` | Primary key, referenced by `tours`, `servedplaces`, and sessions |
| `first_name`, `last_name` | Displayed on dashboards, profiles, and tour lists |
| `email` | Login identifier (must be unique) |
| `password` | Password hash; the account scripts use MD5, while `register.php` uses SHA-256 |
| `type` | Account type: `tourist` or `guide` |
| `status` | Login requires `1` for active accounts |
| `rate` | Guide's rate |
| `owns_car` | Whether the guide owns a car (`true` / `false`) |
| `description` | Guide bio |
| `languages` | Languages the guide speaks |
| `picURL` | Guide profile photo filename |
| `served_places` | Comma-separated places the guide serves |
| `username` | Only used by the legacy `register.php` form |

### `servedplaces`

Links guides to the places they serve.

| Column | Used for |
| --- | --- |
| `id` | Guide's user id |
| `place` | Place key: `signalhill`, `capspear`, or `geo` |

### `tours`

| Column | Used for |
| --- | --- |
| `tour_number` | Tour identifier used by reviews and My Tours |
| `touristId` | Tourist's user id |
| `guideId` | Guide's user id |
| `tourDate` | Date of the tour |
| `acceptedOn` | Displayed on My Tours |
| `place` | Place key for the tour |
| `review` | Review text left by the tourist |

## Running locally

```bash
php -S localhost:8000
```

Then open <http://localhost:8000>. Guide profile photos are uploaded to the `img/` directory, which must be writable by the web server.
