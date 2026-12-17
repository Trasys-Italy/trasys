# TPS Core su www.trasys.it — pannello, SEO e Analytics

Il pannello TPS (login con Authenticator, ruoli, backup, editor dei contenuti, plugin) gira su `https://www.trasys.it/backend/`.
Copia del Core dal master `edomea/upakk@1776d07` senza i moduli e-commerce (commerce, shop, pudo, catalog, social, shipping).
Plugin: **TPS Security** e **TPS SEO Manager** (dashboard Analytics dai log del server e SEO con Search Console, Bing, PageSpeed).

## Prima installazione (una volta)
1. Repository **pubblico** (Git di cPanel clona solo repository pubblici). Nessun segreto nel codice.
2. Ambiente `cpanel-trasys` → **secret `TPS_ACTIVATION_TOKEN`**: una frase/parola casuale da 40 a 128 caratteri (da un gestore di password). Tienila da parte: serve al punto 4.
3. Actions → **TPS install** → *Run workflow*, conferma `INSTALLA`. Crea cartella privata, database, chiavi, cron e pubblica il sito con il Core.
4. Entro 24 ore apri `https://www.trasys.it/backend/`, incolla il token del punto 2 e crea l'**Amministratore Tecnico** con l'app Authenticator. Salva le chiavi di recupero offline.
5. Pannello tecnico → **SEO Manager**: collega Google Search Console (guida `docs/tps/SEO-PROVIDER-SETUP.md` nel repository upakk, stessa procedura con il dominio `trasys.it`).

## Aggiornamenti
Ogni merge su `main` → workflow **Pubblica sito (cPanel)**: build, test PHP, pacchetto, branch `deploy-www`, Git di cPanel, verifica.
Prima di ogni aggiornamento: backup TPS (se configurato).

## Regole
- Correzioni al Core o ai plugin si propongono nel master `edomea/upakk`, poi si ricopiano qui.
- Modifiche locali fatte qui (da riportare al master): etichette "uPakk" scritte nel codice sostituite con il nome del sito (`backend/index.php`, `backend/tools/backup-run.php`, `tps/plugins/tps-seo-manager/src/{Ui,panels}.php`).
- L'account cPanel ospita anche altri siti: i workflow controllano sempre che la cartella sia `~/trasys.it` e cercano solo le righe cron di Trasys.
