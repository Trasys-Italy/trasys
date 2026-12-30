<?php
declare(strict_types=1);
/** Import idempotente guide esistenti nella sezione Post editor (Antonio 30/12/2026).
 * Pubblicate: stato published, decisione approved con ack distribuzione (nessuna redistribuzione).
 * Bozze 30/12: stato draft, decisione pending (auto-approvazione al deposito successivo/collaudo).
 * Uso CLI sul server: php backend/tools/review-import-guides.php <cartella-privata>
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$private = $argv[1] ?? '';
if ($private === '' || !is_dir($private)) { fwrite(STDERR, "cartella privata mancante\n"); exit(2); }
require dirname(__DIR__) . '/site-config.php';
require_once dirname(__DIR__) . '/content/content-core.php';
require_once dirname(__DIR__) . '/content/content-review.php';
$pdo = webCorePdo(webCoreDatabaseConfig(require $private . '/config.php', 'production'));
contentMigrate($pdo);
$store = contentStore($pdo);
$review = new TpsContentReview($pdo, $store, $private);
$items = json_decode((string)file_get_contents(dirname(__DIR__) . '/content-schemas/guides-import.json'), true);
$done = [];
foreach ($items as $it) {
    $slug = (string)$it['slug'];
    if ($store->get('blog', $slug) !== null) { $done[] = "$slug: gia presente"; continue; }
    $status = $it['status'] === 'published' ? 'published' : 'draft';
    $store->save('blog', $slug, (array)$it['data'], (string)$it['body'], 'claude', $status, null, 'import');
    $item = $store->get('blog', $slug);
    $now = gmdate('Y-m-d H:i:s');
    $decStatus = $status === 'published' ? 'approved' : 'pending';
    $pdo->prepare('INSERT INTO ' . contentTable('review_decisions') . ' (content_id,type,slug,revision,status,social_text,public_path,decided_by,decided_at,distribution_ack_at,distribution_json,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([(int)$item['id'], 'blog', $slug, (int)$item['revision'], $decStatus,
            is_string($it['data']['social'] ?? null) ? $it['data']['social'] : null,
            '/guide/' . $slug . '/',
            $status === 'published' ? 'import-guide-esistenti' : null,
            $status === 'published' ? $now : null,
            $status === 'published' ? $now : null,
            $status === 'published' ? json_encode(['import' => 'gia pubblicata via Git, nessuna redistribuzione']) : null,
            $now, $now]);
    $done[] = "$slug: $status";
}
echo implode("\n", $done) . "\n";
