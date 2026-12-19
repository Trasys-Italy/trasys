#!/bin/sh
# Pacchetto di pubblicazione di www.trasys.it: sito statico costruito + TPS Core (senza e-commerce) + plugin TPS,
# con il .cpanel.yml che lo installa nella cartella del dominio. Adattato da edomea/upakk scripts/release-package.sh.
#   sh scripts/release-package.sh <cartella del dominio sotto la home> <cartella privata dell'ambiente sotto la home> <commit>
# Si lancia dopo la build (dist/). Scrive release/ (public/ + .cpanel.yml + README.md).
set -eu
DOCROOT_DIR="$1"; PRIVATE_ENV="$2"; SHA="$3"
case "$DOCROOT_DIR$PRIVATE_ENV" in *..*|/*) echo "percorsi non validi" >&2; exit 2;; esac
rm -rf release
test ! -e dist/backend
test -z "$(find dist -name '*.php')"
mkdir -p release/public
cp -a dist/. release/public/
cp -a backend release/public/backend
find release/public/backend -name '*.md' -delete
sh scripts/build-totp-qr.sh release/public/backend/totp-qr-v1.js
sh scripts/build-editor.sh release/public/backend/editor/vendor
node scripts/editor-photos.mjs --out release/public/backend/content-schemas/photos.json
node scripts/editor-pages.mjs dist --out release/public/backend/content-schemas/pages-index.json
rm -f release/public/backend/content-schemas/redirects-build.txt
test -f release/public/backend/editor/vendor/decap-cms.js
test -f release/public/backend/content-schemas/.htaccess
mkdir -p release/public/backend/plugins
for p in tps/plugins/*/; do id=$(basename "$p"); cp -a "$p" "release/public/backend/plugins/$id"; rm -rf "release/public/backend/plugins/$id/tests"; find "release/public/backend/plugins/$id" -name '*.md' -delete; done
python3 scripts/plugin-files-manifest.py release/public/backend/plugins
printf '# Cartella dei plugin TPS: codice incluso dal Core, mai raggiungibile dal web.\n# Per escludere un plugin che blocca il pannello: cancella o rinomina la sua cartella (FTP o File Manager di cPanel).\nRequire all denied\n' > release/public/backend/plugins/.htaccess
for p in release/public/backend/plugins/*/; do test -f "$p.htaccess"; done
test -f release/public/backend/tools/.htaccess
echo "$SHA" > release/public/version.txt
PHP=/opt/cpanel/ea-php84/root/usr/bin/php
cat > release/.cpanel.yml <<YML
---
deployment:
  tasks:
    - export DEPLOYPATH=\$HOME/${DOCROOT_DIR}/
    - /usr/bin/rsync -a --delete --exclude=.well-known --exclude=/.htaccess --exclude=error_log --exclude=/backend/plugins/ --exclude=/media/ --exclude=/cgi-bin/ --exclude=/activation-key.txt public/ \$DEPLOYPATH
    - /bin/mkdir -p \$DEPLOYPATH/backend/plugins
    - /usr/bin/rsync -a public/backend/plugins/.htaccess \$DEPLOYPATH/backend/plugins/.htaccess
    - $PHP \$DEPLOYPATH/backend/tools/canonical-host.php \$DEPLOYPATH
    - $PHP \$DEPLOYPATH/backend/tools/content-run.php search >> \$HOME/${PRIVATE_ENV}/search.log 2>&1 || true
YML
for d in release/public/backend/plugins/*/; do id=$(basename "$d"); printf '    - /usr/bin/rsync -a --delete public/backend/plugins/%s/ $DEPLOYPATH/backend/plugins/%s/\n' "$id" "$id" >> release/.cpanel.yml; done
echo "Branch generato dal workflow 'Pubblica sito (cPanel)' a partire da $SHA. Non modificare a mano." > release/README.md
