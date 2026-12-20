---
title: "PC Windows lento: i controlli da fare in ordine"
description: "Diagnosi passo-passo di un PC Windows lento: Gestione attività, programmi all'avvio, disco pieno, aggiornamenti, malware e limiti hardware."
published: 2026-12-17T08:05:00+01:00
author: Redazione Trasys
draft: false
social: "PC Windows lento? I controlli da fare in ordine, dal riavvio vero ai limiti dell'hardware, senza programmi a pagamento."
---

![Computer portatile lento con indicatore di caricamento](/corporate/articolo-pc-lento.svg)

Un PC Windows che rallenta col tempo raramente ha una sola causa: Microsoft elenca tra le più frequenti lo spazio su disco limitato, troppe app che partono all'avvio e restano in background, software non aggiornato e hardware che non regge più il carico di lavoro attuale. La buona notizia è che i primi controlli sono gratuiti, reversibili e dicono molto: in mezz'ora si capisce se il problema è un'impostazione, un programma o il computer stesso. Questa guida li mette in ordine, dal più semplice al più impegnativo, seguendo le indicazioni dei [suggerimenti Microsoft per migliorare le prestazioni del PC](https://support.microsoft.com/it-it/windows/experience/performance-optimization/tips-to-improve-pc-performance-in-windows).

## Prima domanda: lento quando, esattamente?

"È lento" può voler dire cose diverse, e ciascuna punta a una causa diversa. Lento **all'accensione** ma poi normale: di solito programmi all'avvio o disco meccanico. Lento **sempre**, anche con un solo programma aperto: disco quasi pieno, aggiornamenti in corso o hardware al limite. Lento **all'improvviso**, da un giorno all'altro: un aggiornamento in sospeso, un programma nuovo o, nei casi peggiori, malware. Lento **solo con il browser**: troppe schede aperte o un'estensione problematica. Tenere a mente questa distinzione evita di applicare rimedi a caso.

## 1. Riavviare davvero

Sembra banale, ma è il controllo che risolve più casi di quanto si pensi. Con l'avvio rapido attivo, "Arresta il sistema" non chiude tutto come un riavvio completo. Usa **Start → Arresta → Riavvia**, poi apri solo i programmi che ti servono: Microsoft stessa indica di chiudere app e schede inutilizzate e riavviare come uno dei passaggi di base. Se dopo il riavvio il PC torna fluido e rallenta solo dopo giorni di uso continuo, il problema è probabilmente un programma che accumula memoria: lo individui con il controllo successivo.

## 2. Guardare chi consuma le risorse

Premi **Ctrl + Maiusc + Esc** per aprire Gestione attività. Nella scheda *Processi* puoi ordinare per CPU, Memoria e Disco: se un programma resta in cima per minuti anche quando non lo stai usando, è lui il primo sospetto. Microsoft consiglia di esaminare anche le schede *Prestazioni* e *App di avvio* per capire quale componente è sotto pressione. Qualche lettura tipica:

| Cosa vedi in Gestione attività | Cosa significa di solito | Da dove partire |
| --- | --- | --- |
| Disco al 100% per minuti, anche a riposo | Disco meccanico saturo, aggiornamenti in corso o disco in difficoltà | Aggiornamenti, spazio libero, poi valutazione SSD |
| Memoria quasi piena con pochi programmi aperti | RAM insufficiente per il carico attuale, spesso il browser | Chiudere schede e app all'avvio, poi valutare più RAM |
| CPU alta con un programma che non riconosci | Programma in background o, in alcuni casi, malware | Identificare il programma, analisi antivirus |
| Tutto basso ma il PC resta lento | Il collo di bottiglia non è un processo: disco, driver o hardware | Controlli su disco e aggiornamenti |

## 3. Ridurre i programmi all'avvio

Molti programmi si installano con l'abitudine di partire da soli a ogni accensione: lanciatori di giochi, aggiornatori, client cloud che non usi. In Gestione attività, scheda **App di avvio**, disattiva quelli che non ti servono subito: non vengono disinstallati, semplicemente non partono da soli, e puoi riattivarli quando vuoi. Microsoft indica questo passaggio perché le app all'avvio allungano il tempo di accensione e continuano a consumare risorse in background. Lascia attivi antivirus e componenti di sistema che non riconosci: nel dubbio, non toccare.

## 4. Liberare spazio sul disco

Lo spazio ridotto su disco riduce le prestazioni: Windows ha bisogno di margine per file temporanei, aggiornamenti e memoria virtuale. Apri *Impostazioni → Sistema → Archiviazione* e usa **Sensore memoria** per eliminare automaticamente i file temporanei, oppure la voce *File temporanei* per scegliere cosa rimuovere. Poi guarda le cartelle che crescono in silenzio: Download, video, vecchi backup, programmi mai disinstallati. In *Impostazioni → App → App installate* rimuovi ciò che non usi più, evitando driver e componenti del produttore che non sai identificare. Se il disco si riempie di nuovo in fretta senza un motivo chiaro, annotalo: è un'informazione utile per un tecnico, e lo stesso vale per lo smartphone, come spieghiamo nella guida sulla [memoria piena del telefono](/guide/memoria-piena-smartphone-come-liberare-spazio/).

