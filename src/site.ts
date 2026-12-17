// Dati del titolare del sito (Trasys S.r.l.). Insieme a src/tps.config.ts sono gli unici dati di identità da cambiare.
export const env: 'production' | 'staging' = import.meta.env.PUBLIC_DEPLOY_ENV === 'production' ? 'production' : 'staging';
export const site = {
  name: 'Trasys',
  owner: 'Trasys S.r.l.',
  ownerAddress: 'Via San Sisto 34, 24126 Bergamo (BG), Italia',
  vat: 'IT07255860962',
  developer: { name: 'Trasys S.r.l.', url: 'https://trasys.it' },
  origin: 'Bergamo',
  email: 'info@trasys.it',
  social: {
    instagram: import.meta.env.PUBLIC_INSTAGRAM_URL || '',
    facebook: import.meta.env.PUBLIC_FACEBOOK_URL || '',
    tiktok: import.meta.env.PUBLIC_TIKTOK_URL || ''
  }
};

// Recapito commerciale pubblico approvato dal titolare.
export const contact = {
  mobile: '+39 351 000 9000',
  tel: 'tel:+393510009000',
  whatsapp: 'https://wa.me/393510009000'
};
