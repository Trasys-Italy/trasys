// Run after a production build, before packaging.
import assert from 'node:assert/strict';
import { readFileSync, readdirSync } from 'node:fs';
const read = file => readFileSync(file, 'utf8');
const pairs = [['/', '/en/'], ['/guide/', '/en/guides/'], ['/cerca/', '/en/search/'],
  ['/privacy/', '/en/privacy/'], ['/crediti-foto/', '/en/photo-credits/']];
for (const kind of ['pages', 'blog']) {
  for (const file of readdirSync('src/content/' + kind).filter(f => f.endsWith('.md'))) {
    if (/^draft: true$/m.test(read('src/content/' + kind + '/' + file))) continue;
    const slug = file.slice(0, -3);
    const translation = read('src/content/translations/' + kind + '/en/' + file);
    assert.ok(translation.includes('source: "' + slug + '"'), file);
    pairs.push(kind === 'pages' ? ['/' + slug + '/', '/en/' + slug + '/']
      : ['/guide/' + slug + '/', '/en/guides/' + slug + '/']);
  }
}
const sitemap = read('dist/sitemap.xml');
let count = 0;
for (const [it, en] of pairs) {
  for (const path of [it, en]) {
    const english = path === en;
    const html = read('dist' + path + 'index.html');
    assert.ok(html.includes('<html lang="' + (english ? 'en' : 'it') + '"'), path);
    assert.equal(html.match(/<h1\b/g)?.length, 1, path);
    assert.ok(html.includes('href="' + (english ? it : en) + '" hreflang='), path);
    for (const [lang, target] of [['it', it], ['en', en]]) {
      const tag = html.match(new RegExp('<link [^>]*hreflang="' + lang + '"[^>]*>'))?.[0];
      assert.equal(new URL(tag.match(/href="([^"]+)"/)[1]).pathname, target, path);
    }
    if (english) assert.doesNotMatch(html, /P\. IVA IT|TPS project|written in Italian|Website under construction/);
    if (!['/cerca/', '/en/search/', '/crediti-foto/', '/en/photo-credits/'].includes(path))
      assert.ok(sitemap.includes(path + '</loc>'), path);
    for (const [, href] of html.matchAll(/<a\b[^>]*href="(\/[^"]*)"/g)) {
      const dest = new URL(href, 'https://www.trasys.it').pathname;
      assert.ok(pairs.flat().includes(dest), path + ' → ' + dest);
      count++;
    }
  }
}
console.log(pairs.length + ' page pairs, ' + count + ' internal links checked');
