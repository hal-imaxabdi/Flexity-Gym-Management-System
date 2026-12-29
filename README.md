# Flexity Gym Management System

A gym management web app with separate member and admin portals, built with PHP 8.3 and SQLite.

**Live demo:** _add your link here_

**Tech stack:** PHP 8.3, SQLite (PDO), HTML, CSS, JavaScript, Apache, Docker

---

## Screenshots

| | |
| --- | --- |
| ![Landing page](screenshots/land.png) | ![Login](screenshots/log-user.png) |
| ![Member dashboard](screenshots/user-dashboard.png) | ![Book a class](screenshots/class.png) |
| ![Admin dashboard](screenshots/admin-dashboard.png) | ![Health](screenshots/health.png) |

---

## Features

**Members:** register and log in, book classes, buy and renew memberships, view payments, track health metrics, receive notifications, update their profile.

**Admins:** manage members, trainers and classes, record payments, send notifications, view dashboard statistics.

---

## Engineering Highlights

* Bcrypt password hashing and session ID regeneration on login
* Role-based access control on every member and admin page
* CSRF tokens on POST forms, prepared statements and output escaping
* Server-side booking rules, with a locking transaction so the last seat cannot be sold twice
* Automated booking-rule tests, run in GitHub Actions

Payments are simulated. No real money is processed.

---

## Getting Started

```bash
docker compose up -d --build
```

Visit http://localhost:8080. Demo data is created on first run.

Run the tests (needs PHP with pdo_sqlite and mbstring):

```bash
php tests/booking_test.php
```

### Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Member | test_user_02@flexitytest.com | Test1234! |
| Admin | admin@flexitygym.com | Admin123! |

Set `ADMIN_PASSWORD` before the first run to change the admin password.

---

## Future Improvements

* Login rate limiting
* Pagination for large lists
* A persistent hosted database
* Payment gateway in sandbox mode
