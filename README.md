# Shaina Dumaplin Portfolio

A Laravel 13 portfolio application with a public portfolio, an owner-only dashboard, database-backed project management, and a private contact-message inbox.

## Features

- **Public portfolio:** Visitors can view the portfolio and submit a message using the Contact Me form.
- **Owner dashboard:** The dashboard provides portfolio statistics and links to project management and the message inbox. Dashboard and management routes require authentication and owner authorization.
- **Manage Projects:** The owner can create, view, update, and delete projects. `ProjectRequest` normalizes categories and validates project titles, descriptions, URLs, and tech-stack badges.
- **Private Messages inbox:** Contact form submissions are saved for the owner. The inbox displays messages newest first and supports marking messages as read.

## Tech stack

- Laravel 13 and PHP 8.3+
- Inertia.js and Vue 3
- FormKit for project forms
- PostgreSQL
- Vite

## Local setup

### Requirements

- PHP 8.3 or later with the PostgreSQL PDO extension (`pdo_pgsql`)
- Composer
- Node.js and npm
- PostgreSQL

### Install and configure

From the project root:

```sh
composer install
npm install
cp .env.example .env
```

On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp`.

Create a PostgreSQL database, then edit `.env` with the application and database settings. For example:

```dotenv
APP_NAME="Shaina Dumaplin Portfolio"
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=portfolio
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Generate the application key, create the database tables, build the frontend assets, and start Laravel:

```sh
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Open the URL printed by `php artisan serve` (typically `http://localhost:8000`). For frontend development with Vite hot reloading, run `npm run dev` in a separate terminal instead of building assets for each change.

## Key routes

| Method | URI | Route name | Access | Purpose |
|---|---|---|---|---|
| `GET` | `/` | `home` | Public | Display the portfolio and saved projects. |
| `POST` | `/contact` | `contact.store` | Public | Validate and save a Contact Me submission. |
| `GET` | `/dashboard` | `dashboard` | Authenticated owner | Show portfolio and message statistics. |
| `GET` | `/manage/projects` | `manage.projects.index` | Authenticated owner | List projects and display the project form. |
| `POST` | `/manage/projects` | `manage.projects.store` | Authenticated owner | Create a project; validated by `ProjectRequest`. |
| `PUT` | `/manage/projects/{project}` | `manage.projects.update` | Authenticated owner | Update a project; validated by `ProjectRequest`. |
| `DELETE` | `/manage/projects/{project}` | `manage.projects.destroy` | Authenticated owner | Delete a project. |
| `GET` | `/messages` | `messages.index` | Authenticated owner | View contact messages and unread status. |
| `PATCH` | `/messages/{message}/read` | `messages.read` | Authenticated owner | Mark a message as read. |

Authentication routes, including `/login`, are provided by Laravel Fortify. The settings routes are defined separately in `routes/settings.php`.                    <img width="1912" height="971" alt="Screenshot 2026-12-25 182929" src="https://github.com/user-attachments/assets/0b1bcd6e-759d-41fe-9c79-d8325fd4824e" />
<img width="1902" height="971" alt="Screenshot 2026-12-25 182725" src="https://github.com/user-attachments/assets/787ad12d-626a-440b-9c5b-65df58def63c" />

