---
title: "Stampante offline su Windows 11: come risolvere passo-passo"
description: "Stampante offline su Windows 11 anche se accesa? Controlli in ordine: Wi-Fi, coda di stampa, spooler e reinstallazione, secondo Microsoft."
published: 2026-12-29T13:00:00+01:00
author: Redazione Trasys
draft: false
social: "La stampante risulta offline su Windows 11 anche se è accesa? Ecco i controlli da fare in ordine, senza reinstallare tutto a caso."
---

![Dettaglio interno di una stampante da ufficio durante un controllo](/corporate/articolo-stampante-offline-windows-11.webp)

*Foto: Shixart1985, Wikimedia Commons, licenza Creative Commons Attribution; ritagliata e con logo Trasys in sovrapposizione.*

**Stampante offline su Windows 11** è il messaggio che compare quando il computer non riesce più a parlare con una stampante accesa e apparentemente collegata. È un problema comune a casa e in ufficio, soprattutto dopo un riavvio del router, un cambio di rete Wi-Fi o una coda di stampa bloccata. Questa guida è per te se vuoi rimetterla in funzione con controlli semplici e in ordine, seguendo la [procedura ufficiale Microsoft per la stampante offline](https://support.microsoft.com/it-it/windows/hardware/printer/troubleshooting-offline-printer-problems-in-windows), senza cancellare documenti importanti.

## Perché la stampante offline su Windows 11 non è sempre guasta

Quando Windows 11 scrive **Offline**, non sta dicendo che la stampante è spenta: sta dicendo che non riesce a raggiungerla o a farle accettare nuovi lavori. Le cause più frequenti sono banali. La stampante può essere collegata a una rete Wi-Fi diversa da quella del computer, per esempio la rete ospiti o la banda a 5 GHz mentre il PC è su un'altra rete. Può esserci un documento bloccato in coda che ferma tutti gli altri. Oppure il servizio che gestisce la stampa, lo **Spooler di stampa**, può essersi bloccato. In altri casi Windows conserva una vecchia registrazione della stampante e continua a cercare un dispositivo che non risponde più con gli stessi dati. Per questo conviene procedere dal controllo più semplice al più invasivo: prima rete e coda, poi servizio, solo alla fine rimozione e reinstallazione.

## Prerequisiti prima di intervenire sulla stampante

- Stampante accesa, con carta e senza messaggi di errore sul suo display.
- Nome della rete Wi-Fi a cui è collegato il computer.
- Un documento di prova semplice, per esempio una pagina di testo.
- Permessi di amministratore sul PC, se dovrai riavviare servizi o reinstallare la stampante.
- Se la stampante è aziendale e condivisa, avvisa i colleghi prima di svuotare la coda: i lavori in attesa verranno annullati.

## Procedura per rimettere online la stampante su Windows 11

1. Esegui prima lo strumento automatico di Microsoft. Su Windows 11 apri l'app **Richiesta supporto** e avvia la risoluzione dei problemi della stampante: esegue la diagnostica e tenta di correggere i problemi più comuni. Se stampa, fermati qui.
2. Spegni la stampante, scollegala dall'alimentazione, attendi **30 secondi**, ricollegala e riaccendila. Microsoft indica questo riavvio completo come primo controllo manuale.
3. Verifica che stampante e computer siano sulla **stessa rete Wi-Fi**. Controlla il nome della rete nel menu della stampante o stampa una pagina di configurazione di rete dal suo pannello, poi confrontala con la rete del PC. Se differiscono, collega la stampante alla rete giusta.
4. Imposta la stampante come predefinita. Vai in `Impostazioni > Bluetooth e dispositivi > Stampanti e scanner`, seleziona la stampante e scegli **Imposta come predefinita**. Se l'opzione non compare, disattiva prima **Consenti a Windows di gestire la stampante predefinita**.
5. Controlla la coda di stampa. Nella stessa schermata seleziona la stampante, apri **Apri coda di stampa** e, se ci sono lavori bloccati, usa il menu `...` e scegli **Annulla tutto**. Poi invia una sola pagina di prova.
6. Riavvia lo Spooler di stampa. Cerca **Servizi** nella barra delle applicazioni, scorri fino a **Spooler di stampa**, fai clic con il pulsante destro e scegli **Riavvia**. Riprova a stampare la pagina di prova.
7. Se resta offline, rimuovi e reinstalla la stampante. In `Stampanti e scanner` selezionala, scegli **Rimuovi** e conferma; poi, con la stampante accesa e collegata, usa **Aggiungi dispositivo** e segui le istruzioni. Al termine, riavvia anche il PC e riprova.

## Consigli per evitare che la stampante torni offline

- Non collegare la stampante alla rete Wi-Fi ospiti: spesso isola i dispositivi e impedisce al computer di vederla.
- Dopo un cambio di router, password Wi-Fi o nome della rete, aggiorna subito la connessione dal pannello della stampante.
- Se un documento non parte, non inviarne altri dieci: apri la coda e annulla il lavoro bloccato, altrimenti la fila cresce e il problema sembra più grave.

## Cosa fare se la stampante resta offline?

**Se la stampante non compare affatto in Windows**, controlla prima alimentazione, cavo o Wi-Fi dal suo display. Poi usa **Aggiungi dispositivo**: se non viene trovata, il problema è di rete o di collegamento, non della coda. **Se stampa da un altro computer ma non dal tuo**, concentra i controlli sul tuo PC: coda, spooler e reinstallazione della sola registrazione locale. **Se il display della stampante mostra un errore**, risolvi prima quello — carta inceppata, coperchio aperto, toner o cartuccia da sostituire — perché Windows continuerà a segnalarla non pronta. **Se hai un PC ARM, per esempio un Copilot+ PC**, Microsoft avverte che alcuni programmi di installazione del produttore non riescono ad aggiungere la stampante: in quel caso aggiungila dalle impostazioni di Windows, seguendo le indicazioni Microsoft, invece di usare l'installer del produttore. Se invece il problema è che il computer è connesso ma non naviga, può esserti utile la nostra guida sul [Wi-Fi connesso senza internet](/guide/wifi-connesso-senza-internet/).

## Riferimenti ufficiali

- Microsoft Support, [Risoluzione dei problemi relativi alla stampante offline in Windows](https://support.microsoft.com/it-it/windows/hardware/printer/troubleshooting-offline-printer-problems-in-windows) — procedura completa citata in questa guida, verificata il 26 dicembre 2026.
- Per driver ed errori specifici, usa la pagina di supporto del produttore cercando il modello esatto sull'etichetta.

Se resta offline, annota modello, collegamento e messaggio di Windows per il tecnico. Per i dispositivi aziendali puoi [scriverci dal modulo di contatto](/contatti/#modulo).

## FAQ rapide sulla stampante offline

### Perché la stampante è offline anche se è accesa?

Perché Windows non riesce a raggiungerla o a inviarle lavori: rete Wi-Fi diversa, coda bloccata o spooler fermo sono le cause più comuni, come elenca la procedura Microsoft citata sopra.

### Devo reinstallare i driver come prima cosa?

No. Prima prova strumento automatico, riavvio della stampante, controllo della rete, coda e spooler. La rimozione e reinstallazione è l'ultimo passaggio della procedura Microsoft.

### Annullare la coda cancella i miei documenti?

Annulla i lavori in attesa di stampa, non i file salvati sul computer. Potrai ristampare i documenti dai file originali.
