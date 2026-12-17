<?php
declare(strict_types=1);
// Attivazione con activation-key.txt (procedura Trasys): la funzione del Core, provata su cartelle temporanee.
function ok(bool $c, string $m): void { if (!$c) throw new RuntimeException('FAIL: ' . $m); }
$src = file_get_contents(__DIR__ . '/../backend/index.php');
preg_match('/function activationKeyImport\(.*?\n/s', $src, $m) || throw new RuntimeException('funzione non trovata');
$base = sys_get_temp_dir() . '/tps-ak-' . bin2hex(random_bytes(4));
mkdir("$base/site/backend", 0700, true); mkdir("$base/priv", 0700);
// La funzione usa dirname(__DIR__): la si carica come file dentro site/backend.
file_put_contents("$base/site/backend/f.php", "<?php\n" . $m[0]);
require "$base/site/backend/f.php";
$key = 'Ab3dEf7hIj9kLm2N';
file_put_contents("$base/site/activation-key.txt", "$key\n");
activationKeyImport("$base/priv", true);
ok(!is_file("$base/site/activation-key.txt") && !is_file("$base/priv/activation.token"), 'con amministratore già presente il file si cancella e non attiva');
file_put_contents("$base/site/activation-key.txt", "corta\n");
activationKeyImport("$base/priv", false);
ok(!is_file("$base/priv/activation.token") && !is_file("$base/site/activation-key.txt"), 'chiave non valida rifiutata e cancellata');
file_put_contents("$base/site/activation-key.txt", "$key\n"); touch("$base/site/activation-key.txt", time() - 90000);
activationKeyImport("$base/priv", false);
ok(!is_file("$base/priv/activation.token"), 'file più vecchio di 24 ore ignorato');
file_put_contents("$base/site/activation-key.txt", "$key\n");
activationKeyImport("$base/priv", false);
ok(!is_file("$base/site/activation-key.txt"), 'file pubblico cancellato dopo la lettura');
ok(trim(file_get_contents("$base/priv/activation.token")) === 'sha256:' . hash('sha256', $key), 'sul server resta solo l\'impronta');
ok((fileperms("$base/priv/activation.token") & 0777) === 0600, 'impronta con permessi 0600');
array_map('unlink', glob("$base/site/backend/*")); rmdir("$base/site/backend"); rmdir("$base/site"); unlink("$base/priv/activation.token"); rmdir("$base/priv"); rmdir($base);
echo "activation-key: OK\n";
