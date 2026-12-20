---
title: "Wi-Fi connesso ma senza internet: modem, linea o dispositivo?"
description: "Diagnosi in ordine del Wi-Fi che risulta connesso ma non naviga: prova con un altro dispositivo, riavvio del modem, spie, VPN, proxy e DNS."
published: 2026-12-17T08:00:00+01:00
author: Redazione Trasys
draft: false
social: "Wi-Fi connesso ma senza internet? La prova che distingue modem, linea e dispositivo, e i controlli in ordine."
---

![Router Wi-Fi con segnale presente ma connessione a internet assente](/corporate/articolo-wifi.svg)

"Connesso, nessuna connessione a Internet" significa che il dispositivo parla con il router, ma qualcosa tra il router e internet non risponde — oppure è il dispositivo stesso a credere che non risponda. Windows, per esempio, verifica la connessione inviando una piccola richiesta a un server su internet: se non riceve risposta, mostra l'avviso, come spiega la [guida Microsoft ai problemi di connessione Wi-Fi](http://support.microsoft.com/kb/870702). Prima di toccare impostazioni, serve una sola prova per capire dove sta il guasto.

## La prova che decide tutto: un altro dispositivo

Prendi un secondo telefono o computer collegato **alla stessa rete Wi-Fi** e prova ad aprire un sito.

- **Non naviga nessun dispositivo**: il problema è a monte, nel modem/router o nella linea. Vai alla sezione sul riavvio del modem.
- **Gli altri navigano, uno solo no**: modem e linea funzionano; il problema è in quel dispositivo. Vai alla sezione dedicata.
- **Navighi solo su alcuni siti o alcune app**: pensa a DNS, VPN o proxy, trattati più sotto.

