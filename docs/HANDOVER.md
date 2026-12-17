# HANDOVER — sito Trasys

## Stato (17/12/2026)
- `edomea/trasys` (pubblico), ramo `main`. Ogni push su `main` pubblica su **www.trasys.it** (workflow `deploy.yml`, ZIP + API cPanel, cartella `~/trasys.it`). Niente staging (decisione del titolare).
- Tema `@edomea/tps-theme` 0.6.1 da `vendor/tps/` (release del master `edomea/upakk`).
- Marchio, palette e caratteri Trasys applicati (`brand/`, `src/styles/`). Sito solo in italiano.
- Pagine: Home, Chi siamo, Servizi, Progetti, Contatti, Guide, Privacy. Regole delle guide: `docs/guide-editoriali.md`.
- Collegamento cPanel verificato (`cpanel-test.yml`, sola lettura). L'account cPanel ospita anche altri siti (upakk, ipernatura, studio.trasys.it): non toccarli.

## Da fare
1. TPS Core e plugin Security/SEO Manager presenti; workflow di installazione riuscito. Verificare autenticazione del pannello e configurazione SEO/Analytics.
2. Attività pianificata: 3 guide al giorno (branch `guide/AAAA-MM-GG` → PR → merge).
3. SEO Autopilot periodico su trasys.it (Search Console via OpenSEO).
4. La lista delle guide non ha paginazione né categorie: con 3 guide al giorno serve presto (modifica da proporre al tema nel master).

## Prossimo punto di ripartenza
Homepage LIVE e navigazione principale verificate; branch `feature/trasys-homepage-uiux` per il restyling locale approvato dal titolare. Completare CI, verifica responsive e revisione del layout. Non eseguire merge su main senza via libera del titolare (deploy automatico). Il titolare coordina i provider AI.

Successivo intervento locale proposto: allineare la pagina Servizi alle sei aree di homepage, poi portfolio e acquisizione lead. Il presente branch non interviene sulle pagine Servizi o Contatti.
