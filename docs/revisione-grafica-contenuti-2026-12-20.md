# Revisione grafica e contenuti — trasys.it (20/12/2026)

Obiettivo: migliorare grafica e contenuti **senza perdere l'indice delle pagine**.
Stato analizzato: `main` dopo PR #12 (redirect host canonico) e PR #13 (footer due colonne).
Base di confronto: build di produzione, **17 URL in sitemap, 20 pagine generate**.

## Regole per non perdere l'indice (valgono per ogni intervento)

1. Nessun cambio di URL/slug. Se un domani servisse, redirect 301 permanente e aggiornamento sitemap.
2. Titoli e H1: si possono rifinire, ma mantenendo le parole chiave attuali; mai riscriverli da zero in blocco.
3. A ogni PR: confronto sitemap prima/dopo (deve restare identica, salvo aggiunte deliberate) e verifica LIVE dopo il deploy.
4. I contenuti si **ampliano** sulle pagine esistenti prima di crearne di nuove: le pagine sottili sono il rischio SEO maggiore, non la grafica.
5. Link interni nuovi solo verso pagine esistenti, con testi ancora descrittivi.

## Fotografia attuale

| Pagina | Parole | Immagini | Link interni | Note |
|---|---:|---:|---:|---|
| `/` Home | 516 | 7 (6 alt vuoti) | 15 | Servizi 4–6 puntano tutti a `/servizi/` |
| `/chi-siamo/` | 262 | 1 | 2 | Foto consulting riusata 5 volte nel sito |
| `/servizi/` | 210 | 7 (6 alt vuoti) | 4 | Hero e prima card stessa foto |
| `/siti-web-e-commerce/` | 105 | 0 | 2 | Pagina sottile, senza immagine né stile card |
| `/sviluppo-software/` | 124 | 0 | 1 | Pagina sottile, senza immagine né stile card |
| `/ai-automazione/` | 98 | 0 | 2 | Pagina più sottile del sito |
| `/progetti/` | 134 | 1 | 1 | Solo elenco testuale, niente screenshot/loghi |
| `/trasys-labs/` | 143 | 1 | 1 | OK come pagina laboratorio |
| `/contatti/` | 62 | 1 | 1 | Niente form, mappa, orari |
| `/guide/` | 189 | 0 | 6 | Copertine solo per 3 guide su 6 |
| Guide B2B (3) | 161–207 | 0 | 1–2 | Corte rispetto alle guide consumer (423–466) |
| Guide consumer (3) | 423–466 | 0 | 1–2 | Buone, ma fuori posizionamento PMI |
| `/privacy/` | 276 | 0 | 0 | Regolare |
| `/crediti-foto/`, `/cerca/` | — | 0 | 0 | Fuori sitemap, corretto così |

## Problemi principali

### Grafica / coerenza
- Le 3 pagine di dettaglio servizio (`siti-web-e-commerce`, `sviluppo-software`, `ai-automazione`) non hanno immagine di apertura né lo stile Bright Corporate delle altre pagine interne: sembrano pagine di un altro sito.
- Solo 6 foto stock per tutto il sito, riusate: `consulting.webp` 5 volte, `web.webp` 4, `ai.webp` 3. In `/servizi/` la stessa foto è hero e prima card.
- Home: i progetti sono riquadri con gradiente e nome, senza loghi o screenshot; le card articolo non hanno copertina.
- Indice guide: copertina CSS solo per le 3 guide consumer; le 3 guide B2B nuove ne sono senza.
- Alt vuoti sulle immagini card di Home e Servizi (6+6): sono link, serve testo alternativo o aria-label coerente.

