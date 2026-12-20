<?php
declare(strict_types=1);
// Modulo contatti (backend/contact-form.php): validazione, oggetto/corpo email,
// rate-limit e controllo origine. Nessuna email reale viene inviata.
require __DIR__ . '/../backend/contact-form.php';
function okc(bool $v, string $why): void { if (!$v) throw new RuntimeException('FAIL: ' . $why); }

$valid = [
    'azienda' => 'Esempio S.r.l.',
    'nome_cognome' => 'Mario Rossi',
    'indirizzo' => 'Via Roma 1',
    'citta' => 'Bergamo',
    'email' => 'mario.rossi@example.com',
    'telefono' => '+39 333 1234567',
    'messaggio' => 'Vorremmo un preventivo per un nuovo sito aziendale.',
    'privacy' => '1',
];
[$data, $errors] = trsContactValidate($valid);
okc($errors === [], 'input valido accettato: ' . json_encode($errors));
okc(trsContactSubject($data) === 'Nuova richiesta dal sito trasys.it - Esempio S.r.l.', 'oggetto con azienda');
$body = trsContactBody($data);
foreach (['Esempio S.r.l.', 'Mario Rossi', 'Via Roma 1', 'Bergamo', 'mario.rossi@example.com', '+39 333 1234567', 'preventivo'] as $bit) {
    okc(str_contains($body, $bit), 'corpo contiene: ' . $bit);
}
okc(strlen($body) <= 8192, 'corpo entro il limite SMTP');

// Privato senza azienda/indirizzo/città: accettato, oggetto con il nome.
$private = $valid;
$private['azienda'] = $private['indirizzo'] = $private['citta'] = '';
[$data2, $errors2] = trsContactValidate($private);
okc($errors2 === [], 'privato senza azienda accettato');
okc(str_contains(trsContactSubject($data2), 'Mario Rossi'), 'oggetto con nome e cognome');

// Campi obbligatori e formati.
foreach (['nome_cognome', 'email', 'telefono', 'messaggio'] as $field) {
    $bad = $valid;
    $bad[$field] = '';
    [, $e] = trsContactValidate($bad);
    okc(isset($e[$field]), 'obbligatorio: ' . $field);
}
$bad = $valid; $bad['email'] = 'non-una-email';
[, $e] = trsContactValidate($bad);
okc(isset($e['email']), 'email non valida rifiutata');
$bad = $valid; $bad['telefono'] = 'abc';
[, $e] = trsContactValidate($bad);
okc(isset($e['telefono']), 'telefono non valido rifiutato');
$bad = $valid; $bad['messaggio'] = 'ciao';
[, $e] = trsContactValidate($bad);
okc(isset($e['messaggio']), 'messaggio troppo breve rifiutato');
$bad = $valid; unset($bad['privacy']);
[, $e] = trsContactValidate($bad);
okc(isset($e['privacy']), 'consenso privacy obbligatorio');

// Header injection e lunghezze.
$bad = $valid; $bad['nome_cognome'] = "Mario\r\nBcc: spam@example.com";
[, $e] = trsContactValidate($bad);
okc(isset($e['nome_cognome']), 'header injection rifiutata');
$bad = $valid; $bad['messaggio'] = str_repeat('a', 3001);
[, $e] = trsContactValidate($bad);
okc(isset($e['messaggio']), 'messaggio oltre limite rifiutato');
$bad = $valid; $bad['azienda'] = ['array'];
[, $e] = trsContactValidate($bad);
okc(isset($e['azienda']), 'valore non stringa rifiutato');

// Origine: stesso host o assente ok, altro host rifiutato.
okc(trsContactOriginOk([], 'www.trasys.it'), 'origine assente accettata');
okc(trsContactOriginOk(['HTTP_ORIGIN' => 'https://www.trasys.it'], 'www.trasys.it'), 'origine stessa accettata');
okc(!trsContactOriginOk(['HTTP_ORIGIN' => 'https://evil.example'], 'www.trasys.it'), 'origine estranea rifiutata');
okc(!trsContactOriginOk(['HTTP_REFERER' => 'https://trasys.it/contatti/'], 'www.trasys.it'), 'referer senza www rifiutato');

// Rate-limit: 5 invii/ora per IP, il sesto bloccato; altro IP libero; finestra scaduta libera.
$d = sys_get_temp_dir() . '/trs-contact-' . bin2hex(random_bytes(4));
mkdir($d);
try {
    $now = 1_800_000_000;
    for ($i = 0; $i < 5; $i++) okc(trsContactRateAllow($d, '203.0.113.7', $now + $i), 'invio ' . ($i + 1) . ' consentito');
    okc(!trsContactRateAllow($d, '203.0.113.7', $now + 10), 'sesto invio bloccato');
    okc(trsContactRateAllow($d, '203.0.113.8', $now + 10), 'altro IP consentito');
    okc(trsContactRateAllow($d, '203.0.113.7', $now + 3700), 'dopo un\'ora di nuovo consentito');
    $raw = (string)file_get_contents($d . '/contact-rate.json');
    okc(!str_contains($raw, '203.0.113'), 'IP mai in chiaro nel file rate-limit');
} finally {
    exec('rm -rf ' . escapeshellarg($d));
}
echo "Modulo contatti: validazione, email, origine, rate-limit — OK\n";
