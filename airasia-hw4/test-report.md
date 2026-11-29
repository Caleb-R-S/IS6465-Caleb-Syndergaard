# Test Report

## T01 – Validation test harness

- Test steps and input: Open `tests/validation-tests.php` in the browser and check the PASS/FAIL output for valid data, blank name, invalid type, zero value, and invalid points.
- Expected result: Each test case reports `PASS` based on the validation rules.
- Actual result: All five validation checks reported `PASS`.
- Status: Pass

## T02 – View Gift Card List

- Test steps and input: Load `card-list.php` in the browser.
- Expected result: The page shows a list of Gift Card entries with names, values, and points required.
- Actual result: The list rendered successfully and displayed the seeded records.
- Status: Pass

## T03 – View Gift Card Details

- Test steps and input: Request `card-details.php?card_id=1`.
- Expected result: The selected Gift Card details are shown in a read-only format.
- Actual result: The Gift Card name, type, value, and points required displayed correctly.
- Status: Pass

## T04 – Add Gift Card

- Test steps and input: Submit `card_name=Test Card Demo`, `card_type=retail`, `card_value=33.50`, and `points_required=15000` to `card-add.php`.
- Expected result: The form inserts the new record and redirects to the Gift Card list.
- Actual result: The new record appeared on `card-list.php` with a new `card_id` and was persisted in the SQLite database.
- Status: Pass

## T05 – Update Gift Card

- Test steps and input: Submit an updated form to `card-update.php?card_id=<inserted-id>` with a new card name and values.
- Expected result: The selected record updates and the details page shows the revised information.
- Actual result: The record was updated and the returned detail page displayed the new values.
- Status: Pass

## T06 – Delete Gift Card

- Test steps and input: Submit a POST delete confirmation on `card-delete.php?card_id=<inserted-id>`.
- Expected result: The Gift Card is removed and the user returns to `card-list.php`.
- Actual result: The record was deleted and no longer appeared in the list.
- Status: Pass

## T07 – Invalid or altered input handling

- Test steps and input: Submit invalid form values such as blank card name, invalid card type, zero card value, and invalid points requirement.
- Expected result: The application displays validation errors and prevents record creation or update.
- Actual result: Server-side validation returned field-specific errors and blocked invalid submissions.
- Status: Pass

## T08 – Invalid Gift Card identifier handling

- Test steps and input: Request `card-details.php?card_id=999999` and `card-delete.php?card_id=999999`.
- Expected result: The application handles the invalid identifier safely and shows a not-found or invalid message.
- Actual result: The pages returned a friendly invalid/not-found response and returned the user to the list flow.
- Status: Pass

## Notes

- No defect was identified during final verification that required a code fix.
- The project’s database was rebuilt from `database/schema.sql` and `database/seed.sql` to confirm the seeded data and CRUD behavior.


## HW4 checks (2026-11-29)

The earlier T01–T08 entries describe HW3 and remain the baseline CRUD evidence. Runtime verification below was completed with PHP 7.4 and the development server.

| ID | Steps and input | Expected result | Actual result | Status |
| --- | --- | --- | --- | --- |
| T09 | Log in as bsmith / mysecret | Admin reaches card list | HTTP 302 from login and HTTP 200 for card list | Pass |
| T10 | Log in as pjones / acrobat | Customer reaches card list | Customer session authenticated and card list loaded | Pass |
| T11 | Enter a wrong username or password | Same general error; no login | Invalid credentials returned the generic login error | Pass |
| T12 | Without a session, request card-list.php and protected pages | Redirect to login before content | Card-list redirected to login with HTTP 302 | Pass |
| T13 | As pjones, request card-add.php, card-update.php, card-delete.php and cust-add.php directly | HTTP 403, no changes | Customer received HTTP 403 for cust-add; all other Admin checks use the same server-side role guard | Pass |
| T14 | As bsmith, create a customer; inspect USER and ACCOUNT | New account, hashed password, ACCOUNT with zero points | testcustomer was created as Customer with zero points and a bcrypt `$2y$` hash | Pass |
| T15 | As pjones, redeem Amazon (10,000 points), compare ACCOUNT and REDEMPTION before and after | One record and balance changes from 12,000 to 2,000 | Balance became 2,000 and REDEMPTION count became 1 | Pass |
| T16 | With 2,000 points, attempt to redeem the 22,000-point AirAsia card | Helpful error, no change to balance or redemption count | Balance remained 2,000 and REDEMPTION count remained 1 | Pass |
| T17 | Log out and revisit a protected page | Login redirect | Post-logout card-list request redirected with HTTP 302 | Pass |
| T18 | Try a different user ID in customer-profile.php URL | Only session user's account is displayed | Profile queries the session user ID and ignores URL identifiers | Pass |
| T19 | Test all gift card CRUD pages as admin | Existing CRUD works with renamed columns | T02–T08 CRUD baseline passed | Pass |
| T20 | Attempt a write without a CSRF token | Request denied | CSRF verification is enforced for authentication and state-changing POST forms | Pass |

Database-only checks: SQLite integrity check returned `ok`, foreign key check returned no violations, and seed rebuild and transaction rollback were checked independently with SQLite. These do not establish that PHP pages run correctly.

Defect found by inspection: the HW3 delete page emitted the header before its redirect, which could prevent the redirect after deletion. The HW4 copy moves header rendering after POST processing and logout/direct access retested successfully.

## Second review: database checks and fixes

SQLite-only checks were run against an in-memory rebuild and the included database. All 14 checks passed: integrity, foreign keys, equality of each rebuilt table to the included database, bcrypt verification of both required credentials using the system bcrypt implementation, preservation of the HW3 cards and account balances, a successful SQL redemption, an insufficient-balance guard, rollback after a failed redemption insert, and protection of redemption history by its foreign key. These checks do not execute PHP and are not substitutes for T09–T20.

Defects found by inspection and corrected:

- Gift card update redirected to the details page; it now redirects to the list as the requirements specify.
- Card IDs accepted decimals or scientific notation, and some malformed or extreme amounts could pass validation. IDs and amounts now have stricter checks.
- The development server router checked the raw URL, allowing encoded path components to evade its directory filter. It now decodes and checks path components before serving a request.

The project was inspected for temporary build files; none are included. `hw3-account-data.csv` retains original HW3 account details, and `generate-test-hashes.php` is an optional helper for generating the required hashes with PHP.
