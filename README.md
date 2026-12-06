# Laravel Sportmonks Website

Laravel website that uses the [Sportmonks](https://www.sportmonks.com/sports/soccer) football API for (live)scores.
API documentation can be found in the [Sportmonks Football API documentation](https://docs.sportmonks.com/football).

## Screenshots

[Gallery with screenshots](https://imgur.com/gallery/BlqvOwU)

## Requirements

- PHP 8.3+
- Composer
- A [Sportmonks API token](https://www.sportmonks.com/register) (free tier available)

## Installation

**1.** Install Composer dependencies.

```bash
composer install
```

**2.** Copy the example environment file and rename it to `.env`.

```bash
cp .env.example .env
```

**3.** Add your Sportmonks API token to `.env`.

```env
SPORTMONKS_FOOTBALL_API_TOKEN=your_token_here
```

> Don't have a token yet? Register for free at [sportmonks.com](https://www.sportmonks.com/register).

**4.** Generate the application key.

```bash
php artisan key:generate
```

**5.** Run the database migrations.

```bash
php artisan migrate
```

**6.** Initialise the preferences storage.

```bash
php artisan filebase:setup
```

**7.** Start the development server.

```bash
php artisan serve
```

**8.** If the application doesn't work as expected, try clearing the caches. If the problem persists, please open an issue.

```bash
php artisan config:clear
php artisan cache:clear
composer dump-autoload
php artisan view:clear
php artisan route:clear
```

## Favorites and public deployments

By default the favorite teams and leagues are stored in one shared file (`database/filebase/preferences.json`),
which is fine for a private installation. If other people can reach your site, set

```env
FAVORITES_STORAGE=cookie
```

so every visitor keeps their own list in an encrypted cookie. Also make sure `APP_DEBUG=false` and, behind HTTPS,
`SESSION_SECURE_COOKIE=true` in production.

## Stylesheet

`public/css/app.css` is committed. It was built with Bootstrap 4.1.2 and is **not** regenerated automatically.
`npm install && npm run build` compiles `resources/sass/app.scss` with the `sass` CLI against Bootstrap `^4.6`;
the result is close to, but not identical with, the committed file (no autoprefixer, slightly different colour
maths), so check the site visually before committing a rebuilt file.

## Special thanks to

[kirill-latish](https://github.com/kirill-latish/laravel-sportmonks-soccer)
