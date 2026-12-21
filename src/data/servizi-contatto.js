// Servizi selezionabili nel modulo contatti e alias accettati nel parametro
// ?servizio= (link da catalogo, landing, campagne e varianti plausibili).
// Gli slug canonici coincidono con src/data/servizi-offerti.ts; l'endpoint
// backend/contact-form.php applica la stessa mappa lato server.
export const serviziContatto = [
  ['google-maps', 'Pubblicazione su Google Maps e Profilo Google'],
  ['identita-digitale', 'Identità digitale'],
  ['siti-web-ecommerce', 'Siti web ed e-commerce'],
  ['sito-web-200-euro', 'Sito web professionale a partire da 200 €'],
  ['menu-digitali', 'Menù digitali per la ristorazione'],
  ['delivery-pagamenti', 'Delivery, ordini e pagamenti dal sito'],
  ['comunicazione-marketing', 'Comunicazione e marketing locale'],
  ['software-portali', 'Software e portali su misura'],
  ['ai-automazione', 'AI e automazione dei processi'],
  ['cloud-backup', 'Cloud, backup e telecomunicazioni'],
  ['assistenza-it', 'Consulenza e assistenza IT'],
  ['videosorveglianza', 'Videosorveglianza'],
  ['digital-signage', 'Digital signage'],
  ['soluzione-personalizzata', 'Soluzione web/app personalizzata'],
];

export const aliasServizi = {
  'google-maps-profilo-google': 'google-maps',
  'profilo-google': 'google-maps',
  'google-business-profile': 'google-maps',
  'scheda-google': 'google-maps',
  'identita': 'identita-digitale',
  'brand-identity': 'identita-digitale',
  'siti-web-e-commerce': 'siti-web-ecommerce',
  'siti-web': 'siti-web-ecommerce',
  'sito-web': 'siti-web-ecommerce',
  'e-commerce': 'siti-web-ecommerce',
  'ecommerce': 'siti-web-ecommerce',
  'sito-web-200': 'sito-web-200-euro',
  'sito-200-euro': 'sito-web-200-euro',
  'sito-web-a-partire-da-200-euro': 'sito-web-200-euro',
  'offerta-sito-web': 'sito-web-200-euro',
  'landing-sito-web': 'sito-web-200-euro',
  'menu-digitale': 'menu-digitali',
  'menu-qr': 'menu-digitali',
  'ristorazione': 'menu-digitali',
  'delivery': 'delivery-pagamenti',
  'ordini-online': 'delivery-pagamenti',
  'pagamenti-online': 'delivery-pagamenti',
  'marketing': 'comunicazione-marketing',
  'comunicazione': 'comunicazione-marketing',
  'software': 'software-portali',
  'sviluppo-software': 'software-portali',
  'app': 'software-portali',
  'gestionali': 'software-portali',
  'ai': 'ai-automazione',
  'intelligenza-artificiale': 'ai-automazione',
  'automazione': 'ai-automazione',
  'cloud': 'cloud-backup',
  'backup': 'cloud-backup',
  'telecomunicazioni': 'cloud-backup',
  'assistenza': 'assistenza-it',
  'consulenza-it': 'assistenza-it',
  'telecamere': 'videosorveglianza',
  'signage': 'digital-signage',
  'ledwall': 'digital-signage',
  'personalizzata': 'soluzione-personalizzata',
  'soluzioni-personalizzate': 'soluzione-personalizzata',
};

const canonici = new Set(serviziContatto.map(([id]) => id));

/** Normalizza uno slug: minuscole, accenti rimossi, separatori a trattino. */
export function normalizzaSlug(valore) {
  return String(valore ?? '')
    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
    .toLowerCase().trim()
    .replace(/[\s_]+/g, '-')
    .replace(/[^a-z0-9-]/g, '')
    .replace(/-+/g, '-')
    .replace(/^-|-$/g, '');
}

/** Slug canonico per ?servizio=, oppure '' se sconosciuto (fallback pulito). */
export function risolviServizio(valore) {
  const slug = normalizzaSlug(valore);
  if (canonici.has(slug)) return slug;
  return aliasServizi[slug] ?? '';
}
