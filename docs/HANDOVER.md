# HANDOVER — sito Trasys

> **Parole chiave (02/01/2027, ramo `claude/project-thread-fbv8xs`, pubblicazione approvata dal titolare il 02/01/2027)**: segnalazione upakk #209. SEO Manager 0.8.2 dal master e operazione `track` attiva in `content-run.php`. Prossimo passo: ok del titolare, unire prima la PR del master, poi questa (pubblica su www.trasys.it); a pubblicazione finita inserire le 34 parole con `track` e controllare il conteggio (attese 89, da 55).

> **Redirect dal Core, e-commerce Bergamo e articolo PMI (02/01/2027, ramo `claude/project-thread-ln9q5i`, NON pubblicato)**: segnalazioni upakk #206, #207 e #208. I 301 `/guide/` → `/blog/` restano uguali, ma la regola è quella del Core (`moved_sections`). Domande frequenti e invito al contatto in `/siti-web-e-commerce/`, due sezioni nell'articolo PMI, link interni. Prossimo passo: ok del titolare, unire prima la PR del master, poi questa (pubblica su www.trasys.it); dopo 14 giorni misurare posizioni, ingressi ed eventi di contatto.

> **Articoli online subito, senza aspettare GitHub (02/01/2027, ramo `claude/project-thread-8h8ru4`, NON pubblicato)**: segnalazione upakk #204. All'approvazione il Core scrive articolo, indice `/blog/`, home e sitemap (`core_pages` in `backend/content-schemas/types.json`); file dei contenuti e tema 0.6.5 dal master. In home le card degli articoli recenti mostrano la stessa copertina dell'indice. Prossimo passo: ok del titolare, unire prima la PR del master, poi questa (pubblica su www.trasys.it); nel riepilogo della pubblicazione controllare «Pagine del Core … identiche ad Astro» e verificare che il prossimo articolo di Muse risponda 200 appena approvato.

