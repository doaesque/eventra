# Eventra — Event & Registration Management System

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)

A centralized web application for managing events, organizing committees, and tracking participant registrations.

---

## Problem & Solution

Organizations often manage events, committee assignments, and participant sign-ups across disconnected spreadsheets, leading to duplicate entries, quota overruns, and untracked attendance.

Eventra consolidates the entire event workflow into a single relational database architecture:

- **Authentication & Access Control:** Protects administrative dashboards and management routes using Laravel's built-in authentication and middleware.
- **Relational CRUD Operations:** Full Create, Read, Update, and Delete workflows across four connected tables (`events`, `committees`, `participants`, and `registrations`) powered by Eloquent ORM relationships.
- **Server-Side Validation & Security:** Enforces strict input validation rules (required fields, unique emails, valid dates, and numeric quotas) alongside CSRF protection on all state-changing forms.
- **Responsive Interface:** Clean, structured views built with Blade templates and Bootstrap 5 for consistent navigation across devices.

---

## Tech Stack

- **Framework:** Laravel (MVC, Routing, Controllers, Migrations, Blade)
- **Language:** PHP
- **Database:** MySQL
- **ORM:** Eloquent ORM
- **UI & Styling:** Bootstrap 5

---

## Getting Started

```bash
# Clone the repository
git clone [https://github.com/doaesque/eventra.git](https://github.com/doaesque/eventra.git)
cd eventra

# Install PHP dependencies
composer install

# Setup environment configuration
cp .env.example .env
php artisan key:generate

```

Update your database credentials inside the `.env` file (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), then run the migrations and start the local server:

```bash
# Run database migrations
php artisan migrate

# Start the development server
php artisan serve

```

Access the application at `http://127.0.0.1:8000`.

## Team

* **Serena Luthfiana Wachyu** (10124463)
* **Hanna Hanifa Maulidina** (10124464)
