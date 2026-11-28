# JazzyTask

JazzyTask is a small team task board built with Laravel, Blade, and MySQL. It gives a team one place to sign in, assign work, manage access, and move tasks from planning to completion.

## Features

### Authentication

Users can register, sign in, stay signed in, and sign out. Passwords are hashed by Laravel and new accounts are created with the member role.

### Roles and access

JazzyTask has two roles:

- **Admin** can see all workspace tasks and manage team roles.
- **Member** can create tasks and work with tasks they created or were assigned.

The Team members page is protected by an admin-only middleware. Role changes are submitted through a normal Laravel form request.

### Task workflow

Tasks contain a title, description, priority, due date, creator, and assignee. Each task belongs to one of three columns:

1. **Planning** — work that has not started.
2. **Doing** — work currently in progress.
3. **Done** — completed work.

The board supports moving tasks forward or backward, searching by text, filtering by priority, highlighting overdue work, and removing tasks.

### Interface

- Responsive Blade interface for desktop and mobile screens
- Light and dark themes with saved preference
- Color-coded task priorities and workflow columns
- Dashboard task counts
- Admin team directory with created and assigned task totals

## Stack

- PHP 8.2+
- Laravel 12
- Blade templates
- MySQL 8+
- Vanilla CSS and JavaScript

There is no frontend build step. The interface is served directly from `public/css` and `public/js`.

## Requirements

- PHP 8.2 or newer
- PDO MySQL PHP extension
- Composer
- MySQL 8 or newer

## Local installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `minitask`, then set the database values in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=minitask
DB_USERNAME=root
DB_PASSWORD=
```

Run the database setup and start Laravel:

```bash
php artisan migrate --seed
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Windows and XAMPP

Start MySQL from the XAMPP Control Panel, then run these commands from the project folder. Keeping the project under `C:\xampp\htdocs` avoids common Windows permission issues with Composer.

```powershell
Set-Location C:\xampp\htdocs\Mini-Task
Copy-Item .env.example .env

composer install
C:\xampp\php\php.exe artisan key:generate
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS minitask CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
C:\xampp\php\php.exe artisan migrate --seed
C:\xampp\php\php.exe artisan serve
```

If Composer is not on the PATH, install it from [getcomposer.org](https://getcomposer.org/download/) or run the local Composer binary if one is already available:

```powershell
C:\xampp\php\php.exe composer.phar install
```

## Demo accounts

The seeder creates three local accounts. Each uses the password `password`.

| Email | Role |
| --- | --- |
| alex@minitask.test | Admin |
| jordan@minitask.test | Member |
| sam@minitask.test | Member |

These accounts are for local development only. Replace the passwords before deploying the application.

## Routes

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/login` | Sign in |
| GET | `/register` | Create a member account |
| GET | `/dashboard` | View the task board |
| GET | `/team` | Admin team management |
| POST | `/tasks` | Create a task |
| PATCH | `/tasks/{task}/status` | Move a task between columns |
| POST | `/logout` | End the current session |

## Project layout

```text
app/Http/Controllers/       Request handling for auth, dashboard, tasks, and users
app/Http/Middleware/        Admin-only access check
app/Models/                 User and Task models
database/migrations/        MySQL schema
database/seeders/           Local demo data
resources/views/            Blade pages and layouts
public/css/                 Responsive visual styles and dark theme
public/js/                  Modal, search, filter, and theme interactions
routes/web.php              Web route definitions
```

## Before deployment

Set `APP_ENV=production` and `APP_DEBUG=false`, use a unique `APP_KEY`, configure a production database and session driver, serve the app over HTTPS, and remove the seeded demo credentials.
