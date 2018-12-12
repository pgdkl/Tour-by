# Testing

Tour'by has **no automated test suite**. Verification is manual, using the checklist below against a disposable database and a test mail setup. Before testing, import `database/schema.sql`, make `img/` writable, confirm `display_errors` is off, and run the lint script from the repository root:

```bash
./scripts/lint.sh    # or: bash scripts/lint.sh
```

Prepare at least two tourist accounts and two guide accounts (one serving Signal Hill, one serving Cape Spear and Johnson Geo Centre) so filters and ownership checks can be exercised.

## Guest and access control

- [ ] `index.php` loads over the login form without PHP notices or warnings.
- [ ] Sign-up links open `signUpTourist.php` and `signUpGuide.php`.
- [ ] Logged out, visiting `getplaces.php`, `getguide.php`, `getprofile.php?guide=1`, `hireguide.php?guideId=1&pl=geo`, `myTours.php`, and `review.php` redirects to the login page instead of showing content.
- [ ] `getReviews.php` does not return review data to an anonymous or non-POST request.
- [ ] Logged in, visiting `index.php` redirects to `getplaces.php`.

## Tourist sign-up and login

- [ ] Submitting blank or partially filled fields returns an error and creates no account.
- [ ] A password shorter than 8 characters is rejected, even if the HTML `minlength` attribute is bypassed.
- [ ] Mismatched `password` and `confirm_password` is rejected.
- [ ] An invalid email address and an email address that already exists are both rejected.
- [ ] A valid sign-up returns to the login page with a success message; the new `users` row has `type = 'tourist'`, `status = 1`, and `password` stored as a `password_hash()` value (not MD5, not plain text).
- [ ] Login with a wrong password or unknown email shows an error and opens no session.
- [ ] Login succeeds for both a tourist and a guide, and the navbar shows Destinations, My Tours, and Logout.
- [ ] Logout (`touristAccount.php?logoutSubmit=1`) ends the session; using Back or re-requesting a protected page no longer shows data.

## Legacy password upgrade

- [ ] Insert a test user whose `password` column holds the MD5 hex digest of a known password.
- [ ] Logging in with that password succeeds, and the stored value becomes a `password_hash()` string afterwards.
- [ ] Logging in again with the same password succeeds.
- [ ] A wrong password against the MD5 account fails and leaves the legacy hash untouched.

## Guide sign-up and photo upload

- [ ] Blank required fields (including `description`), a password under 8 characters or not matching, a missing or invalid `car` choice, a negative or non-numeric `rate`, or no valid `sp[]` selection is rejected without creating a `users` row.
- [ ] Omitting the photo, or sending a file that is not an image (for example a text file renamed to `.jpg`), is rejected.
- [ ] An image larger than 5 MB is rejected; a `.gif` or `.php` file is rejected.
- [ ] A valid JPG and a valid PNG are each accepted; the file is saved in `img/` as `guide_<unique id>.<ext>` and `users.picURL` holds that filename.
- [ ] Uploading a second valid photo with the same original filename succeeds and creates a different stored filename (no overwrite).
- [ ] `users.served_places` and the `servedplaces` rows match the selected destinations exactly, and `type = 'guide'`.
- [ ] Duplicate email and mismatched passwords are rejected.

## Guide search and destination filter

- [ ] `getguide.php` with no parameters lists all guides, each with photo, name link, description, and Hire Me link.
- [ ] `getguide.php?id=signalhill`, `?id=capspear`, and `?id=geo` each show only guides serving that destination.
- [ ] Searching by part of a first name, part of a last name, and a full name all match; upper- and lower-case queries return the same results.
- [ ] Combining `q` and `id` returns only guides matching both; a query with no matches shows a friendly empty state, not a warning or blank table.
- [ ] An unknown `id` (for example `?id=nowhere`) or a quote/SQL fragment in `q`/`id` does not cause a database error.
- [ ] Input containing `<script>` or HTML characters in `q` is echoed back escaped.

## Guide profile and reviews display

