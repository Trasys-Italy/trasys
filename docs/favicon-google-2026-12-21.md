# Favicon conforme a Google — 2026-12-21

Search Console mostrava icona generica per trasys.it: favicon.ico dichiarata 48x48 ma contenente solo 32x32, SVG non supportata da Google, nessuna PNG >48x48.

- Core Trasys-Italy/upakk PR #162: tema 0.6.2, dichiarazioni corrette e generazione icone in build dal master SVG.
- Trasys PR #28: overlay temporaneo specchio in astro.config.mjs (ico 16/32/48, favicon-96.png, apple 180), da rimuovere quando vendor/tps passera al tema 0.6.2.
- Dopo il deploy: richiesta indicizzazione homepage in Search Console e attesa recrawl Google per icona nel selettore proprieta.
