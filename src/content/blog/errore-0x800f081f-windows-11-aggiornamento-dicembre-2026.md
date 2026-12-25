---
title: "Come risolvere l'errore 0x800f081f su Windows 11 – Guida passo-passo"
description: "Windows 11 non installa l'aggiornamento di dicembre 2026 e mostra l'errore 0x800f081f? Cosa ha confermato Microsoft e la procedura ufficiale."
published: 2026-12-25T22:30:00+01:00
author: Redazione Trasys
draft: false
social: "Windows 11 non installa l'aggiornamento di dicembre e mostra l'errore 0x800f081f? Microsoft ha attivato un ripristino automatico: ecco cosa fare, in ordine."
---

![PC Windows 11 con l'errore 0x800f081f durante l'installazione dell'aggiornamento di dicembre 2026](/corporate/articolo-errore-windows-update.webp)

L'**errore 0x800f081f su Windows 11** compare quando l'aggiornamento di sicurezza di dicembre 2026 viene scaricato ma non si installa, in alcuni casi dopo aver raggiunto il 99%. Microsoft ha riconosciuto il problema l'11 dicembre 2026 e il 18 dicembre lo ha classificato come mitigato, attivando un ripristino automatico tramite Windows Update, come riportato nella [pagina ufficiale dei problemi noti di Windows 11](https://learn.microsoft.com/it-it/windows/release-health/status-windows-11-26h2). Questa guida è per te se Windows Update continua a riproporre lo stesso aggiornamento senza riuscire a completarlo.

## Perché compare l'errore 0x800f081f su Windows 11

Secondo Microsoft, i dispositivi interessati avevano già installato l'aggiornamento di anteprima di ottobre 2026 (`KB5127936`) e poi non riescono a installare l'aggiornamento di dicembre (`KB5135566`, rilasciato l'8 dicembre 2026) né quelli successivi. Le versioni coinvolte sono Windows 11 26H2, 25H2 e 24H2. Non è quindi, in questo caso specifico, un problema di connessione o di spazio su disco: è un difetto noto dell'aggiornamento, e Microsoft dichiara che la correzione definitiva dell'elemento che attiva l'errore arriverà in un futuro aggiornamento. Nel frattempo valgono due strade ufficiali: lasciare lavorare il ripristino automatico oppure, se non parte, usare l'opzione di reinstallazione integrata descritta più sotto.

## Prerequisiti prima di intervenire su Windows 11

- Un account con permessi di amministratore sul PC.
- Il computer collegato all'alimentazione e a internet, meglio con cavo Ethernet o Wi-Fi stabile.
- Un backup recente dei file personali: Microsoft lo raccomanda prima di qualsiasi procedura di risoluzione dei problemi di Windows Update, nella sua [guida ufficiale alla risoluzione dei problemi di aggiornamento](https://support.microsoft.com/it-it/windows/deployment/updates-lifecycle/troubleshoot-problems-updating-windows).
- Un po' di tempo senza fretta: il ripristino e la reinstallazione possono richiedere un riavvio e non vanno interrotti.
- Se il PC è aziendale e gestito dal reparto IT, fermati e segnala il codice di errore a chi lo amministra prima di procedere.

## Procedura per risolvere l'errore 0x800f081f

1. Apri `Impostazioni > Windows Update` e seleziona **Verifica disponibilità aggiornamenti**. Se Windows propone un ripristino o scarica di nuovo l'aggiornamento, lascialo completare senza spegnere il PC: è il ripristino automatico attivato da Microsoft.
2. Riavvia il computer quando Windows lo richiede, poi torna in `Impostazioni > Windows Update` e verifica di nuovo la disponibilità di aggiornamenti. Se l'aggiornamento di dicembre si installa, hai finito.
3. Se l'errore `0x800f081f` ricompare, apri `Impostazioni > Sistema > Ripristino`. Nella sezione **Risolvere i problemi con Windows Update** seleziona **Reinstalla ora**: Windows scarica e applica un aggiornamento di riparazione per la versione corrente, senza rimuovere app, file personali o impostazioni, come indica Microsoft nella pagina dei problemi noti citata sopra.
4. Segui le istruzioni a schermo e lascia il PC collegato all'alimentazione fino al riavvio completo.
5. Al termine, apri di nuovo `Impostazioni > Windows Update`, seleziona **Verifica disponibilità aggiornamenti** e installa eventuali aggiornamenti rimasti, riavviando quando richiesto.
6. Controlla in `Impostazioni > Windows Update > Cronologia aggiornamenti` che l'aggiornamento di dicembre risulti installato correttamente e che non compaiano nuovi errori.

## Consigli per evitare blocchi di Windows Update

- Non installare gli aggiornamenti di anteprima facoltativi su un PC da lavoro se non ti servono: in questo caso l'anteprima di ottobre è proprio l'elemento comune ai dispositivi colpiti.
- Mantieni un backup aggiornato prima degli aggiornamenti mensili importanti: se qualcosa va storto, i tuoi file restano al sicuro.
- Quando un aggiornamento fallisce, annota codice di errore, data e nome dell'aggiornamento (`KB...`): sono le informazioni che distinguono un problema noto da un guasto del tuo PC e che un tecnico ti chiederà per prime.

## Cosa fare se l'errore 0x800f081f non si risolve

Se l'opzione **Reinstalla ora** non è presente nella schermata di Ripristino, Microsoft rimanda alla sua guida per [risolvere i problemi reinstallando la versione corrente di Windows](https://learn.microsoft.com/it-it/windows/release-health/status-windows-11-26h2), collegata dalla stessa pagina dei problemi noti. Se invece il codice di errore è diverso da `0x800f081f`, non applicare questa procedura alla cieca: esegui prima lo strumento di risoluzione dei problemi da `Impostazioni > Sistema > Risoluzione dei problemi > Altri strumenti di risoluzione dei problemi > Windows Update > Esegui`, come suggerisce la guida Microsoft citata nei prerequisiti. Se il PC non si avvia più correttamente o l'errore si ripete dopo la reinstallazione, è il momento di rivolgersi a un tecnico o al supporto Microsoft, portando con te il codice di errore annotato.

## Riferimenti ufficiali

- Microsoft, [Problemi noti e notifiche di Windows 11, versione 26H2](https://learn.microsoft.com/it-it/windows/release-health/status-windows-11-26h2) — problema aperto l'11 dicembre 2026, mitigato il 18 dicembre 2026.
- Microsoft, [Risoluzione dei problemi di aggiornamento di Windows](https://support.microsoft.com/it-it/windows/deployment/updates-lifecycle/troubleshoot-problems-updating-windows).

## FAQ rapide

**Devo reinstallare Windows da zero?**
No. Per questo errore Microsoft indica il ripristino automatico o la reinstallazione della versione corrente, che conserva app, file e impostazioni. La formattazione non è la strada consigliata.

**Posso ignorare l'aggiornamento di dicembre?**
È un aggiornamento di sicurezza: rimandarlo lascia il PC senza le correzioni che contiene. Se non riesci a installarlo, fai eseguire la procedura a un tecnico invece di lasciarlo in sospeso.

**Il problema è già risolto del tutto?**
Al 18 dicembre 2026 Microsoft lo classifica come mitigato, non chiuso: il ripristino automatico permette l'installazione, ma la correzione definitiva è annunciata in un futuro aggiornamento.
