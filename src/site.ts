// Dati del titolare del sito (Trasys S.r.l.). Insieme a src/tps.config.ts sono gli unici dati di identità da cambiare.
export const env: 'production' | 'staging' = import.meta.env.PUBLIC_DEPLOY_ENV === 'production' ? 'production' : 'staging';
export const site = {
  name: 'Trasys',
  owner: 'Trasys S.r.l.',
  ownerAddress: 'Via San Sisto 34, 24126 Bergamo (BG), Italia',
  // Partita IVA: obbligatoria sul sito di un'impresa. Da variabile di build finché non viene confermata.
  vat: import.meta.env.PUBLIC_OWNER_VAT || '',
  developer: { name: 'Trasys S.r.l.', url: 'https://trasys.it' },
  origin: 'Bergamo',
  // DA CONFERMARE con il titolare.
  email: import.meta.env.PUBLIC_CONTACT_EMAIL || 'info@trasys.it',
  social: {
    instagram: import.meta.env.PUBLIC_INSTAGRAM_URL || '',
    facebook: import.meta.env.PUBLIC_FACEBOOK_URL || '',
    tiktok: import.meta.env.PUBLIC_TIKTOK_URL || ''
  }
};
