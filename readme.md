# Scheduling

A web application for academic scheduling and timetabling, built with Laravel 5.6.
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

- PHP 7.1.3 or later (PHP 7.x recommended)
- Composer
- MySQL (or another database supported by Laravel)
- Node.js and npm (only if you want to rebuild front-end assets)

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

5. Run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

6. Run the application:

   ```bash
   php artisan serve
   ```

   Then open `http://127.0.0.1:8000`.

7. Optional: rebuild front-end assets:

   ```bash
   npm install
   npm run dev
   ```

Install the Passport keys if you use the API:

```bash
php artisan passport:install
```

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
| `public/` | Public assets and entry point |
| `storage/` | Logs, cache and uploads (not committed) |

## Testing

```bash
vendor/bin/phpunit
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
