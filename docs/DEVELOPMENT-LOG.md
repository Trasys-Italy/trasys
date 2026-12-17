# DEVELOPMENT LOG (append-only)

## 17/12/2026 — Creazione del repository
- Creato `edomea/trasys` dal progetto di partenza TPS (`edomea/upakk@1776d07`, `tps/themes/tps-starter`).
- Aggiunti README, AGENTS.md, CLAUDE.md, handover, CI di build, `.npmrc` per GitHub Packages, `.env.example`.
- Nessun contenuto, dato o segreto di uPakk copiato.

## 17/12/2026 — Tema TPS da release del master
- `@edomea/tps-theme@0.6.1` (e ^0.6.0) non è su GitHub Packages: la CI falliva con ETARGET.
- Il tema ora arriva da `vendor/tps/edomea-tps-theme-0.6.1.tgz` (`npm pack` di upakk@1776d07, SHA-256 verificato in CI). Tolto `.npmrc`.
- Build locale verificata: produzione (13 pagine, IT+EN, sitemap, nessun riferimento a uPakk) e staging (noindex).
