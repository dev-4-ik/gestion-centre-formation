# TrainCenter

TrainCenter is a Laravel-based training center management application built with Livewire and Tailwind CSS.
It provides an authenticated admin dashboard for managing formations, groups, and trainees in a simple, modern interface.

## Key Features

- Authenticated dashboard with Laravel Breeze-style auth
- CRUD management for:
  - **Formations** (courses)
  - **Groupes** (course groups)
  - **Stagiaires** (trainees)
- Livewire-powered pages with search, filtering, pagination, modals, and real-time updates
- Dashboard overview with:
  - formation / group / trainee counts
  - recent formations
  - recent trainees
  - top formations by enrollment
- Tailwind CSS + Alpine.js + Vite frontend stack

## Data Model

- `Formation`
  - `intitule` (title)
  - `duree` (duration in hours)
  - has many `groupes`
  - has many `stagiaires` through `groupes`
- `Groupe`
  - `nom` (name)
  - `formation_id`
  - belongs to `formation`
  - has many `stagiaires`
- `Stagiaire`
  - `nom`, `prenom`, `email`
  - `groupe_id`
  - belongs to `groupe`

## Routes

- `/` — Dashboard
- `/formations` — Formation management
- `/groupes` — Group management
- `/stagiaires` — Trainee management

All routes are protected by the `auth` middleware.

## Tech Stack

- PHP 8.3
- Laravel 13
- Livewire 4
- Tailwind CSS
- Alpine.js
- Vite
- Pest for testing

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev
```

To seed sample data, run:

```bash
php artisan db:seed
```

## Project Structure

- `app/Livewire/` — Livewire components for dashboard, formations, groupes, stagiaires
- `app/Models/` — Eloquent models and relations
- `resources/views/` — Blade templates and Livewire views
- `routes/web.php` — main authenticated application routes
- `database/migrations/` — schema definitions for formations, groupes, stagiares
- `database/seeders/DatabaseSeeder.php` — sample data generation

## Notes

- The sidebar and main layout are defined in `resources/views/layouts/app.blade.php`
- The dashboard summary metrics are rendered from `App\Livewire\Dashboard`
- The app uses the `stagiares` table name for trainees as defined in the model and migration
