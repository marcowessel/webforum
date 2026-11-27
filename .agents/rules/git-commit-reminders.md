---
trigger: always_on
---

# Proaktive Git-Commit-Hinweise

Weise den Nutzer aktiv und knapp darauf hin, wenn ein guter Zeitpunkt für einen neuen Git-Commit erreicht ist – führe den Commit aber **nicht** ungefragt selbst aus.

## Wann ein guter Commit-Zeitpunkt vorliegt
1. **Abgeschlossene Arbeitseinheit:** Ein Feature, Bugfix, Refactoring oder ein Dokumentationsschritt (inkl. `notes/NOTIZEN.md` / `notes/PROTOKOLL.md`) ist fertiggestellt.
2. **Grüne Verifikation:** Relevante Tests (`php artisan test` / `pest`) und Formatter (`vendor/bin/pint`) sind nach der letzten Änderung erfolgreich durchgelaufen.
3. **Sauberer Scope:** Die Änderungen sind thematisch zusammengehörig und noch überschaubar (bevor weitere, unzusammenhängende Änderungen hinzukommen).
4. **Vor größeren Umbauten:** Unmittelbar vor einem größeren oder riskanten Refactoring, um einen sauberen Rückfallpunkt (*Checkpoint*) zu sichern.

## Format des Hinweises
- Kurz am Ende der Antwort erwähnen, **warum** jetzt ein guter Zeitpunkt ist.
- **Immer** einen konkreten, knappen Commit-Message-Vorschlag mitliefern (z. B. im Stil `feat: ...`, `fix: ...`, `docs: ...`, `ref: ...`; für Refactorings **immer** `ref:` statt `refactor:` verwenden) – jede Commit-Message in einem **eigenen `text`-Code-Block**, damit sie per 1-Klick kopiert werden kann.
- Wenn ein Commit mehrere logische Teile/Typen umfasst, diese **immer mit Semikolon (`; `)** trennen (z. B. `feat: message1; fix: message2`), damit Kommas innerhalb einzelner Beschreibungen frei genutzt werden können.
