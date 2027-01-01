<?php
declare(strict_types=1);
// Modulo contatti pubblico di www.trasys.it (pagina /contatti/): riceve il POST del
// form, valida lato server e invia la richiesta via email a info@trasys.it usando la
// configurazione SMTP del TPS Core (cifrata nella cartella privata, mai nel repo).
// Provenienza lead: parametri UTM e ID campagna/inserzione catturati in sessione
// (first-touch, public/tps-avviso.js) e inviati come campi nascosti; finiscono
// nell'email in sezione «Provenienza» e nella coda lead della dashboard SMM
// (plugin tps-smm, solo se attivo: backend/lead-queue.php; chiavi:
// utm_source, utm_medium, utm_campaign, utm_content, utm_term,
// campaign_id, adset_id, ad_id, landing_page). L'email resta il canale
// garantito: un errore della coda non blocca mai la risposta del modulo.
// Anti-spam: honeypot, controllo origine, rate-limit per IP (hash) e globale e, se il
// servizio «Form di contatto» è acceso nel pannello (Sicurezza → AntiSpam), Cloudflare
// Turnstile. GET ?action=antispam -> {site_key} (null = nessun controllo).
// Nessun dato personale viene scritto in log o su disco: il rate-limit conserva solo
// hash dell'IP e istanti di invio nella cartella privata.
// Risposte JSON generiche: {ok:true} oppure {ok:false,error:"...",fields:{...}}.
// contatti:true = il modulo mostra email, telefono e WhatsApp in alternativa.

/** Campi del form: nome => [obbligatorio, lunghezza massima]. */
function trsContactFields(): array
{
    return [
        'azienda' => [false, 160],
        'nome_cognome' => [true, 120],
        'indirizzo' => [false, 200],
        'citta' => [false, 100],
        // Email e telefono: almeno uno dei due (controllo in trsContactValidate).
        'email' => [false, 254],
        'telefono' => [false, 24],
        'messaggio' => [true, 3000],
        'servizio' => [false, 40],
    ];
}

/**
 * Valida e normalizza l'input del form.
 * Ritorna [dati puliti, errori per campo]. L'honeypot pieno è segnalato a parte.
 */
function trsContactValidate(array $in): array
{
    $data = [];
    $errors = [];
    foreach (trsContactFields() as $name => [$required, $max]) {
        $raw = $in[$name] ?? '';
        if (!is_string($raw)) {
            $errors[$name] = 'Valore non valido.';
            $data[$name] = '';
            continue;
        }
        // I campi su una riga non devono contenere ritorni a capo (header injection).
        if ($name !== 'messaggio' && preg_match('/[\r\n\x00-\x1f\x7f]/', $raw)) {
            $errors[$name] = 'Caratteri non consentiti.';
            $data[$name] = '';
            continue;
        }
        $value = $name === 'messaggio'
            ? trim((string)preg_replace('/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/', '', str_replace("\r\n", "\n", $raw)))
            : trim((string)preg_replace('/\s+/u', ' ', $raw));
        $data[$name] = $value;
        if ($required && $value === '') {
            $errors[$name] = 'Campo obbligatorio.';
            continue;
        }
        if (mb_strlen($value) > $max) {
            $errors[$name] = 'Testo troppo lungo (massimo ' . $max . ' caratteri).';
            continue;
        }
        if ($name === 'nome_cognome' && $value !== '' && mb_strlen($value) < 2) {
            $errors[$name] = 'Indica nome e cognome.';
        }
        if ($name === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $errors[$name] = 'Indirizzo email non valido.';
        }
        if ($name === 'telefono' && $value !== '' && !preg_match('/^\+?[0-9][0-9 .\/-]{5,22}$/D', $value)) {
            $errors[$name] = 'Numero di telefono non valido.';
        }
        if ($name === 'messaggio' && $value !== '' && mb_strlen($value) < 10) {
            $errors[$name] = 'Raccontaci brevemente di cosa hai bisogno (almeno 10 caratteri).';
        }
    }
    if (($data['email'] ?? '') === '' && ($data['telefono'] ?? '') === ''
        && !isset($errors['email']) && !isset($errors['telefono'])) {
        $errors['email'] = 'Indica email o telefono: ci serve un canale per ricontattarti.';
        $errors['telefono'] = 'Indica email o telefono: ci serve un canale per ricontattarti.';
    }
    if ($data['servizio'] !== '') {
        $data['servizio'] = trsContactServiceResolve($data['servizio']);
        if ($data['servizio'] === '') $errors['servizio'] = 'Servizio non valido.';
    }
    $data['provenienza'] = trsContactProvenance($in);
    if (($in['privacy'] ?? '') !== '1') {
        $errors['privacy'] = 'Per inviare la richiesta devi accettare l\'informativa privacy.';
    }
    return [$data, $errors];
}

