# Privacy Notes

A plain-language summary of what personal data Tour'by stores and how
operators should handle it. It is not legal advice; operators must meet the
privacy laws that apply to them.

## What is stored

- **Account details:** first and last name, email address, account type
  (tourist or guide), account status, and a password hash (never the plain
  password).
- **Guide profiles:** bio, profile photo, languages spoken, rate, car
  ownership, and destinations served (Signal Hill, Cape Spear, Johnson Geo
  Centre).
- **Tours:** which tourist booked which guide, tour date, destination,
  acceptance time, and any review text the tourist leaves.
- **Technical data:** server-side PHP session data, the PHP session cookie,
  and uploaded photo files in `img/`.

## Where it lives

All records except photos and sessions live in the MySQL database named by
`TOURBY_DB_NAME`. Profile photos are files on the web server; deleting a user
row does not delete the matching photo file. Pages also load jQuery from
`code.jquery.com` and Material Icons from `fonts.googleapis.com`, exposing
visitors' IP addresses and browser details to those services.

## Email

Booking requests and guide replies are sent via PHP's `mail()`: the tourist's
name, email, message, proposed date, and confirmation link go to the guide,
and the guide's reply goes to the tourist. The app sends no marketing mail
and stores no email history, though messages may remain in the host's mail
logs.

## Retention and cleanup

Operators should set and follow a retention period:

- Delete accounts no longer needed; tours and served-place rows are removed
  with the user via `ON DELETE CASCADE`.
- Remove photos in `img/` that no longer belong to an account.
- Delete or anonymise old tours and reviews after the retention period.
- Back up the database and `img/` uploads, and protect backups like
  production data.

## For users

- Use a unique password and ask the site operator for a copy of your data or
  removal of your account and reviews.
- Avoid sharing home addresses, phone numbers, or other sensitive details in
  messages or reviews: messages travel by email and reviews appear publicly
  on guide profiles.
- Profile photos are publicly visible.
