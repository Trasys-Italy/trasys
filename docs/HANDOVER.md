# HANDOVER — sito Trasys

## Stato (17/12/2026)
- Repository creato: `edomea/trasys` (privato), ramo `main`.
- Scheletro copiato da `edomea/upakk` → `tps/themes/tps-starter/` al commit `1776d07073c5271ea8a439d9e30ad7f4a17e2cbb`, tema `@edomea/tps-theme` ^0.6.0.
- Identità Trasys in `src/site.ts`; testi provvisori ("Sito in preparazione") in IT ed EN; contenuti di esempio del progetto di partenza rimossi.
- Logo, favicon, immagine di condivisione e colori sono ancora i segnaposto del progetto di partenza.
- Nessun TPS Core PHP, nessun deploy, nessun dominio configurato.

## Da decidere con il titolare
1. Pagine e menu (es. Home, Chi siamo / storia, Servizi, Progetti, Contatti; più avanti Digital signage).
2. Marchio e palette (logo Trasys, colori in `src/styles/tokens.css`).
3. Email di contatto e partita IVA.
4. Dominio e hosting (staging / produzione) e se serve il TPS Core (pannello, editor, newsletter).
5. Accesso del pacchetto `@edomea/tps-theme` a questo repository per la CI (Package settings → Manage Actions access).

## Prossimo punto di ripartenza
Concordare struttura pagine e marchio, poi sviluppare le pagine in un branch dedicato con PR.