### Contenuti
- Pagine servizio di dettaglio sotto le 130 parole: troppo poco per posizionarsi e per convincere un cliente PMI. Mancano: per chi è, cosa include, come si lavora, esempi/progetti collegati, domande frequenti, CTA.
- `/progetti/`: descrizioni di una riga; Fotovoltaico Pro descritto come "sito vetrina" (oggi è una piattaforma B2B di lead generation: testo da aggiornare); nessun risultato, tecnologia o schermata.
- Digital signage: citato in Home, Servizi, Progetti e meta description Contatti, mentre la decisione registrata è "pagina dedicata più avanti": da confermare se anticiparlo o ridimensionare le citazioni.
- Guide B2B corte e con 1–2 link interni: vanno ampliate e collegate a servizi/progetti; le guide consumer portano traffico ma non clienti PMI: tenerle (sono indicizzate) e aggiungere un ponte verso i servizi.
- Contatti senza form: oggi solo email/telefono/WhatsApp. Un form con qualificazione minima aumenterebbe le richieste tracciabili.
- Meta description corte (<120 caratteri) su 8 pagine; titolo `/progetti/` lungo (67 caratteri).

## Piano proposto (PR separate, sitemap verificata a ogni passo)

### P1 — Coerenza grafica rapida (nessun rischio indice)
1. Stile Bright Corporate + immagine di apertura anche alle 3 pagine dettaglio servizio.
2. Copertine per le 3 guide B2B nell'indice e nelle card Home; alt text alle immagini card.
3. Sostituire le foto duplicate più evidenti (hero Servizi ≠ card; Contatti ≠ Chi siamo) con nuove immagini ottimizzate WebP.

### P2 — Contenuti sulle stesse URL
4. Ampliare le 3 pagine servizio (obiettivo 400–600 parole): pubblico, inclusioni, metodo, progetti collegati, FAQ, CTA. Titoli/H1 invariati.
5. Riscrivere `/progetti/` con schede per progetto (screenshot o logo, cosa abbiamo fatto, tecnologia, link) e testo FVP aggiornato.
6. Ampliare le 3 guide B2B e aggiungere link interni incrociati guide ↔ servizi ↔ progetti.
7. Meta description riscritte a 140–160 caratteri dove corte; titolo Progetti accorciato mantenendo le parole chiave.

### P3 — Conversioni e fiducia
8. Form contatti con notifica email (e in prospettiva CRM), mappa e orari in `/contatti/`.
9. Loghi/screenshot reali dei progetti in Home al posto dei gradienti.
10. Decisione digital signage: pagina dedicata nuova (aggiunta deliberata alla sitemap) oppure riduzione delle citazioni.

## Fuori ambito / da non toccare ora
- Versione inglese: PR #11 in draft, traduzioni parziali (4 pagine). Da decidere a parte; non interferisce con l'indice italiano.
- URL, slug, struttura menu e footer (appena sistemato): congelati.
- Tema TPS master e Core: solo personalizzazioni locali, come da regole del repository.

## Aggiornamento 20/12/2026 — Homepage e Magazine (foto duplicate)

Segnalazione del titolare: molte foto duplicate tra homepage e Magazine (`/guide/`, etichetta menu «Magazine»).
Inventario prima: homepage hero `consulting.webp` ripetuta nella card Consulenza; indice guide con testata
`web.webp` ripetuta nella card sito istituzionale e `consulting.webp` in due card; card articolo in home
senza copertina; alt vuoti sulle 6 card servizio; descrizione progetti «Commercio digitale» duplicata.

Intervento (branch `fix/home-magazine-foto`, una PR, merge solo su approvazione del titolare):
- 14 illustrazioni SVG originali Bright Corporate in `public/corporate/` (testo, nessuna foto esterna,
  nessuna licenza di terzi): card Consulenza, testata Magazine, 6 copertine indice guide e 6 copertine
  card articolo in home, tutte distinte tra loro e dalle fotografie esistenti.
- Alt descrittivi in italiano su card servizio e copertine home; copertine indice guide decorative via CSS
  (titolo card = testo accessibile), regole CSS duplicate rimosse.
