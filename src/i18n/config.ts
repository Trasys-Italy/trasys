// Lingue e indirizzi del sito. La lingua principale non ha prefisso; le altre usano /xx/.
// Per aggiungere una lingua: una voce in `locales`, i suoi segmenti, il dizionario in locales/<xx>.json.
import { createI18n } from '@edomea/tps-theme/i18n';
import it from './locales/it.json';

// Sito solo in italiano (17/12/2026): le guide quotidiane sono in italiano. Per riattivare l'inglese: locale, segmenti e dizionario en.
export type Lang = 'it';
// Pagine richieste dal tema: home, blog, post, newsletter, privacy, credits; page = pagine libere del Content Editor (/<slug>/).
export type RouteKey = 'home' | 'blog' | 'post' | 'newsletter' | 'privacy' | 'credits' | 'page' | 'search';

export const i18n = createI18n<Lang, RouteKey, typeof it>({
  defaultLang: 'it',
  locales: { it: { label: 'Italiano', intl: 'it-IT' } },
  segments: {
    it: { home: '', page: ':p', blog: 'guide', post: 'guide/:p', newsletter: 'newsletter', privacy: 'privacy', credits: 'crediti-foto', search: 'cerca' }
  },
  dictionaries: { it }
});
export const { LANGS, DEFAULT_LANG, href, routePath, alternates, dict, fmt, dateIn } = i18n;
