# Translation Management Service

API-driven Laravel service for storing and exporting multi-locale translations with JWT authentication.

## Stack and architecture

- Laravel 12 + Eloquent + SQLite/MySQL support
- JWT auth via `tymon/jwt-auth`
- Layered architecture style:
  - `DTOs` for input-to-model mapping
  - `Services` for business logic
  - `Resources` for output transformation
  - `BaseRequest`, `BaseService`, and `Helper` for shared behavior

## Features implemented

- Multi-locale translation storage (`en`, `fr`, `es`, and any future locale code)
- Context tags (`mobile`, `desktop`, `web`, etc.)
- CRUD/search APIs:
  - Search by translation key, content, locale, and tags
- JSON export endpoint for frontend apps (Vue.js/i18n-ready shape)
- Export always reads fresh database data and is returned with no-cache headers
- Optimized schema/indexes for scale
- High-volume seed command for 100k+ scalability testing

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Authentication endpoints

- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/auth/me` (JWT required)
- `POST /api/auth/refresh` (JWT required)
- `POST /api/auth/logout` (JWT required)

## Translation endpoints (JWT required)

- `GET /api/translations`
  - Query params: `key`, `content`, `locale`, `tag`, `page`, `per_page`
  - `tag` accepts comma-separated values, e.g. `mobile,web`
- `POST /api/translations`
  - Body: `key`, `locale_code`, `content`, optional `tags[]`
- `GET /api/translations/{id}`
- `PUT/PATCH /api/translations/{id}`
  - Body: optional `content`, optional `tags[]`
- `GET /api/translations/export/json`

## Export JSON response shape

```json
{
  "en": {
    "home.title": "Welcome"
  },
  "fr": {
    "home.title": "Bienvenue"
  }
}
```

## Scalability data seeder

Populate 100k+ translation records with seeder:

```bash
TRANSLATION_SEED_COUNT=100000 TRANSLATION_SEED_CHUNK=2000 php artisan db:seed --class=TranslationSeeder
```

Optional: include it when running default `DatabaseSeeder`:

```bash
RUN_TRANSLATION_SEEDER=true TRANSLATION_SEED_COUNT=100000 php artisan db:seed
```
