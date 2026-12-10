# Portfolio, site 2 (Laravel)

Stijl: een klimmuur. Elk project is een route op de rots, met een eigen routekleur en nummer.

## Starten

Je hebt PHP 8.2 of hoger en Composer nodig.

```
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

Op macOS of Linux gebruik je `cp .env.example .env` in plaats van `copy`.

Open daarna http://localhost:8000 (Nederlands) of http://localhost:8000/en (Engels).

De map `vendor` zit niet in de repo: `composer install` haalt het Laravel-framework op.
Het `.env`-bestand maak je zelf uit `.env.example`, zoals hierboven.

## Statische versie (Netlify)

```
php artisan portfolio:export
```

Dat maakt de map `dist` met elke pagina als HTML, in beide talen, plus de 404. Netlify doet dit zelf bij elke push naar `main`, met de instellingen uit `netlify.toml` in de map erboven.

## Waar staat wat

Zie `AGENTS.md` in de map erboven. Kort:

- Teksten: `lang/nl/site.php` en `lang/en/site.php`
- Projecten en gegevens zonder taal: `config/portfolio.php`
- Routes: `routes/web.php` (NL op `/`, EN op `/en/`). De export: `routes/console.php`
- Views: `resources/views`, met de 404 in `resources/views/errors/404.blade.php`
- Tokens: `public/css/tokens.css`. Componenten: `public/css/site.css`
- Lettertype: `public/fonts`, lokaal, zonder externe diensten
