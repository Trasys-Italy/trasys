# Divergenze Core/plugin da riportare nel master `Trasys-Italy/upakk`

Registro di lavoro preparato il 20/12/2026 su richiesta del titolare: le modifiche
Core/plugin nate su Fotovoltaico Pro e Trasys rispetto al core originale vanno
eseguite nel **core master** `Trasys-Italy/upakk` (Developer Master, trasferito da `edomea` il 20/12/2026), con gate di
approvazione tecnica sullo SHA esatto del candidato (regole TPS v1.4 §14).
Le versioni di Core e plugin si assegnano **solo nel master**: le versioni
locali citate qui sono divergenze da rinumerare, non release.

Destinazione prevista nel master: `docs/tps/DIVERGENZE-DA-TEMPLATE.md`
(registro unico permanente), con voce in `docs/DEVELOPMENT-LOG.md` e sezione
"Divergenze aperte da Template" in `docs/HANDOVER.md` di entrambi i repository.
Aggiornamento 20/12/2026 pomeriggio: il core è stato trasferito a
`Trasys-Italy/upakk` (main `cebb4bb` invariata, lettura verificata con
account `Trasys-Italy`); resta da verificare la selezione del repository
nell'app Muse per la scrittura. Questo documento resta l'ordine di
lavoro eseguibile dal Master.

