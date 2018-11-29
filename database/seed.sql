-- Tour'by demo seed data for local development.
--
-- Demo password for every account below: tourby-demo
--
-- The password values below are bcrypt hashes (generated with
-- password_hash("tourby-demo", PASSWORD_DEFAULT)) for that demo password.
-- Replace or remove these demo accounts before using the app in production.
--
-- Usage (run database/schema.sql first):
--   mysql -u USER -p DB_NAME < database/seed.sql
--
-- The script removes any previous demo rows (matched by the example.com email
-- addresses below) before inserting, so it can be re-run. Running it against a
-- fresh database is still recommended. All accounts, names and addresses are
-- fictional placeholders.

START TRANSACTION;

-- Remove previous demo data. Tours and servedplaces are deleted first so
-- cleanup also works if the foreign keys were not created.
DELETE FROM tours
 WHERE touristId IN (SELECT id FROM users WHERE email IN (
           'tina.tourist@example.com', 'tom.tourist@example.com',
           'gina.guide@example.com', 'george.guide@example.com',
           'grace.guide@example.com'))
    OR guideId IN (SELECT id FROM users WHERE email IN (
           'tina.tourist@example.com', 'tom.tourist@example.com',
           'gina.guide@example.com', 'george.guide@example.com',
           'grace.guide@example.com'));

DELETE FROM servedplaces
 WHERE id IN (SELECT id FROM users WHERE email IN (
           'tina.tourist@example.com', 'tom.tourist@example.com',
           'gina.guide@example.com', 'george.guide@example.com',
           'grace.guide@example.com'));

DELETE FROM users WHERE email IN (
    'tina.tourist@example.com', 'tom.tourist@example.com',
    'gina.guide@example.com', 'george.guide@example.com',
    'grace.guide@example.com');

-- ---------------------------------------------------------------------------
-- Tourists
-- ---------------------------------------------------------------------------
INSERT INTO users (first_name, last_name, email, password, type, status)
VALUES ('Tina', 'Tourist', 'tina.tourist@example.com', '$2y$12$myM30po4uAYbxmm0YEt24uwWa5bm2Wt8Ubm96NtNzVnZUBBMSuNqS', 'tourist', 1);
SET @tourist_tina = LAST_INSERT_ID();

INSERT INTO users (first_name, last_name, email, password, type, status)
VALUES ('Tom', 'Tourist', 'tom.tourist@example.com', '$2y$12$myM30po4uAYbxmm0YEt24uwWa5bm2Wt8Ubm96NtNzVnZUBBMSuNqS', 'tourist', 1);
SET @tourist_tom = LAST_INSERT_ID();

-- ---------------------------------------------------------------------------
-- Guides (picURL values refer to existing files in img/)
-- ---------------------------------------------------------------------------
INSERT INTO users (first_name, last_name, email, password, type, status,
                   rate, owns_car, description, languages, picURL, served_places)
VALUES ('Gina', 'Guide', 'gina.guide@example.com', '$2y$12$myM30po4uAYbxmm0YEt24uwWa5bm2Wt8Ubm96NtNzVnZUBBMSuNqS', 'guide', 1,
        45.00, 'true',
        'St. John''s local with a soft spot for Signal Hill and the Battery. Happy to tailor walks for photographers and history buffs.',
        'English, French', 'barack.png', 'signalhill,capspear,geo');
SET @guide_gina = LAST_INSERT_ID();

INSERT INTO users (first_name, last_name, email, password, type, status,
                   rate, owns_car, description, languages, picURL, served_places)
VALUES ('George', 'Guide', 'george.guide@example.com', '$2y$12$myM30po4uAYbxmm0YEt24uwWa5bm2Wt8Ubm96NtNzVnZUBBMSuNqS', 'guide', 1,
        30.00, 'false',
        'Retired teacher who enjoys short walking tours around Signal Hill. Prefers groups of four or fewer.',
        'English', 'drake.png', 'signalhill');
SET @guide_george = LAST_INSERT_ID();

INSERT INTO users (first_name, last_name, email, password, type, status,
                   rate, owns_car, description, languages, picURL, served_places)
VALUES ('Grace', 'Guide', 'grace.guide@example.com', '$2y$12$myM30po4uAYbxmm0YEt24uwWa5bm2Wt8Ubm96NtNzVnZUBBMSuNqS', 'guide', 1,
        60.50, 'true',
        'Outdoor enthusiast offering trips to Cape Spear and the Johnson Geo Centre, with plenty of stops for photos.',
        'English, Spanish', 'gary.jpg', 'capspear,geo');
SET @guide_grace = LAST_INSERT_ID();

-- ---------------------------------------------------------------------------
-- Destinations served by each guide (must match users.served_places)
-- ---------------------------------------------------------------------------
INSERT INTO servedplaces (id, place) VALUES
    (@guide_gina, 'signalhill'),
    (@guide_gina, 'capspear'),
    (@guide_gina, 'geo'),
    (@guide_george, 'signalhill'),
    (@guide_grace, 'capspear'),
    (@guide_grace, 'geo');

-- ---------------------------------------------------------------------------
-- Tours: one reviewed, one accepted without a review yet, one pending
-- ---------------------------------------------------------------------------
INSERT INTO tours (touristId, guideId, tourDate, acceptedOn, place, review) VALUES
    (@tourist_tina, @guide_gina, '2018-06-15', '2018-06-01 14:30:00', 'signalhill',
     'Great tour of Signal Hill. Gina knew the history and kept a good pace.'),
    (@tourist_tom, @guide_george, '2018-07-04', '2018-06-20 09:15:00', 'signalhill', NULL),
    (@tourist_tina, @guide_grace, '2018-08-10', NULL, 'geo', NULL);

COMMIT;
