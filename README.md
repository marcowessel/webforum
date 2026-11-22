# Das PlauderStübchen

Ein ruhiges, barrierearmes Webforum auf Basis von **Laravel 13**, **Tailwind CSS v4** und **SQLite** – gestaltet für klare Lesbarkeit, verlässliche Tastaturbedienung und unkomplizierten Austausch von *Plaudertisch* zu *Plaudertisch*.

## Kernfunktionen (MVP)

- **12 Plaudertische & Bereiche:** Übersichtliche Kategorien mit *Aktuellen Pläuschen*, angehefteten *Herzenspläuschen* und archivierten Themen im *Erinnerungsalbum* sowie globaler Stichwortsuche (`/suche`).
- **Ein-Schritt-Anmeldung & Rollen:** Registrierung, Anmeldung und Abmeldung sowie rollenbasierte Berechtigungen (`User`, `Moderator`, `Admin` via `UserRole` und Laravel Policies).
- **Plauschrunden, Wortmeldungen & Wertschätzung:** Erstellen und Löschen von Themen, Erstellen/Bearbeiten/Löschen von Antworten sowie Kaffeetassen-Wertschätzung (`☕` / `🪑`) über dedizierte Vote-Tabellen und transaktionale Actions.
- **Barrierefreiheit & Datenschutz:** Große, stufenweise skalierbare Schrift (`Atkinson Hyperlegible` & `Lora` lokal über Fontsource eingebunden, ohne externe Font-CDNs), hohe Kontraste, Tastaturkürzel, sanftes In-Page-Scrolling und DSGVO-konforme Anonymisierung gelöschter Konten (`nullOnDelete()`).

## Tech-Stack

- **Backend:** PHP (`^8.3`), Laravel (`^13.17`), SQLite
- **Frontend:** Blade-Komponenten, Tailwind CSS v4 (`@tailwindcss/vite`), Vite (`^8.0`), Vanilla JavaScript
- **Qualitätssicherung:** Pest (`^5.3`), Laravel Pint (`^1.27`)

## Lokale Einrichtung & Entwicklung

```bash
composer run setup
php artisan db:seed
composer run dev
```

Für reine Frontend-Builds ohne Dev-Server:

```bash
npm run build
```

## Tests & Code-Formatierung

```bash
composer run test
vendor/bin/pint
```
