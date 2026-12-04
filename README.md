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

Vul `ADMIN_EMAIL` en `ADMIN_PASSWORD` in `.env` in, en dan:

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

## PDF importeren

Bij Decks in het beheer maakt **PDF importeren** van elke PDF een deck met één slide per pagina. Dit vraagt Ghostscript (`brew install ghostscript` of `apt install ghostscript`) en een draaiende queue worker. PowerPoint bewaar je eerst als PDF.

Voor grote bestanden moeten `upload_max_filesize` en `post_max_size` van PHP minstens 50 MB zijn (in Herd: Settings, PHP, Max upload size).

## Exporteren

In het beheer exporteer je een deck naar PDF of PPTX, of alles als zip. De export gebruikt de gebouwde stijlen en een eigen headless Chrome. `npm run build` zorgt voor allebei.

Een export van meerdere decks loopt in de wachtrij, dus daarvoor moet een worker draaien:

```bash
php artisan queue:work --timeout=3600
```

Vanaf de terminal kan het zonder worker: `php artisan decks:export`. De zips staan in `storage/app/private/exports`.

## Controles

```bash
composer test
npm test
composer analyse
composer format
```
