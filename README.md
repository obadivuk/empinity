# Product Management App

A fullstack product management application built with Laravel 11 and Vue 3.

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL

## Setup

```bash
git clone / unzip the project

cp .env.example .env
# Set DB_DATABASE, DB_USERNAME, DB_PASSWORD

composer install
php artisan key:generate
php artisan migrate:fresh --seed

npm install
npm run dev

php artisan serve
```

App runs at [http://localhost:8000](http://localhost:8000)

## Production Notes

- Set `APP_DEBUG=false` in `.env` for production environments.
