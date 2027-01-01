# Guide di Trasys — regole editoriali

Sezione **Magazine e guide** (`/blog/`, prima `/guide/`): soluzioni pratiche ai problemi informatici di tutti i giorni. Obiettivo: farci conoscere e portare traffico organico.

## Frequenza
3 guide al giorno, pubblicate in automatico (attività pianificata di Claude), in italiano. Una guida per file in `src/content/blog/<slug>.md`.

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
