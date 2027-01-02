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

## 17/12/2026 — Dashboard SEO/Analytics per AT e AO (candidato)
- Base main 63bfffc0. SEO Manager 0.5.4 candidato locale, su richiesta del titolare mentre il master uPakk è lavorato separatamente. AT: report in sola lettura e riepilogo dashboard; AO: report e azioni operative esistenti. Permessi e credenziali invariati.
- Sezione Accessi totali al server: aggregati giornalieri di tutte le richieste HTTP valide nel log configurato, inclusi bot, backend, risorse statiche ed errori. Cursore transazionale indipendente, rilettura iniziale del log disponibile, salvataggio senza IP o user agent; niente reset dello storico visite.
- Test aggiunti per ruoli, navigazione, totale, append, lettura ripetuta e rotazione. CI e verifica LIVE ancora da eseguire; coordinare con release master prima di pubblicare per evitare divergenze.

## 17/12/2026 — Audit SEO/Analytics/Salute via SMTP
- SEO Manager 0.5.5 candidato: anteprima completa nel pannello tecnico, conferma con password/TOTP e destinatario AT registrato, revoca e nuova conferma al cambio indirizzo. Disattivato di default; nessuna email di test reale.
- Cron dedicato al minuto 00, guardia Europe/Rome ora 01, singolo tentativo per giorno, aggiornamento log/salute e fonti motori prima del report; dati mancanti/ritardati e timestamp misure dichiarati. Stato SMTP registrato. Workflow manuale TPS audit - configura cron per siti già installati; non tocca altri siti.

## 18/12/2026 — Search Console OAuth 2.0 (candidato Trasys)
- Google accetta la chiave del service account, ma Search Console rifiuta l'aggiunta dell'utente con «indirizzo email non trovato». Probabile anomalia del provisioning Google, non confermata da Google.
- TPS SEO Manager 0.5.6: alternativa OAuth Web Server con scope webmasters.readonly, accesso offline, PKCE, state temporaneo, controllo della proprietà e refresh token cifrato. Il service account resta compatibile. Relay di ritorno separato per mantenere il cookie Strict del backend; il completamento richiede sessione AT.
- CI e collaudo con consenso Google reali da verificare. Nessuna credenziale nel repository; nessuna modifica a uPakk.

## 18/12/2026 — Informativa Google Search Console
- Su approvazione del titolare, integrazione tecnica dell'informativa pubblica per descrivere accesso OAuth, finalità, cifratura, revoca e destinatari. Nessuna modifica ad altre sezioni o siti.

## 18/12/2026 — Monitor privato SEO Trasys (0.5.7 candidato)
- Audit conserva esiti booleani delle fonti, presenza collegamento GSC e ultimo giorno disponibile; nessuna chiave e nessun contenuto report. Workflow giornaliero cPanel in sola lettura verifica l'audit del giorno precedente, esito di sincronizzazione e disponibilità dati; la ricezione della email non è attestata dall'accettazione SMTP. Distingue ritardo dati da errore API.

## 19/12/2026 — Bright Corporate (candidato)
- Home istituzionale, palette bianca con accenti vivaci, sei fotografie illustrative WebP, pulsanti arrotondati, footer nero, contatti e WhatsApp.
- Identità, missione, servizi, sviluppo software, web, automazione, Trasys Labs e tre approfondimenti editoriali. Le guide e gli URL esistenti restano invariati.
- Solo personalizzazioni locali; nessuna modifica al TPS Core, ai plugin, ai workflow di deploy o a OAuth/SEO. Build e collaudo LIVE da verificare prima della pubblicazione.

## 19/12/2026 — Pubblicazione Bright Corporate e correzione footer
- PR #6 integrata (dcb7c788); CI e deploy cPanel 50526081211 completati con backup e verifiche HTTP positivi. Homepage LIVE contiene claim, servizi, Labs, magazine, WhatsApp; hero caricata, nessun overflow a 1440 px.
- Il CSS scoped del tema TPS prevaleva sul colore del footer: override locale mirato di sfondo, testo e link, senza cambiare il tema master. Nuova CI/deploy e verifica visiva da completare.

## 19/12/2026 — Bright Corporate nelle pagine interne
- Personalizzazione locale di Chi siamo, Servizi, Progetti, Labs, Magazine e Contatti: fotografie WebP già approvate, schede responsive, cronologia aziendale e griglia editoriale dinamica. Contenuto Markdown, URL, metadati e route TPS mantenuti; nessuna modifica a Core, plugin, workflow o ricerca.
- Da validare CI e deploy, caricamento immagini e rendering delle sei pagine in produzione.

- PR #8 integrata (185922e), CI e deploy 50537591652 verdi. Tutte le sei pagine verificate a 1440px, immagini Markdown caricate, nessun overflow, footer nero. Contatti verificata a 375px. Fix locale post-deploy per larghezza hero e Magazine e padding delle card; verifica finale da eseguire.

- PR #9 pubblicata: padding Magazine 22px verificato; limite max-width del componente scoped prevaleva ancora. Branch `fix/magazine-maxwidth`: override esplicito, da verificare dopo deploy.

## 20/12/2026 — Redirect host canonico trasys.it → www.trasys.it (candidato)
- Il pannello TPS gira solo su `www.trasys.it` (host di produzione in `backend/site.php`): `https://trasys.it/backend/` senza www rispondeva 403 per il controllo ambiente del Core, verificato dal vivo il 19/12/2026.
- Personalizzazione locale, nessuna modifica al TPS Core: nuovo `backend/tools/canonical-host.php` (solo CLI) che inserisce in testa al `.htaccess` del sito, in modo idempotente e con copia `.tps-bak`, il redirect 301 da `trasys.it` a `www.trasys.it` con percorso conservato ed esclusione `/.well-known/`; blocco presente anche in `public/.htaccess` per la prima installazione.
- Il deploy cPanel non sovrascrive il `.htaccess` di root: `scripts/release-package.sh` aggiunge al `.cpanel.yml` l'esecuzione di `canonical-host.php` dopo la sincronizzazione, così il blocco arriva davvero sul server a ogni pubblicazione.
- Test `tests/canonical-host.php`: inserimento, idempotenza, sostituzione del blocco, regole esistenti intatte, host non validi rifiutati.
- Da verificare dopo merge e deploy: `curl -I https://trasys.it/backend/` deve dare 301 verso `https://www.trasys.it/backend/`, il pannello con www deve aprire il login e la homepage senza www deve redirigere a www.

## 20/12/2026 — Footer: link in due colonne (candidato)
- La lista dei link nel footer (10 link più il pulsante cookie) era in un'unica colonna lunga: regola locale in `src/styles/theme.css` che la dispone in due colonne, senza modificare tema master, link, indirizzi o contenuti.
- Indice delle pagine preservato: build di produzione prima e dopo la modifica, sitemap identica (17 URL, 20 pagine generate).
- Da verificare dopo merge e deploy: footer a due colonne su desktop e mobile, nessun overflow, link e pulsante cookie funzionanti.

