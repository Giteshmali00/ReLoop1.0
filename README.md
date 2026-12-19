# ReLoop

ReLoop is a campus reuse and resale marketplace for verified college students: list a used item or a bundle, send a request, meet on campus, confirm the handover and review each other. It is a PHP 8 + MariaDB/MySQL application with a plain JavaScript (ES modules) front end. It was built for an MCA first-semester project and replaces an earlier front-end-only prototype (ReuseHub, preserved untouched in `_reference/`; see `docs/AUDIT-REUSEHUB.md`).

All people, listings and messages in the demo data are fictional. Nothing in the project reports sustainability figures: every number shown is counted from the database (or from the mock store).

## Features

Student side (29 PHP pages in total, 21 student/public and 8 admin):

- Register and sign in (bcrypt hashes, rotating session ids, login throttling), profile and password change.
- Student verification: enrolment number, course, year, graduation year and an ID photo. An admin approves or rejects; the photo is deleted from disk once decided.
- Listings for items and bundles (2 to 20 items) in three types: sell, donate, exchange. Up to 5 photos, re-encoded server-side. A new or edited listing waits for admin approval.
- Browse with search, category, type, condition, price range, sort and pagination; clearance board for graduating students; favourites.
- Request workflow: buyers send a request (optional offer), the seller accepts exactly one (enforced by a transaction and a unique index), both parties agree a meeting place and time, both confirm completion, then each can leave a 1 to 5 star review. Either side can cancel or report a failed handover and the listing re-opens.
- Notifications with an unread badge, reports on listings.

Admin side: dashboard with queues, listing moderation (approve, reject, remove), student verification review with ID photo, students (block with cascade, unblock), reports, transactions (force-cancel and force-complete with a note), review moderation, category settings. Every admin action is written to an audit log table.

Two data modes, switched by one config value: `api` (PHP endpoints + database, the default) and `mock` (browser-only store, no database). See `docs/SERVICE-LAYER.md`.

## Stack

PHP 8.1+ (developed on 8.3.6), PDO with prepared statements, GD for image re-encoding, MariaDB 10.11 (MySQL 8 is the intended alternative but was not run), vanilla JS modules and CSS with no build step and no framework, Apache `.htaccess` rules for Laragon. No Composer or npm dependency in the application. Test tooling uses Node and Playwright installed outside the project.

## Quick start with Laragon (Windows)

Full steps and troubleshooting are in `docs/SETUP-LARAGON.md`. This path has not been run on Windows by the author of this documentation (see "What was not tested").

