# Flexity Gym Management System

A web-based gym management system built with PHP and MySQL.

The project was created to practice full-stack web development, database design, authentication, and role-based access control. Members can manage bookings, memberships, and health records through a self-service portal, while administrators can manage users, trainers, classes, and payments from a separate dashboard.

**Tech stack:** PHP, MySQL (PDO), HTML, CSS, JavaScript

---

## Screenshots

A few pages from the member and admin side of the application.

|                                                     |                                             |
| --------------------------------------------------- | ------------------------------------------- |
| ![Landing page](screenshots/land.png)       | ![Login](screenshots/log-user.png)             |
| ![Member dashboard](screenshots/user-dashboard.png)      | ![Book a class](screenshots/class.png) |
| ![Admin dashboard](screenshots/admin-dashboard.png) | ![Health](screenshots/health.png)       |

---

## Features

### Member Features

* Register and log in
* Browse and book fitness classes
* View upcoming bookings
* Purchase and renew memberships
* View payment history
* Track health metrics such as weight, BMI, and heart rate
* Receive notifications
* Update profile information

### Admin Features

* Manage members and trainers
* Create and manage classes
* Track memberships and payments
* Send notifications to members
* View dashboard statistics and activity

---

## Technical Concepts

* Authentication using PHP sessions and bcrypt password hashing
* Role-based access control for members and administrators
* Relational database design with foreign keys
* CRUD operations across multiple modules
* PDO prepared statements for database access
* Transaction handling for membership and payment workflows
* Docker support for local development

---

## Project Structure

```text
admin/      Admin dashboard and management pages
auth/       Login, registration, and logout
assets/     CSS, JavaScript, and images
config/     Database configuration
user/       Member-facing functionality
database/   Schema and demo data
index.php   Public landing page
```

---

## Getting Started

### Using XAMPP

1. Install XAMPP and start Apache and MySQL.
2. Place the project inside the `htdocs` folder.
3. Create a database and run `database/schema.sql`.
4. Optionally import `database/demo_data.sql`.
5. Open the project through your browser.

### Using Docker

```bash
docker compose up -d
```

Then visit:

```text
http://localhost:8080
```

---

## What I Learned

Building this project helped me understand how larger web applications are structured around users, permissions, and database relationships.

Some of the areas I spent the most time on were:

* Designing relationships between memberships, bookings, payments, and users
* Implementing authentication and role-based access control
* Using transactions to keep related database operations consistent
* Organizing a project with separate member and admin workflows
* Making the application easier to run in different environments using Docker

One issue I discovered during development was that authentication alone does not guarantee authorization. While the application separates member and admin accounts, some admin pages still need stronger access checks. Identifying gaps like this was a useful reminder that security often comes from reviewing assumptions rather than only adding features.

---

## Future Improvements

* Enforce authorization checks on every admin page
* Add CSRF protection to forms
* Add login rate limiting
* Add pagination for large datasets
* Improve code reuse across pages
* Add automated tests for critical workflows

---

## License

This project was built as an academic project.
