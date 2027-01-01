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
- Stato gate: in chiusura, versione 0.2.0 assegnata nel master (PR del ramo
  `claude/project-thread-84bc0c`); CHIUSA quando le due PR sono unite.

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
- 21/12/2026: Trasys e FVP allineati al master 0.6.2 (audit email con
  errori 5xx divisi per codice e percorso, tabella `server_errors` schema 4;
  503 endpoint analytics senza chiave etichettato «atteso», fuori dagli avvisi).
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

### D9. Reply-To per singolo messaggio SMTP + modulo contatti (Core)
- Origine: Trasys 20/12/2026, modulo contatti pubblico con invio a
  info@trasys.it e Reply-To del mittente.
- File: `backend/smtp-core.php` (parametro opzionale `replyTo` in
  `smtpSendText`/`smtpCurl`, validato come indirizzo), `backend/contact-form.php`
  (endpoint pubblico: validazione, honeypot, origine, rate-limit),
  `tests/contact-form.php`, `tests/smtp.php`.
- Nel master: portare parametro e pattern endpoint; destinatario e testi
  restano configurazione locale del sito.
- Stato gate: APERTA.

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

## Collaborazione Muse — aggiornamenti effettuati

Registro delle modifiche realizzate da Muse su Trasys (PR #22 e PR #23, 20/12/2026),
da riportare nel core master `Trasys-Italy/upakk` secondo la classificazione di ogni scheda.
Le personalizzazioni locali Trasys NON vanno portate nel master: sono schedate solo per
tracciabilità, così non vengono copiate per errore. Core trasferito a `Trasys-Italy/upakk`
il 20/12/2026: la PR documentale sul master si apre appena verificata la scrittura
con l'account `Trasys-Italy`; queste schede sono l'ordine di lavoro eseguibile dal Master.

### C1. Copertine e illustrazioni SVG, coerenza colori guide
- Fatto: 14 illustrazioni SVG originali Bright Corporate (PR #22) e 13 nuove (PR #23);
  stessa copertina in homepage e indice Magazine; nessuna immagine di contenuto duplicata tra pagine.
- File: `public/corporate/*.svg`, `src/styles/theme.css`, `src/views/Home.astro`, contenuti pagine.
- Classificazione: personalizzazione locale Trasys (asset e testi). Nel master va solo il
  principio: copertine come SVG testuali versionabili, stessa immagine per la stessa guida ovunque.
- Verifiche: build, inventario duplicati prima/dopo, alt descrittivi.

### C2. Icone nelle card testuali
- Fatto: chip gradiente + icona SVG decorativa nelle card a cascata (dettaglio servizio,
  Chi siamo, Progetti, Labs, Metodo e pubblici in homepage).
- File: `src/styles/theme.css` (data-URI SVG per nth-child), `src/views/Home.astro`.
- Classificazione: candidato tema master (pattern card con icona), icone specifiche locali.
- Nel master: aggiungere al tema un componente/blocco card con icona opzionale, invece di
  selettori nth-child locali.

### C3. WhatsApp professionale
- Fatto: via numero/link grezzi dall'hero; pulsante con icona ufficiale e messaggio
  precompilato in CTA home e card Contatti; nessun pulsante flottante (già in navigazione).
- File: `src/views/Home.astro`, `src/views/Contatti.astro`, `src/tps.config.ts` (numero locale).
- Classificazione: candidato tema master (pulsante WhatsApp con icona nel tema); numero locale.
- Nel master: sostituire l'icona generica `up-nav-wa` con il glifo WhatsApp e riusarlo nelle CTA.

### C4. Form contatti con invio email
- Fatto: modulo completo (Azienda/Studio, nome e cognome, indirizzo, città, email, telefono,
  messaggio, servizio di interesse preselezionabile, consenso privacy), endpoint con validazione
  server, honeypot, controllo origine, rate-limit, invio SMTP Core con Reply-To mittente (D9).
- File: `src/views/Contatti.astro`, `backend/contact-form.php`, `backend/smtp-core.php`,
  `tests/contact-form.php`, `tests/smtp.php`, marker in `scripts/release-package.sh`.
- Classificazione: Core master (endpoint + Reply-To) con testi/destinatario locali.
- Nel master: portare endpoint e parametro `replyTo`, rendere destinatario e campi
  configurabili da `site.php`/pannello; test inclusi.

### C5. Pagina servizi offerti / base listino
- Fatto: `/servizi-offerti/`, catalogo 12 schede ancorabili da dati strutturati
  (`src/data/servizi-offerti.ts`, campo `prezzo` null finché il titolare non fissa il listino),
  politica commerciale, sezione soluzioni personalizzate, schema ItemList/Service senza prezzi.
- File: `src/data/servizi-offerti.ts`, `src/views/ServiziOfferti.astro`,
  `src/content/pages/servizi-offerti.md`, rotta in `src/pages/[...path].astro`.
- Classificazione: candidato tema/Core (vista catalogo servizi riutilizzabile); contenuti locali.
- Nel master: vista generica alimentata da file dati del progetto, prezzi opzionali.

### C6. Revisione pagine: foto, alt, meta, contenuti
- Fatto: audit 17 pagine, immagini distinte, alt descrittivi, meta ricerca/crediti,
  Progetti e pagine servizio riscritte/ampliate, pubblici e settori espliciti.
- File: `src/content/pages/*.md`, `src/i18n/locales/it.json`, `docs/revisione-grafica-contenuti-2026-12-20.md`.
- Classificazione: personalizzazione locale Trasys. Nel master: solo la checklist di revisione.
- Residuo locale: provenienza/licenza foto corporate webp da registrare nei crediti.

### C7. Guide Magazine informative
- Fatto: 6 guide riscritte secondo skill `blog_editorial`, fonti primarie citate, una CTA discreta,
  quality gate 91–93/100; titoli/description entro i limiti schema (70/160 caratteri).
- File: `src/content/blog/*.md`.
- Classificazione: contenuto locale. Nel master: schema frontmatter con limiti già presenti;
  valutare messaggio d'errore build più chiaro quando titolo/description superano i limiti.

### C8. Redirect backend senza www
- Fatto: causa regressione individuata (RewriteEngine locale in `backend/.htaccess` esclude le
  regole root in Apache); blocco 301 aggiunto in `backend/.htaccess`, marker e test.
- File: `backend/.htaccess`, `scripts/release-package.sh`, `tests/canonical-host.php`.
- Classificazione: Core master (ogni sito con host canonico e passthrough Authorization ha lo
  stesso rischio). Nel master: generare il blocco dal dominio configurato, non hardcoded,
  e aggiungere il test di regressione.

### C9. Placeholder ricerca header mobile
- Fatto: header mobile su una riga (logo, ricerca leggibile, menu icona), placeholder «Cerca…» intero.
- File: `src/styles/theme.css` (override locale), testi ricerca in `src/i18n/locales/it.json`.
- Classificazione: candidato tema master (CSS header responsive del tema 0.6.1).
- Nel master: correggere breakpoint header nel tema e rimuovere l'override locale.

### C10. Messaggio AI / qualità accessibile e politica commerciale
- Fatto: sezione «I piccoli meritano gli stessi servizi dei grandi», politica commerciale in
  pagina servizi, soluzioni personalizzate con lo stesso criterio.
- File: `src/views/Home.astro`, `src/content/pages/servizi-offerti.md`, Chi siamo, Servizi.
- Classificazione: personalizzazione locale Trasys (posizionamento del titolare). Non portare nel master.

### C11. Provenienza lead nel modulo contatti (UTM + ID campagna/inserzione)
- Fatto: cattura first-touch in sessione (`sessionStorage`, nessuno strumento di
  profilazione/pixel) dei parametri UTM e degli ID campagna/gruppo/inserzione dai
  link sponsorizzati, su qualsiasi pagina di atterraggio; campi nascosti nel modulo,
  sanificazione server con limiti (ID solo numerici, landing solo percorso interno,
  mai bloccante per il lead), sezione «Provenienza» nell'email e struttura dati
  `provenienza` pronta per la futura coda lead/dashboard SMM. Informativa privacy
  aggiornata in coerenza.
- File: `public/tps-avviso.js`, `src/views/Contatti.astro`, `backend/contact-form.php`,
  `tests/contact-form.php`, `src/i18n/locales/it.json`.
- Classificazione: Core master (cattura provenienza + sanificazione + sezione email),
  chiavi/etichette configurabili per progetto. Nel master: spostare la cattura dallo
  script avviso a uno script tecnico dedicato caricato dal tema, con gli stessi campi.
- Verifiche: test PHP in CI (conservazione, sanificazione, scarto valori sporchi,
  assenza sezione senza dati); build e sitemap invariata.

### C12. Dashboard SMM ibrida: plugin `tps-smm` + coda lead (candidato plugin master)
- Fatto (20/12/2026, PR dashboard SMM su Trasys, plugin installato **spento**):
  plugin `tps-smm` 0.1.0 nel pannello operativo (sezione Social, login+2FA Core)
  con KPI 7/30/90 giorni (spesa, clic, lead Meta, lead in coda, CPL, costo per
  lead qualificato/appuntamento), elenco campagne e coda lead con stati
  nuovo→contattato→qualificato→appuntamento→preventivo→contratto/perso;
  sezione tecnica «SMM Meta» (`smm.configure`, sync con reauth); cron orario/
  giornaliero del Core esistente (sync se configurata, retention), nessun
  nuovo cron cPanel.
- Filtro brand obbligatorio: account pubblicitario unico condiviso con
  Fotovoltaico Pro — entrano solo campagne con codice `trasys-*` (in nome
  `[trasys-…]`, prefisso nome, mappa ID o allowlist in configurazione privata);
  codici di altri brand rifiutati anche in configurazione, campagne/metriche/
  lead nativi non brand mai registrati.
- Sync Meta in **sola lettura** (campagne, metriche giornaliere, lead moduli
  nativi Pagina), token solo da file privato `meta-smm.json` (0600, cartella
  privata o dati plugin, mai repo/chat/log), errori sanificati, import lead
  idempotente `source+external_id`, notifica email senza dati personali.
  Sync reale mai riuscita (come FVP): bloccata da Fase 0 Meta (verifica
  azienda, pubblicazione app, accesso avanzato) — non dichiararla funzionante.
- Coda lead fase 2: ogni invio del modulo contatti, dopo l'email a
  info@trasys.it (canale garantito), viene registrato con provenienza
  UTM/campaign/adset/ad ID + landing solo a plugin attivo
  (`backend/lead-queue.php`, hook best-effort in `backend/contact-form.php`:
  errore coda loggato solo per classe, risposta invariata). Payload personale
  cifrato secretbox con chiave derivata istanza (`secretKey('lead-payload')`),
  provenienza in chiaro, retention lead chiusi 24 mesi con cancellazione
  automatica; informativa privacy aggiornata (registro interno, accesso
  autorizzato, retention, moduli Meta).
- Servizi `smm.lead.enqueue` / `smm.summary` come contratto stabile di
  convergenza verso `tps-crm`/`tps-social-ads` del master (stessa chiave
  `source+external_id`): nel master il plugin va assorbito/convergente, non
  duplicato come copia FVP.
- File: `tps/plugins/tps-smm/` (manifest, `src/plugin.php`, `src/Smm.php`,
  `src/Meta.php`, `src/Panels.php`, `tests/SmmTest.php`, README/CHANGELOG),
  `backend/lead-queue.php`, `backend/contact-form.php`, `tests/lead-queue.php`,
  `src/i18n/locales/it.json`.
- Classificazione: candidato plugin master (dashboard campagne/lead generica
  con filtro brand configurabile) + hook coda nel modulo contatti Core;
  valori Trasys (brand `trasys-*`, Pagina, account, email) restano
  configurazione locale nel file privato.
- Verifiche: test PHP locali e CI (filtro brand inclusa campagna FVP esclusa
  da metriche e lead, idempotenza, cifratura a riposo, provenienza,
  transizioni stato illegali rifiutate, sync simulata doppia senza doppioni,
  KPI/CPL, retention; plugin spento = nessuna registrazione e nessun errore
  modulo). Sitemap invariata 18 URL.
- Attivazione (titolare, dopo merge): backup, attivazione plugin dal pannello
  tecnico, copia `meta-smm.json` nella cartella privata, campagne nominate
  `[trasys-…]`, collaudo con lead di prova e confronto Gestione inserzioni.

### C13. Homepage: percorso professionale e nuova divisione AI
- Fatto (20/12/2026 sera, PR da approvare, non mergiata): sezione homepage
  «Esperienza sul campo, visione digitale» riscritta su indicazione del
  titolare come «Un percorso professionale, una nuova divisione», con
  timeline in 4 tappe e icone SVG: gestione negozi in franchising
  (Wind 3, franchising IT Datamatic, 2011–2019), laboratori tecnici IT
  (riparazioni in/fuori garanzia smartphone/tablet/PC; VoIP/centralini IP
  dal 2012, snom ONE), servizi e consulenza B2B dal 2020 (agenzia di
  telecomunicazioni, formulazione professionale senza ridurre il percorso
  a «rappresentante»), nuova divisione di sviluppo software con AI per
  l'informatizzazione di piccole e microimprese, liberi professionisti e
  ristorazione (motto «I piccoli meritano gli stessi servizi dei grandi»).
  Fatti e anni solo quelli già pubblicati in `/chi-siamo/`; link a
  `/chi-siamo/` e `/servizi-offerti/`; micro-allineamento lead hero e meta
  description; testi EN allineati. URL e sitemap invariati (18 URL).
- File: `src/views/Home.astro`, `src/i18n/locales/it.json`,
  `src/i18n/locales/en.json`.
- Classificazione: personalizzazione locale Trasys (contenuti e layout
  homepage). Nel master va solo il principio: sezione percorso/timeline
  con card e icone come pattern riusabile dei template.
- Stato: in attesa di visione/approvazione del titolare; nessun merge,
  nessuna sponsorizzazione (ripartenza gennaio 2027).

### C14. Foto di apertura su tutte le pagine + pulsante WhatsApp topmenu
- Fatto (20/12/2026 sera, PR da approvare, non mergiata): regola del
  titolare — la prima immagine di ogni pagina è una foto di richiamo
  coerente col tema, non un'illustrazione generica con icona. Sostituite
  le illustrazioni di apertura con foto 1280×800 WebP distinte per pagina
  (alt descrittivi): Chi siamo (ritaglio della copertina Facebook
  approvata, tablet nel verso giusto), Servizi, Servizi offerti (foto
  aggiunta, prima assente), Siti web e e-commerce, Sviluppo software,
  AI e automazione, Progetti, Trasys Labs, Contatti (generate
  fotorealistiche, stile Bright Corporate; non sono foto reali di
  persone/sede Trasys) e testata Magazine `/guide/` (sfondo CSS).
  Homepage invariata (hero fotografica già presente); copertine guide
  invariate; Privacy senza immagine decorativa (pulita).
- **Blocco binari**: il connettore GitHub Muse carica solo file UTF-8,
  i WebP non passano nella PR. Le 10 foto `public/corporate/apertura-*.webp`
  sono pronte in locale e vanno caricate nel repository/server prima del
  merge (upload titolare, pannello Foto TPS o FTPS), altrimenti le pagine
  referenziano file assenti.
- Pulsante WhatsApp topmenu (`src/styles/theme.css`): verde WhatsApp
  `#25d366` con testo/icona verde scuro `#06351f` (contrasto AA), icona
  WhatsApp ufficiale sostituita via CSS a quella generica del tema TPS
  (markup nel pacchetto tema), bordo a pillola `border-radius:999px`,
  hover/focus visibili; stesso trattamento per CTA homepage e Contatti.
  Link `wa.me/393510009000` invariato.
- Classificazione: personalizzazione locale Trasys; nel master vanno il
  principio foto-di-apertura e il pattern pulsante WhatsApp a pillola.
- Stato: in attesa di visione/approvazione del titolare e upload foto;
  nessun merge.

### C15. Sprint 1 UX/UI + landing offerta d'ingresso (21/12/2026)
- Fatto: audit UX/UI live e quick win approvati dal titolare, con decisione commerciale
  locale: listino completo non pubblicato, landing `/sito-web-a-partire-da-200-euro/`
  (ambito dichiarato, IVA esclusa) promossa in homepage e dal catalogo.
- Preselezione servizio: mappa slug/alias condivisa form+endpoint
  (`src/data/servizi-contatto.js`, `trsContactServiceResolve()` in
  `backend/contact-form.php`), opzione offerta d'ingresso, test Node+PHP.
  Classificazione: candidato Core (mappa servizi/alias configurabile nel modulo
  contatti generico, D9/C4); slug e testi Trasys restano locali.
- Ricerca: vista locale `src/views/Search.astro` sulla stessa API Core, con stato
  vuoto utile (suggerimenti servizi + CTA) e riprova sinonimi/plurali.
  Classificazione: candidato tema master (stato vuoto con suggerimenti
  configurabili e sinonimi per lingua nella vista Search del tema); rimuovere
  la vista locale quando il tema la assorbe.
- Guide: vista locale `src/views/Blog.astro` con foto di apertura e card con
  copertina/alt/aspect-ratio. Classificazione: candidato tema master (supporto
  copertina card nel Blog del tema, stessa immagine homepage/indice).
- CTA pagine servizio: vista locale `src/views/PaginaServizio.astro` +
  `src/components/CtaServizio.astro` (hero + banda finale, preselezione).
  Classificazione: candidato tema master (blocco CTA configurabile nelle pagine
  libere); mapping pagina→servizio locale.
- Modulo contatti: email O telefono, errori inline accessibili, Reply-To solo
  con email. Classificazione: Core (validazione canale alternativo nel modulo
  generico); testi e canali Trasys locali.
- Landing/banda home/catalogo senza promessa listino: personalizzazione locale
  Trasys (offerta e posizionamento del titolare), non portare nel master.
- Verifiche: build, sitemap 19→20 (unica aggiunta landing), controlli DOM,
  test slug; test PHP in CI. Stato: PR unica Sprint 1, verifica live dopo deploy.

## Divergenze chiuse il 31/12/2026

- Plugin `tps-seo-manager`: tutte le differenze locali (nome del sito, lingue, blocco del log, chiave IndexNow) sono nel master 0.7.0. Qui la cartella è identica al master.
- API di lettura Analytics/SEO: host e prefisso della chiave da `backend/site.php`, come nel master.
