---
title: "Aggiornare l'iPhone a iOS 27.3.1: la guida passo-passo"
description: "iOS 27.3.1, rilasciato il 21 dicembre 2026, corregge tre falle di sicurezza. Quali iPhone lo ricevono e come installarlo in sicurezza."
published: 2026-12-25T22:35:00+01:00
author: Redazione Trasys
draft: false
social: "iOS 27.3.1 corregge tre falle, una forse già sfruttata in attacchi mirati. Controlla se il tuo iPhone è aggiornato: bastano pochi minuti."
---

![iPhone con la schermata Aggiornamento software per installare iOS 27.3.1](/corporate/articolo-aggiornamento-iphone.webp)

**Aggiornare l'iPhone a iOS 27.3.1** è la cosa da fare in questi giorni se hai un iPhone 11 o un modello successivo: Apple ha rilasciato l'aggiornamento il 21 dicembre 2026 e corregge tre problemi di sicurezza, come elenca il [bollettino di sicurezza ufficiale Apple](https://support.apple.com/en-asia/150281). Una delle falle, secondo Apple, potrebbe essere stata sfruttata in un attacco estremamente sofisticato contro persone specifiche, su versioni precedenti a iOS 27.3. Questa guida è per te se vuoi verificare in pochi minuti che il tuo telefono sia a posto, senza perdere dati.

## Perché aggiornare a iOS 27.3.1 senza aspettare

Il bollettino Apple descrive tre correzioni. La prima riguarda il componente di backup: elaborare un database SQLite costruito ad arte poteva portare all'esecuzione di codice arbitrario sul dispositivo (`CVE-2026-145459`); Apple dichiara di essere a conoscenza di una segnalazione secondo cui il problema potrebbe essere stato sfruttato su versioni precedenti a iOS 27.3. La seconda corregge la validazione dei certificati: un attaccante in una posizione privilegiata sulla rete poteva intercettare il traffico (`CVE-2026-114015`). La terza riguarda WebKit: un sito web poteva determinare l'indirizzo IP dell'utente anche con il Relay privato di iCloud attivo (`CVE-2026-145443`). L'aggiornamento è disponibile per iPhone 11 e modelli successivi e, con lo stesso numero di versione, per gli iPad compatibili con iPadOS 27. Anche se hai installato iOS 27.3 a metà dicembre, ti serve comunque la 27.3.1: è lei a contenere queste correzioni.

## Prerequisiti prima di aggiornare l'iPhone

- Un backup recente, su iCloud o sul computer: Apple lo indica come primo passaggio nella sua [guida ufficiale all'aggiornamento di iPhone e iPad](https://support.apple.com/it-it/118575).
- Il telefono collegato all'alimentazione e connesso a internet tramite Wi-Fi.
- Il codice di sblocco del dispositivo, se richiesto durante l'installazione.
- Qualche minuto in cui non ti serve usare il telefono: durante l'installazione l'iPhone si riavvia e non è utilizzabile.
- Se l'iPhone è aziendale e gestito dall'azienda, verifica con chi lo amministra prima di aggiornare.

## Procedura per installare iOS 27.3.1 sull'iPhone

1. Esegui il backup del dispositivo usando iCloud o il computer, e verifica che sia completato prima di continuare.
2. Collega l'iPhone all'alimentazione e connettiti a una rete Wi-Fi affidabile, evitando reti pubbliche per un aggiornamento di sicurezza.
3. Apri `Impostazioni > Generali > Aggiornamento software`. La schermata mostra la versione attualmente installata e se un aggiornamento è disponibile.
4. Se viene proposto iOS 27.3.1, tocca **Scarica e installa** e segui le istruzioni sullo schermo, inserendo il codice di sblocco se richiesto.
5. Lascia l'iPhone collegato all'alimentazione fino al riavvio completo, senza forzare lo spegnimento durante l'installazione.
6. A riavvio avvenuto, torna in `Impostazioni > Generali > Aggiornamento software` e verifica che la versione installata sia la 27.3.1 e che non vengano proposti altri aggiornamenti.

## Consigli per restare aggiornato in sicurezza

- Attiva gli aggiornamenti automatici da `Impostazioni > Generali > Aggiornamento software > Aggiornamenti automatici`: Apple indica l'opzione **Installa automaticamente**, che scarica e installa durante la notte mentre il telefono è in carica e connesso al Wi-Fi, con una notifica prima dell'installazione.
- Non rimandare gli aggiornamenti che correggono falle già segnalate come sfruttate: sono quelli con la finestra di rischio più concreta.
- Aggiorna anche gli altri dispositivi Apple di casa e ufficio: lo stesso giorno Apple ha rilasciato versioni correttive per iPad e Mac, ciascuna con il proprio numero di versione.

## Cosa fare se l'aggiornamento non compare

Se iOS 27.3.1 non viene proposto, controlla prima il modello: è disponibile per iPhone 11 e successivi. Se hai un iPhone XS, XS Max o XR, l'aggiornamento che ti riguarda è iOS 18.7.13, rilasciato lo stesso 21 dicembre. Se il modello è compatibile ma l'aggiornamento non appare, disattiva eventuali VPN o proxy: Apple avverte che possono impedire al dispositivo di contattare i server di aggiornamento. Se compare un messaggio che chiede di rimuovere temporaneamente delle app per liberare spazio, puoi toccare **Continua**: al termine dell'installazione le app vengono reinstallate automaticamente; in alternativa tocca **Annulla** e libera spazio manualmente, come spiegato anche nella nostra guida sulla [memoria piena dello smartphone](/guide/memoria-piena-smartphone-come-liberare-spazio/). Se l'aggiornamento wireless continua a non comparire, Apple indica la strada del computer: collega l'iPhone con un cavo e aggiorna tramite Finder su Mac o tramite l'app dedicata su Windows.

## Riferimenti ufficiali

- Apple, [Contenuto di sicurezza di iOS 27.3.1 e iPadOS 27.3.1](https://support.apple.com/en-asia/150281) — rilasciato il 21 dicembre 2026.
- Apple, [Aggiorna l'iPhone o l'iPad](https://support.apple.com/it-it/118575) — procedura ufficiale, pubblicata il 23 settembre 2026.
- Apple, [Contenuto di sicurezza di iOS 18.7.13 e iPadOS 18.7.13](https://support.apple.com/en-us/150283) — per iPhone XS, XS Max e XR, rilasciato il 21 dicembre 2026.
- Apple, [Aggiornare iOS su iPhone](https://support.apple.com/it-it/guide/iphone/iph3e504502/18.0/ios/18.0) — dati conservati e impossibilità di tornare alla versione precedente.

## FAQ rapide

**Ho già iOS 27.3: devo aggiornare lo stesso?**
Sì. Le tre correzioni sono contenute nella 27.3.1; restare sulla 27.3 significa non averle.

**L'aggiornamento cancella foto e dati?**
L'aggiornamento è pensato per conservare dati e impostazioni, ma il backup preventivo resta il passaggio che Apple indica per primo: fallo e verifica che sia completato.

**Posso tornare alla versione precedente se qualcosa non mi convince?**
No: una volta installato un aggiornamento software su iPhone, non è possibile riportare il sistema alla versione precedente. È un motivo in più per fare prima il backup.
