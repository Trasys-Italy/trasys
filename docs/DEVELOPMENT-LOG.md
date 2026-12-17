# DEVELOPMENT LOG (append-only)

## 17/12/2026 — Creazione del repository
- Creato `edomea/trasys` dal progetto di partenza TPS (`edomea/upakk@1776d07`, `tps/themes/tps-starter`).
- Aggiunti README, AGENTS.md, CLAUDE.md, handover, CI di build, `.npmrc` per GitHub Packages, `.env.example`.
- Nessun contenuto, dato o segreto di uPakk copiato.

## 17/12/2026 — Tema TPS da release del master
- `@edomea/tps-theme@0.6.1` (e ^0.6.0) non è su GitHub Packages: la CI falliva con ETARGET.
- Il tema ora arriva da `vendor/tps/edomea-tps-theme-0.6.1.tgz` (`npm pack` di upakk@1776d07, SHA-256 verificato in CI). Tolto `.npmrc`.
- Build locale verificata: produzione (13 pagine, IT+EN, sitemap, nessun riferimento a uPakk) e staging (noindex).

## 17/12/2026 — Marchio, palette, caratteri, dati e deploy cPanel
- Logo del titolare in `brand/trasys-logo-master.svg`; derivati: `public/brand/logo.svg` (chiaro), `logo-negativo.svg` (scuro), favicon "T" con linea rossa, `og.png` 1200×630.
- Palette dal logo: nero #141414, bianco, rosso #DD553B (decorativo), #C2452D per pulsanti (AA con testo bianco), #B83F27 per testo rosso.
- Caratteri: Ubuntu Sans (titoli, forme simili al logotipo) e Inter (testo), ospitati sul sito via @fontsource.
- Email info@trasys.it e P.IVA IT07255860962 in `src/site.ts`.
- Workflow `deploy.yml` (ZIP + API cPanel, ambiente `cpanel-trasys`) e guida `docs/github-secrets-cpanel.md`. Non ancora eseguito: mancano i secrets.
- Build locale verificata e anteprima della home controllata in Chrome headless.

## 17/12/2026 — Nuovo motto
- "Advanced Digital Services · AI Assisted" al posto di "Always Ahead" nell'immagine di condivisione (`brand/og.svg` → `public/brand/og.png`), in `brand/README.md` e AGENTS.md.

## 17/12/2026 — Collegamento cPanel verificato
- Test collegamento cPanel riuscito (token accettato). trasys.it è dominio aggiuntivo con cartella `~/trasys.it` (oggi vuota, HTTP 403); staging.trasys.it non esiste.
- Guida corretta: `PRODUCTION_DIR=trasys.it`; il deploy non usa più `public_html` come valore predefinito.

## 17/12/2026 — Sito completo e pubblicazione diretta su www
- Decisione del titolare: niente staging, ogni push su `main` va su www.trasys.it (cartella `~/trasys.it`).
- Sito solo in italiano (traduzioni EN delle pagine conservate in `src/content/translations/pages/en/` per il futuro).
- Pagine: Home (vista `src/views/Home.astro`), Chi siamo, Servizi, Progetti, Contatti (pagine libere in `src/content/pages/`), Guide (`/guide/`, ex blog), privacy reale.
- Prime 3 guide e regole editoriali (`docs/guide-editoriali.md`). Newsletter non pubblicata finché manca il TPS Core.

## 17/12/2026 — TPS Core (branch tps-core)
- Copiato il TPS Core dal master upakk@1776d07 senza moduli e-commerce; plugin TPS Security e SEO Manager; schemi editor per guide e pagine.
- Pacchetto `scripts/release-package.sh`, workflow `deploy.yml` (Git di cPanel, branch deploy-www) e `tps-install.yml` (database, cartella privata, attivazione con impronta del token scelto dal titolare, cron).
- Test PHP senza database: OK in locale. Installazione non ancora eseguita: serve il repository pubblico.
- Attivazione del pannello con `activation-key.txt` (16 caratteri, caricato dal titolare nella cartella del sito): il Core ne salva l'impronta e cancella il file; file negato dal web e escluso dal deploy; test `tests/activation-key.php`. Tolto il secret TPS_ACTIVATION_TOKEN.

## 17/12/2026 — Homepage: identità e layout B2B (ChatGPT)
- Personalizzazione locale: nuovo claim approvato dal titolare, posizionamento partner tecnologico per le PMI, hero responsive a due colonne, immagine illustrativa generata con AI (`public/brand/hero-digital-future.webp`, 900×1125, circa 71 KiB, non una foto del personale Trasys) e sei aree di servizio. Guide preservate e spostate dopo storia/progetti.
- Coordinamento con gli altri provider tramite branch dedicato; nessuna modifica al tema TPS, al Core, ai plugin o al deploy. Verifica build e collaudo visivo da completare prima dell'approvazione del merge.