## 20/12/2026 — P1 coerenza grafica (candidato)
- Pagine dettaglio servizio (`siti-web-e-commerce`, `sviluppo-software`, `ai-automazione`): immagine di apertura e stesso trattamento Bright Corporate delle altre pagine interne (hero, titoli, schede elenco), solo CSS locale in `src/styles/theme.css`.
- Copertine indice guide anche per le tre guide B2B; testi alternativi sulle immagini card di `/servizi/`.
- Foto duplicate ridotte: hero Servizi su `cloud.webp` (diversa dalla prima card), nuova illustrazione `public/corporate/contatti.svg` per `/contatti/` al posto della foto consulting riusata.
- Indice preservato: build prima/dopo, sitemap identica (17 URL, 20 pagine). Da verificare dopo merge e deploy: tre pagine dettaglio, indice guide, Servizi e Contatti desktop/mobile.
## 20/12/2026 — Revisione grafica e contenuti (documento)
- Analisi pagina per pagina delle 17 URL in sitemap: `docs/revisione-grafica-contenuti-2026-12-20.md` con regole per non perdere l'indice, fotografia attuale (parole, immagini, link interni) e piano P1/P2/P3 in PR separate con confronto sitemap a ogni passo.
- Nessuna modifica a pagine, URL o contenuti in questo intervento: solo documento di revisione.

## 20/12/2026 — Copertine guide consumer (completamento P1)
- Verifica LIVE post PR #16: pagine dettaglio servizio, Contatti e Servizi corrette; indice guide con copertina solo sulle tre guide B2B. Aggiunte copertine anche alle tre guide consumer (memoria smartphone, PC lento, Wi-Fi) con lo stesso meccanismo CSS locale. Sitemap invariata da verificare in build.

## 20/12/2026 — IndexNow: file della chiave (candidato)
- Verifica pannello SEO Manager: log, Search Console, Bing, PageSpeed, salute e audit email collegati; IndexNow con chiave impostata ma file `<chiave>.txt` mancante nella radice, lavoro notturno in errore il 19/12.
- Aggiunto `public/4263fbbe4d5d65bda3f32e9fa8750b53.txt` contenente la chiave pubblica già configurata nel pannello: dopo il deploy il SEO Manager lo riconosce e IndexNow passa ad attivo.

## 20/12/2026 — Analytics e SEO Autopilot: endpoint di lettura + IndexNow (candidato)
- Endpoint `backend/analytics-api.php` in sola lettura (solo GET, chiave Bearer con hash lato server, lockout) sui dati già raccolti dal TPS SEO Manager: status, traffico log, Search Console (proprietà, freschezza e `data_status` su status e rotte `gsc-*`), indicizzazione, salute, crawler, Bing, PageSpeed, opportunità, parole chiave; `ga4-summary` dichiara `not_configured` (GA4 non collegata). Replica del modello Fotovoltaico Pro, chiave con prefisso `trasys_`.
- Gestione chiave nel pannello tecnico SEO Manager (riquadro «API di lettura per Muse»: genera/ruota/revoca con riautenticazione, chiave mostrata una volta nel riquadro con pulsante copia, ID etichettato «non è la chiave»); `backend/.htaccess` con passthrough Authorization per cPanel PHP-FPM/CGI; controlli marker in `scripts/release-package.sh` perché endpoint e riquadro arrivino davvero in produzione.
- IndexNow: adozione in `Manager::settings()` del file chiave pubblicato quando la chiave configurata nel pannello non ha un file valido; chiave configurata con file valido invariata. Il file pubblico della chiave arriva con la PR #18 separata (non duplicato qui): servono entrambe perché IndexNow risulti attivo. Plugin SEO Manager 0.5.8.
- Verifiche locali: `tests/analytics-api.php` e test plugin SEO verdi; build Astro produzione con sitemap identica (17 URL); pacchetto di pubblicazione completo con marker. Suite PHP locale: 4 test preesistenti non eseguibili col binario statico locale (costante `GLOB_BRACE` assente), esito CI da confermare sulla PR.
- Da verificare dopo merge e deploy: endpoint senza chiave → 503 `not_configured`; Antonio genera la chiave dal pannello e la inserisce nel flusso sicuro Muse (connettore `custom.trasys-analytics`, mai in chat); prima chiamata `status` e confronto endpoint vs dashboard SEO/Analytics (proprietà `sc-domain:trasys.it`, ultimo dato, clic/impressioni) per la baseline; IndexNow attivo nel pannello.

## 20/12/2026 — PR accorpata: Analytics/SEO Autopilot, IndexNow, plugin Foto, divergenze core master
- Su richiesta del titolare le PR sono accorpate per limitare le schede di consenso: PR #18 (file chiave IndexNow) mergiata su main (`b7857f1`), ma il deploy è fallito allo step di backup pre-aggiornamento (sito rimasto alla versione precedente, verificato `version.txt`); la PR #19 (endpoint) è confluita in questa PR unica basata su main aggiornato, così endpoint, IndexNow e modifiche FVP vanno live con un solo merge e un solo deploy.
- Modifiche FVP applicate a Trasys: endpoint di lettura Analytics/SEO con chiave dal pannello (già PR #19), default lingue salute SEO `it` (fix falso positivo hreflang, FVP PR #104), plugin Foto `tps-image-optimizer` con Fixer e pulsante «Correggi errore» (FVP PR #104) installato con correzione automatica **spenta**: primo audit manuale, automatico solo su decisione del titolare. Assert marker in `scripts/release-package.sh` per endpoint, pannello chiave e plugin Foto.
- Documentazione per il core master: `docs/divergenze-core-master.md` con schede D1–D8 eseguibili in `edomea/upakk` (destinazione prevista `docs/tps/DIVERGENZE-DA-TEMPLATE.md`), elenco esplicito di cosa non portare (blog/SMM/TCRM/editor manuale FVP) e blocco scrittura verso upakk da sbloccare con collaboratore o fork autorizzato.
- Da verificare dopo merge e deploy: `version.txt` = nuovo SHA, endpoint senza chiave → 503 `not_configured`, file IndexNow 200 in radice, sitemap 17 URL, sezione Foto nel pannello tecnico, lingue SEO Manager = `it` nel pannello (valore salvato da controllare), generazione chiave API da parte del titolare per il connettore Muse.

## 20/12/2026 — Chiave API pannello: campo intero visibile, copia funzionante, passthrough rafforzato
- Segnalazione del titolare dopo la prima generazione chiave: campo di visualizzazione piccolo (chiave nascosta a scorrimento), pulsante «Copia la chiave» che non copiava, copia manuale dal campo e chiamata `status` con chiave corretta respinta 401 (come via connettore Muse). L'endpoint risponde 401 e non 503: l'hash esiste nella cartella privata letta dall'endpoint, quindi o l'header Authorization non arriva a PHP o la copia manuale differiva.
- Grafica: causa accertata, la CSP del pannello (`style-src 'self'; script-src 'self'`) bloccava stile inline (`width:100%`) e `onclick` del pulsante copia. Ora textarea readonly a tutta larghezza, monospace, `word-break:break-all`, chiave intera visibile senza scorrimento, selezione totale a click/focus; stili in `assets/seo.css`, logica in `assets/seo-key.js` via `plugin_asset`; copia con `navigator.clipboard` e fallback selezione/`execCommand('copy')`, feedback «Copiata» solo a copia riuscita, messaggio d'errore con alternativa Ctrl/Cmd+C.
- Passthrough Authorization rafforzato senza indebolire l'autenticazione (niente chiavi in query string): `SetEnvIfNoCase`, RewriteRule con `E=HTTP_AUTHORIZATION` ed `E=REDIRECT_HTTP_AUTHORIZATION` in `backend/.htaccess`; endpoint che legge anche `REDIRECT_REDIRECT_HTTP_AUTHORIZATION`, `Authorization` grezza e `apache_getenv`; `scripts/release-package.sh` genera nel `.cpanel.yml` un rsync esplicito di `backend/.htaccess` (oltre alla copia di `backend/` nel pacchetto e all'esclusione del solo `/.htaccess` di root nel rsync principale), con marker che fa fallire il pacchetto se manca. Scheda D1 in `docs/divergenze-core-master.md` aggiornata per il core master.
- La chiave copiata a mano e incollata in chat è da considerare esposta: dopo il deploy il titolare ruota la chiave, la copia col nuovo pulsante e la reinserisce nel flusso sicuro Muse (reconnect); la precedente resta seconda chiave finché non ruota di nuovo o revoca.
- Da verificare dopo merge e deploy: `version.txt`, endpoint senza header 401 (una chiave esiste lato server), home 200, sitemap 17 URL; sezione pannello autenticata e copia reale verificate dal titolare.

