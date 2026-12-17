# HANDOVER — sito Trasys

## Stato (17/12/2026)
- `edomea/trasys` (privato), ramo `main`. Ogni push su `main` pubblica su **www.trasys.it** (workflow `deploy.yml`, ZIP + API cPanel, cartella `~/trasys.it`). Niente staging (decisione del titolare).
- Tema `@edomea/tps-theme` 0.6.1 da `vendor/tps/` (release del master `edomea/upakk`).
- Marchio, palette e caratteri Trasys applicati (`brand/`, `src/styles/`). Sito solo in italiano.
- Pagine: Home, Chi siamo, Servizi, Progetti, Contatti, Guide, Privacy. Regole delle guide: `docs/guide-editoriali.md`.
- Collegamento cPanel verificato (`cpanel-test.yml`, sola lettura). L'account cPanel ospita anche altri siti (upakk, ipernatura, studio.trasys.it): non toccarli.

## Da fare
1. TPS Core con plugin SEO Manager (dashboard SEO e Analytics) installato su www.trasys.it, come su uPakk.
2. Attività pianificata: 3 guide al giorno (branch `guide/AAAA-MM-GG` → PR → merge).
3. SEO Autopilot periodico su trasys.it (Search Console via OpenSEO).
4. La lista delle guide non ha paginazione né categorie: con 3 guide al giorno serve presto (modifica da proporre al tema nel master).

## Prossimo punto di ripartenza
Verificare la prima pubblicazione su www, poi il porting del TPS Core.

## Candidato SEO/Analytics — 17/12/2026
Branch dedicato `feature/trasys-seo-analytics-roles-http` (base 63bfffc0). AT e AO hanno le stesse statistiche da TPS SEO Manager; AT mantiene configurazione tecnica, AO gestione keyword. Totale richieste HTTP distinto dalle visite umane. Al primo cron o aggiornamento manuale viene importato il log accessibile dall'inizio senza cancellare i dati precedenti. Archivi ruotati non più disponibili non recuperabili automaticamente. Prossimo passo: CI, confronto con il master uPakk (modifica affidata a un altro provider), merge e collaudo con entrambe le sessioni sul LIVE; verificare fonte trasys.it e aggiornamento orario. Non modificare layout, credenziali o account.

### Audit giornaliero
Candidato 0.5.5: dopo merge e deploy configurare il cron con workflow TPS audit - configura cron (AUDIT), verificare SMTP nel pannello tecnico e confermare destinatario e report nella sezione Audit giornaliero via email del SEO Manager. Il cron parte alle 01:00 Europe/Rome, invia dati del giorno precedente; nessun invio prima dell'autorizzazione. Controllare registro e ricezione il giorno successivo.
