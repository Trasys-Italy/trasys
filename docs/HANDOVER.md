# HANDOVER — sito Trasys

## Stato (17/12/2026)
- Repository creato: `edomea/trasys` (privato), ramo `main`.
- Scheletro copiato da `edomea/upakk` → `tps/themes/tps-starter/` al commit `1776d07073c5271ea8a439d9e30ad7f4a17e2cbb`, tema `@edomea/tps-theme` 0.6.1 come release del master in `vendor/tps/` (la 0.6.x non è su GitHub Packages).
- Identità Trasys in `src/site.ts`; testi provvisori ("Sito in preparazione") in IT ed EN; contenuti di esempio del progetto di partenza rimossi.
- Logo, favicon, immagine di condivisione e colori sono ancora i segnaposto del progetto di partenza.
- Nessun TPS Core PHP, nessun deploy, nessun dominio configurato.

## Da decidere con il titolare
1. Pagine e menu (es. Home, Chi siamo / storia, Servizi, Progetti, Contatti; più avanti Digital signage).
2. Marchio e palette: FATTO (17/12/2026), vedi `brand/` e `src/styles/tokens.css`.
3. Email (info@trasys.it) e P.IVA (IT07255860962): FATTO.
4. Hosting cPanel: secrets e variabili da inserire (guida in `docs/github-secrets-cpanel.md`); decidere se serve il TPS Core (pannello, editor, newsletter).

## Prossimo punto di ripartenza
Concordare struttura pagine e marchio, poi sviluppare le pagine in un branch dedicato con PR.
