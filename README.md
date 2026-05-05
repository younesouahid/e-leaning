# E-Learning Platform

Laravel-based learning platform with role-based access for admins, professors, and students. It supports modules, courses, lessons (course materials), quizzes, resources, comments, and student progress tracking.

## Key Features

- Role-based access control with Spatie permissions.
- Module and course management for professors and admins.
- Lessons (course materials) with completion tracking and progress percentages.
- Quizzes with questions, options, and submissions.
- Student module requests and admin/professor approvals.
- Contact form and verified email flow.

## Tech Stack

- PHP 8.2, Laravel 12
- Vite + Tailwind CSS + Alpine.js
- SQLite by default (see .env.example)
- Pest for tests

## Getting Started

1. Install PHP dependencies:
    - `composer install`
2. Create the environment file:
    - `copy .env.example .env`
3. Generate the app key:
    - `php artisan key:generate`
4. Create the SQLite database file:
    - `type nul > database\database.sqlite`
5. Run migrations:
    - `php artisan migrate`
6. Install front-end dependencies:
    - `npm install`
7. Start the dev servers:
    - `npm run dev`
    - `php artisan serve`

If you prefer to run all services together, use:

- `composer run dev`

## Default Data

The database seeder creates a single user:

- Email: `test@example.com`

Add roles and additional users using the admin UI or your own seeders.

## Common Commands

- Run tests: `php artisan test`
- Lint PHP: `./vendor/bin/pint`
- Build assets: `npm run build`

## Project Structure

- Controllers: [app/Http/Controllers](app/Http/Controllers)
- Models: [app/Models](app/Models)
- Routes: [routes/web.php](routes/web.php)
- Views: [resources/views](resources/views)

## Notes

- Email is configured to log by default (see `.env.example`).
- Sessions, cache, and queue are configured to use the database.
