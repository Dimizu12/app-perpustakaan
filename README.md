# Campus Digital Library (`app-perpustakaan`)

A Laravel 12 application built as a semester-long case study: manage books, categories, members, and loan transactions, with session-based authentication, role-based access, a REST API, and a dashboard that consumes that API.

## Features

- CRUD for books, categories, and members (Eloquent + validation + pagination)
- Loan transactions with multiple books and return processing
- Login/logout, `auth` middleware, `admin` role middleware for Categories
- Profile page with password change
- REST API for books, members, loans, and stats (see [API.md](./API.md))
- Dashboard and loan report that consume the internal API via Laravel HTTP Client
- Seeders and factories for realistic demo data

## Requirements

- PHP >= 8.2 (with `intl`, `pdo_pgsql`, `mbstring`, `fileinfo`, `openssl`)
- Composer
- Node.js & npm (for Vite, if you rebuild assets)
- PostgreSQL database

## Installation

```bash
git clone https://github.com/Dimizu12/app-perpustakaan.git
cd app-perpustakaan
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure `.env` with your database credentials:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_db
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Also set the internal API URL used by the Dashboard and Loan Report:

```env
INTERNAL_API_URL=http://127.0.0.1:8011
```

Create the database, then migrate and seed:

```bash
php artisan migrate:fresh --seed
```

Seeders run in this order: `UserSeeder`, `CategorySeeder`, `BookSeeder`, `MemberSeeder`, `LoanSeeder`. Seeded accounts (password: `password`):

| Email | Name | Role |
|---|---|---|
| `admin@library.test` | Alice Anderson | admin |
| `officer1@library.test` | Brian Carter | officer |
| `officer2@library.test` | Carol Davis | officer |

## Running the app (two servers)

`php artisan serve` handles one request at a time. The Dashboard and Loan Report call this app's own API over HTTP, so a second server on a different port is required in local development:

```bash
# Terminal 1 - main app (browser)
php artisan serve --port=8000

# Terminal 2 - internal API calls only
php artisan serve --port=8011
```

Open `http://127.0.0.1:8000/login`. After login you land on the Dashboard. If the second server is not running, the Dashboard shows zero statistics and the Loan Report is empty instead of returning a 500 error.

## Demo script

See [DEMO.md](./DEMO.md) for the step-by-step UAS demo scenario.

## Tests / checks

```bash
php artisan route:list
php artisan route:list --path=api
php artisan db:show
```
