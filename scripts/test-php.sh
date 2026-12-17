#!/bin/sh
# Test PHP senza database del TPS Core e dei plugin di Trasys (copiati dal master edomea/upakk).
set -eu
cd "$(dirname "$0")/.."
for f in backend/*.php backend/*/*.php; do php -l "$f" >/dev/null; done
for f in tps/plugins/*/src/*.php; do php -l "$f" >/dev/null; done
for t in tps/plugins/*/tests/*.php; do php "$t" >/dev/null; done
for t in tests/*.php; do php "$t" >/dev/null; done
echo "Test PHP: OK"
