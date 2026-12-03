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

## Decks maken via Claude (MCP)

Op de machine waar de site draait, zonder token:

```bash
claude mcp add slides -- php /volledig/pad/naar/artisan mcp:start slides
```

Op afstand: maak in het beheer onder **MCP-tokens** een token en voeg de server toe:

```bash
claude mcp add --transport http slides https://jouw-domein/mcp --header "Authorization: Bearer TOKEN"
```

Zonder token is dezelfde server publiek leesbaar (alleen gepubliceerde decks, zonder notities). Studenten vinden de uitleg op `/lessen-in-je-ai`.

Schrijven kan alleen met een token. Clients die daarvoor OAuth vereisen (zoals connectors op claude.ai) worden nog niet ondersteund.

## Controles

```bash
composer test
npm test
composer analyse
composer format
```
