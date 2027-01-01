# Criteri per la ricerca degli argomenti — 2 articoli quotidiani Trasys.it

**Decisione del titolare:** 1 gennaio 2027.
**Linea editoriale:** da oggi si parla **solo di AI**. Trasys è un'azienda
specializzata in AI: tutto il sito ruota su questo posizionamento, blog
incluso.

## I 2 articoli del giorno (entrambi AI, sempre)

Ogni giorno si pubblicano esattamente **2 articoli**, uno per linea, mai due
della stessa linea e mai argomenti fuori dall'AI:

1. **Articolo pratico / problemi AI** — risposta a una query di tendenza su un
   problema, errore o difficoltà d'uso di strumenti AI, di facile risoluzione
   con procedura chiara e verificabile. Esempi: un assistente AI che non
   risponde come atteso, limiti raggiunti, file o documenti non letti,
   automazione che si blocca, impostazioni di privacy da correggere, costi che
   crescono senza controllo, integrazione che smette di funzionare.
2. **Articolo tecnico AI** — guida tecnica su provider e modelli AI, skill,
   plugin, agenti (agent), MCP, API, automazioni, strumenti di sviluppo
   assistito e integrazioni. Taglio pratico e verificabile: cosa fa, come si
   configura e si usa, requisiti, limiti, sicurezza e privacy, costi e
   versioni solo da fonte ufficiale citata con data.

## Esclusioni (non pubblicare più)

- Problemi informatici generici senza legame con l'AI: stampanti, sistemi
  operativi, telefoni, tablet, browser, suite Office, aggiornamenti di
  dispositivi e software non AI.
- Argomenti in cui l'AI è solo nominata di passaggio: il tema centrale deve
  essere l'AI, il suo uso in azienda o il suo ecosistema tecnico.
- Notizie generiche, gossip tecnologico, previsioni e opinioni senza fonte
  ufficiale o senza utilità pratica per aziende e professionisti.
- Benchmark, prezzi, limiti, disponibilità o statistiche non letti in una
  fonte ufficiale aperta e citata. Mai numeri inventati o stimati.

## Ricerca dei trend (ogni giorno, entrambe le linee)

- Raccogliere **12–16 query/temi**: 6–8 per la linea pratica/problemi AI e
  6–8 per la linea tecnica AI.
- Fonti, quando accessibili: documentazione, changelog e release note
  ufficiali dei provider AI; pagine ufficiali di supporto con problemi o
  novità recenti; repository ufficiali; Google Trends, AnswerThePublic,
  Google Keyword Planner, suggerimenti e ricerche correlate dei motori;
  Search Console di Trasys.it per le query reali già intercettate.
- Per ogni query indicare: linea, categoria, fonte + data, priorità
  Alta/Media/Bassa motivata da segnale di trend e urgenza percepita.
- Il volume di ricerca va riportato **solo se la fonte lo mostra davvero**:
  mai stimarlo o inventarlo; se non è disponibile scrivere
  «volume non disponibile». Dichiarare le fonti inaccessibili o a pagamento,
  senza simulare dati di strumenti non consultati.

## Rotazione dei temi

Ruotare nel tempo categorie e sottotemi, evitando ripetizioni ravvicinate:

- **Linea pratica:** assistenti e chatbot AI in azienda; AI per documenti,
  email e contenuti; automazioni AI; AI per vendite, assistenza e CRM;
  privacy, sicurezza e controllo dei costi; errori e limiti frequenti.
- **Linea tecnica:** provider e modelli; skill; plugin; agenti; MCP e
  integrazioni; API e automazioni; sviluppo assistito da AI; valutazione,
  sicurezza e governance dei sistemi AI.

Prima di scegliere, controllare gli articoli già pubblicati sul sito, nella
sezione Post dell'editor e nelle bozze dei giorni precedenti: niente doppioni
né cannibalizzazione. Se un tema esiste già, scegliere un angolo davvero
diverso oppure aggiornare l'articolo esistente invece di crearne uno nuovo.

## Criteri di scelta

Un argomento è pubblicabile solo se:

- è cercato o in tendenza, con segnale documentato da fonte e data;
- risponde a un bisogno reale di aziende e professionisti, coerente con il
  posizionamento Trasys specializzata in AI;
- è risolvibile o spiegabile con procedura verificabile su fonti ufficiali
  aperte e lette davvero;
- non duplica contenuti esistenti e non cannibalizza keyword già presidiate;
- raggiunge la soglia qualità **90/100** con zero problemi bloccanti secondo
  la skill editoriale `blog_editorial`. Se una linea non raggiunge la soglia,
  correggere o sostituire il tema restando nella stessa linea AI.

## Struttura e qualità

- Template: titolo con keyword principale e strumento/tema; introduzione max
  100 parole con keyword nei primi 100 caratteri; prerequisiti; procedura
  numerata con imperativi e comandi/configurazioni in backticks; consigli e
  best practice; «Cosa fare se…?»; riferimenti ufficiali; FAQ 2–3.
- Lunghezza 600–900 parole escluse FAQ e titoli; tono professionale e
  amichevole, «tu» al lettore, gergo solo se spiegato.
- Ogni passaggio verificabile su almeno una fonte ufficiale citata vicino
  all'affermazione. Avvisi di sicurezza per rischi su dati e credenziali:
  mai chiavi API o segreti in chiaro negli esempi.
- Copertina fotografica con licenza verificabile per uso commerciale, logo
  Trasys orizzontale sovrapposto, campo `cover` valorizzato. **Niente SVG,
  niente segnaposto immagine nel testo.**
- URL pubblico: `/blog/<slug>/`.

## SEO

- Keyword e query reali, da Search Console o dai trend raccolti: mai keyword
  inventate, mai keyword stuffing, mai elenchi di keyword in pagina.
- Keyword principale in titolo, introduzione e almeno due sottotitoli, in modo
  naturale.
- Per ogni articolo pubblicato, inserire nel SEO Manager le keyword/query
  reali pertinenti con pagina obiettivo = URL dell'articolo, senza duplicati.

## Pubblicazione e distribuzione

- **Auto-approvazione attiva** (decisione 30 dicembre 2026): gli articoli si
  pubblicano da soli senza approvazione, deposito nella sezione Post
  dell'editor via review-api; comanda l'interruttore del pannello. Tutti gli
  articoli redatti devono essere presenti nella sezione Post, senza duplicati
  e senza ridistribuire quelli già online.
- Verificare live che pagina e copertina rispondano 200 prima di distribuire:
  mai condividere link 404.
- Distribuzione automatica immediata dopo la pubblicazione verificata:
  Pagina Facebook @trasys.it, Instagram @trasys.it e newsletter TPS agli
  iscritti. Contenuti Trasys solo sui canali Trasys, mai incroci con altri
  progetti senza richiesta esplicita.
- Avviso email di pubblicazione avvenuta a developer@trasys.it con titoli,
  punteggi e URL pubblici; dichiarare sempre ciò che non è verificato.