Attenzione a un tranello: molti smartphone, quando il Wi-Fi non ha internet, passano in silenzio ai dati mobili e sembrano navigare. Per la prova, disattiva i dati mobili sul telefono che usi come confronto, altrimenti il test non vale. Apple indica la stessa verifica come primo passo: se altri dispositivi si collegano alla rete, router e rete funzionano, come si legge nella [guida Apple per i problemi di connessione Wi-Fi su iPhone e iPad](https://support.apple.com/en-us/111786).

## Se non naviga nessuno: riavviare modem e router nel modo giusto

Il riavvio corretto non è spegnere e riaccendere subito. Microsoft descrive la sequenza così:

1. Stacca l'alimentazione del router e del modem (se è un unico apparecchio, basta quello). Se il modem ha una batteria tampone e le spie restano accese, rimuovila.
2. Aspetta **almeno 30 secondi**.
3. Riaccendi prima il modem e attendi che le spie smettano di lampeggiare e si stabilizzino.
4. Riaccendi il router, aspetta qualche minuto e riprova a navigare.

Durante il riavvio tutti i dispositivi collegati resteranno temporaneamente senza rete: in ufficio conviene avvisare prima. Se dopo il riavvio la connessione torna ma cade di nuovo ogni poche ore, annota orari e frequenza: è il tipo di informazione che distingue un modem in difficoltà da un problema di linea, e serve a chi dovrà intervenire.

## Leggere le spie e controllare la linea

Sul modem, la spia chiamata **Internet**, **DSL**, **Fibra** o **WAN** (il nome cambia per modello) dovrebbe essere accesa fissa. Se è spenta, rossa o lampeggia a lungo dopo il riavvio, la linea non sta arrivando correttamente all'apparecchio. In questo caso:

- verifica che il cavo telefonico o della fibra sia ben inserito e non danneggiato, senza forzare i connettori in fibra, che sono delicati;
- controlla su app o sito del tuo operatore se ci sono guasti noti nella zona;
- se il problema persiste, contatta l'assistenza dell'operatore: un guasto di linea non si risolve dalle impostazioni del PC.

Un controllo utile, se puoi farlo in sicurezza, è collegare un computer al modem con un cavo Ethernet: se via cavo navighi e via Wi-Fi no, il problema è nella parte wireless (copertura, interferenze, impostazioni), non nella linea. Microsoft suggerisce questa prova proprio per separare i due casi.

## Se il problema è un solo dispositivo Windows

Procedi dal più semplice al più invasivo, riprovando a navigare dopo ogni passaggio:

1. **Spegni e riaccendi il Wi-Fi** del PC e ricollegati alla rete. Controlla anche che la modalità aereo sia disattivata.
2. **Dimentica la rete e ricollegati**: *Impostazioni → Rete e Internet → Wi-Fi → Gestisci reti note*, seleziona la tua rete, scegli **Ignora**, poi ricollegati inserendo di nuovo la password. Serve quando la configurazione salvata è diventata incoerente, per esempio dopo un cambio di password del router.
3. **Prova l'altra banda**: molti router trasmettono su 2,4 GHz e 5 GHz come reti separate; se una non va, prova l'altra, come suggerisce Microsoft.
4. **Disattiva VPN e proxy**: una VPN bloccata o un proxy manuale rimasto attivo impediscono la navigazione pur con Wi-Fi collegato. Il proxy si controlla in *Impostazioni → Rete e Internet → Proxy*: disattiva eventuali proxy manuali che non hai impostato tu o la tua azienda.
5. **Rinnova l'indirizzo IP e svuota la cache DNS**: dal Prompt dei comandi come amministratore, Microsoft indica i comandi `ipconfig /release`, `ipconfig /renew` e `ipconfig /flushdns`, in quest'ordine. Se con `ipconfig` vedi un indirizzo che inizia con **169.254**, il PC non ha ricevuto un indirizzo dal router: è un indizio preciso, da riferire a chi ti assiste.
6. **Ripristino della rete, solo alla fine**: *Impostazioni → Rete e Internet → Impostazioni di rete avanzate → Ripristino della rete*. Microsoft lo indica come ultimo passaggio: reinstalla le schede di rete, riporta le impostazioni ai valori predefiniti, riavvia il PC e può richiedere di reinstallare il software VPN. Non usarlo come prima mossa.

## Se il problema è un solo smartphone

Su iPhone, Apple consiglia di verificare che Wi-Fi sia attivo e la modalità aereo spenta, provare l'altra frequenza del router se disponibile, e considerare VPN o software di sicurezza installati: se disinstallandoli (e riavviando) la connessione torna, il problema era lì e va risolto con chi fornisce quel software. Il **ripristino delle impostazioni di rete** (*Impostazioni → Generali → Trasferisci o inizializza iPhone → Ripristina → Ripristina impostazioni rete*) cancella tutte le reti Wi-Fi salvate con le password, le impostazioni cellulare e quelle VPN: Apple raccomanda di usarlo solo se le altre soluzioni falliscono, e di consultare l'amministratore di rete se il telefono è aziendale. Su Android la logica è la stessa: modalità aereo on/off, dimentica la rete e ricollegati, disattiva per prova VPN e app di "protezione", e lascia il ripristino di rete come ultima risorsa.

Un caso particolare sono le reti di hotel, bar e aeroporti: sei "connesso" ma finché non accetti le condizioni nella pagina di benvenuto non navighi. Se quella pagina non compare, apri il browser e prova a caricare un sito qualsiasi: di solito la pagina di accesso viene mostrata in quel momento.

## Data, ora e DNS: i due falsi colpevoli

Una data o un'ora sbagliate sul dispositivo possono impedire l'apertura dei siti sicuri (HTTPS) e dare l'impressione che "internet non va", mentre le app già aperte continuano a funzionare. Imposta data e ora automatiche. Se invece alcuni siti si aprono e altri no, o i nomi dei siti non vengono risolti, può essere un problema di DNS: prima di cambiare server DNS a mano, prova lo svuotamento della cache indicato sopra e verifica che non ci sia un DNS manuale impostato da chissà quando. Cambiare DNS è una regolazione reversibile, ma va fatta sapendo cosa si sta cambiando e segnandosi il valore precedente, soprattutto su computer di lavoro.

## Cosa non fare e quando chiamare un tecnico

Non resettare il modem alle impostazioni di fabbrica come prima prova: perdi password Wi-Fi, configurazioni e, in azienda, eventuali impostazioni di rete di cui nessuno ha copia. Non aggiornare il firmware del router mentre la connessione è instabile, e non cambiare canale, password e impostazioni varie tutte insieme: se poi funziona, non saprai perché, e se non funziona avrai aggiunto variabili. Un intervento alla volta, con una prova dopo ciascuno.

Chiama un tecnico o l'operatore quando: nessun dispositivo naviga anche dopo il riavvio corretto e l'operatore non segnala guasti; la spia della linea resta rossa o spenta; le cadute si ripetono con regolarità; il problema riguarda la rete di un ufficio, dove modem, switch e punti di accesso Wi-Fi sono più di uno e un reset improvvisato può fermare il lavoro di tutti. Se il PC è lento anche fuori dalla navigazione, il problema potrebbe non essere la rete: la guida su [cosa controllare quando il PC Windows è lento](/guide/pc-windows-lento-cosa-controllare/) aiuta a separare i due casi, e quella sulla [memoria piena dello smartphone](/guide/memoria-piena-smartphone-come-liberare-spazio/) copre l'altro avviso che compare spesso sugli stessi dispositivi. La pagina dei [servizi per le imprese](/servizi/) descrive le aree di assistenza sulle reti aziendali. Per una verifica della rete aziendale puoi [scriverci dal modulo di contatto](/contatti/#modulo), indicando se il problema riguarda tutti i dispositivi o uno solo e cosa mostrano le spie del modem.

## Fonti

- Microsoft, [Fix Wi-Fi connection issues in Windows](http://support.microsoft.com/kb/870702)
- Apple, [If you can't connect to Wi-Fi on your iPhone or iPad](https://support.apple.com/en-us/111786)
