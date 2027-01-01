---
title: "Creare una skill per Claude: la scheda che gli insegna un lavoro"
description: "Skill per Claude spiegata semplice: cos'è, a cosa serve e come crearla in pochi passi, anche se non sei un tecnico."
published: 2027-01-01T18:50:00+01:00
author: Redazione Trasys
draft: false
---

**Creare una skill per Claude** significa scrivere una volta le istruzioni di un lavoro ripetuto. Poi Claude le ritrova da solo quando servono. Non devi più riscriverle a ogni chat.

Pensa a una ricetta appesa in cucina. Chi cucina la legge quando deve preparare quel piatto. La skill funziona allo stesso modo, ma per l'intelligenza artificiale.

## Cos'è una skill, in parole semplici?

Una skill è una scheda di istruzioni per Claude. In gergo si chiama Agent Skill. Agent significa agente, cioè un programma AI che svolge compiti.

La scheda è un file di testo. Si chiama `SKILL.md`. Dentro scrivi cosa fare e come farlo bene.

Puoi aggiungere altri file di aiuto. Per esempio esempi, tabelle o modelli pronti. Claude li apre solo se servono davvero.

Claude non legge tutto subito. Prima legge solo nome e breve descrizione della scheda. Se la tua richiesta c'entra, legge anche le istruzioni complete.

Lo spiega Anthropic, l'azienda che crea Claude, nella [guida ufficiale alle Agent Skills](https://platform.claude.com/docs/en/agents-and-tools/agent-skills/overview).

## A cosa ti serve nella vita di tutti i giorni?

Serve quando ripeti sempre lo stesso compito. Per esempio controlli preventivi con le stesse domande. Oppure prepari report sempre con la stessa forma.

Senza skill, riscrivi le istruzioni ogni volta. Con la skill, le scrivi una volta sola. Claude le applica in modo più costante.

Un esempio semplice: ogni settimana riassumi le email dei clienti. Nella scheda scrivi cosa evidenziare. Scrivi anche come deve essere fatto il riassunto.

## Cosa ti serve prima di iniziare?

- Claude Code, cioè lo strumento di Claude per lavorare sui file. In alternativa, claude.ai con un piano a pagamento e il codice attivato.
- Un compito che ripeti spesso e sai descrivere.
- Un semplice programma per scrivere testo.
- Nessuna password nella scheda. Mai chiavi segrete o dati personali.

Le condizioni dei piani le indica Anthropic nella guida ufficiale. Controllale prima di partire, perché possono cambiare.

## Come crei la tua prima skill, passo dopo passo?

1. Scegli un solo compito. Dagli un nome breve, tutto minuscolo. Usa i trattini al posto degli spazi, per esempio `revisione-preventivi`.
2. Crea una cartella con quel nome. Se vuoi usarla ovunque, mettila in `~/.claude/skills/`. Se deve usarla il tuo team, mettila nel progetto, in `.claude/skills/`.
3. Dentro la cartella crea il file `SKILL.md`. È la scheda con le istruzioni.
4. In cima alla scheda scrivi due righe importanti. La prima è il nome. La seconda è una descrizione breve e chiara.
5. Nella descrizione dì cosa fa la skill. Dì anche quando Claude deve usarla. È questa frase che lo aiuta a riconoscerla.
6. Sotto, scrivi le istruzioni in ordine. Scrivi l'obiettivo, i passaggi e come deve essere il risultato.
7. Aggiungi un esempio di risultato fatto bene. Un esempio concreto aiuta più di tante spiegazioni.
8. Prova la skill con una richiesta normale. Poi provala chiamandola per nome, con `/revisione-preventivi`.
9. Se Claude non la usa, riscrivi la descrizione. Usa le parole che usi davvero quando chiedi quel compito.

La [guida ufficiale di Claude Code](https://code.claude.com/docs/en/skills) spiega cartelle e richiamo per nome. Il simbolo `/` prima del nome è il modo per chiamarla a mano.

## Tre consigli per non sbagliare

Primo: una skill, un compito. Se mescoli troppi lavori, Claude si confonde. Meglio due schede semplici che una enorme.

Secondo: scrivi come parleresti a una persona nuova. Frasi brevi e passi in ordine. Evita parole difficili senza spiegarle.

Terzo: controlla le skill degli altri. Una scheda può contenere istruzioni nascoste. Leggila tutta prima di usarla, come faresti con un programma scaricato da internet.

Attenzione anche ai dati delicati. Anthropic avvisa che le skill non hanno la garanzia chiamata Zero Data Retention. Significa che i dati potrebbero non essere cancellati subito. Non usarle per dati molto riservati senza una verifica.

## Cosa fare se la skill non parte?

Controlla prima la descrizione. Deve contenere le parole del compito. Deve dire anche quando usarla.

Poi controlla dove hai messo la cartella. Per i tuoi progetti va in `~/.claude/skills/`. Per il team va nel progetto, in `.claude/skills/`.

Prova a chiamarla per nome, con `/nome-skill`. Se così funziona, la scheda è a posto. Devi solo migliorare la descrizione.

Se non funziona neanche così, ricontrolla il nome della cartella. Controlla anche che il file si chiami proprio `SKILL.md`.

Se il risultato è debole, aggiungi un esempio corretto. Aggiungi anche una piccola lista di controllo finale.

## Dove puoi leggere le fonti ufficiali?

- Anthropic, [guida ufficiale alle Agent Skills](https://platform.claude.com/docs/en/agents-and-tools/agent-skills/overview): cosa sono, limiti e sicurezza.
- Anthropic, [guida ufficiale di Claude Code](https://code.claude.com/docs/en/skills): come crearle e richiamarle.

Vuoi capire dove un agente AI può lavorare da solo? Leggi la nostra guida su [automazione con AI e controllo umano](/blog/automazione-ai-processi-controllo-umano/). Se vuoi una skill sul tuo caso concreto, [scrivici dal modulo di contatto](/contatti/#modulo).

## Domande frequenti

### Una skill è solo un messaggio salvato?

No, è di più. È una scheda con istruzioni ed esempi. Claude la legge solo quando il compito lo richiede.

### Posso usare la stessa skill ovunque?

Il formato è lo stesso. Però non si copia da sola tra i vari strumenti. Devi installarla in ogni posto dove vuoi usarla.

### Le skill scaricate da altri sono sicure?

Non sempre. Leggi tutto prima di usarle. Controlla soprattutto eventuali programmi allegati alla scheda.