/**
 * Slug canonico del servizio o '' se sconosciuto. Stessa mappa del form
 * (src/data/servizi-contatto.js): catalogo, landing 200 € e alias plausibili
 * da link/campagne, normalizzati (minuscole, accenti, separatori).
 */
function trsContactServiceResolve(string $value): string
{
    $slug = strtolower(trim($value));
    $slug = strtr($slug, ['à' => 'a', 'á' => 'a', 'è' => 'e', 'é' => 'e', 'ì' => 'i', 'í' => 'i',
        'ò' => 'o', 'ó' => 'o', 'ù' => 'u', 'ú' => 'u']);
    $slug = trim((string)preg_replace('/-+/', '-', (string)preg_replace('/[^a-z0-9]+/', '-', $slug)), '-');
    $canonici = ['google-maps', 'identita-digitale', 'siti-web-ecommerce', 'sito-web-200-euro',
        'menu-digitali', 'delivery-pagamenti', 'comunicazione-marketing', 'software-portali',
        'ai-automazione', 'cloud-backup', 'assistenza-it', 'videosorveglianza',
        'digital-signage', 'soluzione-personalizzata'];
    if (in_array($slug, $canonici, true)) return $slug;
    $alias = [
        'google-maps-profilo-google' => 'google-maps', 'profilo-google' => 'google-maps',
        'google-business-profile' => 'google-maps', 'scheda-google' => 'google-maps',
        'identita' => 'identita-digitale', 'brand-identity' => 'identita-digitale',
        'siti-web-e-commerce' => 'siti-web-ecommerce', 'siti-web' => 'siti-web-ecommerce',
        'sito-web' => 'siti-web-ecommerce', 'e-commerce' => 'siti-web-ecommerce',
        'ecommerce' => 'siti-web-ecommerce',
        'sito-web-200' => 'sito-web-200-euro', 'sito-200-euro' => 'sito-web-200-euro',
        'sito-web-a-partire-da-200-euro' => 'sito-web-200-euro',
        'offerta-sito-web' => 'sito-web-200-euro', 'landing-sito-web' => 'sito-web-200-euro',
        'menu-digitale' => 'menu-digitali', 'menu-qr' => 'menu-digitali',
        'ristorazione' => 'menu-digitali',
        'delivery' => 'delivery-pagamenti', 'ordini-online' => 'delivery-pagamenti',
        'pagamenti-online' => 'delivery-pagamenti',
        'marketing' => 'comunicazione-marketing', 'comunicazione' => 'comunicazione-marketing',
        'software' => 'software-portali', 'sviluppo-software' => 'software-portali',
        'app' => 'software-portali', 'gestionali' => 'software-portali',
        'ai' => 'ai-automazione', 'intelligenza-artificiale' => 'ai-automazione',
        'automazione' => 'ai-automazione',
        'cloud' => 'cloud-backup', 'backup' => 'cloud-backup',
        'telecomunicazioni' => 'cloud-backup',
        'assistenza' => 'assistenza-it', 'consulenza-it' => 'assistenza-it',
        'telecamere' => 'videosorveglianza',
        'signage' => 'digital-signage', 'ledwall' => 'digital-signage',
        'personalizzata' => 'soluzione-personalizzata',
        'soluzioni-personalizzate' => 'soluzione-personalizzata',
    ];
    return $alias[$slug] ?? '';
}

/** Campi di provenienza campagna: nome => lunghezza massima. */
function trsContactProvenanceFields(): array
{
    return [
        'utm_source' => 120,
        'utm_medium' => 120,
        'utm_campaign' => 160,
        'utm_content' => 160,
        'utm_term' => 160,
        'campaign_id' => 32,
        'adset_id' => 32,
        'ad_id' => 32,
        'landing_page' => 200,
    ];
}

/**
 * Sanifica la provenienza: mai un errore bloccante per il lead, i valori
 * sporchi vengono ripuliti, troncati o scartati. Gli ID Meta devono essere
 * numerici; la pagina di atterraggio deve essere un percorso interno.
 * Ritorna solo le chiavi con valore, nell'ordine dei campi.
 */
function trsContactProvenance(array $in): array
{
    $out = [];
    foreach (trsContactProvenanceFields() as $name => $max) {
        $raw = $in[$name] ?? '';
        if (!is_string($raw)) continue;
        $value = trim((string)preg_replace('/\s+/u', ' ', (string)preg_replace('/[\x00-\x1f\x7f<>]/', '', $raw)));
        if ($value === '') continue;
        if (str_ends_with($name, '_id')) {
            if (!preg_match('/^[0-9]{1,32}$/D', $value)) continue;
        } elseif ($name === 'landing_page') {
            if (!str_starts_with($value, '/') || str_contains($value, '//')) continue;
            $value = (string)preg_replace('/[^A-Za-z0-9\/_\-\.]/', '', $value);
            if ($value === '' || $value === '/') { if ($value === '') continue; }
        }
        $out[$name] = mb_substr($value, 0, $max);
    }
    return $out;
}

