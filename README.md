# Book CRUD API (Laravel)

Project: simple REST API for managing books (CRUD) with JWT authentication.

**Requirements**
- PHP 8+ (matching project composer.json)
- Composer
- MySQL or compatible database
- Node.js & npm (for frontend assets, optional)

**Installation**
1. Install PHP dependencies:

```
composer install
```

2. Install JS dependencies and build assets (optional):

```
npm install
npm run dev
```

3. Copy `.env` and generate app key:

```
cp .env.example .env
php artisan key:generate
```

**Environment / DB setup**
Edit `.env` and set your database and JWT values:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password

JWT_SECRET=your_jwt_secret
```

Create the database in MySQL, then run migrations:

```
php artisan migrate
```

If you need sample data, run seeders (if available):

```
php artisan db:seed
```

**JWT setup**
- This project uses JWT for API auth. After setting `JWT_SECRET` in `.env`, ensure the JWT package is installed (see `composer.json`).
- If package requires publishing or config steps, run the provider's publish commands (refer to package docs).
- Login returns a bearer token. Send it in requests as `Authorization: Bearer <token>`.
- JWT official doc link https://jwt-auth.readthedocs.io/en/develop/laravel-installation/ 

---
## JWT Setup

## JWT Package installation command
composer require tymon/jwt-auth

## Then publish the config:
php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"

## Then generate the secret:
```bash
php artisan jwt:secret
```

Confirm `.env` contains:

```env
JWT_SECRET=your_generated_secret
```

Default token TTL is **60 minutes** (configurable in `config/jwt.php`).

---

**Running the app**

```
Visit the link after putting the code into htdocs folder `http://127.0.0.1:8000/ayush_verma_assignment/`
```

The API is served at `http://127.0.0.1:8000/ayush_verma_assignment/`.

**API Documentation (routes)**
- base url http://127.0.0.1:8000/ayush_verma_assignment/

Public auth routes (no token required):

- POST /api/auth/login — Authenticate and receive JWT
- POST /api/auth/register — Create a new user

Protected auth routes (token required):

- POST /api/auth/logout — Invalidate token
- GET /api/auth/profile — Get authenticated user profile

Books endpoints (all require `Authorization: Bearer <token>`):

- GET /api/books — List books
- POST /api/books — Create a book (multipart/form-data for images)
- GET /api/books/{id} — Get single book
- PUT /api/books/{id} — Update a book
- DELETE /api/books/{id} — Delete a book

Sample curl (login):

```
curl -X POST http://127.0.0.1:8000/ayush_verma_assignment/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"secret"}'
```

Sample curl (authenticated request):

```
curl -H "Authorization: Bearer <token>" http://127.0.0.1:8000/ayush_verma_assignment/api/books
```

**Postman Collection**
The Postman collection for testing is included in the repo: [book_crud.postman_collection.json](book_crud.postman_collection.json)

**Notes**
- File uploads are stored under `public/uploads/books`. Ensure `public/uploads` is writable by the web server.
- If you change storage setup, run `php artisan storage:link` as needed for public storage.

**Tests**
Run PHPUnit tests:

```
vendor/bin/phpunit
```

---
If you want, I can also:
- Add example `.env` values to `.env.example`
- Export a ready-to-import Postman environment
- Add small API usage examples per endpoint