1. Copy the folder to `C:\laragon\www\reloop`, start Apache and MySQL, and open Laragon's terminal.
2. `cd C:\laragon\www\reloop`
3. `php database/tools/install.php --demo` (creates database `reloop`, tables, reference data and demo data; Laragon's `root` with an empty password works with the defaults).
4. Open `http://reloop.test` and sign in with a demo account below.

## Quick start with the PHP built-in server (Linux, macOS, Windows)

Needs PHP 8.1+ with `pdo_mysql`, `mbstring`, `fileinfo`, `gd` (WebP), and a running MariaDB or MySQL.

```
cp config/config.local.example.php config/config.local.php    # then edit db host/user/pass if needed
php database/tools/install.php --demo
php -S 127.0.0.1:8080 -t . tests/tools/router.php
```

Open `http://127.0.0.1:8080/`. The router file repeats the `.htaccess` rules (private folders answer 403, nothing under `uploads/` is executed) because the built-in server ignores `.htaccess`. If MySQL is only reachable through a unix socket, set `'socket' => '/path/to/mysqld.sock'` under `db` in `config/config.local.php`.

To run without a database, put `'app' => ['dataMode' => 'mock']` in `config/config.local.php`. Everything then runs in the browser from `localStorage`.

## Demo accounts

Every demo account uses the password **`Demo@1234`** (created only by `--demo`; never use it on a real site: reinstall without `--demo`, or block the accounts).

| Role | E-mail | State |
|---|---|---|
| Admin | `admin@reloop.test` | active |
| Admin | `moderator@reloop.test` | active |
| Student, verified | `asha.patil@reloop.test`, `rohan.deshmukh@reloop.test`, `meera.joshi@reloop.test` (graduating 2026), `sneha.kulkarni@reloop.test`, `vikram.shinde@reloop.test`, `pooja.bhosale@reloop.test`, `farhan.sheikh@reloop.test` | can list and request |
| Student, verification pending | `aman.sharma@reloop.test`, `divya.nair@reloop.test` | waiting for an admin |
| Student, verification rejected | `sahil.gaikwad@reloop.test` | can resubmit |
| Student, not submitted | `neha.chavan@reloop.test` | must verify first |
| Student, blocked | `tushar.pawar@reloop.test` | cannot sign in |

Demo data: 14 users, 24 listings (37 photos, 12 bundle items), 26 requests, 8 handovers, 6 reviews, 5 reports. Dates are relative to the time the data was built.

## Create a real administrator

```
php database/tools/create-admin.php
```

It asks for name, e-mail and password. If the e-mail already exists, that account is promoted to admin and its password is replaced.

## Forgotten password

There is no self-service reset or e-mail sending. The operator resets a password from the command line:

- Admin: run `php database/tools/create-admin.php` again with the same e-mail and a new password.
- Student (do not use create-admin: it would make the student an admin):
  1. `php -r "echo password_hash('NewPass@2026', PASSWORD_DEFAULT), PHP_EOL;"`
  2. In HeidiSQL or `mysql`: `UPDATE users SET password_hash = '<hash from step 1>' WHERE email = 'student@example.com';`
  3. If the account was locked by failed attempts: `DELETE FROM login_attempts;`
  4. Tell the student the new password and ask them to change it under Profile.

## Folder map

```
index.php, browse.php, listing.php, ...   public and student pages (thin PHP shells that load JS modules)
admin/                                    8 admin pages
api/                                      70 JSON endpoints, one file each, grouped by feature (+ _init.php)
app/Core/                                 Config, Database, Request, Response, Session, Csrf, Auth, Validator, Uploader, RateLimiter, Logger, Time
app/Services/                             business rules (22 classes); endpoints are thin wrappers around them
assets/css/, assets/js/, assets/img/      design tokens + components, JS modules, demo SVG images
assets/js/services/{mock,api}/            the two interchangeable data layers behind one contract
config/                                   config.php defaults, config.local.php (yours, git-ignored), messages.php (error catalogue)
database/                                 schema.sql, reference-data.sql, demo-data.sql, seed/demo-data.json, tools/ (install, create-admin, build-seed)
includes/                                 bootstrap, guards, layout and partials
storage/                                  logs and private ID photos (never web-served; git-ignored)
uploads/                                  listing photos (images only, no execution)
tests/                                    backend (PHP), frontend (contract page), e2e and security (Node + Playwright), tools/router.php
docs/                                     setup, architecture, API, service layer, database, testing, audit, reports
_reference/                               the original ReuseHub ZIP and its extracted files, unmodified, with SHA256SUMS.txt
```

## Running the tests

Details, prerequisites and expected counts are in `docs/TESTING.md`. In short:

| Command | What | Last recorded result |
|---|---|---|
| `php tests/backend/run.php` | PHP backend suite, 17 files, recreates database `reloop_test` | 1606 passed, 0 failed |
| open `/tests/frontend/contract.html?fast=1` (mock mode) | Service contract page, all 70 methods | 165 passed, 0 failed |
| `node tests/e2e/api-mode.js` | Pages, mock-vs-api shapes and a full flow against a running server | 244 passed, 0 failed |
| `node tests/e2e/scenarios.js` | Scenarios S1 to S14 | 871 passed, 0 failed |
| `node tests/security/run.js` | SEC-01 to SEC-25 | 332 passed, 0 failed, 5 not-testable notes |

The Node suites need Playwright with Chromium and a server started as in the quick start. They reset the `reloop_dev` database to the demo data when they start.

## What was not tested (honest limits)

- Windows, Laragon and Apache were never run. The `.htaccess` rules were read and mirrored in `tests/tools/router.php`, but Apache's enforcement of them is unverified (`tests/e2e/CHECKLIST.md`).
- HTTPS: the `Secure` cookie flag and HSTS were checked by reading code only.
- MySQL 8 was not run (MariaDB 10.11 only). PHP 8.3 only; the 8.1 minimum is a declared floor, not a tested one.
- Browsers: Chromium only. No Firefox, Safari or real phone. No screen reader test.
- `app.env = production` behaviour (`display_errors` off) was read, not exercised.
- Known minor front-end items still open: see `docs/PROGRESS.md` ("Open items").

## Documentation

`docs/SETUP-LARAGON.md`, `docs/ARCHITECTURE.md`, `docs/API.md`, `docs/SERVICE-LAYER.md`, `docs/DATABASE.md`, `docs/TESTING.md`, `docs/TEST-REPORT.md`, `docs/SECURITY-TEST-REPORT.md`, `docs/AUDIT-REUSEHUB.md`, `docs/PROGRESS.md`, `tests/e2e/CHECKLIST.md`.
