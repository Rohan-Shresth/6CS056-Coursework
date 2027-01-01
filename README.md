# FitZone – Gym and Fitness Management System

FitZone is a Laravel web application for a gym and fitness management system. The repository includes the initial login and registration interface and the Laravel project foundation for future development.

## Technologies

- Laravel 13 and PHP 8.3+
- MySQL (SQLite is configured by default for local development)
- Blade
- Tailwind CSS 4
- JavaScript, Vite, and npm

## Requirements

- PHP 8.3 or newer with the extensions required by Laravel
- Composer
- Node.js and npm
- MySQL, if using MySQL instead of the default SQLite setup

## Installation

Clone the repository and install its dependencies:

```bash
git clone https://github.com/Rohan-Shresth/6CS056-Coursework.git
cd 6CS056-Coursework
composer install
npm install
```

Create the local environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

The example environment uses SQLite. Create the database file if it does not exist:

```bash
touch database/database.sqlite
```

To use MySQL, update the `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values in your local `.env`. Keep credentials in `.env`; do not commit that file.

Apply the Laravel migrations when preparing a local database:

```bash
php artisan migrate
```

## Run the application

Start the Laravel server:

```bash
php artisan serve
```

The application is available at <http://127.0.0.1:8000>.

In a separate terminal, start Vite for frontend development:

```bash
npm run dev
```

To create production frontend assets:

```bash
npm run build
```