## 5. Installare gli aggiornamenti, compresi quelli in sospeso

Un PC con un riavvio rimandato da settimane può restare a metà tra una versione e l'altra, con servizi che lavorano in background. Vai in *Impostazioni → Windows Update → Verifica disponibilità aggiornamenti*, installa ciò che è disponibile e controlla anche *Opzioni avanzate → Aggiornamenti facoltativi* per eventuali driver: Microsoft ricorda che gli aggiornamenti includono spesso correzioni e miglioramenti delle prestazioni. Se un aggiornamento fallisce ripetutamente, non insistere a oltranza: segna il codice di errore, perché è il dato che serve a chi dovrà intervenire.

## 6. Controllare virus e malware

Il malware consuma CPU e disco e si presenta esattamente come "il PC è diventato lento", a volte accompagnato da pubblicità strane, pagine che si aprono da sole o ventola sempre al massimo. Apri *Impostazioni → Privacy e sicurezza → Sicurezza di Windows → Protezione da virus e minacce* ed esegui almeno un'**analisi rapida**; se emergono minacce o i sintomi sono evidenti, prosegui con un'analisi completa. Non installare "ottimizzatori" o "pulitori di registro" scaricati da banner pubblicitari: sono una delle vie più comuni con cui il malware entra, e i benefici promessi non sono verificabili. Gli strumenti integrati in Windows bastano per i controlli di questa guida.

## 7. Regolazioni secondarie: effetti visivi e modalità energetica

Su macchine datate, ridurre gli effetti visivi può rendere l'interfaccia più reattiva: cerca **Regola l'aspetto e le prestazioni di Windows** e nella scheda *Effetti visivi* scegli *Regola per ottenere prestazioni ottimali*, sapendo che l'aspetto diventerà più spoglio. Sui portatili collegati alla corrente, la modalità energetica *Prestazioni ottimali* (*Impostazioni → Sistema → Alimentazione e batteria*) aiuta la CPU a lavorare al massimo quando serve, ma Microsoft avverte che aumenta i consumi, scarica più in fretta la batteria e può scaldare di più il dispositivo: è una regolazione da usare con criterio, non una soluzione permanente.

## 8. Quando il limite è l'hardware

Se i controlli precedenti non cambiano nulla, guarda due componenti. Il primo è il disco: se il PC monta ancora un disco meccanico (HDD), è quasi certamente lui il collo di bottiglia, e la sostituzione con un SSD è l'intervento che di solito si nota di più, anche su computer di qualche anno. Il secondo è la RAM: se in Gestione attività la memoria è costantemente satura con il tuo carico di lavoro normale, aggiungerne può aiutare, a patto che la scheda madre la supporti. Microsoft è onesta su questo punto: i PC meno recenti con hardware obsoleto potrebbero non migliorare in modo significativo con le regolazioni software, e in quel caso l'aggiornamento del dispositivo è la soluzione di lungo periodo. Prima di spendere, però, vale la pena far verificare disco e temperature: un disco che sta cedendo si presenta anche come lentezza, e in quel caso la priorità diventa salvare i dati, non velocizzare il PC.

## Cosa non fare e quando fermarsi

Non disattivare l'antivirus per "alleggerire" il sistema, non cancellare file di sistema o chiavi di registro seguendo tutorial generici, non formattare come primo rimedio: la formattazione senza diagnosi rischia di riportare lo stesso problema dopo settimane, e senza un backup verificato mette a rischio i dati. Fermati e chiedi aiuto se il PC si blocca del tutto, fa rumori meccanici insoliti, si spegne da solo, mostra errori disco, o se è un computer di lavoro con dati importanti e nessun backup recente: in questi casi continuare a provare può peggiorare le cose. Se invece il problema è la connessione e non il PC, la guida sul [Wi-Fi connesso senza internet](/guide/wifi-connesso-senza-internet/) aiuta a distinguere i due casi. La pagina dei [servizi per le imprese](/servizi/) descrive le aree di assistenza tecnica. Per una verifica su un computer aziendale, puoi [scriverci dal modulo di contatto](/contatti/#modulo) indicando modello, età del PC e in quali momenti si presenta la lentezza.

## Fonti

- Microsoft, [Suggerimenti per migliorare le prestazioni del PC in Windows](https://support.microsoft.com/it-it/windows/experience/performance-optimization/tips-to-improve-pc-performance-in-windows)
