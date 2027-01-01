// node richiesta.mjs <export del database> <Markdown nuovo> <slug> <richiesta in uscita>
// Cambia solo titolo, descrizione e testo: copertina, data di pubblicazione, autore e ogni altro campo restano quelli online.
import fs from 'node:fs';
const [exp, md, slug, out] = process.argv.slice(2);
const old = JSON.parse(fs.readFileSync(exp, 'utf8')).collections.blog.find((c) => c.id === slug);
if (!old) throw new Error('articolo non trovato nel database');
const m = /^---\n([\s\S]*?)\n---\n+([\s\S]+)$/.exec(fs.readFileSync(md, 'utf8').replace(/\r\n/g, '\n'));
if (!m) throw new Error('Markdown senza intestazione');
const field = (k) => JSON.parse(new RegExp(`^${k}: (".*")$`, 'm').exec(m[1])[1]);
const cover = /^!\[[^\]]*\]\(\/media\/[^)\s]+\)/.exec(old.body.trimStart());
if (!cover) throw new Error('copertina attuale non trovata in cima al testo');
if (/\[(immagine|screenshot|schermata|foto)\s*:/i.test(m[2])) throw new Error('segnaposto nel testo nuovo');
if (old.data.draft) throw new Error('articolo non pubblicato');
const data = { ...old.data, title: field('title'), description: field('description') };
const req = { author: 'claude', note: 'Articolo Agent Skill: versione semplice (upakk#203)', publish: false,
  ops: [{ op: 'save', type: 'blog', slug, status: 'published', data, body: `${cover[0]}\n\n${m[2].trim()}\n` }] };
fs.writeFileSync(out, JSON.stringify(req));
console.log(JSON.stringify({ campi: Object.keys(old.data), blocchi: (old.data.blocks ?? []).length, prima: old.body.length, dopo: req.ops[0].body.length, copertina: cover[0] }));
