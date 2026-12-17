// Configurazione del tema TPS per Trasys: marchio, menu e piè di pagina. Solo dati: la grafica è nel tema.
import { defineTheme } from '@edomea/tps-theme/config';
import { site, env, contact } from './site';
import { type Lang, dict, href } from './i18n/config';

const page = (lang: Lang, id: string) => href(lang, 'page', id);

export default defineTheme<Lang>({
  env,
  site,
  brand: {
    logo: '/brand/logo.svg', logoHeader: { width: 140, height: 51 }, logoFooter: { width: 168, height: 61 },
    ogImage: '/brand/og.png', themeColor: '#FFFFFF', photoFallback: '/brand/segnaposto.svg'
  },
  nav(lang) {
    const t = dict(lang).chrome.nav;
    return [[page(lang, 'chi-siamo'), t.about], [page(lang, 'servizi'), t.services], [page(lang, 'progetti'), t.projects],
      [href(lang, 'blog'), t.blog], [page(lang, 'contatti'), t.contact]];
  },
  footerLinks(lang) {
    const t = dict(lang).chrome.footer;
    return [
      [{ href: page(lang, 'chi-siamo'), label: t.about }, { href: page(lang, 'servizi'), label: t.services },
        { href: page(lang, 'progetti'), label: t.projects }, { href: href(lang, 'blog'), label: t.blog }, { href: page(lang, 'contatti'), label: t.contact }],
      [{ href: href(lang, 'privacy'), label: t.privacy }, { href: href(lang, 'credits'), label: t.credits },
        { href: contact.tel, label: `${t.phone}: ${contact.mobile}` }, { href: contact.whatsapp, label: `${t.whatsapp}: ${contact.mobile}` }]
    ];
  },
  cookieScript: '/tps-avviso.js'
});