> **Riquadro newsletter a fine articolo (01/01/2027, ramo `claude/project-thread-xnxq0q`, PR #50, pubblicazione approvata dal titolare il 01/01/2027)**: dal master, tema 0.6.4 e SEO Manager 0.8.1; informativa aggiornata. Prossimo passo: ok del titolare, unire le PR del master (#198, #201), poi questa (pubblica su www.trasys.it); verificare online un articolo e un'iscrizione vera.

> **Link a `/aree-servite/` (01/01/2027, ramo `claude/project-thread-xj3vbk`, pubblicazione approvata dal titolare il 01/01/2027)**: link nel testo di homepage, Chi siamo e landing 200 € (segnalazione upakk #197). Sostituisce la PR #48, finita su `main` per errore e annullata con `80c8030`; il SEO Manager è nella PR #50. Prossimo passo: ok del titolare e unione (pubblica); poi in Search Console inviare di nuovo la sitemap e chiedere l'indicizzazione di `/aree-servite/`.

> **Newsletter 0.3.0 e tema 0.6.3 (01/01/2027, ramo `claude/project-thread-eug3sl`, PR #47, pubblicazione approvata dal titolare)**: dal master, eliminazione dopo 30 giorni delle iscrizioni mai confermate, elenco degli iscritti nel pannello con reinvio della conferma e cancellazione dalla riga; «Cancellati quando vuoi» nel riquadro del sito con conferma via email. Tolto l'adattamento temporaneo della favicon, ora nel tema. Contiene anche AntiSpam 1.1.0 e Foto 0.2.0. Prossimo passo: dopo la pubblicazione, Foto → «Controlla le pagine adesso».

> **AntiSpam 1.1.0 (01/01/2027, ramo `claude/project-thread-ft25je`, sopra `claude/project-thread-84bc0c`, NON pubblicato)**: dal master, chiavi, domini e servizi con un solo salvataggio, link a Cloudflare, «Registro sicurezza» chiuso all'apertura. Le chiavi già salvate restano valide. Prossimo passo: ok del titolare, unire prima la PR del master, poi questa, che contiene anche Foto 0.2.0 e pubblica tutto insieme; poi provare un salvataggio con le chiavi vere.

> **Modulo contatti con Cloudflare (01/01/2027, ramo `claude/project-thread-ft25je`, NON pubblicato)**: `/contatti/` usa il servizio AntiSpam «Form di contatto»; se Cloudflare non risponde compaiono email, telefono e WhatsApp. Privacy aggiornata. Prossimo passo: ok del titolare, unire prima la PR del master, poi questa; dopo la pubblicazione spuntare «Form di contatto» in Sicurezza → AntiSpam e inviare una richiesta di prova.

> **Foto 0.2.0 (01/01/2027, ramo `claude/project-thread-84bc0c`, NON pubblicato)**: plugin Foto identico al master, che ora misura anche gli SVG. Prossimo passo: ok del titolare, unire prima la PR del master, poi questa (pubblica su www.trasys.it); dopo la pubblicazione Foto → «Controlla le pagine adesso», perché ogni pubblicazione riscrive le pagine.

> **Voce «Blog» nel menu (01/01/2027, stessa PR delle copertine, NON pubblicata)**: su richiesta del titolare le voci «Guide» (menu) e «Magazine e guide» (footer) diventano «Blog». Titolo della pagina `/blog/` e testi invariati.

> **Copertine rotte nel Magazine (01/01/2027, ramo `claude/project-thread-tawhbt`, NON pubblicato)**: file dei contenuti copiati dal master (`backend/content/content-body.php`) e `moved_sections` in `backend/site.php`. Alla pubblicazione il comando `sync` porta in cima la foto già caricata dei sei articoli dal 30/12 al 01/01 e corregge i quattro link a `/guide/`; ogni modifica è annullabile dall'editor. Prossimo passo: ok del titolare, unire prima la PR del master, poi questa; verificare online `/blog/` e i sei articoli. Restano i segnaposto `[immagine: …]`: aspettano l'indicazione di Muse.

> **SEO Manager 0.7.1 (01/01/2027, ramo `claude/project-thread-1tgm2g`, NON pubblicato)**: plugin `tps-seo-manager` identico al master (PR upakk #188) e correzione delle transazioni in `backend/content/content-store.php`. Nessun cambiamento alle pagine. Prossimo passo: ok del titolare e merge (pubblica su www.trasys.it).

> **Articoli da `/guide/` a `/blog/` (01/01/2027, ramo `claude/project-thread-tawhbt`, NON pubblicato)**: directory comune dei siti TPS, redirect 301 permanenti per l'elenco e per ogni articolo, collegamenti interni e newsletter aggiornati. Prossimo passo: ok del titolare, unione della PR del master, poi di questa (pubblica su www.trasys.it). Dopo la pubblicazione: inviare di nuovo la sitemap in Search Console; nel SEO Manager aggiornare le pagine obiettivo `/guide/…` delle parole chiave; Muse usa i nuovi indirizzi.

> **Google Analytics 4 e SEO Manager 0.7.0 (PR #40, pubblicato il 01/01/2027)**: plugin `tps-seo-manager` copiato dal master (PR upakk #184), identico, senza più modifiche locali. Nuovi: collegamento GA4 in sola lettura, rotta `ga4-summary`, misurazione sul sito con consenso (spenta finché non si attiva dal pannello), informativa privacy aggiornata, evento di contatto dal modulo. Prossimo passo: il titolare collega la proprietà GA4 da SEO Manager → Google Analytics 4 e Muse verifica `ga4-summary`. Provato solo con un Google simulato.

> **Iscrizione alla newsletter visibile in homepage e Magazine (PR #39, pubblicazione approvata da Antonio il 01/01/2027)**: plugin acceso e modulo funzionante live su `/newsletter/`, ma raggiungibile solo dal link nel footer. Nuovo `src/components/NewsletterBox.astro` nelle due viste locali. Prossimo passo: verifica live. Da proporre nel master `Trasys-Italy/upakk`: riquadro in fondo agli articoli (`views/Post.astro` del tema).

> **Post, bozze e newsletter allineati al master (30/12/2026, master editor)**: guide dal database dell'editor (sezione Post), bozze di Muse con auto-approvazione (default attiva), pubblicazione automatica dal pannello ogni 10 minuti, newsletter con invio automatico delle nuove guide; social a Muse tramite iscrizione alla newsletter. Guida: `docs/POST-E-NEWSLETTER.md`. Prossimo passo (titolare): attivare il plugin newsletter, generare la chiave bozze per Muse, iscrivere Muse alla newsletter. Le "3 guide al giorno via Git" non si fanno più: le guide arrivano da Muse.

> **Upgrade mirato 28/12/2026 (candidato, NON mergiato)**: social @trasys.it predefiniti, meta description homepage 141 caratteri, copertina fotografica per la guida automazione AI (via SVG), pagina Labs ampliata. Ricontrollo live: salute SEO 94/100, indicizzazione 18/22, GSC 124 impressioni/1 clic/pos. 39,0 (28 giorni al 27/12). Prossimo passo: CI verde, ok del titolare, merge (pubblica su www.trasys.it), verifica live e rimisura PageSpeed. Aperti: OG image col vecchio marchio (binario da rigenerare), PR master upakk #175 /preview con conflitti verso main da riconciliare prima del merge e della propagazione.

> **API analytics, header personalizzato (25/12/2026, branch `fix/analytics-api-custom-header`, NON pubblicato)**: `Authorization` non arriva a PHP su questo hosting (401 con chiave valida da Muse e da curl del titolare; log cPanel senza errori, richieste presenti e PHP eseguito). Correzione approvata e mergiata nel master upakk (PR #173, merge `30f203a6`), propagata qui in PR: stessa chiave in `X-TPS-Analytics-Key`. Prossimo passo: CI verde, ok di Antonio, merge (pubblica su www.trasys.it), rotazione chiave parzialmente esposta in chat, nuovo connettore Muse con header personalizzato e verifica live `status`/`keywords`/`gsc-summary`.

> **Guide 25/12/2026 (ramo locale `editorial/guide-2026-12-25`, NON pubblicato)**: 2 guide approvate dal titolare (errore 0x800f081f Windows 11; aggiornamento iPhone iOS 27.3.1) con copertine fotografiche Pexels WebP (niente SVG nelle guide, regola permanente). Build locale da verificare nel commit. Prossimo passo: PR e merge solo dopo ok di Antonio (main pubblica automaticamente su www.trasys.it).

> **Homepage mock-up + nuovo logo (25/12/2026, ramo locale `feature/homepage-mockup-logo`, NON pubblicato)**: porting controllato approvato dal titolare — homepage dal mock-up approvato e nuovo logo gradiente TraSys, preservando pagine, guide, URL, modulo contatti, ricerca, landing 200 € e SEO. Build locale verde (23 pagine), anteprima locale verificata via HTTP; screenshot desktop/mobile da fare. Prossimo passo: anteprima ad Antonio e, solo dopo il suo ok, PR → merge (main pubblica automaticamente su www.trasys.it, niente staging). OG image da riallineare al nuovo logo in seguito.

> **Sprint 1 UX/UI + landing 200 € (21/12/2026)**: PR unica con preselezione/alias form, ricerca con stato vuoto e suggerimenti, Guide con foto/card, CTA pagine servizio, modulo contatti accorciato (email o telefono), landing `/sito-web-a-partire-da-200-euro/` (sitemap 20 URL) e banda promo homepage; listino completo non pubblicato per decisione titolare. Dopo deploy: verifica live pagina per pagina e richiesta indicizzazione landing in Search Console a cura del titolare. Scheda C15 divergenze.

> **SEO locale (21/12/2026)**: mappa keyword e piano in `docs/seo-locale-mappa-keyword.md`; nuova hub `/aree-servite/` (sitemap 19 URL). Prossimi passi titolare: rotazione chiave Analytics, scheda Google Business Profile, richiesta indicizzazione GSC per `/siti-web-e-commerce/`, `/sviluppo-software/`, `/aree-servite/`; verifiche 7/14/28 giorni.

## Stato (17/12/2026)
- `Trasys-Italy/trasys` (pubblico, trasferito da `edomea/trasys` il 19/12/2026), ramo `main`. Ogni push su `main` pubblica su **www.trasys.it** (workflow `deploy.yml`, ZIP + API cPanel, cartella `~/trasys.it`). Niente staging (decisione del titolare).
- Tema `@edomea/tps-theme` 0.6.5 da `vendor/tps/` (release del master `edomea/upakk`).
- Marchio, palette e caratteri Trasys applicati (`brand/`, `src/styles/`). Sito solo in italiano.
- Pagine: Home, Chi siamo, Servizi, Progetti, Contatti, Guide, Privacy. Regole delle guide: `docs/guide-editoriali.md`.
- Collegamento cPanel verificato (`cpanel-test.yml`, sola lettura). L'account cPanel ospita anche altri siti (upakk, ipernatura, studio.trasys.it): non toccarli.

## Da fare
1. TPS Core con plugin SEO Manager (dashboard SEO e Analytics) installato su www.trasys.it, come su uPakk.
2. ~~Attività pianificata: 3 guide al giorno via Git~~ — superata il 30/12/2026: le guide arrivano da Muse tramite le bozze dell'editor.
3. SEO Autopilot periodico su trasys.it (Search Console via OpenSEO).
4. La lista delle guide non ha paginazione né categorie: con 3 guide al giorno serve presto (modifica da proporre al tema nel master).

## Prossimo punto di ripartenza
Verificare la prima pubblicazione su www, poi il porting del TPS Core.

## Candidato SEO/Analytics — 17/12/2026
Branch dedicato `feature/trasys-seo-analytics-roles-http` (base 63bfffc0). AT e AO hanno le stesse statistiche da TPS SEO Manager; AT mantiene configurazione tecnica, AO gestione keyword. Totale richieste HTTP distinto dalle visite umane. Al primo cron o aggiornamento manuale viene importato il log accessibile dall'inizio senza cancellare i dati precedenti. Archivi ruotati non più disponibili non recuperabili automaticamente. Prossimo passo: CI, confronto con il master uPakk (modifica affidata a un altro provider), merge e collaudo con entrambe le sessioni sul LIVE; verificare fonte trasys.it e aggiornamento orario. Non modificare layout, credenziali o account.

### Audit giornaliero
Candidato 0.5.5: dopo merge e deploy configurare il cron con workflow TPS audit - configura cron (AUDIT), verificare SMTP nel pannello tecnico e confermare destinatario e report nella sezione Audit giornaliero via email del SEO Manager. Il cron parte alle 01:00 Europe/Rome, invia dati del giorno precedente; nessun invio prima dell'autorizzazione. Controllare registro e ricezione il giorno successivo.

### Search Console — candidato OAuth 0.5.6 (18/12/2026)
Creare client OAuth di tipo Web nel progetto Google Cloud con Search Console API, URI di redirect https://www.trasys.it/backend/seo-oauth-return.php. Configurare il consenso in modalità durevole (Testing può limitare i refresh token a sette giorni). AT → SEO Manager → Google Search Console → OAuth: incollare il JSON del client Web, riautenticare, riaprire SEO Manager, autorizzare con account già abilitato alla proprietà e completare dal relay. Scope in sola lettura (a livello account Google), il plugin usa solo la proprietà configurata; non memorizzare segreti in chat/repo. Verificare scaricamento, indicizzazione e cron notturno. Coordinare il candidato con il master uPakk, mantenendo compatibilità service account.

- Informativa privacy aggiornata con la sezione Search Console approvata; inserire homepage e privacy URL nel branding OAuth, quindi passare a Produzione dopo autorizzazione. Non esporre credenziali e non modificare gli altri siti.

- Monitor giornaliero privato `TPS SEO - Monitor audit` alle 05:25 UTC; controllare esito e log sanificati. Il destinatario AT resta invariato; il monitor non invia email e non introduce endpoint pubblici. Verificare primo cron audit delle 01 italiane e prossimo workflow pianificato; candidato locale 0.5.7 da riallineare al master uPakk.

## 19/12/2026 — Restyling istituzionale
- Branch candidato `feature/corporate-bright-2026`: Home, token e stile locale, testi, pagine servizi e Labs, magazine, fotografie ottimizzate. Il Core e le integrazioni non cambiano.
- Claim e posizionamento aggiornati in AGENTS.md. Google Play sito verificato; account aziendale, nessuna app dichiarata pubblicata. TAAH e WeRadyus indicati come in sviluppo.
- Prossimo punto: CI, revisione, merge autorizzato (deploy automatico su main), verifica homepage, navigazione mobile, link e metriche. Rollback con revert della PR e deploy del precedente contenuto.

### Pubblicazione e correzione footer — 19/12/2026
- PR #6 pubblicata su main (dcb7c788): CI e deploy cPanel 50526081211 verdi, backup preventivo riuscito. Homepage nuova verificata nel browser.
- Branch `fix/corporate-footer-cascade`: correzione locale della precedenza CSS del footer (il componente TPS applica selettori scoped dopo gli stili locali). Prossimo passo: CI, merge, deploy e controllo contrasto effettivo in produzione; poi collaudo mobile e metriche prestazionali.

### Estensione Bright Corporate alle pagine del menu — 19/12/2026
- Branch `feature/corporate-inner-pages`: modifica CSS locale su attributi contenuto TPS e griglia Magazine; Markdown editabile, fotografie illustrative già presenti, nessun cambio al tema master. PR #7 precedente pubblicata, footer nero verificato. Prossimo passo: CI, merge, deploy, verifica delle sei pagine e controllo mobile.

- PR #8 pubblicata e collaudata desktop; branch `fix/inner-page-layout-width` completa larghezze e padding Magazine ereditati dal tema. Dopo deploy controllare griglia e viewport mobile; PageSpeed rimane da misurare.

- PR #9 pubblicata: padding Magazine 22px verificato; limite max-width del componente scoped prevaleva ancora. Branch `fix/magazine-maxwidth`: override esplicito, da verificare dopo deploy.

## 20/12/2026 — Redirect host canonico (candidato)
- Branch `fix/redirect-host-canonico`: redirect 301 `trasys.it` → `www.trasys.it` nel `.htaccess` del sito, mantenuto dal deploy tramite `backend/tools/canonical-host.php` perché il `.htaccess` di root non viene sovrascritto dalla sincronizzazione cPanel.
- Prossimo punto: revisione e merge autorizzato (deploy automatico su main), poi verifica LIVE di 301 senza www, login pannello con www e homepage.

## 20/12/2026 — Footer due colonne (candidato)
- Branch `fix/footer-due-colonne`: sola regola CSS locale in `src/styles/theme.css`; sitemap invariata (17 URL) verificata con build prima/dopo.
- Prossimo punto: revisione e merge autorizzato (deploy automatico su main), poi verifica LIVE del footer desktop/mobile. Segue il miglioramento di grafica e contenuti del sito mantenendo invariati URL e indice delle pagine.

## 20/12/2026 — P1 coerenza grafica (candidato)
- Branch `feature/coerenza-grafica-p1` da `docs/revisione-grafica-contenuti-2026-12-20.md` (PR #14): stile pagine dettaglio servizio, copertine guide B2B, alt card Servizi, illustrazione Contatti nuova e hero Servizi distinta.
- Prossimo punto: revisione e merge autorizzato, verifica LIVE; poi P2 contenuti sulle stesse URL.
## 20/12/2026 — Revisione grafica e contenuti
- Documento in `docs/revisione-grafica-contenuti-2026-12-20.md`: prossimi passi P1 (coerenza grafica pagine dettaglio servizio, copertine guide B2B, alt text, foto duplicate), P2 (ampliamento contenuti sulle stesse URL), P3 (form contatti, screenshot progetti, decisione digital signage).
- Regola permanente: URL congelati, sitemap confrontata prima/dopo ogni PR, verifica LIVE dopo deploy.

## 20/12/2026 — Analytics e SEO Autopilot (candidato)
- PR draft `feature/analytics-seo-autopilot`: endpoint di lettura `backend/analytics-api.php` + chiave dal pannello SEO Manager + file IndexNow, come su Fotovoltaico Pro. Merge solo su approvazione del titolare (pubblica su www).
- Dopo merge/deploy: verifica endpoint 503 senza chiave, generazione chiave dal pannello da parte del titolare, inserimento nel flusso sicuro Muse, confronto `status`/`gsc-*` con dashboard SEO/Analytics e baseline 28/90 giorni. GA4 non collegata: decisione separata.

## 20/12/2026 — Operativo Analytics/SEO + divergenze core master (PR accorpata)
- PR #18 IndexNow mergiata (`b7857f1`) ma deploy fallito allo step backup pre-aggiornamento: sito rimasto a `f81da61`, file IndexNow non ancora live. La PR #19 è confluita nella PR unica del 20/12 (endpoint analytics, adozione IndexNow, default lingue `it`, plugin Foto con `auto_fix` spento, `docs/divergenze-core-master.md`): un solo merge/deploy per rendere tutto operativo. Se il backup pre-aggiornamento fallisce di nuovo, leggere il log backup nel pannello/cPanel prima di ritentare: la causa non è visibile dai log Actions pubblici.
- Prossimo punto di ripartenza: dopo deploy verde verificare `version.txt`, endpoint 503 senza chiave, file IndexNow 200, sitemap 17 URL, sezione Foto e lingue SEO Manager = `it`; poi il titolare genera la chiave API nel pannello SEO Manager e la inserisce nel flusso sicuro Muse (connettore `custom.trasys-analytics`), baseline 28/90 giorni e confronto con dashboard SEO/Analytics.
- Divergenze aperte verso il master `edomea/upakk`: registro in `docs/divergenze-core-master.md` (D1–D8). Blocco: nessun percorso di scrittura verificato verso upakk con gli account collegati; serve collaboratore aggiunto da `edomea` o fork autorizzato, poi una sola PR documentale nel master. PR #11 bilingue e #1 homepage restano draft editoriali non approvate, fuori da questo lavoro.

## 20/12/2026 — Fix campo chiave API e passthrough Authorization
- PR unica: textarea chiave a tutta larghezza con chiave intera visibile, copia con fallback e feedback; passthrough Authorization rafforzato e rsync esplicito di `backend/.htaccess` nel deploy, marker in `scripts/release-package.sh`; scheda D1 aggiornata.
- Dopo deploy: il titolare ruota la chiave (quella incollata in chat è esposta), la copia col nuovo pulsante, la reinserisce nel flusso sicuro Muse (reconnect `custom.trasys-analytics`); poi `status`, confronto dashboard e baseline. Se `status` rispondesse ancora 401 con chiave copiata dal pulsante, la causa residua è l'header che non arriva a PHP su questo hosting e va letta nei log cPanel.

## 20/12/2026 — Homepage e Magazine senza foto duplicate (candidato)
- Branch `fix/home-magazine-foto`: illustrazioni SVG originali distinte per card Consulenza, testata Magazine, copertine indice guide e card articolo home; alt descrittivi, ancore Servizi, descrizioni progetti corrette.
- Prossimo punto: revisione e merge autorizzato dal titolare (deploy automatico su main), verifica LIVE home e `/guide/`; resta aperta la decisione digital signage e la P2 contenuti pagine servizio/Progetti.

## 20/12/2026 — Revisione completa + modulo contatti (candidato, PR unica)
- Copertine guide allineate home/Magazine, header mobile sistemato, WhatsApp professionale, icone nelle card testuali, immagini interne distinte, Progetti e pagine servizio riscritte/ampliate, guide Magazine informative con fonti.
- Modulo contatti attivo in pagina: invio a info@trasys.it via SMTP Core, Reply-To mittente (D9 in `docs/divergenze-core-master.md`).
- Redirect `trasys.it/backend/` corretto in `backend/.htaccess` (causa: RewriteEngine locale che escludeva le regole root).
- Prossimo punto: merge autorizzato dal titolare, deploy, verifica live completa e invio di prova modulo con conferma arrivo in casella; chiarire provenienza/licenza foto corporate webp (crediti vuoti); decisione digital signage ancora aperta.

## 20/12/2026 — Dashboard SMM ibrida (candidato)
- PR unica da main `9a3446c` (PR #23 e #24 live): plugin `tps-smm` 0.1.0 spento di default, filtro brand `trasys-*` su account condiviso con FVP, coda lead dal modulo contatti (hook best-effort dopo email, solo a plugin attivo) e lead nativi Meta, KPI/CPL, stati lead, retention 24 mesi, scheda C12 divergenze, riferimenti master a `Trasys-Italy/upakk`.
- Prossimo punto: CI verde e merge autorizzato dal titolare (deploy automatico su main, plugin resta spento, sitemap 18 URL); poi attivazione guidata: backup, attiva plugin da pannello tecnico, copia `meta-smm.json` privato, campagne `[trasys-…]`, lead di prova + confronto Gestione inserzioni. Fase 0 Meta (verifica azienda, pubblicazione app, accesso avanzato) resta bloccante per la sync reale.

## 20/12/2026 — Homepage percorso professionale (candidato)
- PR aperta e non mergiata: sezione homepage «Un percorso professionale, una nuova divisione» (franchising, laboratori IT, B2B, divisione sviluppo AI), scheda C13.
- Prossimo punto: visione/approvazione del titolare, poi merge autorizzato, deploy e verifica live desktop/mobile; sponsorizzazioni social solo da gennaio 2027.

## 20/12/2026 — Foto apertura + WhatsApp topmenu (candidato)
- PR aperta e non mergiata: foto di apertura distinte per pagina (Chi siamo da copertina Facebook, altre generate fotorealistiche), testata Magazine fotografica, pulsante WhatsApp topmenu verde ufficiale a pillola con icona corretta; scheda C14.
- **Prima del merge**: caricare i 10 file `public/corporate/apertura-*.webp` (connettore GitHub solo UTF-8, binari esclusi dalla PR), poi visione/approvazione titolare, merge, deploy e verifica live desktop/mobile.

## 29/12/2026 — 8 guide 26–29/12 approvate, pronte sul ramo locale
- Ramo `editorial/guide-2026-12-26-29` da `origin/main` `b745d3e`: 8 guide approvate dal titolare («Approvale tutte e pubblicale») inserite con `draft: false`, `published` 29/12/2026 13:00–13:21 (+01:00), copertine WebP con licenze documentate (dettaglio in `docs/DEVELOPMENT-LOG.md` 29/12/2026), build di produzione verde (33 pagine, sitemap 30 URL).
- Prossimo punto di ripartenza: push del ramo, PR, CI verde e merge su `main` (pubblica automaticamente su www.trasys.it), poi verifica live delle 8 URL `/guide/<slug>/`, indice e sitemap; a seguire distribuzione social/newsletter secondo le regole concordate. Nota: due titoli accorciati per lo schema max 70 caratteri (stampa a strisce, WhatsApp) e segnaposto screenshot rimossi: da riferire al titolare.

## 30/12/2026 — /preview propagata su Trasys
- Prossimo punto: CI verde, merge autorizzato, verifica live /preview (redirect login, noindex), generazione chiave review nel pannello da parte di Antonio, import guide esistenti sul server, collaudo deposito guida auto-approvata, attivazione newsletter TPS.

## 31/12/2026 — Magazine/guide CSS doppie foto (PR in attesa ok merge)
- Correzione locale Muse su indicazione titolare: rimossi `::before` duplicanti hero/copertine, copertina card da prima immagine guida per tutte le guide. Prossimo punto: ok Antonio al merge, deploy, verifica live /guide/.
- Aggiornamento 01/01/2027: stessa PR include voce topmenu «Guide» al posto di «Magazine» (menu condiviso, URL invariato). Prossimo punto invariato: ok Antonio al merge.
