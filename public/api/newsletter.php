<?php
/**
 * Newsletter Trasys — adattatore del sito verso il plugin comune TPS Newsletter e Social (tps-newsletter-social),
 * copiato dal master upakk (public/api/newsletter.php) il 30/12/2026: qui c'è solo la configurazione di Trasys.
 * La logica (doppio consenso, conferma, cancellazione, invio a blocchi, campagne automatiche) è nel plugin.
 *
 * Dati: ~/trasys-private/production/newsletter.sqlite (fuori dalla cartella pubblica, stessa cartella privata del Core).
 * Interruttore: con il plugin spento nel pannello tecnico del Core il servizio è SILENTE (il modulo non compare);
 * la cancellazione resta sempre possibile.
 *
 * Social (decisione del titolare, 30/12/2026): li fa Muse tramite l'iscrizione alla newsletter. Muse si iscrive come
 * un lettore e a ogni nuova guida riceve l'email automatica, che distribuisce su Facebook e Instagram.
 */
declare(strict_types=1);

function trasysNewsletterConfig(string $envName, string $home): array {
  $base = 'https://www.trasys.it';
  return [
    'dir' => $home . '/trasys-private/production',
    'base' => $base,
    'env' => $envName,
    'from' => 'info@trasys.it',
    'from_name' => 'Trasys',
    'brand' => 'Trasys',
    'logo' => $base . '/apple-touch-icon.png',
    'logo_width' => 48,
    'accent' => '#2355ef',
    'consent_version' => '2026-12-30', // cambia solo se cambia il contenuto del consenso
    'langs' => ['it'],
    'pages' => ['it' => '/newsletter/'],
    'texts' => [
      'it' => ['subject' => 'Conferma la tua iscrizione alla newsletter di Trasys', 'hello' => 'Ciao,', 'body' => 'grazie per esserti iscritto alla newsletter di Trasys: guide pratiche, aggiornamenti e novità sul digitale per le PMI. Per completare l\'iscrizione conferma il tuo indirizzo:', 'button' => 'Confermo l\'iscrizione', 'ignore' => 'Se non sei stato tu, ignora questa email: senza conferma non riceverai nulla.', 'footer' => 'Trasys S.r.l., Via San Sisto 34, 24126 Bergamo (BG), Italia', 'unsub' => 'Cancellati dalla newsletter'],
    ],
    'batch' => 40,
    'per_run' => 100, // email per giro del cron orario (limite orario dell'hosting condiviso)
    'ui' => [
      'it' => ['online' => 'Leggi online', 'archive' => 'Archivio newsletter', 'read' => 'Leggi', 'archive_title' => 'Archivio della newsletter di Trasys', 'archive_empty' => 'Nessuna newsletter inviata finora.', 'back' => 'Iscriviti o torna al sito'],
    ],
    // Invio automatico di ogni nuova guida, 2 ore dopo la pubblicazione (finestra per fermarla dal pannello).
    'auto' => [
      'delay_hours' => 2,
      'title_suffix' => ' | Trasys',
      'prefixes' => [
        'blog' => ['it' => 'Nuova guida'],
      ],
      'moved' => ['guide' => 'blog'], // articoli spostati da /guide/ a /blog/: niente email per quelli già noti
      'subject' => ['it' => '%s: %s'],
      'outro' => [
        'it' => 'Ti serve una mano con un problema simile? Rispondi a questa email o scrivici dal sito: www.trasys.it/contatti/',
      ],
    ],
  ];
}

if (defined('TPS_NEWSLETTER_CONFIG')) return trasysNewsletterConfig('www', dirname(__DIR__, 2));


$host = strtolower((string) preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
$envName = 'www'; // Trasys: solo produzione
$home = dirname(__DIR__, 2);

/** Il plugin è acceso nel pannello del Core di questo ambiente? (stato del TPS Plugin Runtime; Core assente = spento) */
function trasysNewsletterEnabled(): bool {
  $core = dirname(__DIR__) . '/backend';
  try {
    if (!is_file($core . '/site-config.php') || !is_file($core . '/plugin-runtime.php')) return false;
    require_once $core . '/site-config.php';
    require_once $core . '/plugin-runtime.php';
    $env = webCoreEnvironmentFor($_SERVER);
    return $env !== null && TwcRuntime::isEnabled(webCorePrivateDir($env), 'tps-newsletter-social');
  } catch (Throwable $e) { error_log('newsletter: stato del plugin non leggibile ' . get_class($e)); return false; }
}

function trasysNewsletterReply(int $code, array $json): never {
  http_response_code($code); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
  echo json_encode($json); exit;
}

$nlAction = $_POST['action'] ?? $_GET['action'] ?? '';
$nlOn = trasysNewsletterEnabled();
if ($nlAction === 'status') trasysNewsletterReply(200, ['enabled' => $nlOn]);
if (!$nlOn && !in_array($nlAction, ['unsubscribe', 'unsubscribe_request'], true)) trasysNewsletterReply(503, ['state' => 'disattivo', 'enabled' => false]);

$plugin = null;
foreach ([dirname(__DIR__) . '/backend/plugins/tps-newsletter-social/src', dirname(__DIR__, 2) . '/tps/plugins/tps-newsletter-social/src'] as $d) {
  if (is_file($d . '/http.php')) { $plugin = $d; break; }
}
if ($plugin === null) {
  error_log('newsletter: plugin tps-newsletter-social non installato');
  http_response_code(503); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
  echo '{"state":"errore"}'; exit;
}
require_once $plugin . '/http.php';

/** TPS Security (plugin comune, API interna): configurazione cifrata del Core di questo ambiente. null = non disponibile. */
function trasysNewsletterSecurity(): ?TpsSecurity {
  static $s = false;
  if ($s !== false) return $s;
  $s = null;
  $core = dirname(__DIR__) . '/backend';
  try {
    if (!is_file($core . '/site-config.php') || !is_file($core . '/security/tps-security.php')) return null;
    require_once $core . '/site-config.php';
    require_once $core . '/security/tps-security.php';
    $env = webCoreEnvironmentFor($_SERVER);
    if ($env !== null) $s = TpsSecurity::fromCore($env);
  } catch (Throwable $e) { error_log('newsletter: TPS Security non disponibile ' . get_class($e)); $s = null; }
  return $s;
}


$nl = new TpsNewsletter(trasysNewsletterConfig($envName, $home));

$token = $_SERVER['HTTP_X_NEWSLETTER_TOKEN'] ?? null;
tpsNewsletterEmit(tpsNewsletterHandle($nl, [
  'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
  'get' => $_GET,
  'post' => $_POST,
  'token' => is_string($token) ? $token : null,
  'body' => in_array($_POST['action'] ?? $_GET['action'] ?? '', ['send'], true) ? (string) file_get_contents('php://input') : '',
  'ip' => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
], [
  'site_key' => static fn(): ?string => trasysNewsletterSecurity()?->publicSiteKey('newsletter'),
  'verify' => static function (string $response, string $ip): bool { $s = trasysNewsletterSecurity(); return !$s || $s->verify('newsletter', $response, $ip)->allowed; },
]));