/** Oggetto email in ASCII (vincolo smtpSendText), senza dati non sanificati. */
function trsContactSubject(array $data): string
{
    $who = $data['azienda'] !== '' ? $data['azienda'] : $data['nome_cognome'];
    $ascii = function_exists('iconv') ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $who) : $who;
    $ascii = trim((string)preg_replace('/[^\x20-\x7e]/', '', (string)$ascii));
    if ($ascii === '') $ascii = 'richiesta informazioni';
    return mb_substr('Nuova richiesta dal sito trasys.it - ' . $ascii, 0, 120);
}

/** Corpo email in testo semplice con tutti i campi compilati. */
function trsContactBody(array $data): string
{
    $rows = [
        'Azienda / Studio' => $data['azienda'],
        'Nome e cognome' => $data['nome_cognome'],
        'Indirizzo' => $data['indirizzo'],
        'Città' => $data['citta'],
        'Email' => $data['email'],
        'Telefono' => $data['telefono'],
        'Servizio di interesse' => $data['servizio'],
    ];
    $out = "Nuova richiesta dal modulo contatti di www.trasys.it\n\n";
    foreach ($rows as $label => $value) {
        $out .= $label . ': ' . ($value !== '' ? $value : '-') . "\n";
    }
    $out .= "\nIndicaci brevemente come possiamo aiutarti:\n" . $data['messaggio'] . "\n";
    $prov = $data['provenienza'] ?? [];
    if (is_array($prov) && $prov !== []) {
        $labels = [
            'utm_source' => 'Sorgente (utm_source)',
            'utm_medium' => 'Mezzo (utm_medium)',
            'utm_campaign' => 'Campagna (utm_campaign)',
            'utm_content' => 'Contenuto (utm_content)',
            'utm_term' => 'Termine (utm_term)',
            'campaign_id' => 'ID campagna',
            'adset_id' => 'ID gruppo inserzioni',
            'ad_id' => 'ID inserzione',
            'landing_page' => 'Pagina di atterraggio',
        ];
        $out .= "\nProvenienza:\n";
        foreach ($labels as $key => $label) {
            if (!empty($prov[$key])) $out .= $label . ': ' . $prov[$key] . "\n";
        }
    }
    $out .= $data['email'] !== ''
        ? "\n--\nPuoi rispondere direttamente a questa email: Reply-To è l'indirizzo del mittente.\n"
        : "\n--\nIl mittente ha lasciato solo il telefono: ricontattalo al numero indicato sopra.\n";
    return $out;
}

/**
 * Rate-limit su file nella cartella privata: massimo $perIp invii/ora per IP
 * (conservato solo come hash) e $global invii/ora complessivi.
 * Ritorna true se l'invio è consentito (e lo registra).
 */
function trsContactRateAllow(string $privateDir, string $ip, int $now, int $perIp = 5, int $global = 60): bool
{
    $file = $privateDir . '/contact-rate.json';
    $fp = @fopen($file, 'c+');
    if ($fp === false) return true; // senza file non blocchiamo le richieste legittime
    try {
        if (!flock($fp, LOCK_EX)) return true;
        $raw = stream_get_contents($fp);
        $log = is_string($raw) && $raw !== '' ? json_decode($raw, true) : [];
        if (!is_array($log)) $log = [];
        $key = hash('sha256', $ip);
        $log = array_values(array_filter($log, static fn($r) => is_array($r) && ($r[1] ?? 0) > $now - 3600));
        $mine = count(array_filter($log, static fn($r) => ($r[0] ?? '') === $key));
        if ($mine >= $perIp || count($log) >= $global) return false;
        $log[] = [$key, $now];
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, (string)json_encode($log));
        fflush($fp);
        @chmod($file, 0600);
        return true;
    } finally {
        flock($fp, LOCK_UN);
        fclose($fp);
    }
}

/**
 * Controllo Cloudflare del modulo. Ritorna null se si può inviare, altrimenti
 * [codice HTTP, messaggio]: il visitatore ha sempre un altro modo per scriverci.
 */
