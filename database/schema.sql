-- Tour'by database schema
-- Compatible with MySQL 5.7+ and MariaDB (InnoDB, utf8mb4).
--
-- Usage:
--   mysql -u USER -p -e "CREATE DATABASE IF NOT EXISTS DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
--   mysql -u USER -p DB_NAME < database/schema.sql
--
-- The script is safe to re-run: tables are created only if they are missing.
-- Load database/seed.sql afterwards for optional demo data.
--
-- Note: the unique index on users.email assumes a server with a 3072-byte
-- index limit (MySQL 5.7+ / MariaDB 10.2+ defaults, DYNAMIC row format).
-- On older servers with the 767-byte limit, shorten email or use a prefix index.

-- ---------------------------------------------------------------------------
-- users
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name    VARCHAR(100) NOT NULL,
    last_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(255) NOT NULL,
    password      VARCHAR(255) NOT NULL COMMENT 'password_hash() value; legacy MD5 hashes are upgraded on login',
    type          ENUM('tourist','guide') NOT NULL DEFAULT 'tourist',
    status        TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = active, 0 = disabled',
    rate          DECIMAL(10,2) NULL COMMENT 'guide rate per trip',
    owns_car      VARCHAR(8) NULL COMMENT 'true / false (guide profile)',
    description   TEXT NULL COMMENT 'guide bio',
    languages     VARCHAR(255) NULL,
    picURL        VARCHAR(255) NULL COMMENT 'profile photo filename in img/',
    served_places VARCHAR(255) NULL COMMENT 'comma-separated place keys',
    username      VARCHAR(100) NULL COMMENT 'legacy register.php only',
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- servedplaces
-- Links guides to the destinations they serve.
-- Destination keys: signalhill, capspear, geo
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS servedplaces (
    id    INT UNSIGNED NOT NULL COMMENT 'guide user id (users.id)',
    place VARCHAR(32) NOT NULL COMMENT 'signalhill, capspear or geo',
    PRIMARY KEY (id, place),
    KEY idx_servedplaces_place (place),
    CONSTRAINT fk_servedplaces_user
        FOREIGN KEY (id) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- tours
-- Booking requests and completed tours, including the tourist's review.
-- Destination keys: signalhill, capspear, geo
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tours (
    tour_number INT UNSIGNED NOT NULL AUTO_INCREMENT,
    touristId   INT UNSIGNED NOT NULL,
    guideId     INT UNSIGNED NOT NULL,
    tourDate    DATE NOT NULL,
    acceptedOn  DATETIME NULL COMMENT 'set when the guide accepts the booking',
    place       VARCHAR(32) NOT NULL COMMENT 'signalhill, capspear or geo',
    review      TEXT NULL COMMENT 'review left by the tourist',
    PRIMARY KEY (tour_number),
    KEY idx_tours_tourist (touristId),
    KEY idx_tours_guide (guideId),
    CONSTRAINT fk_tours_tourist
        FOREIGN KEY (touristId) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_tours_guide
        FOREIGN KEY (guideId) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
