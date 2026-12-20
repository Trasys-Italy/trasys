<?php
declare(strict_types=1);
// Test coda lead del modulo contatti: a plugin spento non registra nulla e
// non solleva errori (l'email resta il canale garantito); external_id stabile
// per i retry dello stesso giorno.
require dirname(__DIR__) . '/backend/lead-queue.php';

function lok(bool $v, string $why): void { if (!$v) throw new RuntimeException('FAIL: ' . $why); }

$data = ['azienda' => 'Studio Prova', 'nome_cognome' => 'Mario Rossi',
    'email' => 'Mario@Example.it', 'telefono' => '+39 333 1234567',
    'messaggio' => 'Vorrei informazioni', 'servizio' => 'google-maps',
    'provenienza' => ['utm_source' => 'facebook', 'campaign_id' => '222']];

lok(trsLeadQueueExternalId($data, '2026-12-20') === trsLeadQueueExternalId($data, '2026-12-20'),
    'external_id stabile per retry');
lok(trsLeadQueueExternalId($data, '2026-12-20') !== trsLeadQueueExternalId($data, '2026-12-21'),
    'external_id diverso altro giorno');

$dir = sys_get_temp_dir() . '/trs-lead-queue-' . bin2hex(random_bytes(4));
mkdir($dir, 0700, true);
try {
    lok(trsLeadQueueEnabled($dir) === false, 'senza stato runtime: spento');
    lok(trsLeadQueueRecord($dir, 'production', $data) === false,
        'plugin spento: nessuna registrazione, nessun errore, email non bloccata');
    file_put_contents($dir . '/plugin-runtime.json',
        json_encode(['plugins' => ['tps-smm' => ['enabled' => true]]]));
    lok(trsLeadQueueEnabled($dir) === true, 'stato attivo riconosciuto');
    file_put_contents($dir . '/plugin-runtime.json',
        json_encode(['plugins' => ['tps-smm' => ['enabled' => true, 'quarantined' => true]]]));
    lok(trsLeadQueueEnabled($dir) === false, 'quarantena: coda ferma');
} finally {
    @unlink($dir . '/plugin-runtime.json');
    @rmdir($dir);
}

echo "Lead queue: OK\n";
