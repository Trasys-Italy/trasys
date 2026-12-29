---
title: "Aggiornare l'iPad a dicembre 2026: la versione per il tuo modello"
description: "Apple ha rilasciato aggiornamenti di sicurezza per quasi tutti gli iPad il 21 dicembre 2026: quale versione spetta al tuo modello e come installarla."
published: 2026-12-29T13:09:00+01:00
author: Redazione Trasys
draft: false
social: "Non tutti gli iPad ricevono lo stesso aggiornamento: Apple ha rilasciato quattro versioni diverse il 21 dicembre. Ecco quale spetta al tuo modello."
---

![iPad con Apple Pencil appoggiato a una parete chiara](/corporate/articolo-aggiornare-ipad-ipados-dicembre-2026.webp)

**Aggiornare l'iPad** in questi giorni è più semplice di quanto sembri, ma c'è un tranello: il 21 dicembre 2026 Apple ha rilasciato aggiornamenti di sicurezza diversi a seconda del modello, da iPadOS 27.3.1 per gli iPad recenti fino a iPadOS 17.7.12 per quelli più vecchi. Questa guida ti aiuta a capire quale versione spetta al tuo iPad e a installarla in sicurezza, anche se il tablet lo usi solo ogni tanto.

*Foto di copertina: Ajay Suresh, licenza Creative Commons Attribution 2.0, via Wikimedia Commons; ritagliata e con logo Trasys in sovrapposizione.*

## Perché aggiornare l'iPad adesso

L'aggiornamento principale, iPadOS 27.3.1, corregge tre problemi di sicurezza, come elenca il [bollettino ufficiale Apple](https://support.apple.com/en-asia/150281). Il più serio riguarda il componente di backup: elaborare un database SQLite costruito ad arte poteva portare all'esecuzione di codice arbitrario sul dispositivo (`CVE-2026-145459`), e Apple dichiara di essere a conoscenza di una segnalazione secondo cui il problema potrebbe essere stato sfruttato in un attacco estremamente sofisticato contro persone specifiche, su versioni di iOS precedenti alla 27.3. Le altre due correzioni riguardano la validazione dei certificati (`CVE-2026-114015`), che poteva permettere l'intercettazione del traffico a un attaccante in posizione privilegiata sulla rete, e WebKit (`CVE-2026-145443`).

La buona notizia è che Apple non ha lasciato indietro gli iPad più vecchi: la correzione sui certificati è arrivata anche per i modelli che non possono installare iPadOS 27, con versioni dedicate. Vale quindi la pena controllare anche un iPad che sembrava ormai fuori dai giochi.

## Quale versione spetta al tuo iPad

