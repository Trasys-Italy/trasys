---
title: "Automazione con AI: dove serve il controllo umano"
description: "Come scegliere le attività da automatizzare con l'AI, distinguere bozze e decisioni, definire approvazioni, verifiche e responsabilità."
published: 2026-12-19
author: Redazione Trasys
draft: false
social: "Automatizzare con l'AI senza perdere il controllo: quali attività delegare, dove mettere l'approvazione umana, cosa chiedere a un fornitore."
---

![Flusso di automazione con intelligenza artificiale supervisionato da una persona](/corporate/articolo-automazione-ai.svg)

Automatizzare un'attività con l'intelligenza artificiale ha senso quando il compito è ripetitivo, l'errore è intercettabile e una persona resta responsabile del risultato. Il controllo umano non è un freno da aggiungere alla fine: è la parte del progetto che decide cosa il sistema può fare da solo, cosa deve proporre in bozza e dove deve fermarsi e chiedere. Chi salta questa distinzione scopre di solito il problema dal primo errore arrivato a un cliente.

## La distinzione di base: preparare non è decidere

Un sistema di AI può riordinare informazioni, classificare richieste, estrarre dati da documenti, preparare una bozza di risposta o un riepilogo. Sono attività in cui l'output è una **proposta**, che una persona legge, corregge e approva. Diverso è quando l'output produce un effetto: inviare una comunicazione a un cliente, confermare un ordine, concedere un accesso, modificare un dato nel gestionale, rispondere a un reclamo. In questi casi l'errore non resta sulla scrivania di chi controlla: esce dall'azienda.

Una regola pratica per classificare le attività:

| Tipo di attività | Esempi | Livello di controllo consigliato |
| --- | --- | --- |
| Preparazione interna | Bozze, riepiloghi, classificazione, estrazione dati | Revisione umana prima dell'uso |
| Azione reversibile | Creare una scheda, proporre un appuntamento, aggiornare una nota | Approvazione rapida o controlli a campione con registro |
| Azione con effetti esterni o irreversibili | Invii ai clienti, ordini, accessi, modifiche a dati ufficiali | Approvazione umana esplicita, caso per caso |
| Decisioni su persone | Valutazioni di candidati, dipendenti, clienti | Massima cautela, valutazione specifica e supporto specialistico |

La tabella non sostituisce un'analisi del singolo processo, ma evita l'errore più frequente: trattare allo stesso modo una bozza interna e un invio al cliente solo perché "lo fa lo stesso strumento".

## Perché l'output va verificato anche quando sembra corretto

I modelli linguistici producono testi plausibili: è la loro forza e il loro limite. Un riepilogo può omettere il dettaglio decisivo, una risposta può citare una condizione commerciale che non esiste, un dato estratto da un documento può essere letto male senza che nulla lo segnali. Il rischio cresce proprio quando il sistema funziona bene per settimane: chi controlla si abitua ad approvare senza leggere, e il controllo diventa una formalità. Per questo il controllo va progettato, non dato per scontato: la persona che approva deve vedere le informazioni necessarie a giudicare — il documento di partenza, i dati usati, gli eventuali punti incerti — non solo il risultato finale già impaginato.

