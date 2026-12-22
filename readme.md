# Scheduling

A web application for academic scheduling and timetabling, built with Laravel 13.
It helps an institution manage campus data, staff, students, courses and rooms, then generate and publish class and examination timetables.

## Features

- **Academic setup**: academic sessions, calendars, semesters, faculties, programs, departments, study plans and courses.
- **Master data**: campuses, zones, buildings, levels, rooms, room types, room suitability, time slots and constraints.
- **Teaching setup**: subjects, subject lecturers, student groups, teaching and learning activities, and lecturer configuration.
- **Class timetable**: create, generate, edit, publish and export class timetables (PDF and Excel).
- **Examination timetable**: create, generate, edit and export examination schedules with venues and invigilators.
- **Reports and student view**: timetable reports, and a public student view to check a personal timetable.
- **Administration**: users, roles and permissions, domains, approval roles, audit trail and data sync from external sources.
- **API**: token-based API with Laravel Passport for shared master data endpoints.

## Requirements

- PHP 8.3 or later
- Composer 2
- MySQL (or another database supported by Laravel)
- Node.js 20 or later and npm (for Vite)
- Required PHP extensions: ctype, curl, DOM, fileinfo, filter, hash, mbstring, openssl, PDO, session, tokenizer, XML

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/najibyusof/scheduling.git
   cd scheduling
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Set the database and other settings in `.env`, then create the database.

5. Install front-end dependencies and build assets:

   ```bash
   npm install
   npm run build
   ```

6. Run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

7. Start the app in development:

   ```bash
   composer run dev
   ```

   This starts `php artisan serve`, the queue listener and the Vite dev server together.
   Then open `http://127.0.0.1:8000` (or the port set in `SERVE_PORT`).

   If port 8000 is already in use, set a different port in `.env`:

   ```dotenv
   SERVE_PORT=8010
   ```

   Or pass it for one run:

   ```bash
   SERVE_PORT=8010 composer run dev
   ```

   On Windows PowerShell:

   ```powershell
   $env:SERVE_PORT=8010; composer run dev
   ```

   Vite uses port 5173 by default and moves to the next free port if it is busy.

For a production build, run `npm run build` once and serve the app with your web server. After each CSS or JS change, run `npm run build` again and commit `public/build` together with the source files so the server uses the new hashed files. Make sure no `public/hot` file exists on the server; if it exists, delete it so Vite does not point the page to the dev server instead of the built stylesheet.

Install the Passport keys if you use the API:

```bash
php artisan passport:install
```

## Front-end assets

- Vite builds assets from `resources/css/app.css` (vanilla CSS) and `resources/js/app.js`.
- Vite dev server: `npm run dev`.
- Production build: `npm run build` (output goes to `public/build`). It also deletes old hashed files in `public/build/assets` that are not in `manifest.json`.
- Commit `public/build` after each build. It is tracked in Git so the deployed app has the hashed files that `manifest.json` points to.
- `public/hot` is ignored by Git. Delete it on the server so it cannot override the built stylesheet.
- Legacy admin pages still use jQuery and UI plugins stored in `public/`.

## Configuration

Most settings come from `.env`. Do not commit `.env`; use `.env.example` as the template.
The default timezone is `Asia/Kuala_Lumpur`.

Key environment variables:

| Variable | Description |
| --- | --- |
| `APP_NAME` | Application name |
| `APP_ENV` | Environment (`local`, `production`, ...) |
| `APP_KEY` | Application encryption key |
| `APP_URL` | Base URL of the application |
| `SERVE_PORT` | Port for the Laravel dev server started by `composer run dev` (default `8000`) |
| `DB_*` | Database connection settings |
| `MAIL_*` | Mail settings |

## Project structure

| Path | Contents |
| --- | --- |
| `app/` | Models, controllers, providers and helpers |
| `routes/web.php` | Admin, report and student view routes |
| `routes/api.php` | API routes |
| `database/migrations/` | Database schema migrations |
| `database/seeds/` | Initial and reference data seeders |
| `resources/views/` | Blade templates |
| `resources/css/` | Plain CSS styles |
| `resources/js/` | Vite JavaScript entry |
| `public/` | Public assets and entry point |
| `storage/` | Logs, cache and uploads (not committed) |

## Testing

```bash
composer test
```

Or:

```bash
vendor/bin/phpunit
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