- [ ] Opening a guide from the list shows the correct photo, full name, description, places served, languages, vehicle value (Yes, No, or Not specified), and `$<rate> per trip`.
- [ ] The Hire Me link keeps the destination (`pl`) that was being browsed.
- [ ] An unknown or non-guide `guide` id shows a not-found message rather than warnings.
- [ ] The Reviews section loads through `getReviews.php` (check the browser network tab for a POST returning JSON) and shows "No reviews yet!" for a guide without reviews.

## Booking request and confirmation email

These checks require a configured mail transport or a local mail catcher (see `DEPLOYMENT.md`).

- [ ] `hireguide.php` shows the guide's email address and accepts a future date plus a message.
- [ ] Today's date and a past date are rejected; no email is sent and no tour is created.
- [ ] A valid request shows the sent confirmation and delivers an email to the guide containing the tourist's message and a `confirmation.php` link with `pl`, `t`, `g`, and `bD`.
- [ ] Opening the link shows the correct tourist name, proposed date, and tourist email.
- [ ] Choosing Reject Offer with a reply sends the reply email to the tourist and inserts no `tours` row.
- [ ] Choosing Accept Offer with a reply sends the reply email, inserts one `tours` row with the correct `touristId`, `guideId`, date-only `tourDate`, and `place`, and sets `acceptedOn`.
- [ ] Invalid or missing `t`, `g`, `pl`, or `bD` values show an error instead of database output; an invalid `offer` value never inserts a tour.
- [ ] HTML or quotes in the booking message and reply are handled and displayed escaped in the email/page.

## My Tours

- [ ] A tourist with an accepted tour sees only their own tours, newest tour date first, with the correct tour number, place name (Signal Hill, Cape Spear, Johnson Geo Centre), guide name, tour date, and confirmed time (`Pending confirmation` when `acceptedOn` is empty).
- [ ] Another tourist's account does not show those tours.
- [ ] Tours without a review show a Write Review link to `review.php?guide=<guideId>&tour=<tour_number>`; reviewed tours show a Reviewed badge instead.
- [ ] A tourist with no accepted tours sees an empty-state message with a Find a guide link to `getplaces.php` (no automatic redirect).

## Writing and reading reviews

- [ ] Opening a tour's Write Review page (from My Tours) shows the existing reviews, the review text box, and the Post review button; opening a profile shows just the reviews list.
- [ ] Submitting a review stores the text in that tour's `tours.review`, clears the text box, shows a success message, and the review appears on the guide's profile with author name, tour number, and tour date.
- [ ] A review containing `<script>`, `<img onerror=...>`, or quotes is rendered as plain text everywhere (profile, widget, network response contains JSON only, not HTML).
- [ ] `getReviews.php` returns `{"reviews": [...]}` newest first (max 30) for a logged-in POST request, and errors use `{"error": "..."}` with appropriate 4xx/5xx status codes; the widget shows loading, empty ("No reviews yet!"), and error states without using `alert()`.
- [ ] Submitting an empty or whitespace-only comment is blocked in the browser before the request; posting one directly to `getReviews.php` is rejected with a 400 error and does not overwrite an existing review.
- [ ] A comment longer than 1000 characters is rejected in the browser and by `getReviews.php`.
- [ ] A crafted POST using another logged-in account cannot change a tour the account did not book.

## Security checks

- [ ] Every form and query parameter accepts quote characters and SQL meta-characters without SQL errors (prepared statements are used throughout).
- [ ] User-controlled text in names, descriptions, languages, search queries, emails, and reviews is HTML-escaped in page source; no alert box appears from injected markup.
- [ ] Password hashes are never displayed in pages, emails, or error output.
- [ ] No credentials or environment values appear in the repository, and `config.sample.php` is the only placeholders file.
- [ ] `includes/bootstrap.php` headers and the `.htaccess`/Nginx rules from `DEPLOYMENT.md` are active: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, and denied access to `includes/`, `database/`, and `scripts/`.
- [ ] Session cookies are `HttpOnly` and `SameSite=Lax` (and `Secure` when served over HTTPS), and the session id changes after login.
- [ ] Removed prototype files (`upload.php`, `places.html`, `footer.html`, `landing.php`, `navigationbar.php`, `upload.html`) are absent from the deployment.
- [ ] Uploaded files in `img/` cannot be executed as PHP.
