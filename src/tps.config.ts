// Configurazione del tema TPS per Trasys: marchio, menu e piè di pagina. Solo dati: la grafica è nel tema.
import { defineTheme } from '@edomea/tps-theme/config';
import { site, env } from './site';
import { type Lang, dict, href } from './i18n/config';

const page = (lang: Lang, id: string) => href(lang, 'page', id);

export default defineTheme<Lang>({
  env,
  site,
  brand: {
    logo: '/brand/logo.svg', logoHeader: { width: 138, height: 43 }, logoFooter: { width: 154, height: 48 },
    ogImage: '/brand/og.png', themeColor: '#FFFFFF', photoFallback: '/brand/segnaposto.svg'
  },
  nav(lang) {
    const t = dict(lang).chrome.nav;
    return [[page(lang, 'chi-siamo'), t.about], [page(lang, 'servizi'), t.services], [page(lang, 'progetti'), t.projects],
      [page(lang, 'trasys-labs'), 'Labs'], [href(lang, 'blog'), t.blog], [page(lang, 'contatti'), t.contact]];
  },
  whatsapp: () => 'https://wa.me/393510009000',
  footerLinks(lang) {
    const t = dict(lang).chrome.footer;
    return [
      [{ href: page(lang, 'chi-siamo'), label: t.about }, { href: page(lang, 'servizi'), label: t.services },
        { href: page(lang, 'progetti'), label: t.projects }, { href: page(lang, 'trasys-labs'), label: 'Trasys Labs' }, { href: href(lang, 'blog'), label: t.blog }, { href: href(lang, 'newsletter'), label: 'Newsletter' }, { href: page(lang, 'contatti'), label: t.contact }],
      [{ href: 'tel:+393510009000', label: '+39 351 000 9000' }, { href: 'https://wa.me/393510009000', label: 'WhatsApp' }, { href: page(lang, 'servizi-offerti'), label: 'Servizi offerti' }, { href: page(lang, 'aree-servite'), label: 'Aree servite' }, { href: href(lang, 'privacy'), label: t.privacy }, { href: href(lang, 'credits'), label: t.credits }]
    ];
  },
  cookieScript: '/tps-avviso.js',
  // Articoli: la home mostra gli ultimi 3; copertine (home e indice /blog/) degli articoli senza un'immagine nel testo.
  blog: {
    homePosts: 3,
    covers: {
      'automazione-ai-processi-controllo-umano': { src: '/corporate/apertura-ai-automazione.webp', alt: 'Automazione con intelligenza artificiale sotto controllo umano' },
      'digitalizzare-processi-pmi-da-dove-iniziare': { src: '/corporate/articolo-digitalizzare-pmi.svg', alt: 'Illustrazione: digitalizzazione dei processi di una PMI' },
      'sito-istituzionale-aziendale-come-progettarlo': { src: '/corporate/articolo-sito-istituzionale.svg', alt: 'Illustrazione: progettazione di un sito istituzionale aziendale' },
      'memoria-piena-smartphone-come-liberare-spazio': { src: '/corporate/articolo-memoria-smartphone.svg', alt: 'Illustrazione: memoria dello smartphone quasi piena' },
      'pc-windows-lento-cosa-controllare': { src: '/corporate/articolo-pc-lento.svg', alt: 'Illustrazione: computer lento da controllare' },
      'wifi-connesso-senza-internet': { src: '/corporate/articolo-wifi.svg', alt: 'Illustrazione: connessione Wi-Fi senza internet' }
    }
  }
});
