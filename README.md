# Trasys

Sito web di **Trasys S.r.l.** (Trade System), Via San Sisto 34, 24126 Bergamo. Azienda italiana fondata nel 2011: partner tecnologico per le PMI. *Soluzioni personalizzate per il tuo futuro digitale.*

Costruito sulla piattaforma **TPS** (Trasys Platform/Web Core). Questo repository è un progetto derivato dal progetto di partenza `tps/themes/tps-starter` del **Developer Master** [`edomea/upakk`](https://github.com/edomea/upakk): pagine, SEO, lingue, menu, piè di pagina, newsletter, avviso cookie e sitemap stanno nel tema `@edomea/tps-theme`; qui ci sono solo stile, identità e contenuti.

| Parte | Tecnologia | Dove |
|---|---|---|
| Frontend, SEO, lingue (IT, EN) | Astro 5 statico + `@edomea/tps-theme` 0.6.1 (release in `vendor/tps/`) | `src/` |
| Stile (design token) | CSS | `src/styles/tokens.css`, `src/styles/theme.css` |
| Identità, menu, piè di pagina | TS (solo dati) | `src/site.ts`, `src/tps.config.ts` |
| Testi delle pagine | JSON per lingua | `src/i18n/locales/*.json` |
| Racconti e pagine libere | Markdown (contratto TPS Content Editor) | `src/content/` |
| Logo, favicon, immagine di condivisione | file statici | `public/` (asset del marchio) |

Il **TPS Core** PHP (pannello, editor, login MFA, backup, plugin) è incluso come copia identificabile dal master (con plugin Security e SEO Manager) (vedi `docs/HANDOVER.md`).

## Sviluppo

```sh
npm install
npm run dev     # http://localhost:4321
npm run build   # build statica in dist/
```

## Regole

- Regole per chat e agenti AI: [AGENTS.md](AGENTS.md).
- Nessun segreto, credenziale o percorso dell'hosting nel codice (la CI lo verifica).