Anche le linee guida AgID sull'adozione dell'intelligenza artificiale, richiamate nella [sezione dedicata delle linee guida AgID](https://www.agid.gov.it/it/linee-guida), impostano il tema in termini di classificazione del rischio, qualità dei dati, sicurezza, competenze e impatto organizzativo: in altre parole, l'AI in azienda è un progetto organizzativo prima che uno strumento da accendere.

## Come organizzare il controllo, in pratica

**Definire cosa conta come "corretto" prima di partire.** Per ogni attività automatizzata, scrivete in poche righe il risultato atteso e gli errori non accettabili. Senza questo criterio, "funziona bene" resta un'impressione.

**Provare su casi reali, inclusi quelli scomodi.** Un pilota serio usa documenti e richieste veri (resi anonimi quando serve), compresi i casi limite: il cliente che scrive in modo confuso, il documento scansionato male, la richiesta fuori standard. È lì che si vede se il sistema segnala l'incertezza o inventa una risposta.

**Rendere visibili gli errori.** Ogni automazione dovrebbe lasciare traccia di cosa ha fatto, con quali dati e con quale esito, in un registro consultabile. Se un errore non si può ricostruire, non si può correggere il processo.

**Stabilire il punto di approvazione e il suo responsabile.** Per le azioni con effetti esterni, indicate chi approva, con quali informazioni davanti e cosa succede se quella persona è assente. Un'approvazione senza responsabile è solo un clic in più.

**Prevedere come si spegne.** Deve esistere un modo semplice e noto per sospendere l'automazione e tornare al processo manuale, senza dipendere dal fornitore. Se nessuno sa come fermarla, il controllo è teorico.

**Formare chi la usa.** Le persone devono sapere cosa lo strumento fa bene, dove sbaglia tipicamente e quali dati non vanno mai inseriti. La formazione non è un optional: è ciò che trasforma un'approvazione formale in un controllo vero.

## Dati, privacy e sicurezza: le domande da farsi prima

Prima di collegare un sistema di AI ai processi aziendali, chiarite quali dati entrano, dove vengono elaborati, per quanto restano conservati e chi può accedervi. Il principio è semplice: al sistema servono solo i dati necessari al compito, con autorizzazioni proporzionate al ruolo, e gli ambienti di prova vanno tenuti separati da quelli operativi.

Sul piano della protezione dei dati, quando un trattamento può presentare un rischio elevato per i diritti e le libertà delle persone — per esempio per monitoraggio sistematico o uso di nuove tecnologie su larga scala — il regolamento europeo richiede una valutazione d'impatto prima di iniziare, come spiega la [pagina del Garante Privacy sulla valutazione d'impatto (DPIA)](https://www.garanteprivacy.it/valutazione-d-impatto-della-protezione-dei-dati-dpia-). Non ogni automazione richiede una DPIA, ma la domanda va posta esplicitamente, coinvolgendo chi in azienda segue la privacy e, se designato, il responsabile della protezione dei dati. Lo stesso vale per la sicurezza: l'Agenzia per la cybersicurezza nazionale raccomanda alle PMI di includere criteri di sicurezza nella scelta e gestione dei fornitori e di attivare l'autenticazione a più fattori per gli accessi privilegiati, indicazioni raccolte nella [guida ACN alla cybersicurezza per le PMI](https://www.acn.gov.it/portale/cybersicurezza-pmi). Un'automazione collegata a posta, gestionale o documenti eredita gli stessi rischi di quegli accessi.

## Da cosa dipende il costo (e perché i preventivi si confrontano male)

Senza inventare cifre, i fattori che spostano il costo di un progetto di automazione sono riconoscibili: numero e complessità delle attività, qualità e ordine dei dati di partenza, integrazioni con i sistemi esistenti (gestionale, CRM, posta), livello di controllo e registro richiesto, formazione del personale e manutenzione nel tempo, perché modelli, interfacce e processi cambiano. Un preventivo che non distingue queste voci, o che promette "automazione completa" senza parlare di verifiche e responsabilità, è difficile da valutare e spesso sposta i costi più avanti. Chiedete sempre cosa è incluso nel pilota, con quali criteri si decide se estenderlo e cosa succede se i risultati non sono all'altezza.

## Domande da fare a un fornitore

- Quali attività proponete di automatizzare per prime, e perché proprio quelle?
- Dove si ferma il sistema e chiede l'approvazione di una persona? Chi approva e con quali informazioni?
- Quali dati vengono usati, dove sono elaborati e conservati, per quanto tempo?
- Come si verificano gli errori: esiste un registro consultabile delle azioni compiute?
- Come si sospende l'automazione e si torna al processo manuale?
- Cosa succede quando il modello o il servizio esterno cambia o non è disponibile?
- Chi forma il personale e chi aggiorna il sistema nel tempo?

Risposte vaghe su approvazioni, dati e registro sono un segnale da prendere sul serio, più di qualsiasi dimostrazione ben riuscita.

## Errori frequenti

Automatizzare un processo che nessuno ha descritto, sperando che lo strumento lo riordini da solo. Partire dall'attività più delicata invece che da quella più ripetitiva e verificabile. Dare al sistema accessi ampi "per comodità", invece di quelli strettamente necessari. Misurare solo il tempo risparmiato e non gli errori introdotti. Dimenticare che il processo manuale resta il piano B e va tenuto praticabile.

Se state valutando da dove iniziare in azienda, la guida su [come digitalizzare i processi di una PMI](/guide/digitalizzare-processi-pmi-da-dove-iniziare/) aiuta a mettere in ordine le priorità prima di scegliere gli strumenti; la pagina dedicata ad [AI e automazione](/ai-automazione/) descrive invece come affrontiamo questi progetti. Per un confronto sul vostro caso, potete [scriverci dal modulo di contatto](/contatti/#modulo) indicando l'attività che vorreste automatizzare e chi oggi la svolge.

## Fonti

- AgID, [Linee guida](https://www.agid.gov.it/it/linee-guida) (sezione Intelligenza artificiale)
- Garante per la protezione dei dati personali, [Valutazione d'impatto della protezione dei dati (DPIA)](https://www.garanteprivacy.it/valutazione-d-impatto-della-protezione-dei-dati-dpia-)
- Agenzia per la cybersicurezza nazionale, [Cybersecurity: la guida per difendersi dagli attacchi informatici](https://www.acn.gov.it/portale/cybersicurezza-pmi)
