<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="assets/images/logo/flexity-light.png">
    <img src="assets/images/logo/flexity-dark.png" width="240" alt="Flexity">
  </picture>
</p>

<h1 align="center">Flexity Gym Management System</h1>

<p align="center"><strong>Members book classes in a few taps. Staff run the whole gym from one dashboard.</strong></p>

<p align="center">A working web app for memberships, class bookings, progress tracking and front-desk operations.</p>

<p align="center">
  <a href="https://flexity-gym-management-system.onrender.com/"><strong>Open the live demo →</strong></a><br>
  <sub>Free hosting: allow about a minute for it to wake up.</sub>
</p>

<p align="center">
  <a href="https://github.com/hal-imaxabdi/Flexity-Gym-Management-System/actions/workflows/ci.yml"><img src="https://github.com/hal-imaxabdi/Flexity-Gym-Management-System/actions/workflows/ci.yml/badge.svg" alt="CI status"></a>
  <img src="https://img.shields.io/badge/PHP-8.3-111111" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/SQLite-111111" alt="SQLite">
  <img src="https://img.shields.io/badge/Docker-111111" alt="Docker">
</p>

<p align="center"><img src="screenshots/land.png" width="100%" alt="Flexity landing page inside the gym"></p>

<p align="center">
  <a href="#the-last-seat-problem">Booking design</a> ·
  <a href="#inside-the-product">Screens</a> ·
  <a href="#engineering">Engineering</a> ·
  <a href="#run-it">Run it</a>
</p>

---

## Try the demo

| Sign in as | Email | Password |
| --- | --- | --- |
| Member | `test_user_02@flexitytest.com` | `Test1234!` |
| Staff (via **Staff login**) | `admin@flexitygym.com` | `Admin123!` |

As a member, choose Standard or higher, then book a class. Payments are simulated.

## The last-seat problem

Two members press **Book** when one seat is left. If each request checks availability and then writes, both can pass the check.

Flexity starts an SQLite `BEGIN IMMEDIATE` transaction before counting seats. It takes the write lock up front, so a second booking must wait and then sees the updated count.

```mermaid
flowchart TD
    A([Book request]) --> B{Active plan that<br>includes classes?}
    B -- No --> X([Refused with a reason])
    B -- Yes --> C[BEGIN IMMEDIATE<br>take the write lock]
    C --> D{Class in the future and<br>within membership?}
    D -- No --> R[COMMIT without saving]
    D -- Yes --> E{No clash and fewer<br>than 30 booked?}
    E -- No --> R
    E -- Yes --> F[Save booking] --> G([COMMIT: booked])
    R --> X
```

| Scenario | Result |
| --- | --- |
| No membership, or Basic plan | Refused |
| Standard plan, seat available | Booked |
| Another booking at the same date and time | Refused |
| Class already in the past | Refused |
| Class after the membership ends | Refused |
| All 30 seats taken | Refused |

These scenarios are covered by [`booking_test.php`](tests/booking_test.php). The tests run sequentially; they do not simulate simultaneous requests. The locking logic is in [`booking.php`](config/booking.php).

## Inside the product

<table>
  <tr>
    <td width="50%"><img src="screenshots/user-dashboard.png" alt="Member dashboard"><br><sub><b>Member home.</b> Next class, plan status and weight trend.</sub></td>
    <td width="50%"><img src="screenshots/class.png" alt="Class booking"><br><sub><b>Booking.</b> Choose a day, then reserve a spot.</sub></td>
  </tr>
  <tr>
    <td><img src="screenshots/admin-dashboard.png" alt="Staff dashboard"><br><sub><b>Staff overview.</b> Activity, revenue and renewals.</sub></td>
    <td><img src="screenshots/admin-classes.png" alt="Class management"><br><sub><b>Schedule.</b> Manage classes and see who is coming.</sub></td>
  </tr>
  <tr>
    <td><img src="screenshots/payments.png" alt="Membership plans"><br><sub><b>Membership.</b> Buy or renew a plan.</sub></td>
    <td><img src="screenshots/admin-payments.png" alt="Payment records"><br><sub><b>Desk payments.</b> Record and track status.</sub></td>
  </tr>
</table>

| Members | Staff |
| --- | --- |
| Book and cancel classes | Schedule single or weekly classes |
| Buy and renew membership plans | Manage members and trainers |
| Track weight, BMI and heart rate | Record desk payments |
| Receive gym notifications | Message members and see read counts |

## Engineering

```mermaid
flowchart LR
    A[Browser] -->|HTTP requests| B[PHP on Apache]
    B --> C[Session, role<br>and CSRF checks]
    C --> D[Member and staff pages<br>booking and membership rules]
    D -->|PDO| E[(SQLite)]
```

| Concern | Implementation |
| --- | --- |
| Sessions | New session ID at login; HttpOnly and SameSite=Lax cookie ([auth](auth/layout.php)) |
| Passwords | `password_hash()` and `password_verify()` |
| Access control | Member and staff areas check the session role ([guard](config/db.php)) |
| CSRF | Session token checked on POST requests ([rules](config/booking.php)) |
| Injection and XSS | Prepared statements for user input; HTML output escaped |
| Trusted values | Plan price and duration are read from the database, not the form |
| Integrity | Membership, payment and notification are saved in one transaction ([payments](user/payments.php)) |
| Delivery | [Dockerfile](Dockerfile) for Apache; [GitHub Actions](.github/workflows/ci.yml) lints PHP and tests booking rules |

## Run it

Requires Git and Docker with Compose.

```bash
git clone https://github.com/hal-imaxabdi/Flexity-Gym-Management-System.git
cd Flexity-Gym-Management-System
docker compose up -d --build
```

Open `http://localhost:8080`. The database and demo data are created on first run.

Run the tests inside the container:

```bash
docker compose run --rm app php tests/booking_test.php
```

| Variable | Purpose |
| --- | --- |
| `ADMIN_PASSWORD` | Replaces the demo staff password. Set it before the database is first created |
| `DB_PATH` | Database location, already set in Compose and the Dockerfile |
| `PORT` | Port Apache listens on in the image; defaults to 80 |

## Limits and next steps

- The hosted demo's data is temporary and resets when the free service restarts.
- Login attempts are not rate limited.
- Lists are not paginated; staff payments show the latest 100.
- A changed or removed staff role takes effect only after that session ends.
- No payment gateway is connected.


