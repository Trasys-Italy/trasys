import localiseFooter from './scripts/localise-footer.mjs';
import { defineConfig } from 'astro/config';
import tpsTheme from '@edomea/tps-theme/integration';

export default defineConfig({
  site: process.env.PUBLIC_SITE_URL || 'https://www.trasys.it',
  output: 'static',
  trailingSlash: 'always',
  build: { inlineStylesheets: 'always', format: 'directory' },
  integrations: [tpsTheme(), localiseFooter]
});
