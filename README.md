# Das PlauderStübchen

Ein ruhiges, barrierearmes Webforum auf Basis von **Laravel 13**, **Tailwind CSS v4** und **SQLite** – gestaltet für klare Lesbarkeit, verlässliche Tastaturbedienung und unkomplizierten Austausch von *Plaudertisch* zu *Plaudertisch*.

## Kernfunktionen (MVP)

- **12 Plaudertische & Bereiche:** Übersichtliche Kategorien mit *Aktuellen Pläuschen*, angehefteten *Herzenspläuschen* und archivierten Themen im *Erinnerungsalbum* sowie globaler Stichwortsuche (`/suche`).
- **Ein-Schritt-Anmeldung & Rollen:** E-Mail-freie Registrierung mit Rufnamen- & Diceware-Passwort-Generator, Anmeldung/Abmeldung sowie 3-stufige rollenbasierte Berechtigungen (`User`, `Moderator`, `Admin` via `UserRole` und Laravel Policies inkl. Herzensplausch-Anheftung und Erinnerungsalbum-Archivierung mit Admin-Entsperrung).
- **Plauschrunden, Wortmeldungen & Wertschätzung:** Vollständiges CRUD für Themen und Antworten sowie Kaffeetassen-Wertschätzung (`☕` / `🪑`) über dedizierte Vote-Tabellen (`topic_votes`, `post_votes`) und transaktionale Actions.
- **Barrierefreiheit & Datenschutz:** Große, stufenweise skalierbare Schrift (`Atkinson Hyperlegible` & `Lora` lokal über Fontsource eingebunden, ohne externe Font-CDNs), hohe Kontraste (WCAG AA durchgängig / AAA für Fließtexte), Tastaturkürzel, sanftes In-Page-Scrolling, eigene Fehlerseiten und DSGVO-konforme Anonymisierung gelöschter Konten (`nullOnDelete()`).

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
