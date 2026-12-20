import { defineConfig } from 'astro/config';
import tpsTheme from '@edomea/tps-theme/integration';
import { readFile, writeFile, readdir } from 'node:fs/promises';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

// Overlay temporaneo favicon (specchio del core upakk tema 0.6.2, finché il tarball
// vendor/tps non viene aggiornato): il tema 0.6.1 dichiara favicon.ico 48x48 ma il file
// contiene solo 32x32 e manca una PNG >48x48, quindi Google mostra l'icona generica.
// A fine build generiamo dal master public/favicon.svg ico 16/32/48, favicon-96/32.png e
// apple-touch-icon 180, e allineiamo le dichiarazioni nell'HTML. Da rimuovere quando
// vendor/tps passerà al tema 0.6.2 (che fa lo stesso nel core).
function icoFromPngs(pngs) {
  const header = Buffer.alloc(6);
  header.writeUInt16LE(0, 0); header.writeUInt16LE(1, 2); header.writeUInt16LE(pngs.length, 4);
  let offset = 6 + pngs.length * 16;
  const entries = pngs.map(({ size, data }) => {
    const e = Buffer.alloc(16);
    e[0] = size >= 256 ? 0 : size; e[1] = e[0];
    e.writeUInt16LE(1, 4); e.writeUInt16LE(32, 6);
    e.writeUInt32LE(data.length, 8); e.writeUInt32LE(offset, 12);
    offset += data.length;
    return e;
  });
  return Buffer.concat([header, ...entries, ...pngs.map((p) => p.data)]);
}

function faviconOverlay() {
  return {
    name: 'trasys-favicon-overlay',
    hooks: {
      'astro:build:done': async ({ dir, logger }) => {
        let sharp;
        try { sharp = (await import('sharp')).default; }
        catch { logger.warn('sharp non disponibile: favicon non rigenerate'); return; }
        const outDir = fileURLToPath(dir);
        const svg = await readFile(new URL('./public/favicon.svg', import.meta.url));
        const png = (size) => sharp(svg, { density: 384 }).resize(size, size).png().toBuffer();
        const [p16, p32, p48, p96, p180] = await Promise.all([16, 32, 48, 96, 180].map(png));
        await Promise.all([
          writeFile(join(outDir, 'favicon.ico'), icoFromPngs([{ size: 16, data: p16 }, { size: 32, data: p32 }, { size: 48, data: p48 }])),
          writeFile(join(outDir, 'favicon-96.png'), p96),
          writeFile(join(outDir, 'favicon-32.png'), p32),
          writeFile(join(outDir, 'apple-touch-icon.png'), p180),
        ]);
        // Allinea le dichiarazioni del tema 0.6.1 nell'HTML pubblicato.
        const patch = (html) => html
          .replace(/<link rel="icon" href="(\/favicon\.ico\?v=[^"]+)" sizes="48x48">/,
            '<link rel="icon" href="$1" sizes="16x16 32x32 48x48">')
          .replace(/<link rel="icon" type="image\/png" sizes="32x32" href="(\/favicon-32\.png\?v=([^"]+))">/,
            '<link rel="icon" type="image/png" sizes="96x96" href="/favicon-96.png?v=$2"><link rel="icon" type="image/png" sizes="32x32" href="$1">')
          .replace(/<link rel="apple-touch-icon" href="(\/apple-touch-icon\.png\?v=[^"]+)">/,
            '<link rel="apple-touch-icon" sizes="180x180" href="$1">');
        async function walk(d) {
          for (const e of await readdir(d, { withFileTypes: true })) {
            const p = join(d, e.name);
            if (e.isDirectory()) await walk(p);
            else if (e.name.endsWith('.html')) {
              const html = await readFile(p, 'utf8');
              const next = patch(html);
              if (next !== html) await writeFile(p, next);
            }
          }
        }
        await walk(outDir);
      }
    }
  };
}

export default defineConfig({
  site: process.env.PUBLIC_SITE_URL || 'https://www.trasys.it',
  output: 'static',
  trailingSlash: 'always',
  build: { inlineStylesheets: 'always', format: 'directory' },
  integrations: [tpsTheme(), faviconOverlay()]
});