Basi verificate: master `Trasys-Italy/upakk` main `cebb4bb`; base Trasys
`upakk@1776d07`; FVP branch operativo `feature/fvp-twc-cutover` (documento
`docs/modifiche-claude-2026-12-19.md`, PR #82–#108); Trasys main con PR #18
(IndexNow) e PR accorpata Analytics/SEO Autopilot del 20/12/2026.
Versioni SEO Manager: FVP 0.5.3 / Trasys 0.5.8 / master 0.6.1.
Image Optimizer: FVP 0.1.0 con Fixer (divergenza non versionata) / master
0.1.0 senza Fixer / Trasys installato da FVP con questa PR, `auto_fix` spento.

## Schede da eseguire nel master

### D1. API di lettura Analytics/SEO + chiave dal pannello (Core + plugin esistente)
- Origine: FVP PR #90/#95/#99/#101, portata su Trasys (PR #19, poi accorpata).
- File: `backend/analytics-api.php`, `backend/analytics-api-core.php`,
  `backend/tools/analytics-api-key.php`, `tests/analytics-api.php`,
  `docs/analytics-readonly-api.md`; pannello chiave in
  `tps/plugins/tps-seo-manager/src/{panels,plugin}.php`; passthrough
  Authorization in `backend/.htaccess`; marker in `scripts/release-package.sh`.
- Comportamento: endpoint solo GET, chiave Bearer con hash lato server,
  lockout, rotte status/traffic/gsc-*/indexing/health/crawlers/bing/pagespeed/
  opportunities/keywords/ga4-summary (`not_configured` se GA4 assente);
  genera/ruota/revoca chiave dal pannello con riautenticazione, chiave mostrata
  una volta con pulsante copia, ID etichettato "non è la chiave".
  Aggiornamento 20/12/2026 (segnalazione titolare su Trasys: campo piccolo con
  chiave nascosta a scorrimento, pulsante copia non funzionante, 401 con chiave
  corretta): campo chiave = textarea readonly a tutta larghezza, monospace,
  `word-break:break-all`, selezione totale a click/focus, chiave intera
  visibile senza scorrimento; copia con `navigator.clipboard` + fallback
  selezione/`execCommand('copy')`, feedback «Copiata» solo a copia riuscita e
  messaggio d'errore altrimenti. Causa accertata del difetto: la CSP del
  pannello (`style-src 'self'; script-src 'self'`) bloccava stile e `onclick`
  inline del campo/pulsante: stili in `assets/seo.css` e logica in
  `assets/seo-key.js` serviti via `plugin_asset`, mai inline nel pannello. Passthrough Authorization rafforzato:
  `SetEnvIfNoCase`, RewriteRule con `E=HTTP_AUTHORIZATION` ed
  `E=REDIRECT_HTTP_AUTHORIZATION`, endpoint che legge anche
  `REDIRECT_REDIRECT_HTTP_AUTHORIZATION`, `Authorization` grezza e
  `apache_getenv`; pubblicazione con rsync esplicito di `backend/.htaccess`
  nel `.cpanel.yml` generato (oltre alla copia di `backend/`), con marker che
  fa fallire il pacchetto se manca. Mai chiavi in query string.
- Nel master: assente. Da integrare su base SEO Manager 0.6.1 (OAuth, audit,
  hits già presenti), versione assegnata dal master; prefisso chiave e host
  da configurazione, mai hardcoded per sito.
- Accettazione: test analytics-api + PluginTest verdi; senza chiave 503
  `not_configured`; chiave esistente continua a funzionare dopo riallineamento;
  `status` riporta proprietà Search Console, freschezza e messaggio ultimo job;
  chiave intera visibile nel campo senza scorrimento e pulsante copia che copia
  davvero (verifica visiva del titolare nel pannello autenticato).
- Stato gate: APERTA — in attesa di gate Master.

### D2. Adozione file chiave IndexNow (plugin esistente)
- Origine: Trasys 20/12/2026 (PR #19/accorpata); file chiave in PR #18.
- File: `tps/plugins/tps-seo-manager/src/Manager.php` (`settings()`).
- Comportamento: se la chiave configurata non ha un file valido in radice,
  adotta la chiave del file `<32 esadecimali>.txt` pubblicato (prova di
  proprietà); chiave configurata con file valido invariata.
- Accettazione: test plugin per entrambi i casi; pannello IndexNow "attivo"
  dopo pubblicazione del file, senza modifica manuale delle impostazioni.
- Stato gate: APERTA.

### D3. Default lingue salute SEO `it` (plugin esistente)
- Origine: FVP PR #104; applicato a Trasys con la PR accorpata.
- File: `Manager.php` DEFAULTS `langs='it'`, `SiteHealth.php` default `['it']`.
- Motivo: default `it,en,pl` produce falsi positivi `hreflang_missing` sui
  siti monolingua. Nel master il default va deciso per i nuovi siti senza
  toccare il valore salvato di uPakk (trilingue).
- Nota operativa: il default aiuta solo le nuove installazioni; sui siti
  esistenti va verificato/impostato il valore salvato nel pannello.
- Accettazione: salute senza `hreflang_missing` su sito monolingua; test con
  lingue esplicite `it,en,pl` che fa scattare il controllo.
- Stato gate: APERTA.

### D4. Plugin Foto: Fixer, «Correggi errore», correzione automatica (plugin esistente)
- Origine: FVP PR #104 (`src/Fixer.php`, `Optimizer.php`, `panels.php`,
  azione `img_fix` in `plugin.php`, test estesi); versione rimasta 0.1.0.
- Comportamento: riscrive l'HTML pubblicato (alt, width/height, LCP
  eager+fetchpriority, lazy, variante WebP), originali intatti, registro
  `fixes.json`. Su FVP `auto_fix` preabilitato; su Trasys installato con
  `auto_fix` spento: primo audit manuale, automatico solo su decisione del
  titolare.
- Nel master: base 0.1.0 senza Fixer. Da integrare con bump di versione
  assegnato dal master; poi i siti installano dal master.
- Attenzione deploy: la sincronizzazione che sovrascrive l'HTML pubblicato
  (Trasys `rsync --delete`) annulla le correzioni a ogni pubblicazione; si
  riapplicano al controllo notturno. Da dichiarare nel README del plugin.
- Accettazione: PluginTest verde; «Correggi errore» su una foto, verifica
  HTML live e `fixes.json`, redeploy e verifica riapplicazione; assert in
  `release-package.sh` (`Fixer.php`, «Correggi errore»).
- Stato gate: APERTA.

### D5. Attivazione con `activation-key.txt` ed etichette generiche (Core)
- Origine: Trasys (vedi `docs/tps-core-trasys.md`).
- Già proposta nel master con **PR #148** (`feat/attivazione-chiave-file`,
  base `1776d07`): aperta, in conflitto, check `identity` fallito.
