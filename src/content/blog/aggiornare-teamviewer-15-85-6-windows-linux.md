---
title: "Aggiornare TeamViewer alla 15.85.6: guida passo-passo"
description: "TeamViewer va aggiornato alla 15.85.6: il CSIRT Italia segnala due falle alte. Come controllare la versione e aggiornare in sicurezza."
published: 2026-12-29T13:03:00+01:00
author: Redazione Trasys
draft: false
social: "Usi TeamViewer per assistenza a distanza? Il CSIRT Italia segnala due falle di gravità alta: controlla di essere alla versione 15.85.6."
---

![Computer portatile su una scrivania ordinata, pronto per una sessione di assistenza a distanza](/corporate/articolo-aggiornare-teamviewer-15-85-6.webp)

*Foto: Norbert Levajsics, via Unsplash/Wikimedia Commons, licenza CC0; ritagliata e con logo Trasys in sovrapposizione.*

**Aggiornare TeamViewer alla 15.85.6** è il controllo da fare in questi giorni se usi TeamViewer Remote, Tensor o ONE su Windows o Linux . Il 22 dicembre 2026 il CSIRT Italia ha pubblicato l'alert `AL06/261222/CSIRT-ITA`: due vulnerabilità di gravità alta, corrette dagli aggiornamenti di sicurezza, potrebbero consentire a un attaccante locale di elevare i propri privilegi sul sistema. Questa guida è per te se gestisci il tuo computer o quelli di uno studio o di una piccola azienda e vuoi verificare la versione corretta.

## Perché aggiornare TeamViewer alla 15.85.6 senza aspettare

Secondo l'[alert ufficiale del CSIRT Italia](https://www.acn.gov.it/portale/w/risolte-vulnerabilita-in-teamviewer), pubblicato il 22 dicembre 2026, le due vulnerabilità riguardano diversi client dei prodotti TeamViewer Remote, Tensor e ONE e sono classificate come **Privilege Escalation**: in pratica, chi ha già un accesso locale limitato al computer potrebbe ottenere privilegi più alti di quelli consentiti. Le vulnerabilità sono identificate dai codici `CVE-2026-154958` e `CVE-2026-154959`. La raccomandazione del CSIRT, in linea con le dichiarazioni del produttore, è aggiornare i prodotti vulnerabili seguendo il bollettino di sicurezza di TeamViewer. La versione corretta per Full Client, Host e QuickSupport su Windows e Linux è la **15.85.6**. Esistono anche versioni corrette per le linee più vecchie: `15.64.14` per il Full Client 15.64 su Windows 7 e 8, `14.7.48901` per il Full Client 14.7 su Linux e `13.2.154041` per Host 13.2 su Linux. Non basta aver aggiornato "di recente": controlla il numero esatto, soprattutto sui PC con accesso non presidiato.

## Prerequisiti prima di aggiornare TeamViewer

- Sapere quali computer usano TeamViewer: il tuo, quelli dei colleghi e soprattutto quelli con Host attivo per l'accesso non presidiato.
- Permessi di amministratore sui computer da aggiornare, se l'installazione li richiede.
- Un momento in cui interrompere la sessione a distanza non crea problemi: durante l'aggiornamento remoto TeamViewer si chiude e si reinstalla.
- Se TeamViewer è gestito dal tuo fornitore IT o da una console aziendale, coordina l'aggiornamento con chi lo amministra invece di modificarlo in autonomia.

## Procedura per aggiornare TeamViewer e verificare la versione

