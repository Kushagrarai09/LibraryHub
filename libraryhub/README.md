# LibraryHub — Laravel Library Management System

A full-stack learning project built with Laravel 12, Blade, MySQL 8.4 and Docker. It demonstrates MVC, Eloquent relationships, authentication, role middleware, CRUD, validation, transactions, reservations, pagination and a small JSON API.

## Run with Docker (recommended)

Requirements: Docker Desktop with Linux containers / WSL 2 and Docker Compose v2.

```powershell
Copy-Item .env.example .env
docker compose up --build -d
docker compose ps
docker compose logs -f app
```

Open **http://localhost:8080**. Docker starts Apache/PHP and MySQL, waits for database health, runs migrations and seeds demo data. The first build downloads images and dependencies and may take several minutes.

Stop without deleting data: `docker compose down`. Start again: `docker compose up -d`. Do not use `docker compose down -v` unless you intentionally want to delete the database and uploaded covers.

## Demo accounts

All seeded accounts use password `Password123!`:

| Role | Email |
|---|---|
| Admin | admin@libraryhub.test |
| Librarian | librarian@libraryhub.test |
| Member | member@libraryhub.test |

Change demo passwords before any public deployment. Registration creates a member account; role assignment is not exposed in public registration.

## Main functionality

- Public catalogue with title/author/ISBN search, category filtering and pagination.
- Book details and reservation requests for signed-in members.
- Registration, login, logout and role-based librarian/admin routes.
- Librarian book create/edit/delete with image upload and ISBN uniqueness validation.
- Loan issue/return workflow with row locking and a ₹5/day overdue fine calculation.
- Reservation review (approve/reject).
- Member loan and reservation history.
- JSON read endpoints at `/api/books` and `/api/books/{id}`.

## Useful Docker commands

```powershell
docker compose ps
docker compose logs -f
docker compose exec app php artisan route:list
docker compose exec app php artisan migrate:status
docker compose exec app php artisan test
docker compose exec app php artisan optimize:clear
```

## Laravel learning map

| Path | Purpose |
|---|---|
| `routes/web.php` | Browser routes and middleware groups |
| `routes/api.php` | Read-only JSON catalogue endpoints |
| `app/Http/Controllers` | Request orchestration and responses |
| `app/Http/Middleware/RoleMiddleware.php` | Role-based route access |
| `app/Models` | Eloquent models and relationships |
| `database/migrations` | Database schema history |
| `database/seeders/DatabaseSeeder.php` | Demo users, categories and books |
| `resources/views` | Blade templates |
| `resources/css/app.css` | Application styling |
| `docker-compose.yml` | App/database services and persistent volumes |
| `Dockerfile` | Frontend build and PHP/Apache image |

## Database relationships

- Category has many Books; Book belongs to Category.
- User has many Loans; Loan belongs to User and Book.
- User has many Reservations; Reservation belongs to User and Book.

## Local Windows development without Docker (optional)

Install PHP 8.2+, Composer, Node.js and MySQL 8. Create a database, set `.env` to `DB_HOST=127.0.0.1`, set database credentials, then run:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

## Important learning notes / current scope

This is a runnable educational starter, not a production-ready public library platform. It intentionally keeps the code approachable. Email notifications/queues, password reset UI, fine payment, reservation queue promotion, API token authentication, full policy coverage and comprehensive automated tests are extension exercises rather than completed features. Loan issuance is a librarian action; reservations are requests and do not themselves decrement inventory. Fine calculation is a simple fixed ₹5 per overdue day. Review and extend these rules before real-world use.

## Suggested learning order

1. Read `routes/web.php`; trace one request into its controller and Blade view.
2. Read migrations, models and Eloquent relationships.
3. Register a member and inspect the `users` table.
4. Search the catalogue and inspect query filtering/pagination.
5. Sign in as librarian and create a book; inspect validation and uploaded file storage.
6. Issue and return a loan; inspect the database transaction and inventory count.
7. Read `RoleMiddleware` and test member access to librarian URLs.
8. Explore API routes and write additional feature tests.
