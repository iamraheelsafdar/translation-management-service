# Translation Management Service

API-driven Laravel service for storing and exporting multi-locale translations with JWT authentication.

## Stack and architecture

- Laravel 12 + Eloquent + SQLite/MySQL support
- JWT auth via `tymon/jwt-auth`
- layered architecture:
  - `DTOs` for data mapping
  - one-interface/one-service-per-action with `handle(...)`
  - service bindings via `BindServicesProvider`
  - separate controllers by domain: `Auth` and `Translation`
  - `BaseRequest` + `Helper` response handling (`trace_id`, `text`, `response/errors`)
  - `DataCollection` pagination resource (same shape as y2y)

## Features implemented

- Multi-locale translation storage (`en`, `fr`, `es`, and any future locale code)
- Context tags (`mobile`, `desktop`, `web`, etc.)
- CRUD/search APIs:
  - Search by translation key, content, locale, and tags
- JSON export endpoint for frontend apps (Vue.js/i18n-ready shape)
- Export always reads fresh database data and is returned with no-cache headers
- Request logs and error logs
- Custom auth middleware + request logging middleware
- Optimized schema/indexes for scale
- High-volume seeder for 100k+ scalability testing

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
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
- `GET /api/translations/{translationId}`
- `PUT/PATCH /api/translations/{translationId}`
  - Body: optional `content`, optional `tags[]`
- `DELETE /api/translations/{translationId}`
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

## API response shape

Success responses:

```json
{
  "trace_id": "uuid-value",
  "text": "OK",
  "response": {
    "message": "Login successful.",
    "data": {}
  }
}
```

Error responses:

```json
{
  "trace_id": "uuid-value",
  "text": "UNPROCESSABLE ENTITY",
  "errors": [
    "The email field is required."
  ]
}
```

## Pagination shape (`GET /api/translations`)

Uses y2y-style `DataCollection` resource:

```json
{
  "trace_id": "uuid-value",
  "text": "OK",
  "response": {
    "data": [],
    "current_page": 1,
    "has_more_pages": true,
    "next_page_url": "http://localhost/api/translations?page=2",
    "path": "http://localhost/api/translations",
    "per_page": 25,
    "prev_page_url": null,
    "total": 100000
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

Seeder now generates realistic UI-style keys and localized content, not placeholder text.
