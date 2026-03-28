# Customer Inquiry Management

A small [Laravel](https://laravel.com) API for capturing and listing customer inquiries. New inquiries are stored with a category, contact details, and message; listings are paginated.

## Requirements

- PHP 8.3+
- Composer
- A database supported by Laravel (the project’s `.env.example` targets PostgreSQL)

## Setup

1. Clone the repository and install dependencies:

   ```bash
   composer install
   ```

2. Environment:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Adjust `DB_*` in `.env` to match your database (create the database if needed).

3. Run migrations:

   ```bash
   php artisan migrate
   ```

4. Start the app (default `http://127.0.0.1:8000`):

   ```bash
   php artisan serve
   ```

Alternatively, run `composer run setup` for a one-shot install that also runs `npm install` and `npm run build` (useful if you extend the project with frontend assets).

## API

Routes are registered under the `/api` prefix.

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/api/inquiries` | Create an inquiry |
| `GET` | `/api/inquiries` | List inquiries (paginated, 10 per page) |
| `GET` | `/api/inquiries/{id}` | Get one inquiry |

All inquiry endpoints are public (no authentication).

### Create inquiry (`POST /api/inquiries`)

JSON body:

| Field | Rules |
|-------|--------|
| `name` | required, string, max 255 |
| `email` | required, valid email, max 255 |
| `category` | required; one of: `Trading`, `Market Data`, `Technical Issues`, `General Questions` |
| `subject` | optional, string, max 255 |
| `message` | required, string, min 10 characters |

Successful creation returns `201` and sets `status` to `new`.

## Tests

```bash
composer test
```

## Tech stack

- Laravel 13
- Pest for testing
