# Lead CRM

A Laravel 12, Inertia, React, and Tailwind CSS application for managing leads.

## Time Taken

Approximately 4.30 hours.

## PHP & Node Versions

- PHP: 8.3.14
- Node.js: 22.19.0

## Features

- User authentication from Laravel Breeze.
- Lead listing with search, status filter, sort order, and pagination.
- Create, edit, and delete leads.
- Server-side validation for lead create, update, and filter actions.
- Session-backed lead filters so filter values are not stored in the URL.
- Enum-backed lead statuses and sort directions.

## Stack

- PHP 8.3.14
- Laravel 12
- Inertia.js 2
- React 18
- Tailwind CSS 3
- Vite
- Node.js 22.19.0
- MySQL

## Setup

Install PHP and JavaScript dependencies:

```bash
composer install
npm install
```

Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

Configure the database connection in `.env`, then run migrations:

```bash
php artisan migrate
```

Optional seed command:

```bash
php artisan db:seed
```

## Database Migrations

Database migrations are included in `database/migrations`.

Included migrations:

- `0001_01_01_000000_create_users_table.php`: creates users, password reset tokens, and sessions tables.
- `0001_01_01_000001_create_cache_table.php`: creates cache and cache lock tables.
- `0001_01_01_000002_create_jobs_table.php`: creates queue job tables.
- `2026_08_04_061048_create_leads_table.php`: creates the leads table.

The leads table includes:

- `id`
- `name`
- `email` with a unique index
- `phone`
- `status`
- `created_at`
- `updated_at`

Run all migrations:

```bash
php artisan migrate
```

Reset and rerun migrations:

```bash
php artisan migrate:fresh
```

Reset, rerun migrations, and seed:

```bash
php artisan migrate:fresh --seed
```

## Development

Run the full Laravel development stack:

```bash
composer run dev
```

Or run the backend and frontend separately:

```bash
php artisan serve
npm run dev
```

Build frontend assets:

```bash
npm run build
```

Run tests:

```bash
php artisan test
```

Run only the lead-management tests:

```bash
php artisan test --filter=LeadManagementTest
```

## Lead Architecture

Lead pages are served through `routes/web.php` and `LeadController`. Basic Inertia pages should not use API routes.

Important files:

- `app/Http/Controllers/LeadController.php`
- `app/Http/Requests/StoreLeadRequest.php`
- `app/Http/Requests/UpdateLeadRequest.php`
- `app/Http/Requests/FilterLeadRequest.php`
- `app/Enums/LeadStatus.php`
- `app/Enums/LeadSortDirection.php`
- `app/Support/LeadFilters.php`
- `resources/js/Pages/Leads/Index.jsx`
- `resources/js/Components/LeadForm.jsx`

## Development Rules

- Do not use API routes for basic Inertia pages.
- Do not skip validation. Use Form Request classes for create, update, and filter inputs.
- Do not put business logic in React. React should render server-provided data/options.
- Do not hardcode business values in pages/components. Use enums or constants.
- Do not pass filter parameters in the URL. Lead filters are validated and stored in the session.

## Lead Filters

Lead filters are submitted to the web route `leads.filters.store` and saved under the session key defined in `LeadFilters::SESSION_KEY`.

The lead index reads filters from the session and renders `Leads/Index` with:

- `leads`
- `filters`
- `filterOptions`

Clearing filters uses `leads.filters.destroy`.

## Testing Notes

The test suite includes coverage for:

- Validated lead filter storage.
- Applying filters without filter query parameters.
- Lead create validation.
- Existing Breeze authentication and profile flows.

Before handing off changes, run:

```bash
php artisan test
npm run build
```
