# Post, bozze di Muse e newsletter su www.trasys.it (30/12/2026)

Allineamento al master `Trasys-Italy/upakk` fatto dal master editor (Claude, progetto UPAKK). Fonti nel master: PR #175 e #182 (bozze e interruttori), pipeline dei contenuti di uPakk, plugin `tps-newsletter-social` 0.2.1.

## Come viaggia una guida
1. **Muse deposita la bozza** con l'API `POST /backend/review-api.php?route=draft` (chiave del pannello, header `X-TPS-Review-Key`). La bozza entra nel database dell'editor e compare nella **sezione Post** del pannello (editor e amministratori).
2. **Auto-approvazione** (pannello → Bozze da approvare → Impostazioni, **attiva di default**): la bozza si pubblica subito e il titolare riceve un avviso. Spenta, la bozza attende **Approva** in `/preview` (comanda sempre l'interruttore, non il payload).
3. **Pubblicazione del sito**: l'approvazione (o un salvataggio nella sezione Post) scrive `~/trasys-private/production/content/publish-request.json`. Il workflow **Contenuti - pubblicazione dal pannello** lo legge ogni 10 minuti e avvia **Pubblica sito (cPanel)**.
4. **Build dal database**: il job `contenuti` sincronizza i Markdown del repository nel database (ponte, `content-run.php sync`), scarica l'export e il sito si costruisce da lì. Controlli: senza modifiche dell'editor il sito dal database deve essere **identico** a quello dai Markdown; con modifiche, **nessuna pagina indicizzata può sparire**. Archivio non pronto sul server → si pubblica dai Markdown con avviso.
5. **Newsletter automatica**: ogni ora il cron del Core passa la sitemap; una guida nuova (`/guide/…`, pagina `article`) crea l'email "Nuova guida: …", inviata **2 ore** dopo (dal pannello si può fermare o inviare subito). Al primo giro le guide già online vengono solo registrate, senza email.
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
