# AGENTS.md — regole per tutte le chat e i provider AI che lavorano sul sito Trasys

## 0. Ruolo nella piattaforma TPS
- `edomea/trasys` è un **Template TPS derivato** (Developer Contributor). Il **Developer Master** è `edomea/upakk`: lì stanno TPS Core, tema `@edomea/tps-theme` e plugin ufficiali.
- Le regole comuni sono in `edomea/upakk` → `docs/tps/TPS-CORE-SHARED-DEVELOPMENT-RULES.md` e `AGENTS.md`: leggerle prima di toccare tema, Core o plugin.
- **Nessuna variante permanente** del tema o del Core in questo repository. Una correzione comune si propone nel master (PR su `edomea/upakk`) e torna qui con una nuova versione del pacchetto o release.
- Classificare ogni richiesta: Core / plugin esistente / nuovo plugin / personalizzazione locale. Contenuti, stile, testi e configurazione Trasys sono personalizzazione locale e restano qui.

## 1. Cosa si cambia qui
- Stile: `src/styles/tokens.css` (si cambiano i valori, non i nomi), `src/styles/theme.css`, `public/`.
- Identità e menu: `src/site.ts`, `src/tps.config.ts`.
- Contenuti: `src/i18n/locales/*.json`, `src/content/`, `src/data/foto.json`.
- Pagine particolari: `src/views/` usando layout e componenti del tema.

## 2. Contenuti e tono (decisioni del titolare)
- Nome: **Trasys** ("la nuova Trasys"), nessun nickname. Azienda italiana fondata nel 2011, oltre 15 anni di esperienza. Claim: *Soluzioni personalizzate per il tuo futuro digitale*. Posizionamento: partner tecnologico per le PMI. Motto del marchio: *Advanced Digital Services · AI Assisted* (senza "dal 2011").
- Recapito commerciale pubblico: **+39 351 000 9000**, telefono e WhatsApp.
- Titolare del sito: **Trasys S.r.l.**, Via San Sisto 34, 24126 Bergamo.
- Non citare l'automotive. Follow My Audit solo come "sviluppo di una piattaforma per quality audit e mystery shopping".
- I lavori di digital signage arriveranno più avanti su una pagina dedicata.

## 3. Lavoro
- Cooperazione multi-provider AI coordinata dal titolare: interventi su branch dedicati, verifica dello stato del repository prima di modificare, nessun merge o deploy senza via libera del titolare.
- Codice sempre nel repository (branch + PR), mai consegnato come file in chat. `main` è il ramo principale.
- Test non eseguito = non verificato. Non inventare risultati, commit o deploy.
- Nessun segreto, credenziale, nome utente cPanel o percorso dell'hosting nel codice.
- Dopo ogni intervento: voce in `docs/DEVELOPMENT-LOG.md` (append-only) e aggiornamento di `docs/HANDOVER.md` con il prossimo punto di ripartenza.