## 20/12/2026 — Homepage e Magazine: foto duplicate eliminate (candidato)
- Segnalazione titolare: foto duplicate tra homepage e Magazine (`/guide/`). Inventario: hero home = card Consulenza (`consulting.webp` x2 in home), testata Magazine = card sito istituzionale (`web.webp` x2), `consulting.webp` in due card guide, card articolo home senza copertina, alt vuoti sulle card servizio.
- Aggiunte 14 illustrazioni SVG originali Bright Corporate in `public/corporate/` (consulenza-it, magazine, 6 copertine `guida-*` per l'indice, 6 copertine `articolo-*` per le card home): nessuna immagine ripetuta tra homepage e Magazine, nessuna foto esterna o licenza di terzi. Regole CSS copertine consolidate, blocchi duplicati rimossi.
- Alt descrittivi sulle immagini home; card Cloud/Digital Signage/Consulenza collegate alle ancore di `/servizi/`; descrizioni progetti distinte e Fotovoltaico Pro come piattaforma B2B di lead generation; meta description home/Magazine ampliate; link interni nelle guide automazione, digitalizzazione e memoria smartphone.
- URL invariati, sitemap 17 URL da verificare in build. Merge e pubblicazione solo su approvazione del titolare; dopo il deploy verificare LIVE home e `/guide/` desktop/mobile.

## 20/12/2026 — Revisione completa sito, modulo contatti, guide informative (candidato)
- Segnalazioni del titolare dopo la PR #22: copertine stessa guida con gradiente diverso tra homepage e Magazine; placeholder ricerca troncato a mobile; numero/WhatsApp «buttati» in homepage; card testuali a cascata senza icone (screenshot mobile); contenuti guide troppo elementari e da catalogo; richiesta revisione di tutte le pagine e modulo contatti con invio a info@trasys.it.
- Copertine: stessa illustrazione `articolo-*` in homepage e indice `/guide/`, sei copertine distinte tra guide. I file `guida-*.svg` restano nel repository ma non sono più referenziati (rimozione da fare con un push che supporti le cancellazioni).
- Header mobile: logo, ricerca e menu su una riga, placeholder «Cerca…» leggibile per intero.
- WhatsApp/telefono: via i riferimenti grezzi dall'hero home; pulsante WhatsApp con icona e messaggio precompilato nella CTA finale e card dedicata in Contatti (numero Trasys +39 351 000 9000). Nessun pulsante flottante: già presente in navigazione, un secondo elemento fisso a mobile sarebbe invasivo.
- Icone SVG professionali nelle card testuali: pagine dettaglio servizio, Chi siamo, Progetti, Labs e sezione Metodo in homepage. Icone decorative, testo accessibile invariato.
- Immagini pagine interne: 13 illustrazioni SVG originali nuove (hero Servizi/dettaglio, card Servizi, Chi siamo, Progetti, Labs); nessuna immagine di contenuto ripetuta tra pagine (solo logo). Alt descrittivi ovunque.
- Contenuti: Progetti riscritta (Fotovoltaico Pro piattaforma B2B di lead generation, non «sito vetrina»); pagine servizio ampliate (da 98–124 a circa 210 parole) senza claim/prezzi inventati; CTA verso `/contatti/#modulo`; meta ricerca/crediti migliorate. Decisione digital signage ancora aperta: nessuna pagina o promessa nuova.
- Modulo contatti (`src/views/Contatti.astro` + `backend/contact-form.php`): campi Azienda, Nome e cognome, Indirizzo, Città, Email, Telefono, «Indicaci brevemente come possiamo aiutarti», consenso privacy con link all'informativa (estesa al modulo). Obbligatori nome e cognome, email, telefono, messaggio e privacy; azienda/indirizzo/città facoltativi per non bloccare i privati. Validazione client e server, honeypot, controllo origine, rate-limit per IP (hash) e globale, invio SMTP Core a info@trasys.it con Reply-To del mittente (parametro `replyTo` in `smtpSendText`, scheda D9) e From di dominio dalla configurazione pannello. Nessun dato personale in log/repo.
- Redirect backend: causa della regressione `trasys.it/backend/` 403 individuata — `backend/.htaccess` ha il proprio `RewriteEngine` (passthrough Authorization) e in Apache le regole della sottocartella sostituiscono quelle della root, quindi il 301 canonico non si applicava dentro `/backend/`. Aggiunto blocco redirect in `backend/.htaccess` (sincronizzato a ogni deploy, marker in `release-package.sh`, test in `tests/canonical-host.php`).
- Guide Magazine riscritte in chiave informativa secondo la skill `blog_editorial` (fonti primarie citate, una CTA discreta in chiusura).
- Da verificare dopo merge/deploy: `version.txt`, sitemap 17 URL, `trasys.it/backend/` → 301 www, invio di prova del modulo con il titolare presente e verifica arrivo a info@trasys.it (richiede SMTP configurato nel pannello), controllo visivo live desktop/mobile. Crediti foto: `src/data/foto.json` è vuoto ma in homepage restano foto corporate webp di provenienza non registrata — da chiarire licenza/autore o sostituirle.
- Pubblici e settori (stessa PR): sezione «Per chi lavoriamo» in homepage con card a icone (Aziende e PMI, Liberi professionisti, Ristorazione e locali), sezioni dedicate con ancore in `/servizi/` (`#liberi-professionisti`, `#ristorazione-e-locali`), richiamo in Contatti e campo form «Azienda / Studio». Ristorazione: menù digitali QR aggiornabili (allergeni/traduzioni), sito e comunicazione locale, ordini e pagamenti dal sito, collegamenti alle principali piattaforme di delivery senza partnership o percentuali dichiarate. Nessuna pagina nuova: una landing dedicata alla ristorazione resta decisione del titolare.
- Pagina dedicata servizi offerti (stessa PR, unica pagina nuova autorizzata): `/servizi-offerti/`, catalogo con 12 schede ancorabili (in testa Google Maps/Profilo Google e identità digitale, poi siti/e-commerce, menù digitali, delivery e pagamenti, comunicazione, software, AI, cloud, assistenza, videosorveglianza, digital signage sobrio). Dati in `src/data/servizi-offerti.ts`: il futuro listino si compila nei campi `prezzo` (oggi null, «Preventivo su misura — listino in preparazione», nessun prezzo inventato). CTA al modulo con servizio preselezionato (`?servizio=<id>`, campo facoltativo validato lato server). Link da footer, homepage e `/servizi/`; sitemap 18 URL (17 esistenti invariate). Schema ItemList/Service senza prezzi né rating.
- Messaggio di posizionamento (stessa PR): sezione homepage «I piccoli meritano gli stessi servizi dei grandi», introduzione catalogo servizi e richiami in Chi siamo/Servizi. Concetto del titolare espresso come qualità a costi accessibili grazie all'uso estensivo dell'AI nei processi con supervisione umana; nessuna percentuale di risparmio né confronto con concorrenti.
- Politica commerciale (stessa PR): pagina servizi offerti presentata come politica commerciale Trasys (servizi a listino con ambito definito, criteri di formazione prezzo, percorso richiesta→analisi→proposta scritta), sezione distinta «Soluzioni web e app personalizzate» con lo stesso criterio AI/qualità accessibile e CTA con interesse preselezionato. Nessuna condizione contrattuale inventata: prezzi, pacchetti, canoni, tempi e modalità di pagamento restano decisioni del titolare per il listino.

## 20/12/2026 — Provenienza lead nel modulo contatti (PR #23, pre-merge)
- Audit SMM/social: il modulo non conservava la provenienza, indispensabile per sponsorizzazioni e futura dashboard SMM come FVP (ogni lead conserva ID campagna/inserzione).
- Cattura first-touch in `sessionStorage` (`public/tps-avviso.js`, caricato su tutte le pagine): utm_source/medium/campaign/content/term, campaign_id, adset_id, ad_id e pagina di atterraggio; la prima provenienza non viene sovrascritta durante la sessione.
- Modulo: campi nascosti riempiti dalla sessione (fallback parametri pagina corrente); server sanifica con limiti, ID solo numerici, landing solo percorso interno, valori sporchi scartati senza bloccare il lead; email con sezione «Provenienza»; struttura `provenienza` documentata per la coda lead/dashboard.
- Privacy: informativa aggiornata (dati di provenienza per gestire la richiesta e misurare le campagne; strumento tecnico di sessione, nessun cookie di profilazione/pixel). Scheda C11 in `docs/divergenze-core-master.md`.
- Verifiche: test PHP estesi in CI; build e sitemap 18 URL da riverificare in CI. Merge non avvenuto.

## 20/12/2026 — Dashboard SMM ibrida (candidato, PR unica, plugin spento)
- Decisione titolare: dashboard SMM ibrida come Fotovoltaico Pro (ridotta subito, coda lead convergente sul master `Trasys-Italy/upakk` `tps-crm`/`tps-social-ads`). PR #23 mergiata e live lo stesso giorno (form contatti con provenienza, prova email ok lato server).
- Nuovo plugin `tps-smm` 0.1.0 installato **spento** di default: sezione operativa Social (KPI spesa/clic/lead/CPL/qualificati/appuntamenti 7/30/90, campagne, coda lead con stati nuovo→…→contratto/perso), sezione tecnica «SMM Meta», cron Core esistente (sync oraria se configurata, retention giornaliera), nessun nuovo cron cPanel, nessuna scrittura Meta, nessuna spesa.
- Filtro brand obbligatorio sull'account pubblicitario condiviso con FVP: solo campagne codice `trasys-*`; campagne/metriche/lead FVP mai registrati, codici estranei rifiutati anche in configurazione privata. Token solo in file privato `meta-smm.json` (0600), mai repo/chat/log.
- Coda lead: hook best-effort dopo l'email del modulo contatti (`backend/lead-queue.php`), registrazione solo a plugin attivo con provenienza UTM/ID, payload cifrato, idempotenza retry, retention chiusi 24 mesi. Email a info@trasys.it resta il canale garantito; errore coda non blocca il modulo. Privacy aggiornata (registro interno lead, accesso autorizzato, retention, moduli Meta).
- Scheda C12 in `docs/divergenze-core-master.md`; riferimenti master aggiornati a `Trasys-Italy/upakk` (trasferimento 20/12/2026) in divergenze e AGENTS.md.
- Verifiche: test PHP locali plugin+coda verdi (SQLite + Graph simulata); suite completa locale con un solo fallimento preesistente d'ambiente (GD assente in `tests/content-promote.php`), CI della PR come prova. Sitemap invariata 18 URL. Merge e attivazione solo su approvazione del titolare; sync Meta reale bloccata da Fase 0 (verifica azienda, pubblicazione app, accesso avanzato).

## 20/12/2026 — Homepage: percorso professionale (candidato, non mergiato)
- Indicazione titolare (sera): la homepage non deve raccontare «una storiella, un negozio, un rappresentante»; enfatizzare il percorso professionale Trasys e la nuova divisione di sviluppo con AI per l'informatizzazione di piccole e microimprese. Sponsorizzazioni ferme fino a gennaio 2027 (pausa natalizia del mercato).
- Sezione esperienza riscritta: «Un percorso professionale, una nuova divisione», timeline 4 tappe con icone SVG (gestione negozi in franchising Wind 3/Datamatic 2011–2019; laboratori tecnici IT e VoIP dal 2012; servizi e consulenza B2B dal 2020; divisione sviluppo software e AI oggi), link Chi siamo e Servizi offerti, micro-allineamento lead hero/meta, testi EN allineati. Fatti solo da `/chi-siamo/` live, nessun numero inventato.
- Scheda C13 in `docs/divergenze-core-master.md`. URL/sitemap invariati (18 URL), PR draft #11 e #1 intatte. Merge solo dopo visione/approvazione del titolare.

## 20/12/2026 — Foto di apertura pagine + WhatsApp topmenu (candidato, non mergiato)
- Indicazione titolare (sera): prima immagine di ogni pagina = foto di richiamo coerente (tipo copertina Facebook), non illustrazione con icona; pulsante WhatsApp topmenu da rivedere (colori, icona, bordo arrotondato).
- Foto apertura 1280×800 WebP distinte con alt: Chi siamo (ritaglio copertina Facebook approvata), Servizi, Servizi offerti (aggiunta), Siti web/e-commerce, Sviluppo software, AI/automazione, Progetti, Labs, Contatti, testata Magazine (generate fotorealistiche Bright Corporate, non foto reali Trasys). Homepage già fotografica; copertine guide invariate; Privacy senza immagine.
- Blocco: connettore GitHub solo UTF-8, i 10 WebP `public/corporate/apertura-*.webp` non sono nella PR e vanno caricati prima del merge (titolare/pannello Foto/FTPS).
- WhatsApp topmenu: verde #25d366, testo/icona #06351f AA, icona ufficiale via CSS, pillola 999px, hover/focus; allineati CTA homepage e Contatti. Scheda C14.
- URL/sitemap invariati (18), draft #11/#1 intatte. Merge solo dopo visione titolare + upload foto.


## 21/12/2026 — SEO locale Bergamo/Brescia/Monza/Milano (PR unica)
- Indicazione titolare: acquisire clienti con la ricerca organica, spiegare bene cosa fa Trasys, ottimizzare per città e province di Bergamo, Brescia, Monza e Brianza, Milano, con attenzione alle parole chiave (seme: siti web economici, siti web AI, intelligenza artificiale, app Bergamo).
- Audit: GSC 0 clic/0 impressioni (dati 18/12), `/siti-web-e-commerce/` e `/sviluppo-software/` non indicizzate al 19/12, titoli senza segnali locali, nessuna pagina aree servite.
- Intervento senza doorway: una keyword principale per pagina (mappa in `docs/seo-locale-mappa-keyword.md`), title/meta/H1 mirati, sezioni aree servite e FAQ reali sulle pagine servizio, link interni descrittivi verso le pagine non indicizzate, nuova hub `/aree-servite/` (sede reale Bergamo, altre province come aree servite dichiarate, nessuna sede finta; sitemap 18→19 URL, esistenti congelati), link footer Aree servite.
- «Siti web economici» riformulato in qualità a costi accessibili grazie all'AI nei processi: nessun prezzo, recensione o numero inventato; listino resta da definire con il titolare.
- Dati strutturati: il tema espone Organization/WebSite; LocalBusiness/ProfessionalService con areaServed richiede supporto tema/Core: proposta da riportare nel master `Trasys-Italy/upakk` (Collaborazione Muse), non variante locale permanente.
- Misura: baseline dopo rotazione chiave Analytics a cura del titolare; verifiche 7/14/28 giorni e richiesta indicizzazione GSC per `/siti-web-e-commerce/`, `/sviluppo-software/`, `/aree-servite/`.

## 21/12/2026 — Sprint 1 UX/UI + landing «Sito web a partire da 200 €» (PR unica)
- Decisioni titolare: listino completo NON pubblicato; landing promozionale «Il tuo sito web professionale, a partire da 200 €» promossa in homepage, ambito approvato (vetrina fino a 5 pagine, contenuti forniti dal cliente revisionati/impaginati, form+WhatsApp, SEO tecnica base, 1 giro revisioni; esclusi e dichiarati dominio/hosting/email, e-commerce/prenotazioni/pagamenti/aree riservate/multilingua, logo, foto professionali, testi da zero, assistenza post-pubblicazione; prezzo IVA esclusa, tempi indicativi 7–10 giorni lavorativi dai contenuti completi, preventivo scritto gratuito senza impegno).
- Nuova pagina `/sito-web-a-partire-da-200-euro/` (sitemap 19→20 URL, 19 precedenti identiche; title/H1 distinti da `/siti-web-e-commerce/`), banda promozionale homepage sotto l'hero (H1 istituzionale invariato), rimossa promessa «listino in preparazione» dalle 12 card catalogo («Preventivo gratuito su misura»), rimando landing da catalogo e FAQ costi siti web.
- Preselezione servizio irrobustita: mappa condivisa slug/alias (`src/data/servizi-contatto.js`, stessa mappa in `backend/contact-form.php`), opzione `sito-web-200-euro`, fallback pulito, test `tests/servizi-contatto.mjs` (12 catalogo + landing + alias) e casi PHP in `tests/contact-form.php`; provenienza UTM/ID lead invariata, landing registrata come pagina di atterraggio per l'offerta.
- Ricerca: vista locale con stato vuoto utile (messaggio, suggerimenti servizi popolari, CTA contatti/WhatsApp) e riprova sinonimi («menù digitali» → «menù digitale»); stessa API Core `/backend/search.php`. Guide: vista locale con foto di apertura reale e card con copertine/alt/aspect-ratio (stesse illustrazioni homepage).
- CTA hero + banda finale uniformi su siti web, sviluppo software, AI automazione, servizi, aree servite, progetti (preselezione dove applicabile, touch ≥44px, focus visibile).
- Modulo contatti accorciato e più in alto (subito dopo intro, prima di sede/guide): via indirizzo/città dalla UI (backend/coda lead compatibili con campi vuoti), email O telefono obbligatori con validazione client+server ed errori inline accessibili che preservano i valori, Reply-To solo se email presente, microcopy «preventivo gratuito e senza impegno», privacy non invalida prima dell'interazione, colonna laterale WhatsApp/telefono/email e «cosa succede dopo l'invio».
- Classificazione: contenuti/offerta/banda home = personalizzazione locale; viste locali Ricerca/Guide/PaginaServizio e mappa alias = candidati tema/Core, scheda C15 in `docs/divergenze-core-master.md`, nessuna variante permanente del tema nel repo. Nessun nuovo binario (asset esistenti riusati), nessun URL esistente cambiato, draft #11/#1 intatte.
- Verifiche: build produzione, sitemap confrontata (unica aggiunta landing), controlli DOM su home/landing/guide/ricerca/contatti/pagine servizio/catalogo, test slug Node; test PHP in CI (PHP assente in locale). Prossimo passo titolare dopo deploy: richiesta indicizzazione landing in Search Console.

## 25/12/2026 — Homepage dal mock-up approvato + nuovo logo (ramo locale, non pubblicato)
- Decisione titolare: «sostituiamolo con quello esistente. Mantieni il nuovo logo, poi lo svilupperemo meglio», con porting controllato: homepage del mock-up e nuovo logo nel repository, preservando pagine, guide/blog e URL, modulo contatti, ricerca, landing 200 € e SEO esistenti. Nessuna pubblicazione senza anteprima e ok del titolare (merge su `main` pubblica automaticamente su www.trasys.it, niente staging).
- Homepage (`src/views/Home.astro`) riscritta con le sezioni del mock-up approvato: hero «Software su misura, più veloce con l'AI. Sotto il tuo controllo.», striscia fiducia, servizi principali (software, siti/e-commerce, marketplace) e secondari (signage, VoIP, assistenza) con link/ancore reali, metodo con tab accessibili (Problema/Prototipo/In uso) e 4 step, ultime 3 guide dalla collection con link interni, chi siamo con timeline 2011/2012/Oggi e chip progetti, box contatti con modulo/email/WhatsApp. Banda promo landing 200 € preservata dopo la striscia fiducia. Title/description homepage allineati al mock-up; resto SEO invariato.
- Immagini: foto corporate esistenti `public/corporate/*.webp` (le JPG del mock-up non usate, licenza non verificata). Font Ubuntu Sans/Inter self-hosted invariati.
- Nuovo logo gradiente blu/teal/arancio con “T” bianca e wordmark TraSys in `public/brand/logo.svg` e `logo-negativo.svg` (footer), favicon dal solo mark (`favicon.svg`, `favicon-32.png`, `favicon.ico`, `apple-touch-icon.png` rigenerati), dimensioni aggiornate in `src/tps.config.ts`, decisione registrata in `brand/README.md` e `AGENTS.md`. `brand/trasys-logo-master.svg` non modificato. Immagine OG da riallineare al nuovo logo in un intervento successivo.
- Classificazione: personalizzazione locale (contenuti, stile, identità); nessuna variante tema/Core.
- Verifiche locali: `npm run build` verde (23 pagine), homepage dist con sezioni/logo presenti, nessuna dicitura «mock-up», nessun link esterno alle guide, ancore `/servizi/#…` esistenti, anteprima locale servita con risposta 200. Screenshot desktop/mobile non eseguiti (browser headless non disponibile in locale): controllo visivo da fare in anteprima col titolare.
- Stato: lavoro solo locale su ramo `feature/homepage-mockup-logo`, nessun push/PR/merge/deploy. Prossimo passo: anteprima al titolare; PR e merge solo dopo il suo ok.

## 25/12/2026 — Guide giornaliere: errore 0x800f081f Windows 11 e iOS 27.3.1 (ramo locale, non pubblicato)
- Prime 2 guide del nuovo ritmo quotidiano (2 al giorno da trend, bozze approvate dal titolare prima della pubblicazione): «Come risolvere l'errore 0x800f081f su Windows 11 – Guida passo-passo» e «Aggiornare l'iPhone a iOS 27.3.1: la guida passo-passo», in `src/content/blog/`, fonti ufficiali Microsoft/Apple verificate, punteggi editoriali 92/100 e 93/100.
- Copertine fotografiche (decisione titolare: niente SVG nelle guide, regola permanente): foto Pexels con licenza libera per uso commerciale senza attribuzione obbligatoria, scaricate e ottimizzate WebP 1125×750 in `public/corporate/articolo-errore-windows-update.webp` (kaboompics, https://www.pexels.com/photo/photo-of-a-woman-using-laptop-6028679/) e `public/corporate/articolo-aggiornamento-iphone.webp` (freestocks.org, https://www.pexels.com/photo/person-holding-iphone-x-and-ballpoint-pen-892769). Nessun marchio di terzi in evidenza.
- Stato: commit locale su ramo `editorial/guide-2026-12-25`, nessun push/PR/merge. Prossimo passo: PR e merge solo dopo ok del titolare (main pubblica automaticamente).

## 25/12/2026 — API analytics: header personalizzato X-TPS-Analytics-Key (propagazione dal master)

- Base: `main` @ `c28ce93`, branch `fix/analytics-api-custom-header`. Classificazione: Core, correzione comune già approvata e mergiata nel master `Trasys-Italy/upakk` (PR #173, merge `30f203a6`, CI verde); qui solo propagazione, nessuna variante locale permanente.
- Diagnosi (25/12/2026): chiave valida appena generata e copiata col pulsante respinta 401 su `status` sia da Muse sia da `curl.exe` del titolare. Log cPanel letti in sola lettura nella scheda del titolare: nessun errore recente, nessun pannello BitNinja/WAF/ModSecurity, richieste a `/backend/analytics-api.php?route=status` presenti nel log accessi con risposte da 61 byte ed esecuzioni ea-php84 negli stessi minuti. L'header `Authorization` non arriva a PHP su questo hosting nonostante il passthrough in `backend/.htaccess`.
- Modifica: stessa chiave accettata anche in `X-TPS-Analytics-Key`, stesso hash, rotazione, rate limit e lockout; `Bearer` invariato; header entrambi presenti devono coincidere, header malformato respinge; nessuna chiave in query string.
- File: `backend/analytics-api-core.php`, `backend/analytics-api.php`, `tests/analytics-api.php` (nuovi casi header personalizzato), `docs/analytics-readonly-api.md`, `docs/HANDOVER.md`.
- Test: non eseguiti in locale in questa sessione (PHP non disponibile nell'ambiente Muse); da verificare in CI sulla PR prima di qualsiasi merge. Merge su `main` pubblica automaticamente su www.trasys.it: solo dopo ok del titolare.
- Dopo la pubblicazione: rotazione della chiave parzialmente esposta in chat il 25/12, nuovo connettore Muse con header personalizzato, verifica live `status`/`keywords`/`gsc-summary`.

## 28/12/2026 — Upgrade mirato: social, meta homepage, copertina guida AI, Labs (candidato, non mergiato)
- Indicazione titolare: continuare lo sviluppo Trasys, ricontrollare il sito e applicare gli upgrade ritenuti necessari. Ricontrollo live 28/12 sera: homepage nuova online, sitemap 22 URL, salute SEO 94/100 (0 errori, 4 avvisi), indicizzazione 18/22 (4 URL ancora sconosciuti a Google: /aree-servite/ e 3 guide), Search Console 28 giorni al 27/12: 124 impressioni, 1 clic, posizione media 39,0. PageSpeed mobile homepage 100 (misura 24/12, precedente alla nuova homepage: da rimisurare dopo deploy).
- Intervento locale Trasys, nessun cambio tema/Core, URL e sitemap invariati: profili social ufficiali @trasys.it (Instagram e Facebook) come valori predefiniti in `src/site.ts` quando le variabili di build non sono impostate; meta description homepage accorciata da 166 a 141 caratteri (avviso salute SEO); copertina della guida automazione AI da illustrazione SVG a foto esistente `/corporate/apertura-ai-automazione.webp` in articolo, homepage, indice guide e CSS (regola permanente: niente SVG nelle guide); pagina Trasys Labs ampliata con sezione «Come lavoriamo in Labs» (era segnalata thin, 148 parole), senza fatti o numeri inventati.
- Non inclusi in questo candidato: immagine OG ancora col vecchio marchio (binario PNG da rigenerare e caricare con percorso che supporti i binari; il connettore GitHub accetta solo UTF-8), titoli lunghi di 3 guide (avvisi minori, da valutare con dati Search Console più maturi), area protetta /preview (PR master upakk #175: CI verde ma `mergeable_state: dirty` verso main aggiornato il 28/12, va aggiornata/riconciliata prima del merge).
- Verifiche: diff limitato agli 8 file dichiarati, sostituzioni verificate una a una, asset WebP già presente in `public/corporate/`. Build e CI della PR come prova; merge e pubblicazione solo dopo ok del titolare (main pubblica automaticamente su www.trasys.it). Rollback: revert della PR.

## 29/12/2026 — Pubblicazione 8 guide giornaliere 26–29/12 (ramo locale, approvato dal titolare)
- Indicazione titolare: «Approvale tutte e pubblicale» per le 8 guide in bozza del 26–29/12/2026. Ramo locale `editorial/guide-2026-12-26-29` da `origin/main` (`b745d3e`, PR #35), preparato in locale senza push/PR in questa sessione: pubblicazione effettiva al merge su `main` (deploy automatico su www.trasys.it).
- Guide inserite in `src/content/blog/` con `draft: false`, autore Redazione Trasys e `published` 29/12/2026 scaglionata 13:00–13:21 (+01:00) in ordine cronologico di bozza: stampante offline Windows 11, TeamViewer 15.85.6, patch Samsung Galaxy dicembre 2026, iPad/iPadOS dicembre 2026, macOS 27.3.1, Google Chrome 159, WhatsApp iPhone iOS 15.5, stampante che stampa a strisce. Rimossi i segnaposto `[immagine: …]` (screenshot non disponibili) da tutte e 8.
- Titoli accorciati per lo schema contenuti (max 70 caratteri, build altrimenti in errore): «Stampante che stampa a strisce: controllo ugelli e pulizia testina» (78→66, tolto «passo-passo») e «WhatsApp su iPhone richiede iOS 15.5: come aggiornare» (77→53, tolto «senza cambiare telefono», rimasto nel testo social).
- Copertine fotografiche WebP in `public/corporate/articolo-*.webp` (niente SVG, logo Trasys in sovrapposizione), licenze dai report giornalieri: stampante offline — Shixart1985, Wikimedia Commons, CC Attribution (attribuzione in didascalia); TeamViewer — Norbert Levajsics, Unsplash/Wikimedia Commons, CC0; Samsung Galaxy — Matabalt, Wikimedia Commons, CC0; iPad — Ajay Suresh, Wikimedia Commons, CC BY 2.0 (attribuzione in didascalia); macOS — kaboompics, Pexels; Chrome — EVG Kowalievska, Pexels; WhatsApp — RDNE Stock project, Pexels; stampa a strisce — George Milton, Pexels. Per la stampante offline usata `articolo-stampante-offline-windows-11.webp`, non la copertina alternativa in attesa di scelta.
- Verifiche locali: build di produzione verde (`PUBLIC_DEPLOY_ENV=production PUBLIC_SITE_URL=https://www.trasys.it npm run build`, 33 pagine), le 8 pagine `/guide/<slug>/` presenti in `dist`, indice `/guide/` e sitemap aggiornati (30 URL, +8), copertine presenti in pagina e in `dist/corporate/`, link interni citati esistenti (`/contatti/#modulo`, `/servizi/`, guide Wi-Fi/memoria smartphone/iPhone), nessun segnaposto residuo. Classificazione: contenuti locali Trasys, nessun cambio tema/Core.

## 30/12/2026 — Propagazione area protetta /preview dal Core (PR master #175, merge 6e8c06e2)
- Indicazione titolare: merge e propagazione autorizzati 28/12, confermati 30/12. Bozze nella sezione Post editor, auto-approvazione ON di default, canali Facebook/Instagram/newsletter ON di default, pagina Post amministratore/editor. Interruttori Impostazioni Post: issue master upakk#180 separata.
- File dal master: public/preview, review-api/core/view, content-review, test, docs; integrazioni minime rbac/index(cookie path /)/operational-auth/view/release-package (unico PHP in dist: preview).
- Import guide esistenti: backend/tools/review-import-guides.php + manifest 18 guide (16 pubblicate con ack, nessuna redistribuzione; 2 bozze 30/12 pending).
- Newsletter: plugin newsletter non presente in Trasys (tps/plugins senza newsletter); attivazione da fare con plugin Core, nessuna lista inventata.

## 30/12/2026 — Allineamento al master: post dall'editor, bozze di Muse, newsletter (master editor)
- Richiesta del titolare: sistemare il sistema dei post di Trasys allineandolo al Core del master, compresa la newsletter. Base `main` @ `140747a` (PR #37), branch `allinea/post-editor-newsletter`.
- **Bozze**: la PR #37 non rendeva usabile la sezione (azioni Approva/Richiedi modifiche/Impostazioni escluse dalle azioni ammesse e passate a `staffManage`, sezione senza dati). Corretto `backend/operational-auth.php` come nel master; copiati dal master `content-review.php`, `review-api-core.php`, `review-view.php`, test e guida (interruttori di PR master #182: auto-approvazione default attiva, avviso diretto a Muse default spento). Nuovo test `tests/review-wiring.php`.
- **Post dal database**: `deploy.yml` con job `contenuti` (sync Markdown → database, export, build da export) e controlli HTML identico / nessuna pagina persa; nuovo workflow `contenuti-pubblica.yml` (richieste del pannello ogni 10 minuti). Script dal master: `content-export-md.mjs`, `content-from-server.sh` (percorsi Trasys), `content-removed.mjs`, `html-identity.mjs`, `pages-kept.mjs`. Prova locale: build da Markdown e da export **identiche** (117 file).
- Tolti `backend/tools/review-import-guides.php` e `guides-import.json` (copia manuale delle guide, sostituita dalla sincronizzazione).
- **Newsletter**: plugin `tps-newsletter-social` 0.2.1 dal master, adattatore `public/api/newsletter.php`, pagina `/newsletter/`, link nel footer, sezione privacy; invio automatico di ogni nuova guida dopo 2 ore. Prova locale: 16 guide registrate al primo giro, una guida nuova genera la campagna "Nuova guida: …". `release-package.sh` ammette `api/newsletter.php`.
- Social affidati a Muse tramite l'iscrizione alla newsletter (decisione del titolare). Guida: `docs/POST-E-NEWSLETTER.md`.

## 31/12/2026 — Iscrizione alla newsletter in homepage e Magazine (PR #39)
- Segnalazione del titolare: plugin newsletter attivato, ma la mailing list non si vede sul sito.
- Causa: live `api/newsletter.php?action=status` risponde `enabled:true` e il modulo compare su `/newsletter/`; homepage e Magazine sono viste locali (`src/views/`) che, a differenza della `Landing` del tema, non includevano il modulo. L'unico accesso era il link nel footer.
- Modifica (personalizzazione locale, nessun cambio a tema, Core o plugin): `src/components/NewsletterBox.astro`, che usa `NewsletterForm` del tema, in homepage dopo le guide e in fondo a `/guide/`; con il plugin spento resta nascosto. Testo corretto: "Al massimo un paio di volte al mese" non corrispondeva all'invio automatico a ogni nuova guida.
- Per il master: riquadro in fondo agli articoli (`views/Post.astro` del tema), così arriva a tutti i siti TPS.

## 31/12/2026 — Magazine/guide: doppie foto e copertine card (correzione CSS locale)
- Rimossi da `src/styles/theme.css` i `::before` globali che duplicavano la foto hero (`apertura-guide.webp`) e le copertine delle 6 card vecchie già rese come `<img>` da `src/views/Blog.astro`, e gli override `padding:22px !important` sulle card.
- `Blog.astro`: copertina di ogni card ricavata dalla prima immagine del corpo della guida (fallback blocchi foto / mappa storica), così anche le guide nuove 25–29/12 e le future mostrano la copertina fotografica; titolo card con `overflow-wrap:anywhere` (caso errore 0x800f081f).
- Indicazione titolare 01/01/2027: voce topmenu «Magazine» sostituita con «Guide» (`chrome.nav.blog` in `src/i18n/locales/it.json`); menu condiviso, quindi etichetta aggiornata su tutte le pagine, URL invariato.

## 2026-12-31 — Claude (master editor) — Allineamento al master: SEO Manager 0.7.0 con Google Analytics 4

- Base `main` @ `f09d93c`, branch `claude/project-thread-1tgm2g`. Segnalazione upakk #183, PR master #184. Richiesta del titolare: aggiornare il master e tutti i siti TPS.
- Copiati dal master senza modifiche: `tps/plugins/tps-seo-manager` (0.6.2 locale → 0.7.0), `backend/analytics-api-core.php`, `backend/analytics-api.php`, `backend/seo-oauth-return.php`, `public/api/ga4.php`, `tests/ga4-tag.php`.
- Locali: `backend/site.php` (`langs`), caricamento dello script GA4 in `public/tps-avviso.js`, evento `tps:lead` in `src/views/Contatti.astro`, informativa privacy, `scripts/release-package.sh`, `tests/analytics-api.php`.
- La misurazione è spenta alla pubblicazione: nessun cookie nuovo finché il titolare non la attiva.
- Prossimo passo: ok del titolare, merge, collegamento della proprietà GA4.

## 2027-01-01 — Claude (master editor) — Articoli da /guide/ a /blog/ con redirect 301

- Base `main` @ `675552f`, branch `claude/project-thread-tawhbt`. Richiesta del titolare: directory comune `/blog/` per tutti i siti TPS, redirect per i motori di ricerca.
- `src/i18n/config.ts`: elenco in `/blog/`, articoli in `/blog/<slug>/`. L'etichetta «Magazine e guide» non cambia. Collegamenti interni aggiornati in 11 articoli.
- `backend/tools/canonical-host.php` e `public/.htaccess`: 301 da `/guide/` e `/guide/<slug>/`, in un solo passaggio anche senza www o senza barra finale. Il deploy li scrive nel `.htaccess` del server e poi li verifica (`deploy.yml`).
- Newsletter: sezione `blog` e `moved` da `guide`, così gli iscritti non ricevono di nuovo gli articoli già noti. Plugin 0.2.2 e `content-review.php` copiati dal master (PR con lo stesso nome di ramo).
- Prove: 34 pagine prima e dopo, stessi contenuti con il solo cambio di directory; sitemap coerente; redirect provati con Apache in locale; test PHP verdi. Live non ancora provato.

## 2027-01-01 — Claude (master editor) — SEO Manager 0.7.1 dal master

- Base `main` @ `5b54372`, branch `claude/project-thread-1tgm2g`. Allineamento alla PR #188 di `Trasys-Italy/upakk`.
- `tps/plugins/tps-seo-manager` copiato dal master, identico: nessuna tabella creata dentro una transazione aperta (su MySQL la chiuderebbe a metà).
- `backend/content/content-store.php`: se una transazione viene chiusa a metà, l'errore lo dice chiaramente. L'operazione `track` delle richieste all'editor resta solo nel master.
- Prove: test PHP e build in locale. Nessuna pagina modificata.

## 01/01/2027 — Copertine degli articoli di Muse e collegamenti a /guide/
- Causa nel Core, corretta nel master: la copertina delle bozze finiva in fondo all'articolo e il testo poteva citare file inesistenti. Qui: file `backend/content/` identici al master (compresa l'operazione `track`, che senza il collegamento al SEO Manager viene saltata e segnalata), nuovo test `tests/content-body.php`, `moved_sections` in `backend/site.php`.
- Prove: test PHP verdi; build dal database simulato con un articolo rotto: copertina in cima e nella card, link corretto. Non provato sul database di produzione.

## 01/01/2027 — Voce «Blog» nel menu e nel footer
- Richiesta del titolare. Solo `src/i18n/locales/it.json`: etichette di navigazione. Indirizzi, titolo e H1 di `/blog/` invariati. Controllato in locale su computer e telefono.

## 01/01/2027 — Foto 0.2.0 dal master: misure degli SVG
- Base `main` @ `c5172e1`, branch `claude/project-thread-84bc0c`. Dopo la correzione automatica restavano 11 «Foto senza width e height» (5 articoli, 6 in `/servizi/`): sono SVG con il solo `viewBox`, che PHP non misura.
- `tps/plugins/tps-image-optimizer` copiato dal master, identico; non ci sono più modifiche locali. CI: estensioni `gd` e `pdo_sqlite`, così il test del plugin gira davvero invece di essere saltato.
- Prove sulle pagine compilate in locale: 55 correzioni, nessuna segnalazione residua (prima 11); misura mostrata delle foto SVG identica su computer e telefono in `/servizi/` e in un articolo. Non provato sul server.

## 01/01/2027 — AntiSpam 1.1.0 dal master
- Base: ramo `claude/project-thread-84bc0c` @ `ec554b7` (Foto 0.2.0), branch `claude/project-thread-ft25je`. Richieste del titolare: link a Cloudflare, un solo salvataggio per chiavi e servizi, registro chiuso all'apertura.
- Copiati identici dal master: `tps/plugins/tps-security`, `backend/tps-security-v1.js`, `backend/security/tps-security.php`, `backend/dashboard-v020.css`, `backend/webcore-ui-v100.css`, `tests/tps-security-panel.php`. Stesse modifiche del master in `backend/index.php`, `backend/rbac-core.php`, `backend/dashboard-view.php`. Non provato sul server né con chiavi vere.

## 01/01/2027 — Modulo contatti collegato a Cloudflare
- Base `main` @ `50f437c`, branch `claude/project-thread-ft25je`. `backend/contact-form.php` verifica Turnstile (servizio `contact`) prima dell'invio e dà la site key con `?action=antispam`; `src/views/Contatti.astro` carica il controllo quando si inizia a compilare e, se non funziona, mostra i contatti diretti con il testo già scritto nell'email.
- Spento nel pannello = modulo come prima. TPS Security 1.2.0 dal master e `antispam_services` in `backend/site.php`: «Invii email da moduli» non si può accendere, perché nessun modulo lo usa.
- Privacy: nuova sezione su Cloudflare Turnstile, che vale anche per la newsletter. Non provato sul server né con chiavi vere.

## 01/01/2027 — Newsletter 0.3.0 e tema 0.6.3 dal master
- Base: ramo `claude/project-thread-ft25je` @ `dead04d` (AntiSpam 1.1.0), branch `claude/project-thread-eug3sl`. Richiesta del titolare: iscritti visibili, reinvio della conferma, cancellazione dal pannello e dal sito.
- `tps/plugins/tps-newsletter-social` identico al master; tema 0.6.3 in `vendor/tps/` (impronta aggiornata in `ci.yml` e `deploy.yml`); tolto `faviconOverlay` da `astro.config.mjs`, come previsto con il tema 0.6.2. Locali: testi in `src/i18n/locales/it.json`, adattatore `public/api/newsletter.php` (cancellazione possibile anche con il plugin spento).
- Prove: build, test PHP, percorso completo nel browser in locale con posta simulata. Non provato sul server né con Turnstile acceso.
- Iscrizioni mai confermate eliminate dopo 30 giorni dal giro orario; informativa precisata con il termine.

## 01/01/2027 — Riquadro newsletter in fondo agli articoli, dal master
- Queste modifiche e quelle della PR #48 erano state inviate su `main` per errore e senza approvazione (`aad18df`). Pubblicazione annullata prima del server; `main` riportato al contenuto di `50f437c` con `80c8030`, per scelta del titolare.
- Base: `main` @ `80c8030`, branch `claude/project-thread-xnxq0q`, PR #50. Segnalazione upakk#199.
- Tema 0.6.4 in `vendor/tps/` (impronta in `ci.yml` e `deploy.yml`), `tps-seo-manager` 0.8.1 identico al master, testo del titolare in `newsletter.article`, informativa privacy (memoria «già iscritto», evento di iscrizione).
- Prove in locale: 16 articoli su 16 con un solo modulo, test PHP; iscrizione, conferma, cancellazione, consenso GA4 accettato e rifiutato a 1280 e 390 px con posta simulata. Non provato sul server né con Turnstile acceso.

## 01/01/2027 — Link interni a /aree-servite/
- Base `main` @ `80c8030`, ramo `claude/project-thread-xj3vbk`. Riprende la parte locale della PR #48, annullata su `main`.
- `/aree-servite/` era già collegata dal footer di ogni pagina e dal testo di Servizi, Servizi offerti, Contatti e delle tre pagine servizio. Aggiunto il link nel testo di homepage, Chi siamo e landing 200 €.
- Prove: build di produzione in locale.

## 02/01/2027 — Articoli online subito, senza aspettare GitHub
- Base `main` @ `f9c5d37`, ramo `claude/project-thread-8h8ru4`. Segnalazione upakk #204: i due articoli approvati alle 07:42 erano ancora 404; messi online avviando a mano `contenuti-pubblica.yml`.
- Dal master: `backend/content/`, `scripts/content-pages-check.php`, tema 0.6.5. Locale: viste Home e Blog in modo modello, copertine in `src/tps.config.ts`, `core_pages`, passi di `deploy.yml` e `ci.yml`.
- Unico cambio visibile: le card degli articoli recenti in home hanno la copertina, come nell'indice.
- Prove in locale: 16 articoli, indice, home e sitemap identici ad Astro; bozza di prova inviata con l'API e auto-approvata, online in meno di un secondo e identica alla build; bozza con un blocco di codice lasciata a GitHub senza collegamenti rotti. Non provato sul server.

## 02/01/2027 — Redirect dal Core, e-commerce Bergamo e articolo PMI
- Base `main` @ `9bc0b03`, ramo `claude/project-thread-ln9q5i`. Segnalazioni upakk #206, #207, #208.
- #206: i 301 rispondevano già online (provati su tre indirizzi). `backend/tools/canonical-host.php` prende la regola dal Core (`content-publish.php` identico al master); blocco nel `.htaccess` invariato.
- #207: quattro domande e un invito al contatto in `/siti-web-e-commerce/`; link descrittivi da homepage, `/aree-servite/`, articolo PMI e articolo sul sito istituzionale. Titolo, H1 e indirizzo invariati: contengono già «e-commerce a Bergamo».
- #208: sezioni «Come digitalizzare una PMI, in breve» e «Gestionale online per PMI»; link da `/ai-automazione/` e `/servizi/`, e verso `/contatti/`. Titolo e descrizione invariati.
- Prove in locale: test PHP, build, 16 articoli del Core identici ad Astro, cambiano solo 7 pagine, controllo a 1200 e 390 px. Non provato sul server.

## 02/01/2027 — Parole chiave dal pannello tecnico e operazione `track`
- Base `main` @ `9bc0b03`, ramo `claude/project-thread-fbv8xs`. Segnalazione upakk #209.
- Dal master: SEO Manager 0.8.2 (modulo «Aggiungi parole chiave» anche nel pannello tecnico) e ritorno alla stessa scheda in `backend/index.php`.
- `backend/tools/content-run.php` riallineato al master: qui mancava il collegamento al SEO Manager e ogni `track` risultava «saltata».
- Prove in locale: test PHP; con MariaDB, `apply` con le 34 parole della segnalazione (34 aggiunte, 0 alla ripetizione) e modulo via HTTP. Non provato sul server.
