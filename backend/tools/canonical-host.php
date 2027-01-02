<?php
declare(strict_types=1);
// Host canonico Trasys: inserisce nel .htaccess del sito il redirect 301 dal dominio
// senza "www" all'host di produzione (www.trasys.it), dove gira il pannello TPS, e i 301
// permanenti degli articoli da /guide/ a /blog/ (non toglierli: i motori di ricerca li usano).
// Il deploy cPanel non sovrascrive il .htaccess di root (regole di dominio e blocchi
// del Core restano sul server): questo strumento, avviato dal .cpanel.yml dopo la
// sincronizzazione, mantiene aggiornato solo il blocco marcato qui sotto.
//   php backend/tools/canonical-host.php [cartella del sito]
// Personalizzazione locale Trasys: nessuna modifica al TPS Core.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../content/content-core.php';

const TRS_CANONICAL_BEGIN = '# BEGIN Trasys host canonico (scritto dal deploy: non modificare a mano)';
const TRS_CANONICAL_END = '# END Trasys host canonico';

/** Blocco .htaccess del redirect dal dominio nudo all'host di produzione. */
function trsCanonicalBlock(string $domain, string $canonicalHost): string
{
    $pattern = str_replace('.', '\\.', $domain);
    return TRS_CANONICAL_BEGIN . "\n"
        . "<IfModule mod_rewrite.c>\n"
        . "RewriteEngine On\n"
        // Articoli spostati da /guide/ a /blog/ (directory comune TPS): la regola è del Core ("moved_sections" in backend/site.php);
        // qui sta prima del redirect dell'host, con un solo 301 anche senza www o senza barra finale.
        . implode('', array_map(static fn(string $r): string => $r . "\n", TpsPagePublisher::movedRules(contentMovedSections(), [], "https://$canonicalHost")))
        . "RewriteCond %{HTTP_HOST} ^{$pattern}\$ [NC]\n"
        . "RewriteCond %{REQUEST_URI} !^/\\.well-known/\n"
        . "RewriteRule ^ https://{$canonicalHost}%{REQUEST_URI} [R=301,L]\n"
        . "</IfModule>\n"
        . TRS_CANONICAL_END . "\n";
}

/**
 * Inserisce (o sostituisce) il blocco in testa al .htaccess di $root, lasciando
 * intatto tutto il resto. Ritorna true se il file è cambiato.
 */
function trsCanonicalApply(string $root, string $domain, string $canonicalHost): bool
{
    foreach ([$domain, $canonicalHost] as $host) {
        if (!preg_match('/^[a-z0-9.-]{3,253}$/D', $host)) throw new RuntimeException('host non valido: ' . $host);
    }
    if ($domain === $canonicalHost) return false;
    $file = rtrim($root, '/') . '/.htaccess';
    $cur = is_file($file) ? (string)file_get_contents($file) : '';
    $q = '/' . preg_quote(TRS_CANONICAL_BEGIN, '/') . '.*?' . preg_quote(TRS_CANONICAL_END, '/') . "\n?/s";
    $base = ltrim((string)preg_replace($q, '', $cur), "\n");
    $new = trsCanonicalBlock($domain, $canonicalHost) . ($base === '' ? '' : "\n" . $base);
    if ($new === $cur) return false;
    if ($cur !== '') @copy($file, $file . '.tps-bak');
    $tmp = $file . '.tmp-' . bin2hex(random_bytes(4));
    if (file_put_contents($tmp, $new) === false || !rename($tmp, $file)) {
        @unlink($tmp);
        throw new RuntimeException('scrittura .htaccess non riuscita');
    }
    return true;
}

if (realpath((string)($argv[0] ?? '')) === __FILE__) {
    try {
        $site = require __DIR__ . '/../site.php';
        $domain = (string)($site['domain'] ?? '');
        $canonicalHost = (string)($site['environments']['production']['host'] ?? '');
        $root = (string)($argv[1] ?? dirname(__DIR__, 2));
        $changed = trsCanonicalApply($root, $domain, $canonicalHost);
        echo 'ESITO: OK redirect ' . $domain . ' -> ' . $canonicalHost
            . ($changed ? ' inserito nel .htaccess' : ' già presente nel .htaccess') . "\n";
    } catch (Throwable $e) {
        echo 'ESITO: ERRORE ' . $e->getMessage() . "\n";
        exit(1);
    }
}
