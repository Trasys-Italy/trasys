// TPS 0.6.1 prints a single legal address and a fixed Italian VAT label.
// Only adapt the English footer in the static site and its TPS publishing models.
import { readFile, readdir, writeFile } from 'node:fs/promises';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

export default {
  name: 'trasys-english-footer',
  hooks: {
    'astro:build:done': async ({ dir }) => {
      const root = fileURLToPath(dir);
      for (const file of await readdir(root, { recursive: true })) {
        if (!file.endsWith('.html') || !file.split(/[\\/]/).includes('en')) continue;
        const path = join(root, file);
        const html = await readFile(path, 'utf8');
        const result = html.replace(/<footer\b[^>]*>[\s\S]*?<\/footer>/g, footer =>
          footer.replace('Bergamo (BG), Italia', 'Bergamo (BG), Italy')
            .replace('P. IVA IT', 'VAT number IT'));
        if (result !== html) await writeFile(path, result);
      }
    }
  }
};
