# BlaBlaCar PHP Clone (Yii2)

A lightweight carpooling web app built on Yii2 (PHP 7.4) that mirrors core BlaBlaCar-style flows: browse rides, offer a ride, book seats, and manage user accounts.

## Project Structure
- `controllers/`, `models/`, `views/`: MVC layers for ride listings, bookings, and auth.
- `config/`: app configuration (`web.php`, `db.php`, params, mail).
- `web/`: public entrypoints (`index.php`, assets, CSS/JS, favicon/robots).
- `runtime/`: cached/runtime artifacts (ignored in git).
- `vendor/`: Composer dependencies (ignored in git).

## Prerequisites
- PHP 7.4+
- Composer
- A MySQL/MariaDB or PostgreSQL database (update DSN accordingly)

## Quick Start
1) Install dependencies
```bash
composer install
```

2) Configure environment
- Copy `config/db.php` and set your DB credentials/DSN.
- In `config/web.php`, set a unique `cookieValidationKey` value.

3) Run locally (PHP built-in server)
```bash
php -S localhost:8080 -t web
```
Then visit http://localhost:8080

## Running with Docker
```bash
docker-compose up -d --build
```
The PHP container serves the app on port 8000 by default (see `docker-compose.yml`).

## Testing
```bash
vendor/bin/codecept run
```

## Deployment Notes
- Never commit real secrets; `.env`, `runtime/`, `web/assets/`, and `vendor/` are git-ignored.
- Generate a fresh `cookieValidationKey` for each environment.

## License
MIT (matches the original Yii2 template licensing).
