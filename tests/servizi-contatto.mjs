// Preselezione servizio modulo contatti: slug canonici del catalogo (12),
// opzione landing 200 €, alias plausibili e fallback per sconosciuti.
// Esecuzione: node tests/servizi-contatto.mjs
import { serviziContatto, aliasServizi, risolviServizio } from '../src/data/servizi-contatto.js';
import { serviziOfferti } from '../src/data/servizi-offerti.ts';

let fail = 0;
const ok = (cond, why) => { if (!cond) { fail++; console.error('FAIL:', why); } };

// I 12 servizi del catalogo devono preselezionarsi con il loro slug.
ok(serviziOfferti.length === 12, `catalogo: attesi 12 servizi, trovati ${serviziOfferti.length}`);
for (const s of serviziOfferti) ok(risolviServizio(s.id) === s.id, `slug catalogo ${s.id}`);
// Opzioni extra del form.
for (const id of ['sito-web-200-euro', 'soluzione-personalizzata']) {
  ok(risolviServizio(id) === id, `opzione extra ${id}`);
  ok(serviziContatto.some(([v]) => v === id), `opzione presente in select: ${id}`);
}
// Ogni alias punta a uno slug canonico e si risolve.
for (const [alias, target] of Object.entries(aliasServizi)) {
  ok(risolviServizio(alias) === target, `alias ${alias} -> ${target}`);
}
// Varianti citate nell'audit e normalizzazione.
ok(risolviServizio('google-maps-profilo-google') === 'google-maps', 'alias audit google-maps-profilo-google');
ok(risolviServizio('siti-web-e-commerce') === 'siti-web-ecommerce', 'alias audit siti-web-e-commerce');
ok(risolviServizio(' Menù Digitali ') === 'menu-digitali', 'accenti/spazi/maiuscole');
ok(risolviServizio('SITO_WEB_200_EURO') === 'sito-web-200-euro', 'underscore e maiuscole');
// Fallback pulito.
for (const bad of ['', null, undefined, 'servizio-inesistente', '"><script>', 'google']) {
  ok(risolviServizio(bad) === '', `fallback per ${JSON.stringify(bad)}`);
}
if (fail) process.exit(1);
console.log(`Preselezione servizio: 12 catalogo + landing + ${Object.keys(aliasServizi).length} alias + fallback — OK`);
