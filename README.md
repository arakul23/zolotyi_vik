# Zolotyi Vik API

A simple Laravel API for managing posts.

## Requirements

- PHP 8.2+
- Composer
- MySQL 8+ (or compatible)
- Docker + Docker Compose (recommended)

## Run with Docker (recommended)

1. Build and start containers:
```bash
docker compose up -d --build
```

2. (Optional) Generate app key if needed:
```bash
docker compose exec php php artisan key:generate
```

3. Check containers:
```bash
docker compose ps
```

API base URL in Docker:
`http://127.0.0.1:8083/api`

## Run locally (without Docker)

1. Install dependencies:
```bash
composer install
```

2. Create `.env`:
```bash
cp .env.example .env
```

3. Configure database in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zolotyi_vik
DB_USERNAME=root
DB_PASSWORD=root
```

4. Generate app key:
```bash
php artisan key:generate
```

5. Run migrations:
```bash
php artisan migrate
```

6. Start server:
```bash
php artisan serve
```

By default, the API will be available at:
`http://127.0.0.1:8000/api`

## API routes

- `GET /api/posts`
- `GET /api/posts/{post}`
- `POST /api/posts`
- `PUT /api/posts/{id}`
- `DELETE /api/posts/{post}`

## Request/response examples

Examples below use Docker URL:
`http://127.0.0.1:8083/api`

### 1) Get all posts

Request:
```bash
curl -X GET "http://127.0.0.1:8083/api/posts" \
  -H "Accept: application/json"
```

Response `200 OK`:
```json
[
  {
    "id": 1,
    "title": "First post",
    "content": "This is the first post content",
    "slug": "first-post",
    "is_published": true,
    "published_at": "2026-05-06T08:30:00.000000Z"
  }
]
```

### 2) Get post by id

Request:
```bash
curl -X GET "http://127.0.0.1:8083/api/posts/1" \
  -H "Accept: application/json"
```

Response `200 OK`:
```json
{
  "data": {
    "id": 1,
    "title": "First post",
    "content": "This is the first post content",
    "slug": "first-post",
    "is_published": true,
    "published_at": "2026-05-06T08:30:00.000000Z"
  }
}
```

### 3) Create post

Request:
```bash
curl -X POST "http://127.0.0.1:8083/api/posts" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "New post",
    "content": "This is content with more than ten chars",
    "is_published": true
  }'
```

Response `200 OK`:
```json
{
  "id": 2,
  "title": "New post",
  "content": "This is content with more than ten chars",
  "slug": "new-post",
  "is_published": true,
  "published_at": "2026-05-06T09:00:00.000000Z"
}
```

Validation error example `422 Unprocessable Entity`:
```json
{
  "message": "The title field is required. (and 1 more error)",
  "errors": {
    "title": [
      "The title field is required."
    ],
    "content": [
      "The content field is required."
    ]
  }
}
```

### 4) Update post

Request:
```bash
curl -X PUT "http://127.0.0.1:8083/api/posts/2" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Updated post title",
    "is_published": false
  }'
```

Response `200 OK`:
```json
{
  "id": 2,
  "title": "Updated post title",
  "content": "This is content with more than ten chars",
  "slug": "updated-post-title",
  "is_published": false,
  "published_at": null
}
```

### 5) Delete post

Request:
```bash
curl -X DELETE "http://127.0.0.1:8083/api/posts/2" \
  -H "Accept: application/json"
```

Response `204 No Content`:
- Empty response body.