- Azione Master: riallineare/sostituire la #148, non duplicarla.
- Stato gate: APERTA (PR #148 da sistemare).

### D6. Host canonico generalizzato (candidato Core)
- Origine: Trasys PR #12, `backend/tools/canonical-host.php` + test.
- Nel master: assente. Da generalizzare (dominio/host canonico da `site.php`)
  come strumento Core riusabile anche per FVP (redirect inverso, host senza
  www).
- Accettazione: test esistente verde; redirect 301 verificato live.
- Stato gate: APERTA.

### D7. Riallineamento SEO Manager Trasys/FVP alla linea master — ESEGUITO 20/12/2026
- Trasys 0.5.8 e FVP 0.5.3 riallineati al master 0.6.1 (audit email core
  01:00 Europe/Rome via `$tps->mailAdmin()`, hits, OAuth Search Console),
  conservando pannello chiave (D1), adozione IndexNow (D2), default `it` (D3).
- Trasys: variante audit locale con toggle/destinatario da pannello sostituita
  dal comportamento core senza toggle (destinatario Amministratore tecnico
  letto dal Core); autorizzazione già data dal titolare resta valida come
  decisione, ma non esiste più un interruttore di spegnimento nel pannello.
  Runtime: aggiunto `mailAdmin()` (1.7); riga cron cPanel `--seo-audit`
  mantenuta come compatibilità e rimappata sul lavoro cron `audit` del plugin.
  Tabelle locali `http_daily/http_cursor` non più usate (totali core `hits`,
  backfill dal log); `ensure3` eseguita a ogni avvio perché il marker
  schema-3 locale precedeva le tabelle hits.
- FVP: audit email applicato ex novo; runtime portato a mail 1.6 +
  mailAdmin 1.7, smtp-core/core-crypto/seo-oauth-return allineati al core.
- Accettazione: test verdi, sitemap invariata, chiave API esistente
  funzionante; prima email 01:00 e pannello autenticato verificati dal titolare.
- Stato gate: CHIUSA per l'allineamento; restano D1–D4 da recepire nel master.

### D8. `lastmod` in sitemap dal tema (opzionale, priorità bassa)
- Origine: FVP PR #104 con file sitemap locale hardcoded: **non copiare**.
- Nel master: solo via tema `@edomea/tps-theme` (lastmod da data
  articolo/pagina), sitemap e URL invariati.
- Stato gate: APERTA (opzionale).

## Già allineati / nessuna azione
- Classificazione salute SEO (severità e punteggio): identica in FVP, master,
  Trasys.
- Test PHP estesi ai plugin: Trasys e master già eseguono lint e test di
  tutti i plugin; FVP li elencava a mano.
- Overlay plugin in pubblicazione: Trasys `release-package.sh` copia tutti
  `tps/plugins/*` con manifest e assert marker; principio FVP già applicato.
  Manca solo check live post-deploy con rollback (processo, da valutare).
- Security 1.0.1 identico ovunque; attivazione/RBAC/preflight Trasys già
  allineati al master (FVP indietro: non portare le sue versioni).

## NON portare nel master né su altri siti
- Personalizzazioni FVP: blog (indice, filtri, articoli, copertine), pagina
  Seguici, Contattami/WhatsApp, contenuti e CTA lead, eccezione `/foto/` in
  markdown, sitemap hardcoded FVP.
- Editor manuale post FVP: confligge con l'editor Decap del Core
  (`backend/content/`, `backend/editor/`); niente editor alternativi.
- SMM, TCRM, lead-capture, modulo lead minimo, operational workspaces, FCC,
  script `publish-lead-capture.py` (FTPS e marker FVP).
- Versioni arretrate FVP di Core/plugin e `site.php` di FVP (config locale).
- Segreti, configurazioni e dati di un sito negli altri repository.

## Chiusura di ogni scheda
SHA di merge nel master, versione assegnata nel master, commit di
riallineamento del sito di origine. La scheda si marca CHIUSA, non si cancella.
Nessuna approvazione presunta: esito del gate solo dal Developer Master,
legato allo SHA esatto del candidato.