Secondo la [pagina ufficiale degli aggiornamenti di sicurezza Apple](https://support.apple.com/en-gb/100100), tutti rilasciati il 21 dicembre 2026, la mappa è questa:

| Il tuo iPad | Versione da installare |
| --- | --- |
| iPad Pro 12,9" (4ª generazione e successive), iPad Pro 11" (2ª generazione e successive), iPad Air (4ª generazione e successive), iPad (9ª generazione e successive), iPad mini (6ª generazione e successive) | iPadOS 27.3.1 |
| iPad Pro 12,9" (3ª generazione), iPad Pro 11" (1ª generazione), iPad Air (3ª generazione), iPad (8ª generazione), iPad mini (5ª generazione) | iPadOS 26.7.5 |
| iPad (7ª generazione) | iPadOS 18.7.13 |
| iPad Pro 12,9" (2ª generazione), iPad Pro 10,5", iPad (6ª generazione) | iPadOS 17.7.12 |

Se non ricordi il modello esatto, apri `Impostazioni > Generali > Info`: trovi nome del modello e versione di iPadOS installata. Apple ricorda anche che, una volta installato un aggiornamento, non è possibile tornare alla versione precedente.

## Prerequisiti prima di aggiornare l'iPad

- Un backup recente, su iCloud o sul computer: Apple lo indica come primo passaggio nella sua [guida ufficiale all'aggiornamento di iPhone e iPad](https://support.apple.com/it-it/118575).
- L'iPad collegato all'alimentazione e connesso a internet tramite Wi-Fi.
- Il codice di sblocco del dispositivo, se richiesto durante l'installazione.
- Qualche minuto in cui non ti serve usare il tablet: durante l'installazione l'iPad si riavvia e non è utilizzabile.
- Se l'iPad è aziendale o scolastico e gestito da altri, verifica con chi lo amministra prima di aggiornare.

## Procedura per aggiornare l'iPad

1. Esegui il backup del dispositivo usando iCloud o il computer, e verifica che sia completato prima di continuare.
2. Collega l'iPad all'alimentazione e connettiti a una rete Wi-Fi affidabile, evitando reti pubbliche per un aggiornamento di sicurezza.
3. Apri `Impostazioni > Generali > Aggiornamento software`. La schermata mostra la versione attualmente installata e se un aggiornamento è disponibile.
4. Se è disponibile un aggiornamento, tocca **Scarica e installa** e segui le istruzioni sullo schermo, inserendo il codice di sblocco se richiesto.
5. Al termine del riavvio, torna in `Impostazioni > Generali > Info` e verifica che la versione corrisponda a quella prevista per il tuo modello nella tabella qui sopra.

## Consigli per restare aggiornato senza pensarci

- Attiva gli aggiornamenti automatici in `Impostazioni > Generali > Aggiornamento software > Aggiornamenti automatici`: Apple indica l'installazione automatica notturna, con iPad in carica e in Wi-Fi, come il modo migliore per ricevere correzioni di sicurezza e bug.
- Se in casa hai anche un iPhone, controlla pure quello: la stessa correzione è arrivata con iOS 27.3.1, come spieghiamo nella guida su [come aggiornare l'iPhone a iOS 27.3.1](/guide/aggiornare-iphone-ios-27-3-1-sicurezza/).
- Se lo spazio libero è poco, l'aggiornamento può chiedere di rimuovere temporaneamente alcune app: Apple spiega che, toccando Continua, le app vengono reinstallate automaticamente al termine; in alternativa puoi liberare spazio manualmente prima di riprovare.

## Cosa fare se l'aggiornamento non compare?

Se la schermata Aggiornamento software non propone nulla, prima verifica in `Impostazioni > Generali > Info` di non avere già la versione prevista per il tuo modello. Se sei su una versione precedente e l'aggiornamento non compare, Apple avverte che connessioni VPN o proxy possono impedire al dispositivo di contattare i server di aggiornamento: disattivali e riprova su una rete Wi-Fi normale. Se ancora non compare, puoi aggiornare collegando l'iPad al computer, seguendo la stessa guida ufficiale Apple citata nei prerequisiti. Se il tuo iPad è più vecchio dei modelli in tabella, non riceve questi aggiornamenti: usalo con cautela per attività sensibili e valuta con chi lo gestisce se è il momento di sostituirlo.

## Riferimenti ufficiali

- Apple, [contenuti di sicurezza di iOS 27.3.1 e iPadOS 27.3.1](https://support.apple.com/en-asia/150281) (21 dicembre 2026): le tre correzioni e i modelli compatibili.
- Apple, [aggiornamenti di sicurezza](https://support.apple.com/en-gb/100100): elenco completo delle versioni del 21 dicembre 2026 per ciascun modello di iPad.
- Apple, [aggiorna l'iPhone o l'iPad](https://support.apple.com/it-it/118575): procedura ufficiale, backup e aggiornamenti automatici.

## FAQ rapide

**Ho un iPad vecchio: ricevo comunque una correzione?**
Sì, se il tuo modello è in tabella: Apple ha rilasciato versioni dedicate anche per iPad di 6ª e 7ª generazione e per i Pro più datati, tutte il 21 dicembre 2026.

**Devo installare prima iPadOS 27.3 e poi la 27.3.1?**
No: la schermata Aggiornamento software propone direttamente la versione più recente disponibile per il tuo modello.

**L'aggiornamento cancella foto e app?**
No, è un aggiornamento del sistema che conserva i tuoi contenuti. Il backup prima di iniziare resta comunque la regola di sicurezza di base.
