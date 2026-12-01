# Dream Trips Scotland

Laravel 12 website. Needs XAMPP (PHP 8.2+, MariaDB running), Composer and Node.

Create the database `dream_trips_scotland`, then run:

```bash
composer install
composer setup
php artisan serve
```

Open http://127.0.0.1:8000. `composer setup` creates `.env`, the app key, the tables and starting content, and builds the assets (allow a few minutes: it processes the images).

- Build status and project map: [CLAUDE.md](CLAUDE.md)
- Local setup and troubleshooting: [docs/reference/LOCAL_XAMPP.md](docs/reference/LOCAL_XAMPP.md)