- Card servizio senza pagina dedicata collegate alle ancore di sezione in `/servizi/`.
- Descrizioni progetti distinte; Fotovoltaico Pro descritto come piattaforma B2B di lead generation.
- Meta description home e Magazine ampliate; link interni aggiunti nelle guide (AI, digitalizzazione, memoria).
- URL invariati: sitemap da confrontare in build (17 URL). Digital signage: citato in home/servizi/progetti,
  decisione pagina dedicata ancora aperta, nessuna promessa nuova aggiunta.

## Aggiornamento 20/12/2026 — Revisione completa 17 pagine + modulo contatti + guide informative

Richiesta del titolare: rivedere tutte le pagine con gli stessi criteri segnalati una a una
(foto duplicate, card senza icone, contatti grezzi, contenuti elementari), aggiungere il modulo
contatti con invio a info@trasys.it e riscrivere le guide in chiave informativa.

| Pagina | Trovato | Corretto |
| --- | --- | --- |
| Home | numero/WhatsApp grezzi in hero, copertine diverse dal Magazine, card Metodo senza icone | via riferimenti grezzi, pulsante WhatsApp con icona in CTA, copertine allineate, icone Metodo |
| Servizi | hero = card Cloud, card con foto riusate da home/dettaglio | hero e 6 card con illustrazioni distinte, CTA al modulo |
| Siti web ed e-commerce | 105 parole, card testuali senza icone, foto riusata | ampliata (~214 parole), icone pertinenti, hero distinto |
| Sviluppo software | 124 parole, card senza icone, foto riusata | ampliata (~214 parole), icone, hero distinto |
| AI & automazione | 98 parole, foto riusata | ampliata (~207 parole) con applicazioni a card con icone, hero distinto |
| Chi siamo | foto hero riusata (home), card storia senza icone | illustrazione dedicata, icone percorso |
| Progetti | FVP «sito vetrina», descrizioni una riga, foto riusata | riscritta: FVP piattaforma B2B lead generation, descrizioni accurate, icone, hero distinto |
| Trasys Labs | foto riusata, card senza icone | illustrazione dedicata, icone, CTA modulo |
| Contatti | nessun form, contatti come lista | modulo completo verso info@trasys.it, card Email/Telefono/WhatsApp |
| Magazine /guide/ | copertine gradiente diverso dalla home | stessa copertina home/indice, 6 distinte |
| 6 guide | contenuti elementari, taglio catalogo, nessuna copertina nel testo | riscritte informative con fonti primarie, copertina in testa, una CTA discreta |
| Privacy | non citava il modulo contatti | sezione «Dati che ci invii» estesa al modulo |
| Cerca | meta description generica | testi ricerca locali con meta descrittiva |
| Crediti foto | meta breve; registro foto vuoto ma foto webp in home | meta ampliata; provenienza/licenza foto da chiarire (decisione titolare) |
| Header (tutte) | placeholder ricerca troncato e menu a capo a mobile | una riga: logo, ricerca leggibile, menu icona |

Verifiche locali: build produzione, sitemap 17 URL, nessuna immagine di contenuto duplicata tra
pagine (solo logo), nessun alt vuoto, link interni esistenti. Render visivo locale non possibile
nell'ambiente di lavoro: controllo desktop/mobile da fare sul live dopo il deploy.
Residui/decisioni: digital signage (pagina dedicata), licenza foto corporate webp, rimozione file
`guida-*.svg` non più referenziati, configurazione SMTP nel pannello da confermare con invio di prova.

- Correzione pre-merge (audit SMM/social): il modulo contatti ora conserva la
  provenienza del lead — parametri UTM e ID campagna/gruppo/inserzione catturati
  first-touch in sessione su qualsiasi pagina di atterraggio (es. `/servizi-offerti/`
  da sponsorizzazione), campi nascosti, sanificazione server, sezione «Provenienza»
  nell'email a info@trasys.it e struttura dati pronta per la futura dashboard SMM.
  Nessun cookie di profilazione o pixel introdotto; informativa privacy aggiornata.
