# AirAsia Rewards — HW4

The HW3 gift card catalog now includes login, role-based access, customer creation, account points, and gift card redemption. The database uses the names in the AirAsia Requirements Document.

## Run in Codespaces

From `airasia-hw4`, with PHP 7.4 or later, PDO SQLite and mbstring enabled:

```bash
php -S 0.0.0.0:8000 router.php
```

Open the forwarded port and go to `login.php`. Use the router: it blocks direct HTTP access to `database`, `includes`, and `tests`. For a different web server, configure equivalent restrictions. The web server must have write access to `database/` and `database/rewards.db`.

Test users: Admin `bsmith` / `mysecret`; Customer `pjones` / `acrobat`. These are assignment credentials, not production accounts. New customers start with zero points.

The original five HW3 accounts and 20 cards are retained. The HW3 account structure differed from the required model; those accounts now link to customer records, and their original IDs, names, email addresses, and balances are preserved in `database/hw3-account-data.csv`. The `pjones` account is seeded with 12,000 points. Only Customer users can redeem gift cards or view customer profiles; Admin users manage the catalog and customers.

To reset the database (this destroys changes):

```bash
sqlite3 database/rewards.db < database/schema.sql
sqlite3 database/rewards.db < database/seed.sql
```

The seed passwords are bcrypt hashes compatible with PHP's `password_verify()`. To regenerate the two required hashes with PHP's `password_hash()`, run `php database/generate-test-hashes.php` and replace the two hashes in seed.sql, then reset the database. Never use the grading passwords for real accounts.

## Use Case Traceability

| Requirements document use case | PHP page or pages | Database table or tables | Test evidence |
| --- | --- | --- | --- |
| Log in to the system | `login.php`, `authenticate.php` | USER | T09–T11: required Admin and Customer accounts, plus invalid credentials |
| View a list of gift cards | `card-list.php` | GIFTCARD | T02: catalog |
| View details of one gift card | `card-details.php` | GIFTCARD | T03: details |
| Add data for a new gift card | `card-add.php` | GIFTCARD | T04: add |
| Update data for one gift card | `card-update.php` | GIFTCARD | T05: update |
| Delete a card | `card-delete.php` | GIFTCARD | T06: delete |
| Add a new customer | `cust-add.php` | USER, ACCOUNT | T14: create customer and inspect hash |
| Redeem a Gift Card | `redeem.php`, `process-redemption.php` | ACCOUNT, GIFTCARD, REDEMPTION | T15–T16: successful and insufficient balance |
| Log out of the system | `logout.php` | Session only | T17: logout redirects and blocks protected pages |
| View customer profile and points | `customer-profile.php` | USER, ACCOUNT | T18: customer sees only the session user's account |

See `test-report.md` for the current results. `tests/validation-tests.php` can be run from the command line with `php tests/validation-tests.php`.
