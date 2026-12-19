# Guide di Trasys — regole editoriali

Sezione **Guide** (`/guide/`): soluzioni pratiche ai problemi informatici di tutti i giorni. Obiettivo: farci conoscere e portare traffico organico.

## Frequenza
3 guide al giorno, pubblicate in automatico (attività pianificata di Claude), in italiano con versione inglese abbinata. Una guida per file in `src/content/blog/<slug>.md`.

## Regole
- **Contenuti originali.** Niente copie o parafrasi di altri siti (Aranzulla, Salvatore Aranzulla, forum, blog). Si scrive da conoscenza verificata, con passaggi reali dei menu.
- **Verifica dei passaggi**: nomi dei menu di Windows, macOS, iOS, Android e app come sono nelle versioni correnti; se cambiano tra versioni o produttori, dirlo.
- **Niente argomenti a rischio**: niente modi per aggirare protezioni, licenze, pagamenti o account altrui; niente consigli finanziari o medici.
- **Un problema, una guida**, con titolo che è la domanda o il problema dell'utente (max 70 caratteri) e descrizione max 160 caratteri.
- Struttura: introduzione breve → passaggi numerati con titoli `##` → "quando serve un tecnico" con link a `/contatti/` quando ha senso.
- Niente duplicati: prima di scrivere, controllare titoli e slug esistenti in `src/content/blog/`.
- Varietà ogni giorno: per esempio una guida PC (Windows/macOS), una smartphone (iPhone/Android), una tra internet, email, sicurezza, stampanti, app comuni, ufficio.
- Frontmatter: `title`, `description`, `published` (data e ora), `author: Redazione Trasys`, `draft: false`, `social` (max 280).
- Non citare l'automotive.

## Pubblicazione
Branch `guide/AAAA-MM-GG` → PR → build verde → merge su `main` → pubblicazione automatica su www.trasys.it.

## Edizione bilingue del 19 dicembre 2026

Affiancare a ogni originale una versione in src/content/translations/blog/en/ con lo stesso nome, collegamenti inglesi e dati di origine coerenti. I contenuti generati restano contrassegnati come da revisionare. Non contrassegnare come approvato un testo senza revisione. Il calendario automatico esterno non è stato modificato. Verificare le coppie prima della pubblicazione con node tests/check-bilingual.mjs dopo la build di produzione.

| Guida | Evidenza e criterio di revisione |
| --- | --- |
| Processi PMI | Esempio ipotetico. 4/20 e 3/10 mostrano la differenza tra numero e proporzione. Nessun dato di clienti. |
| Automazione | [NIST AI RMF](https://www.nist.gov/itl/ai-risk-management-framework) per la valutazione dei rischi. Il reso è un esercizio originale. |
| Sito aziendale | [W3C WAI](https://www.w3.org/WAI/tips/writing/) per titoli e link comprensibili. |
| Spazio sul telefono | [Apple](https://support.apple.com/en-us/105061), [eliminazione sincronizzata](https://support.apple.com/en-us/104967) e [Google Foto](https://support.google.com/photos/answer/6128843?hl=en) per distinguere ottimizzazione, backup e disponibilità offline. |
| Windows | [Microsoft](https://support.microsoft.com/en-us/windows/tips-to-improve-pc-performance-in-windows-b3b3ef5b-5953-fb6a-2528-4bbed82fba96) per memoria, avvio e aggiornamenti. Eliminata la soglia percentuale universale. |
| Wi-Fi | [Microsoft](https://support.microsoft.com/en-us/windows/fix-wi-fi-connection-issues-in-windows-9424a1f7-6a3b-65a6-4d78-7f07eee84d2c) per confronto fra dispositivi e interruzione durante il riavvio. Nessuna disattivazione delle protezioni. |
