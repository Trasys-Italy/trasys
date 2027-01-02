# Post, bozze di Muse e newsletter su www.trasys.it (30/12/2026)

Allineamento al master `Trasys-Italy/upakk` fatto dal master editor (Claude, progetto UPAKK). Fonti nel master: PR #175 e #182 (bozze e interruttori), pipeline dei contenuti di uPakk, plugin `tps-newsletter-social` 0.2.1.

## Come viaggia una guida
1. **Muse deposita la bozza** con l'API `POST /backend/review-api.php?route=draft` (chiave del pannello, header `X-TPS-Review-Key`). La bozza entra nel database dell'editor e compare nella **sezione Post** del pannello (editor e amministratori).
2. **Auto-approvazione** (pannello → Bozze da approvare → Impostazioni, **attiva di default**): la bozza si pubblica subito e il titolare riceve un avviso. Spenta, la bozza attende **Approva** in `/preview` (comanda sempre l'interruttore, non il payload).
3. **Pubblicazione immediata** (02/01/2027): all'approvazione, o al salvataggio nella sezione Post, il TPS Core scrive subito la pagina dell'articolo, l'indice `/blog/`, la home e la sitemap. Non serve GitHub.
   - Passano ancora da GitHub le **Pagine** e gli articoli con costrutti che il Core non rende come Astro (blocchi di codice, note, indirizzi scritti senza collegamento…): il pannello scrive `~/trasys-private/production/content/publish-request.json` e il workflow **Contenuti - pubblicazione dal pannello** avvia **Pubblica sito (cPanel)**. È programmato ogni 10 minuti, ma GitHub lo esegue anche con ore di ritardo: per fare prima, GitHub → Actions → quel workflow → **Run workflow**.
   - Spegnere la pubblicazione immediata: togliere `core_pages` da `backend/content-schemas/types.json`.
4. **Build dal database** (a ogni pubblicazione via GitHub): il job `contenuti` sincronizza i Markdown del repository nel database (ponte, `content-run.php sync`), scarica l'export e il sito si costruisce da lì. Controlli: senza modifiche dell'editor il sito dal database deve essere **identico** a quello dai Markdown; con modifiche, **nessuna pagina indicizzata può sparire**. Archivio non pronto sul server → si pubblica dai Markdown con avviso.
5. **Newsletter automatica**: ogni ora il cron del Core passa la sitemap; una guida nuova (`/blog/…`, pagina `article`) crea l'email "Nuova guida: …", inviata **2 ore** dopo (dal pannello si può fermare o inviare subito). Al primo giro le guide già online vengono solo registrate, senza email.
6. **Social**: li fa **Muse tramite l'iscrizione alla newsletter**: Muse si iscrive come un lettore, riceve l'email di ogni nuova guida e la distribuisce su Facebook e Instagram. L'avviso diretto a Muse a ogni approvazione è spento di default (interruttore nel pannello).

## Newsletter: dove sta
- Plugin `tps/plugins/tps-newsletter-social` (copiato dal master, 0.2.1), adattatore `public/api/newsletter.php` (solo la configurazione di Trasys: mittente info@trasys.it, testi, consenso 2026-12-30, invio automatico delle guide).
- Pagina `/newsletter/` (modulo con doppio consenso, visibile solo con il plugin acceso), link nel footer, sezione Newsletter nella privacy.
- Dati in `~/trasys-private/production/newsletter.sqlite`, fuori dal web.

## Da fare dopo la pubblicazione (titolare)
1. Pannello tecnico → **Plugin** → **TPS Newsletter e Social** → Attiva (poi "Aggiorna database" se richiesto).
2. Pannello operativo → **Bozze da approvare**: generare la chiave API e darla a Muse in modo sicuro (mai in chat); controllare gli interruttori (auto-approvazione attiva, avviso diretto spento).
3. **Iscrivere Muse** alla newsletter da `https://www.trasys.it/newsletter/` con il suo indirizzo e confermare dal link ricevuto.
4. Le 2 bozze del 30/12 (`chiamate-bluetooth-windows-11-non-funzionano`, `aggiornare-chromebook-chromeos-dicembre-2026`) non sono nel repository: Muse le ri-deposita e, con l'auto-approvazione, escono subito.

## Cosa è stato tolto
- `backend/tools/review-import-guides.php` e `backend/content-schemas/guides-import.json` (PR #37): una copia manuale delle guide da lanciare a mano sul server. Le guide entrano nel database con la sincronizzazione automatica del deploy, senza doppioni.
