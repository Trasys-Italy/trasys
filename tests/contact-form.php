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

// Campi obbligatori e formati. Email e telefono: almeno uno dei due.
foreach (['nome_cognome', 'messaggio'] as $field) {
    $bad = $valid;
    $bad[$field] = '';
    [, $e] = trsContactValidate($bad);
    okc(isset($e[$field]), 'obbligatorio: ' . $field);
}
$onlyPhone = $valid; $onlyPhone['email'] = '';
[$dp, $ep] = trsContactValidate($onlyPhone);
okc($ep === [], 'solo telefono accettato: ' . json_encode($ep));
okc(str_contains(trsContactBody($dp), 'solo il telefono'), 'corpo senza email: nota telefono');
$onlyEmail = $valid; $onlyEmail['telefono'] = '';
[, $ee] = trsContactValidate($onlyEmail);
okc($ee === [], 'solo email accettata: ' . json_encode($ee));
$noChannel = $valid; $noChannel['email'] = $noChannel['telefono'] = '';
[, $en] = trsContactValidate($noChannel);
okc(isset($en['email'], $en['telefono']), 'senza email né telefono rifiutato su entrambi');
// Servizio: slug canonici, landing 200 €, alias e sconosciuti.
foreach (['google-maps', 'siti-web-ecommerce', 'sito-web-200-euro', 'soluzione-personalizzata'] as $slug) {
    $in = $valid; $in['servizio'] = $slug;
    [$ds, $es] = trsContactValidate($in);
    okc($es === [] && $ds['servizio'] === $slug, 'servizio canonico: ' . $slug);
}
foreach (['google-maps-profilo-google' => 'google-maps', 'siti-web-e-commerce' => 'siti-web-ecommerce',
          'Menù Digitali' => 'menu-digitali', 'sito-200-euro' => 'sito-web-200-euro'] as $alias => $target) {
    okc(trsContactServiceResolve($alias) === $target, "alias $alias -> $target");
}
$bad = $valid; $bad['servizio'] = 'servizio-inesistente';
[, $e] = trsContactValidate($bad);
okc(isset($e['servizio']), 'servizio sconosciuto rifiutato');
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

// Provenienza lead: UTM + ID campagna/inserzione conservati e in email.
$lead = $valid + [
    'utm_source' => 'facebook', 'utm_medium' => 'cpc',
    'utm_campaign' => 'servizi-listino-2026', 'utm_content' => 'menu-digitali-a',
    'utm_term' => 'menu digitale ristorante',
    'campaign_id' => '120210000000001', 'adset_id' => '120210000000002',
    'ad_id' => '120210000000003', 'landing_page' => '/servizi-offerti/',
];
[$data3, $errors3] = trsContactValidate($lead);
okc($errors3 === [], 'lead con provenienza accettato');
okc(($data3['provenienza']['campaign_id'] ?? '') === '120210000000001', 'ID campagna conservato');
okc(($data3['provenienza']['ad_id'] ?? '') === '120210000000003', 'ID inserzione conservato');
$body3 = trsContactBody($data3);
foreach (['Provenienza:', 'facebook', 'servizi-listino-2026', '120210000000001', '120210000000003', '/servizi-offerti/'] as $bit) {
    okc(str_contains($body3, $bit), 'email provenienza contiene: ' . $bit);
}
okc(strlen($body3) <= 8192, 'corpo con provenienza entro il limite SMTP');
// Senza provenienza: nessuna sezione, struttura vuota per la futura coda lead.
okc(($data['provenienza'] ?? null) === [], 'senza parametri provenienza vuota');
okc(!str_contains($body, 'Provenienza:'), 'nessuna sezione provenienza senza dati');
// Provenienza sporca: sanificata/scartata, mai bloccante per il lead.
$dirty = $valid + [
    'utm_source' => "face\r\nbook<script>",
    'utm_campaign' => str_repeat('x', 500),
    'campaign_id' => 'non-numerico', 'ad_id' => ['array'],
    'landing_page' => 'https://evil.example/phish',
];
[$data4, $errors4] = trsContactValidate($dirty);
okc($errors4 === [], 'provenienza sporca non blocca il lead');
okc(!isset($data4['provenienza']['campaign_id']), 'ID campagna non numerico scartato');
okc(!isset($data4['provenienza']['ad_id']), 'ID inserzione non stringa scartato');
okc(!isset($data4['provenienza']['landing_page']), 'landing esterna scartata');
okc(mb_strlen($data4['provenienza']['utm_campaign'] ?? '') === 160, 'utm_campaign troncata a 160');
$body4 = trsContactBody($data4);
okc(!str_contains($body4, '<script>') && !str_contains($body4, "\r"), 'niente markup o ritorni a capo in email');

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
// AntiSpam Cloudflare (simulato): spento = si invia; acceso = serve un controllo valido; non risponde = messaggio con contatti.
require_once __DIR__ . '/../tps/plugins/tps-security/src/TpsSecurity.php';
$tsDir = sys_get_temp_dir() . '/trs-cf-' . bin2hex(random_bytes(4)); mkdir($tsDir, 0700);
file_put_contents($tsDir . '/app.key', base64_encode(random_bytes(32))); chmod($tsDir . '/app.key', 0600);
$cfAction = 'tps_security_test'; $cfDown = false;
$tsSec = TpsSecurity::forInstall($tsDir, ['www.trasys.it'], function ($u, $f) use (&$cfAction, &$cfDown) {
    if ($cfDown) throw new RuntimeException('rete');
    return ['status' => 200, 'body' => json_encode(['success' => str_starts_with($f['response'], 'good'), 'hostname' => 'www.trasys.it', 'action' => $cfAction])];
});
okc(trsContactAntispam(null, '', '') === null && trsContactAntispam($tsSec, '', '') === null, 'protezione spenta: nessun blocco');
okc($tsSec->save('0x4AAAAAAAB_cdEfGhIjKlMn', '0x4AAAAAAAB_cdEfGhIjKlMnOpQrStUvWxYz012345', [], ['contact' => true], 'good-1', '')->allowed, 'protezione accesa');
$cfAction = 'contact';
okc(trsContactAntispam($tsSec, 'good-2', '') === null, 'controllo valido');
foreach (['' => 422, 'good-2' => 422, 'bad' => 422] as $tokenIn => $code) {
    $b = trsContactAntispam($tsSec, (string)$tokenIn, '');
    okc($b !== null && $b[0] === $code && str_contains($b[1], 'contattaci'), 'bloccato: ' . $tokenIn);
}
$cfAction = 'newsletter';
okc(trsContactAntispam($tsSec, 'good-3', '') !== null, 'controllo di un altro modulo rifiutato');
$cfDown = true;
okc((trsContactAntispam($tsSec, 'good-4', '')[0] ?? 0) === 503, 'Cloudflare non risponde');
foreach (glob($tsDir . '/{,.}*', GLOB_BRACE) as $f) if (is_file($f)) unlink($f);
rmdir($tsDir);

echo "Modulo contatti: validazione, email, origine, rate-limit — OK\n";
