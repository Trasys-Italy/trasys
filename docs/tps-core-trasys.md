# TPS Core su www.trasys.it — pannello, SEO e Analytics

Il pannello TPS (login con Authenticator, ruoli, backup, editor dei contenuti, plugin) gira su `https://www.trasys.it/backend/`.
Copia del Core dal master `edomea/upakk@1776d07` senza i moduli e-commerce (commerce, shop, pudo, catalog, social, shipping).
Plugin: **TPS Security**, **TPS SEO Manager** (dashboard Analytics dai log del server e SEO con Search Console, Bing, PageSpeed) e **TPS Image Optimizer** (plugin Foto da Fotovoltaico Pro, correzione automatica spenta finché il titolare non la attiva).

## Prima installazione (una volta)
1. Repository **pubblico** (Git di cPanel clona solo repository pubblici). Nessun segreto nel codice.
2. Actions → **TPS install** → *Run workflow*, conferma `INSTALLA`. Crea cartella privata, database, chiavi, cron e pubblica il sito con il Core.
3. **Attivazione (procedura del titolare)**: crea un file `activation-key.txt` con una chiave di **16 caratteri** (lettere e numeri, es. da un gestore di password) e caricalo nella cartella principale del sito `~/trasys.it/` via FTP o File Manager di cPanel. Il file vale 24 ore e non è leggibile dal web.
4. Apri `https://www.trasys.it/backend/`: il Core legge il file, ne tiene solo l'impronta nella cartella privata e lo cancella. Inserisci la stessa chiave nel campo *Chiave di attivazione* e crea l'**Amministratore Tecnico** con l'app Authenticator. Salva le chiavi di recupero offline.
5. Pannello tecnico → **SEO Manager**: collega Google Search Console (guida `docs/tps/SEO-PROVIDER-SETUP.md` nel repository upakk, stessa procedura con il dominio `trasys.it`).

## Aggiornamenti
Ogni merge su `main` → workflow **Pubblica sito (cPanel)**: build, test PHP, pacchetto, branch `deploy-www`, Git di cPanel, verifica.
Prima di ogni aggiornamento: backup TPS (se configurato).

## Regole
- Correzioni al Core o ai plugin si propongono nel master `edomea/upakk`, poi si ricopiano qui.
- Modifiche locali fatte qui (da riportare al master): registro completo in `docs/divergenze-core-master.md` (schede D1–D8: API lettura Analytics/SEO e chiave pannello, adozione IndexNow, default lingue `it`, plugin Foto con Fixer, attivazione `activation-key.txt` già in PR #148 su upakk, host canonico, riallineamento SEO Manager 0.5.8→linea master 0.6.1, lastmod opzionale). Al 20/12/2026 manca un percorso di scrittura verificato verso `edomea/upakk`: serve collaboratore aggiunto dal proprietario `edomea` o fork autorizzato.
- L'account cPanel ospita anche altri siti: i workflow controllano sempre che la cartella sia `~/trasys.it` e cercano solo le righe cron di Trasys.