function trsContactAntispam(?TpsSecurity $sec, string $token, string $ip): ?array
{
    if ($sec === null) return null;
    $r = $sec->verify('contact', $token, $ip);
    if ($r->allowed) return null;
    return match ($r->reason) {
        'unavailable' => [503, 'Il controllo di sicurezza non risponde e la richiesta non è partita. Riprova fra poco oppure contattaci direttamente:'],
        'missing' => [422, 'Completa il controllo di sicurezza sopra il pulsante e invia di nuovo. Se non lo vedi, contattaci direttamente:'],
        default => [422, 'Il controllo di sicurezza non è riuscito e la richiesta non è partita. Riprova oppure contattaci direttamente:'],
    };
}

/** true se l'origine dichiarata (Origin/Referer) è assente o è l'host del sito. */
function trsContactOriginOk(array $server, string $host): bool
{
    foreach (['HTTP_ORIGIN', 'HTTP_REFERER'] as $k) {
        $v = $server[$k] ?? '';
        if (!is_string($v) || $v === '') continue;
        $h = parse_url($v, PHP_URL_HOST);
        if (!is_string($h) || !hash_equals($host, strtolower($h))) return false;
    }
    return true;
}

if (realpath((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    ini_set('display_errors', '0');
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header('X-Robots-Tag: noindex, nofollow');
    $send = static function (int $code, array $body): never {
        http_response_code($code);
        echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    };
    // Protezione spenta, plugin sospeso o non leggibile: nessun controllo, il modulo resta utilizzabile.
    $antispam = static function (string $env): ?TpsSecurity {
        try {
            if (!defined('WEB_CORE_ENVIRONMENT')) define('WEB_CORE_ENVIRONMENT', $env);
            require_once __DIR__ . '/security/tps-security.php';
            return tpsSecurity();
        } catch (Throwable $e) {
            error_log('TPS contact form antispam: ' . get_class($e));
            return null;
        }
    };
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && ($_GET['action'] ?? '') === 'antispam') {
        require __DIR__ . '/site-config.php';
        $env = webCoreEnvironmentFor($_SERVER);
        $send(200, ['site_key' => $env === null ? null : $antispam($env)?->publicSiteKey('contact')]);
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        header('Allow: GET, POST');
        $send(405, ['ok' => false, 'error' => 'Metodo non consentito.']);
    }
    require __DIR__ . '/site-config.php';
    $env = webCoreEnvironmentFor($_SERVER);
    if ($env === null) $send(403, ['ok' => false, 'error' => 'Richiesta non valida.']);
    if (!trsContactOriginOk($_SERVER, webCoreHost($env))) {
        $send(403, ['ok' => false, 'error' => 'Richiesta non valida.']);
    }
    // Honeypot: campo invisibile agli umani; se compilato è un bot. Risposta di
    // successo simulata, nessuna email inviata.
    if (trim((string)($_POST['sito_web'] ?? '')) !== '') {
        $send(200, ['ok' => true]);
    }
    [$data, $errors] = trsContactValidate($_POST);
    if ($errors !== []) {
        $send(422, ['ok' => false, 'error' => 'Controlla i campi evidenziati.', 'fields' => $errors]);
    }
    try {
        $token = $_POST['cf-turnstile-response'] ?? '';
        $blocked = trsContactAntispam($antispam($env), is_string($token) ? $token : '', (string)($_SERVER['REMOTE_ADDR'] ?? ''));
        if ($blocked !== null) $send($blocked[0], ['ok' => false, 'error' => $blocked[1], 'contatti' => true]);
        $dir = webCorePrivateDir($env);
        if (!trsContactRateAllow($dir, (string)($_SERVER['REMOTE_ADDR'] ?? ''), time())) {
            $send(429, ['ok' => false, 'error' => 'Hai inviato troppe richieste in poco tempo. Riprova più tardi oppure scrivici a info@trasys.it.']);
        }
        require_once __DIR__ . '/core-crypto.php';
        require __DIR__ . '/smtp-core.php';
        $cfg = smtpLoad($dir);
        if ($cfg === null) throw new RuntimeException('smtp missing');
        smtpSendText($cfg, 'info@trasys.it', trsContactSubject($data), trsContactBody($data), $transcript, false, $data['email'] !== '' ? $data['email'] : null);
        // Coda lead dashboard SMM (best-effort): l'email è già partita, un
        // errore qui si registra solo per classe e non cambia la risposta.
        try {
            require_once __DIR__ . '/lead-queue.php';
            trsLeadQueueRecord($dir, $env, $data);
        } catch (Throwable $queueError) {
            error_log('TPS lead queue: ' . get_class($queueError));
        }
        $send(200, ['ok' => true]);
    } catch (Throwable $e) {
        error_log('TPS contact form: ' . get_class($e));
        $send(503, ['ok' => false, 'error' => 'Invio non riuscito. Riprova fra poco oppure scrivici a info@trasys.it o chiamaci al +39 351 000 9000.']);
    }
}
