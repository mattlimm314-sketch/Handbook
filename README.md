# Handbook

Handbook is a Laravel project and task manager. It uses Blade-rendered pages, Tailwind CSS, and SQLite by default.

## Requirements

- PHP 8.3 or later with the SQLite PDO extension enabled
- Composer
- Node.js 20.19+ or 22.12+, and npm

## Local setup

Run these commands from the project root in PowerShell:

```powershell
composer install

if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
}

if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File database\database.sqlite
}

php artisan key:generate
php artisan migrate

npm install
npm run build
```

The default `.env.example` configures SQLite at `database/database.sqlite`. If you change database settings in `.env`, run `php artisan config:clear` before restarting the app.

### Start the app

In one terminal, start Laravel:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

For frontend hot reload during development, run this in a second terminal and leave it running:

```powershell
npm run dev
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Register an account or go to `/login`. After signing in, Handbook opens the Projects page.

### Run tests

```powershell
php artisan test
```

## Database setup note

The committed project and task migrations currently create only the `id` and timestamp columns. They do not create the fields used by project and task features, so running migrations against a new database is not sufficient to use those features. The migrations need to be completed before a fresh local setup can support project and task CRUD.
Task manager web-application made using Laravel PHP
