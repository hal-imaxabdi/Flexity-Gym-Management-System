# Flexity: Gym Management System

A full-stack web app where members book classes and manage memberships, and staff run the gym from one dashboard.

**[Live demo](https://flexity-gym-management-system.onrender.com/)** (free hosting, so the first load can take about a minute)

| Role | Email | Password |
| --- | --- | --- |
| Member | test_user_02@flexitytest.com | Test1234! |
| Admin (Staff login) | admin@flexitygym.com | Admin123! |

![Landing page](screenshots/land.png)

## What it does

| Members | Staff |
| --- | --- |
| Book and cancel classes | Schedule weekly classes and view rosters |
| Buy and renew plans (simulated payment) | Record desk payments and track their status |
| Log weight, BMI and heart rate | Manage members and trainers |
| Read alerts from the gym | Message groups of members |

## Engineering decisions

- **No overbooking:** booking runs inside `BEGIN IMMEDIATE`, so two people cannot take the last seat.
- **Server is the source of truth:** the browser sends only a plan or class ID. Prices and rules come from the database.
- **Security basics:** bcrypt hashing, session ID regeneration, role checks, CSRF tokens, prepared statements and output escaping.
- **Tested:** booking rules run automatically in GitHub Actions.
- **Portable:** one Dockerfile, with SQLite so there is no database server to set up.

**Stack:** PHP 8.3, SQLite, JavaScript, CSS, Apache, Docker, Lenis, GSAP

## Screenshots

| Member | Staff |
| --- | --- |
| ![Dashboard](screenshots/user-dashboard.png) | ![Overview](screenshots/admin-dashboard.png) |
| ![Classes](screenshots/class.png) | ![Manage classes](screenshots/admin-classes.png) |
| ![Membership](screenshots/payments.png) | ![Payments](screenshots/admin-payments.png) |

## Run it

```bash
docker compose up -d --build   # http://localhost:8080
php tests/booking_test.php     # needs PHP with pdo_sqlite
```

## Limits and next steps

- The free host resets demo data when it restarts; a persistent database is next.
- Login rate limiting and pagination.
- A payment gateway in sandbox mode.
