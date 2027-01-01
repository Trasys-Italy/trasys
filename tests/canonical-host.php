<?php
declare(strict_types=1);
// Redirect host canonico (backend/tools/canonical-host.php, avviato dal deploy cPanel):
// blocco inserito in testa al .htaccess, resto intatto, seconda esecuzione senza
// modifiche, blocco vecchio sostituito e non duplicato.
require __DIR__ . '/../backend/tools/canonical-host.php';
function ok(bool $v, string $why): void { if (!$v) throw new RuntimeException('FAIL: ' . $why); }
$d = sys_get_temp_dir() . '/trs-canonical-' . bin2hex(random_bytes(4));
mkdir($d);
try {
    $base = "Options -Indexes\nDirectoryIndex index.html index.php\n";
    file_put_contents("$d/.htaccess", $base);
    ok(trsCanonicalApply($d, 'trasys.it', 'www.trasys.it') === true, 'prima inserzione');
    $ht = (string)file_get_contents("$d/.htaccess");
    ok(str_starts_with($ht, TRS_CANONICAL_BEGIN), 'blocco in testa');
    ok(str_contains($ht, 'RewriteCond %{HTTP_HOST} ^trasys\\.it$ [NC]'), 'condizione host senza www');
    ok(str_contains($ht, 'RewriteRule ^ https://www.trasys.it%{REQUEST_URI} [R=301,L]'), 'redirect 301 con percorso');
    ok(str_contains($ht, 'RewriteRule ^guide/?$ https://www.trasys.it/blog/ [R=301,L]')
        && str_contains($ht, 'RewriteRule ^guide/([a-z0-9-]+)/?$ https://www.trasys.it/blog/$1/ [R=301,L]')
        && strpos($ht, '^guide/?$') < strpos($ht, 'RewriteCond %{HTTP_HOST}'), '301 da /guide/ a /blog/ prima del redirect dell\'host');
    ok(str_starts_with((string)file_get_contents(__DIR__ . '/../public/.htaccess'), trsCanonicalBlock('trasys.it', 'www.trasys.it')), 'public/.htaccess ha lo stesso blocco');
    ok(str_contains($ht, '!^/\\.well-known/'), 'well-known escluso');
    ok(str_ends_with($ht, $base) && is_file("$d/.htaccess.tps-bak"), 'regole esistenti intatte e copia di sicurezza');
    ok(trsCanonicalApply($d, 'trasys.it', 'www.trasys.it') === false, 'idempotente');
    ok((string)file_get_contents("$d/.htaccess") === $ht, 'seconda esecuzione senza modifiche');
    // blocco vecchio con host diverso: si sostituisce, non si duplica
    ok(trsCanonicalApply($d, 'trasys.it', 'www2.trasys.it') === true, 'sostituzione blocco');
    $ht = (string)file_get_contents("$d/.htaccess");
    ok(substr_count($ht, TRS_CANONICAL_BEGIN) === 1 && str_contains($ht, 'https://www2.trasys.it') && !str_contains($ht, 'https://www.trasys.it%'), 'un solo blocco aggiornato');
    // dominio uguale all'host canonico: nessuna regola
    ok(trsCanonicalApply($d, 'www.trasys.it', 'www.trasys.it') === false, 'nessun redirect se già canonico');
    // host non valido: rifiutato
    try { trsCanonicalApply($d, 'trasys.it; rm', 'www.trasys.it'); ok(false, 'host non valido accettato'); }
    catch (RuntimeException $e) { ok(str_contains($e->getMessage(), 'non valido'), 'host non valido rifiutato'); }
    // .htaccess assente: si crea con il solo blocco
    unlink("$d/.htaccess");
    ok(trsCanonicalApply($d, 'trasys.it', 'www.trasys.it') === true && str_contains((string)file_get_contents("$d/.htaccess"), '[R=301,L]'), 'file creato');
    // Regressione 20/12/2026: dentro /backend/ valgono le regole Rewrite della
// sottocartella (passthrough Authorization), non quelle della root: il redirect
// canonico deve stare anche in backend/.htaccess, prima del passthrough.
$backendHt = (string)file_get_contents(__DIR__ . '/../backend/.htaccess');
ok(str_contains($backendHt, 'RewriteCond %{HTTP_HOST} ^trasys\\.it$ [NC]'), 'backend: condizione host senza www');
ok(str_contains($backendHt, 'RewriteRule ^ https://www.trasys.it%{REQUEST_URI} [R=301,L]'), 'backend: redirect 301 a www');
ok(strpos($backendHt, 'host canonico backend') < strpos($backendHt, 'Authorization passthrough'), 'backend: redirect prima del passthrough');
echo "Redirect host canonico nel .htaccess: inserimento, idempotenza, sostituzione, host non validi, backend — OK\n";
} finally { exec('rm -rf ' . escapeshellarg($d)); }
