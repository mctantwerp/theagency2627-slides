# Slides

Slides-platform voor Multimedia & Creatieve Technologie. Het ontwerp staat in issue #16.

## Lokaal opstarten

Vereist Laravel Herd met PHP 8.5.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Vul `ADMIN_EMAIL`, `ADMIN_PASSWORD` en `NODE_BINARY` (uitvoer van `which node`, nodig voor syntax highlighting) in `.env` in, en dan:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
herd link theagency2627-slides --secure
```

De site draait op https://theagency2627-slides.test, het beheer op `/admin`.

## Controles

```bash
composer test
npm test
composer analyse
composer format
```
