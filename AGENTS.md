# AGENTS.md — regole per tutte le chat e i provider AI che lavorano sul sito Trasys

## 0. Ruolo nella piattaforma TPS
- `Trasys-Italy/trasys` è un **Template TPS derivato** (Developer Contributor). Il **Developer Master** è `Trasys-Italy/upakk`: lì stanno TPS Core, tema `@edomea/tps-theme` e plugin ufficiali.
- Le regole comuni sono in `Trasys-Italy/upakk` → `docs/tps/TPS-CORE-SHARED-DEVELOPMENT-RULES.md` e `AGENTS.md`: leggerle prima di toccare tema, Core o plugin.
- **Nessuna variante permanente** del tema o del Core in questo repository. Una correzione comune si propone nel master (PR su `Trasys-Italy/upakk`) e torna qui con una nuova versione del pacchetto o release.
- **Master editor (regola del titolare, 30/12/2026):** il master e l'allineamento di questo sito li cura **solo il master editor** (Claude, progetto UPAKK). Gli altri provider (Muse, altre AI, altre chat) non modificano il codice: lasciano una **segnalazione** nel master (`Trasys-Italy/upakk` → Issues → New issue → Segnalazione). Dettagli: `docs/tps/MASTER-EDITOR.md` del master.
- **Post e social (30/12/2026):** i post (guide) stanno nel database dell'editor del Core (sezione Post del pannello); il sito si costruisce da lì. Le bozze di Muse si pubblicano con l'auto-approvazione (default attiva). I social li fa Muse tramite l'iscrizione alla newsletter. Vedi `docs/POST-E-NEWSLETTER.md`.
- **Ruoli e regole comuni**: chi fa cosa (Antonio, Claude, Muse) è nel master, `docs/tps/RUOLI-E-REGOLE.md`. Gli articoli stanno in **`/blog/<slug>/`** (prima `/guide/`): i redirect 301 in `backend/tools/canonical-host.php` sono permanenti e non si tolgono.
- Classificare ogni richiesta: Core / plugin esistente / nuovo plugin / personalizzazione locale. Contenuti, stile, testi e configurazione Trasys sono personalizzazione locale e restano qui.

## 1. Cosa si cambia qui
- Stile: `src/styles/tokens.css` (si cambiano i valori, non i nomi), `src/styles/theme.css`, `public/`.
- Identità e menu: `src/site.ts`, `src/tps.config.ts`.
- Contenuti: `src/i18n/locales/*.json`, `src/content/`, `src/data/foto.json`.
- Pagine particolari: `src/views/` usando layout e componenti del tema.

## 2. Contenuti e tono (decisioni del titolare)
- Nome: **Trasys** ("la nuova Trasys"), nessun nickname. Azienda italiana fondata nel 2011, oltre 15 anni di esperienza. Claim istituzionale: **Soluzioni personalizzate per il tuo futuro digitale.** Posizionamento: **Il partner tecnologico per le PMI.** Trasys.it è il sito istituzionale di Trasys S.r.l.; layout Bright Corporate (bianco, immagini colorate, sfumature luminose, pulsanti arrotondati, footer nero). Motto del marchio: *Advanced Digital Services · AI Assisted* (senza "dal 2011").
- Titolare del sito: **Trasys S.r.l.**, Via San Sisto 34, 24126 Bergamo.
- Non citare l'automotive. Follow My Audit solo come "sviluppo di una piattaforma per quality audit e mystery shopping".
- I lavori di digital signage arriveranno più avanti su una pagina dedicata.
- Nuovo logo e homepage (decisione del titolare, 25/12/2026): logo gradiente blu/teal/arancio con “T” bianca e wordmark TraSys (dettagli in `brand/README.md`); homepage dal mock-up approvato dal titolare, con porting controllato nel repository preservando pagine, guide, URL, modulo contatti e SEO esistenti. Il file `brand/trasys-logo-master.svg` resta l'originale precedente, non modificare.

## 3. Lavoro
- Codice sempre nel repository (branch + PR), mai consegnato come file in chat. `main` è il ramo principale.
- Test non eseguito = non verificato. Non inventare risultati, commit o deploy.
- Nessun segreto, credenziale, nome utente cPanel o percorso dell'hosting nel codice.
- Dopo ogni intervento: voce in `docs/DEVELOPMENT-LOG.md` (append-only) e aggiornamento di `docs/HANDOVER.md` con il prossimo punto di ripartenza.
