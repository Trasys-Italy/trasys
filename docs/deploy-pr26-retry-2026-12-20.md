# Deploy PR #26 — ritrigger pubblicazione (20/12/2026)

- PR #26 mergiata su main: `0d3392e` (22:42 CET).
- Run Actions «Pubblica sito (cPanel)» #31 (50683820670): job build riuscito, branch `deploy-www` aggiornato (`eb1776f`, «www da 0d3392e»); job cPanel fallito allo step «Backup prima dell'aggiornamento» con annotazione «Backup pre-aggiornamento NON riuscito: pubblicazione annullata».
- Sito rimasto alla versione precedente (`974d98a`), nessun contenuto parziale pubblicato.
- Stesso esito già visto con PR #18; il deploy successivo (PR #20) è andato a buon fine.
- Questo commit documentale su main ritriggera il workflow di pubblicazione (trigger su push main; `workflow_dispatch` non è raggiungibile dagli strumenti Muse). Nessun cambio ai contenuti del sito.
- Da verificare dopo il run: `version.txt` = nuovo SHA main, homepage con sezione «Un percorso professionale, una nuova divisione», sitemap 18 URL.