1. Fai l'elenco dei computer interessati. Includi Full Client, Host e QuickSupport su Windows e Linux: sono i client indicati dal CSIRT Italia per la versione corretta 15.85.6.
2. Controlla la versione installata su ciascun computer prima di aggiornare. Annota il numero completo: ti serve per capire se sei già alla 15.85.6 o su una linea precedente.
3. Avvia l'aggiornamento dal programma o lascia lavorare l'aggiornamento automatico. TeamViewer dichiara che l'auto-update è impostato per impostazione predefinita con controllo settimanale e si configura in `Impostazioni > Impostazioni di questo dispositivo > Impostazioni avanzate`, come spiega la [guida ufficiale TeamViewer all'aggiornamento](https://www.teamviewer.com/nl/global/support/knowledge-base/teamviewer-remote/update/update-teamviewer/).
4. Se devi aggiornare un computer a distanza, collegati e usa il pulsante **Remote update** nella barra degli strumenti della sessione. TeamViewer mostra versione attuale e nuova versione: conferma con **Update**; il programma si chiude sul computer remoto, installa la nuova versione e poi ti ricollega automaticamente.
5. Per molti computer Windows gestiti in azienda, valuta la distribuzione centralizzata. TeamViewer indica il pacchetto MSI, disponibile con licenza Corporate e Tensor, come via migliore per aggiornare più client Windows, e le policy per controllare e installare automaticamente le nuove versioni.
6. Dopo l'aggiornamento, verifica di nuovo il numero di versione su ogni computer. Il controllo è finito solo quando leggi **15.85.6** o una versione successiva, oppure la versione corretta della tua linea legacy.
7. Fai una sessione di prova breve verso un computer aggiornato, per confermare che collegamento e accesso funzionino come prima.

## Consigli per tenere TeamViewer aggiornato in sicurezza

- Lascia attivo l'aggiornamento automatico e, in azienda, gestiscilo con una policy: il controllo settimanale predefinito riduce il rischio di restare indietro.
- Ricontrolla i computer "dimenticati": PC in magazzino, postazioni di reception e Host lasciati attivi per le emergenze sono quelli che più spesso restano a versioni vecchie.
- Dopo ogni alert di sicurezza, verifica il numero di versione invece di fidarti della data dell'ultimo aggiornamento: una versione recente ma non corretta non basta.

## Cosa fare se non riesci ad aggiornare TeamViewer?

**Se il computer usa una linea vecchia**, non installare a caso la prima versione che trovi: per Full Client 15.64 su Windows 7 e 8 la versione corretta indicata dal CSIRT è `15.64.14`; su Linux, `14.7.48901` per la linea 14.7 e `13.2.154041` per Host 13.2. Valuta però con il tuo tecnico il passaggio a un sistema e a una versione supportati, perché Windows 7 e 8 sono sistemi datati. **Se l'aggiornamento automatico non parte**, controlla le impostazioni avanzate indicate nella guida TeamViewer e, in ambito aziendale, le policy applicate al dispositivo. **Se la sessione remota si interrompe durante l'aggiornamento**, è il comportamento previsto dalla procedura Remote update: TeamViewer si chiude per installare e poi ricollega; se non si ricollega, fai verificare sul posto che il computer sia acceso e connesso. **Se TeamViewer è installato dal tuo fornitore di assistenza**, chiedigli conferma scritta dell'aggiornamento alla 15.85.6 su tutti i computer gestiti: è una richiesta semplice e ti lascia una traccia.

## Riferimenti ufficiali

- CSIRT Italia – Agenzia per la Cybersicurezza Nazionale, [Risolte vulnerabilità in TeamViewer, alert AL06/261222/CSIRT-ITA](https://www.acn.gov.it/portale/w/risolte-vulnerabilita-in-teamviewer), pubblicato il 22 dicembre 2026: gravità, prodotti, CVE e versioni corrette citati in questa guida.
- TeamViewer, [Update TeamViewer](https://www.teamviewer.com/nl/global/support/knowledge-base/teamviewer-remote/update/update-teamviewer/): aggiornamento automatico, Remote update e pacchetto MSI, verificato il 26 dicembre 2026.

Per una verifica sui dispositivi aziendali puoi [scriverci dal modulo di contatto](/contatti/#modulo) indicando quanti computer usano TeamViewer e su quali sistemi.

## FAQ rapide su TeamViewer 15.85.6

### Quale versione di TeamViewer devo avere?

Per Full Client, Host e QuickSupport su Windows e Linux, la versione corretta indicata dal CSIRT Italia è la 15.85.6. Per le linee legacy valgono le versioni elencate nella guida.

### L'aggiornamento automatico basta?

TeamViewer dichiara un controllo settimanale predefinito, ma dopo un alert conviene verificare subito il numero di versione su ogni computer, senza aspettare il prossimo controllo.

### Devo aggiornare anche QuickSupport?

Sì: il CSIRT Italia lo elenca tra i client desktop per i quali la versione corretta è la 15.85.6 su Windows e Linux.
