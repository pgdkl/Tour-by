# Deployment

This guide covers running Tour'by on Apache or Nginx with PHP and MySQL/MariaDB. For local development, the shorter steps in `SETUP.md` are enough.

## Requirements

- PHP 7.0+ with `mysqli` (7.3+ recommended) and MySQL 5.7+ or MariaDB 10.2+
- Apache 2.4 with `mod_rewrite`/`mod_headers` and `.htaccess` overrides, or Nginx with PHP-FPM
- A working mail transport for PHP's `mail()` (see [Email and post-deployment checks](#email-and-post-deployment-checks)) and web-server write access to `img/` only

## Files and permissions

Deploy the project with the repository root as the document root and `index.php` as the directory index. Only `img/` needs to be writable, because uploaded guide photos are stored there. Do not deploy `.git/` or make the rest of the tree writable; `includes/`, `database/`, `scripts/`, `content/`, and `copied/` must stay unreachable over HTTP.

```bash
sudo chown -R www-data:www-data /var/www/tourby/img && sudo chmod 755 /var/www/tourby/img
```

## Configuration

Database settings come from environment variables, falling back to local defaults:

| Variable | Default | Description |
| --- | --- | --- |
| `TOURBY_DB_HOST` | `localhost` | MySQL server host |
| `TOURBY_DB_USER` | `root` | MySQL user |
| `TOURBY_DB_PASSWORD` | *(empty)* | MySQL password |
| `TOURBY_DB_NAME` | `db_weguide` | Database name |

Set real values in the web server or PHP-FPM configuration rather than committing them. `config.sample.php` documents the same settings; `config.php` can be edited directly for simple setups, but environment variables are preferred.

- **Apache with `mod_php`:** add `SetEnv TOURBY_DB_NAME tourby` (and the other three `SetEnv` variables) to the virtual host.
- **PHP-FPM (Nginx, or Apache with `mod_proxy_fcgi`):** add `env[TOURBY_DB_NAME] = tourby` (and the other three `env[...]` entries) to the pool configuration, then reload PHP-FPM or the web server.

## Database setup

Create the database and a dedicated user, then import `database/schema.sql`, which defines the `users`, `servedplaces`, and `tours` tables:

```bash
mysql -u root -p -e "CREATE DATABASE tourby CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p -e "CREATE USER 'tourby'@'localhost' IDENTIFIED BY 'change-me'; GRANT SELECT, INSERT, UPDATE ON tourby.* TO 'tourby'@'localhost';"
mysql -u root -p tourby < database/schema.sql
```

The application user only needs `SELECT`, `INSERT`, and `UPDATE`. When upgrading an existing installation, make sure `users.password` is wide enough for `password_hash()` output (`VARCHAR(255)`); legacy MD5 hashes keep working and are replaced with modern hashes the next time each user logs in.

## Apache and `.htaccess`

The repository ships a root `.htaccess` that disables directory listings, sets security headers, and denies `.sql`, `.md`, and `.docx` files; `includes/.htaccess` blocks direct requests with `Require all denied`. The host must allow overrides (`AllowOverride All`, or at least `Options FileInfo AuthConfig`) with `mod_headers` enabled. `includes/bootstrap.php` sends the same security headers for PHP responses; the web-server rules also cover static files and error responses.

```apache
Options -Indexes
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    # Uncomment once HTTPS is verified working:
    # Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
</IfModule>
<FilesMatch "\.(sql|md|docx)$">
    Require all denied
</FilesMatch>
# Optional, with mod_rewrite: deny internal directories from the root
# RewriteEngine On
# RewriteRule ^(includes|database|scripts|content|copied)/ - [F,L]
```

Add a `.htaccess` containing `Require all denied` to `database/`, `scripts/`, and any other directory that should not be served (or uncomment the rewrite rule above). Also add an `img/.htaccess` so uploaded files can never run as scripts:

```apache
<FilesMatch "\.(php|phtml|phar)$">
    Require all denied
</FilesMatch>
```

## Nginx

Nginx ignores `.htaccess`, so add equivalent rules to the server block. Adjust `root`, the PHP-FPM socket, and your TLS certificate directives; `client_max_body_size` must exceed the 5 MB photo limit.

```nginx
server {
    listen 443 ssl;
    server_name _;
    root /var/www/tourby;
    index index.php;
    client_max_body_size 8m;
    location / { try_files $uri $uri/ =404; }
    location ~ ^/(includes|database|scripts|content|copied)/ { deny all; }
    location ~ /\. { deny all; }
    location ~* ^/img/.*\.(php|phtml|phar)$ { deny all; }
    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php-fpm.sock;
    }
}
```

## HTTPS and PHP settings

Serve the site over HTTPS only and redirect HTTP requests to HTTPS at the web server. Enable HSTS (the commented header above) once HTTPS works reliably. Because booking confirmation links are built from the request's scheme and host, keep host and forwarded-proto configuration correct so emailed links use `https://`. Recommended production `php.ini` values:

```ini
display_errors = Off
log_errors = On
error_log = /var/log/php/tourby-error.log
session.cookie_httponly = 1
session.cookie_secure = 1
session.cookie_samesite = Lax
upload_max_filesize = 6M
post_max_size = 8M
```

`display_errors` must be off so database errors, paths, and warnings are never shown to visitors; log them and check the error log instead. `session.cookie_samesite` requires PHP 7.3 or newer.

## Email and post-deployment checks

`hireguide.php` (booking requests to guides) and `confirmation.php` (guide replies to tourists) send mail through PHP's `mail()` function. The server needs a working mail transport: a local MTA such as Postfix or sendmail, or a `sendmail_path` wrapper that relays to an SMTP provider. Use a sending domain with valid SPF and DKIM records so messages are not rejected as spam.

After deploying, verify over HTTPS that login and guide search work, a test guide with a photo appears in `img/` and in listings, a full booking request and confirmation deliver both emails with working links, `/includes/`, `/database/`, and `/scripts/` URLs are denied, and PHP errors are not displayed.
