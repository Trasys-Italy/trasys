// Catalogo dei servizi offerti da Trasys (pagina /servizi-offerti/).
// Niente listino pubblicato (decisione titolare 21/12/2026): prezzo null =
// «Preventivo gratuito su misura». L'unica offerta con prezzo d'ingresso è la
// landing /sito-web-a-partire-da-200-euro/.
export interface ServizioOfferto {
  id: string;
  nome: string;
  perChi: string;
  include: string[];
  serveDalCliente: string;
  prezzo: string | null;
  icona: string; // path SVG 24x24, tratto
}

export const serviziOfferti: ServizioOfferto[] = [
  {
    id: 'google-maps',
    nome: 'Pubblicazione su Google Maps e Profilo Google',
    perChi: 'Attività locali, studi professionali, ristoranti e negozi che devono farsi trovare da chi cerca nella zona.',
    include: [
      'Creazione o rivendicazione della scheda Google dell\'attività e verifica',
      'Categorie, orari, contatti, foto, servizi e descrizione curati',
      'Coerenza di nome, indirizzo e telefono tra scheda, sito e altri profili',
      'Impostazione per rispondere alle recensioni e pubblicare aggiornamenti',
    ],
    serveDalCliente: 'Dati dell\'attività, orari, foto del locale o dello studio e accesso per la verifica Google.',
    prezzo: null,
    icona: '<path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.8"/>',
  },
  {
    id: 'identita-digitale',
    nome: 'Identità digitale',
    perChi: 'Nuove attività, professionisti e imprese che vogliono presentarsi in modo uniforme ovunque.',
    include: [
      'Dominio e email professionale con il nome dell\'attività',
      'Logo e immagine coordinata di base per web e documenti',
      'Profili social e schede (mappe, elenchi) coerenti tra loro',
      'Firma email e presenza uniforme su sito, social e mappe',
    ],
    serveDalCliente: 'Nome dell\'attività, eventuali logo e materiali esistenti, accessi ai profili già aperti.',
    prezzo: null,
    icona: '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4.2-6 8-6s7 2 8 6"/>',
  },
  {
    id: 'siti-web-ecommerce',
    nome: 'Siti web ed e-commerce',
    perChi: 'Aziende, professionisti e negozi che devono presentarsi, raccogliere richieste o vendere online.',
    include: [
      'Sito istituzionale, portale o negozio online responsive e accessibile',
      'Contenuti strutturati, SEO tecnica e prestazioni curate',
      'Moduli di contatto e richieste, catalogo e pagamenti online per l\'e-commerce',
      'Formazione essenziale per aggiornare pagine e prodotti',
    ],
    serveDalCliente: 'Testi, foto e listino prodotti se disponibili; in alternativa li costruiamo insieme.',
    prezzo: null,
    icona: '<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M3 8h18M7 21h10M12 18v3"/>',
  },
  {
    id: 'menu-digitali',
    nome: 'Menù digitali per la ristorazione',
    perChi: 'Ristoranti, pizzerie e bar che vogliono aggiornare il menù senza ristampare.',
    include: [
      'Menù digitale con QR code al tavolo, leggibile da smartphone',
      'Aggiornamento autonomo di piatti, prezzi, allergeni e traduzioni',
      'Collegamento da sito, scheda Google e social del locale',
    ],
    serveDalCliente: 'Menù attuale con piatti, prezzi e allergeni; foto dei piatti se disponibili.',
    prezzo: null,
    icona: '<path d="M6 3v8M3.5 3v4a2.5 2.5 0 0 0 5 0V3M6 11v10M17 3c-2 0-3 3-3 6 0 2 1 3 3 3v9M17 3v18"/>',
  },
  {
    id: 'delivery-pagamenti',
    nome: 'Delivery, ordini e pagamenti dal sito',
    perChi: 'Locali e attività che ricevono ordini online e vogliono presidiare il canale diretto.',
    include: [
      'Ordini e pagamenti direttamente dal sito del locale',
      'Collegamenti alle principali piattaforme di food delivery',
      'Richieste complete e leggibili per ridurre le telefonate di punta',
    ],
    serveDalCliente: 'Menù o catalogo con prezzi, zone e orari di consegna, account sulle piattaforme già usate.',
    prezzo: null,
    icona: '<circle cx="9" cy="20" r="1.6"/><circle cx="17" cy="20" r="1.6"/><path d="M2 3h3l2.6 12.5a1.5 1.5 0 0 0 1.5 1.2h7.9a1.5 1.5 0 0 0 1.5-1.2L20.5 7H6"/>',
  },
  {
    id: 'comunicazione-marketing',
    nome: 'Comunicazione e marketing locale',
    perChi: 'Attività e professionisti che devono farsi conoscere nella propria zona.',
    include: [
      'Scheda Google e profili social curati e coerenti',
      'Contenuti e aggiornamenti per social e sito',
      'Campagne locali mirate, con obiettivi e budget concordati prima',
    ],
    serveDalCliente: 'Accessi ai profili, foto e informazioni su offerte e iniziative.',
    prezzo: null,
    icona: '<path d="m3 11 14-6v14L3 13v-2z"/><path d="M7 13v6a2 2 0 0 0 4 0v-4.5"/>',
  },
  {
    id: 'software-portali',
    nome: 'Software e portali su misura',
    perChi: 'Imprese e studi con processi da organizzare: dati, flussi di lavoro, clienti.',
    include: [
      'Gestionali, CRM, configuratori e portali costruiti sul processo reale',
      'Applicazioni web, desktop e Android, aree riservate per clienti e documenti',
      'API e integrazioni con i sistemi già in uso',
    ],
    serveDalCliente: 'Descrizione del processo attuale e degli utenti che useranno lo strumento.',
    prezzo: null,
    icona: '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/>',
  },
  {
    id: 'ai-automazione',
    nome: 'AI e automazione dei processi',
    perChi: 'Imprese che vogliono ridurre attività ripetitive senza perdere il controllo.',
    include: [
      'Analisi delle attività automatizzabili e dei punti di decisione umana',
      'Strumenti per documenti, classificazione e integrazione tra sistemi',
      'Verifiche, autorizzazioni e supervisione progettate dall\'inizio',
    ],
    serveDalCliente: 'Esempi reali dell\'attività da automatizzare e criteri per giudicare il risultato.',
    prezzo: null,
    icona: '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 15l.9 2.6L22.5 18.5l-2.6.9L19 22l-.9-2.6-2.6-.9 2.6-.9z"/>',
  },
  {
    id: 'cloud-backup',
    nome: 'Cloud, backup e telecomunicazioni',
    perChi: 'Aziende e studi che devono proteggere dati e continuità operativa.',
    include: [
      'Connettività, telefonia IP e VoIP, dispositivi connessi',
      'Backup e protezione dei dati con verifiche periodiche',
      'Integrazioni tra sede, cloud e strumenti di lavoro',
    ],
    serveDalCliente: 'Situazione attuale di rete, telefoni e archivi da proteggere.',
    prezzo: null,
    icona: '<path d="M7 18a4.5 4.5 0 0 1-.4-9A6 6 0 0 1 18.3 11 3.8 3.8 0 0 1 17.5 18z"/>',
  },
  {
    id: 'assistenza-it',
    nome: 'Consulenza e assistenza IT',
    perChi: 'Imprese e professionisti senza un reparto informatico interno.',
    include: [
      'Analisi dei bisogni tecnologici e priorità di intervento',
      'Supporto su computer, reti, posta elettronica e account',
      'Percorso di miglioramento proporzionato a risorse e obiettivi',
    ],
    serveDalCliente: 'Elenco di dispositivi, servizi in uso e problemi ricorrenti.',
    prezzo: null,
    icona: '<path d="M4 13a8 8 0 0 1 16 0"/><rect x="3" y="13" width="4" height="7" rx="2"/><rect x="17" y="13" width="4" height="7" rx="2"/><path d="M19 20a4 4 0 0 1-4 2h-2"/>',
  },
  {
    id: 'videosorveglianza',
    nome: 'Videosorveglianza',
    perChi: 'Negozi, locali e aziende che devono proteggere spazi e merci.',
    include: [
      'Valutazione degli spazi e dei punti da coprire',
      'Configurazione di telecamere e registrazione',
      'Accesso alle immagini da postazione e smartphone',
    ],
    serveDalCliente: 'Planimetria o sopralluogo degli spazi da proteggere.',
    prezzo: null,
    icona: '<path d="M3 8l13-3 2 5-13 3z"/><path d="M8 12v4M5 21h7M8 16v5"/>',
  },
  {
    id: 'digital-signage',
    nome: 'Digital signage',
    perChi: 'Punti vendita e spazi aziendali che comunicano con schermi e ledwall.',
    include: [
      'Configurazione di schermi e ledwall per punti vendita e spazi aziendali',
      'Gestione dei contenuti grafici e degli aggiornamenti',
      'Comunicazione visiva coordinata con sito e social',
    ],
    serveDalCliente: 'Spazi e superfici disponibili, contenuti e messaggi da comunicare.',
    prezzo: null,
    icona: '<rect x="2.5" y="4" width="19" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>',
  },
];
