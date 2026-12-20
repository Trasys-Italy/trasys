<?php
declare(strict_types=1);
// Coda lead del modulo contatti (dashboard SMM Trasys, fase 2 ibrida).
//
// Dopo l'invio email a info@trasys.it (canale garantito), la richiesta viene
// registrata nella coda lead del plugin tps-smm con provenienza UTM/ID
// campagna-inserzione, solo se il plugin è attivo nel pannello. A plugin
// spento non si registra nulla e il modulo si comporta come prima.
// Qualsiasi errore qui NON deve bloccare il modulo: il chiamante cattura,
// registra solo la classe dell'errore e risponde comunque successo se
// l'email è partita. Nessun dato personale in log.
// Idempotenza: external_id = hash di email+telefono+messaggio+giorno, così
// un retry dello stesso invio non duplica il lead (source+external_id unico,
// stesso contratto di convergenza verso tps-crm del master).

/** true se il plugin tps-smm risulta attivo nello stato del runtime. */
function trsLeadQueueEnabled(string $privateDir): bool
{
    $file = $privateDir . '/plugin-runtime.json';
    if (!is_file($file) || is_link($file)) return false;
    $state = json_decode((string)file_get_contents($file), true);
    return is_array($state) && !empty($state['plugins']['tps-smm']['enabled'])
        && empty($state['plugins']['tps-smm']['quarantined'])
        && empty($state['plugins']['tps-smm']['suspended']);
}

/** External ID idempotente per un invio del modulo (retry stesso giorno = stesso lead). */
function trsLeadQueueExternalId(array $data, ?string $day = null): string
{
    $day ??= gmdate('Y-m-d');
    return hash('sha256', strtolower(trim((string)($data['email'] ?? '')))
        . '|' . preg_replace('/\D+/', '', (string)($data['telefono'] ?? ''))
        . '|' . trim((string)($data['messaggio'] ?? '')) . '|' . $day);
}

/**
 * Registra la richiesta in coda. Ritorna true se registrata (o già presente),
 * false se plugin spento. Solleva eccezione sugli errori tecnici: il
 * chiamante la cattura e non blocca mai la risposta del modulo.
 * $data è l'output validato di trsContactValidate() (con chiave provenienza).
 */
function trsLeadQueueRecord(string $privateDir, string $env, array $data): bool
{
    if (!trsLeadQueueEnabled($privateDir)) return false;
    $pluginFile = __DIR__ . '/plugins/tps-smm/src/Smm.php';
    if (!is_file($pluginFile)) return false;
    if (!class_exists('TpsSmm', false)) require_once $pluginFile;
    if (!function_exists('keyRead')) require_once __DIR__ . '/core-crypto.php';
    // Stessa derivazione del runtime per secretKey('lead-payload') del plugin:
    // la dashboard deve poter decifrare ciò che il modulo accoda.
    $key = hash_hkdf('sha256', keyRead($privateDir), 32, 'tps-plugin:tps-smm:lead-payload', 'twc-plugin-api-1');
    $pdo = webCorePdo(webCoreDatabaseConfig(require $privateDir . '/config.php', $env));
    $table = static fn(string $n): string => 'twc_p_tps_smm_' . $n;
    $smm = new TpsSmm($pdo, $table, $key);
    $fields = [
        'azienda' => (string)($data['azienda'] ?? ''),
        'nome_cognome' => (string)($data['nome_cognome'] ?? ''),
        'indirizzo' => (string)($data['indirizzo'] ?? ''),
        'citta' => (string)($data['citta'] ?? ''),
        'email' => (string)($data['email'] ?? ''),
        'telefono' => (string)($data['telefono'] ?? ''),
        'messaggio' => (string)($data['messaggio'] ?? ''),
        'servizio' => (string)($data['servizio'] ?? ''),
    ];
    $prov = is_array($data['provenienza'] ?? null) ? $data['provenienza'] : [];
    try {
        $smm->enqueue('sito_form', trsLeadQueueExternalId($data), $fields, $prov);
    } catch (PDOException) {
        // Tabelle non ancora create (prima attivazione): crea e riprova una volta.
        TpsSmm::migrate1($pdo, $table);
        $smm->enqueue('sito_form', trsLeadQueueExternalId($data), $fields, $prov);
    }
    return true;
}
