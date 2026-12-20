<?php
declare(strict_types=1);
// Test TPS SMM Trasys senza database MySQL e senza Meta vero: SQLite in
// memoria e Graph API simulata. Copre filtro brand (account condiviso con
// Fotovoltaico Pro), idempotenza lead, provenienza, stati, KPI, retention.
require dirname(__DIR__) . '/src/Smm.php';
require dirname(__DIR__) . '/src/Meta.php';

function sok(bool $v, string $why): void { if (!$v) throw new RuntimeException('FAIL: ' . $why); }

$table = static fn(string $n): string => 'twc_p_tps_smm_' . $n;
$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
TpsSmm::migrate1($db, $table);
TpsSmm::migrate1($db, $table); // idempotente
$key = str_repeat('k', 32);
$smm = new TpsSmm($db, $table, $key);

// --- filtro brand
$cfg = TpsSmm::config([
    'access_token' => str_repeat('t', 40),
    'ad_account_id' => '2531625047584248',
    'page_id' => '1383042241763774',
    'campaign_map' => ['11111' => 'trasys-google-maps'],
    'brand_codes' => ['trasys-menu-qr'],
]);
sok(TpsSmm::brandCode('11111', 'Qualsiasi nome', $cfg) === 'trasys-google-maps', 'mappa ID brand');
sok(TpsSmm::brandCode('22222', 'PMI Bergamo [trasys-pmi-siti] 2027', $cfg) === 'trasys-pmi-siti', 'codice in nome');
sok(TpsSmm::brandCode('33333', 'trasys-ristorazione-menu', $cfg) === 'trasys-ristorazione-menu', 'prefisso nome');
sok(TpsSmm::brandCode('44444', 'Menu QR locali trasys-menu-qr', $cfg) === 'trasys-menu-qr', 'allowlist');
sok(TpsSmm::brandCode('55555', 'Bergamo energivore [fb-autoconsumo-ads]', $cfg) === null, 'campagna FVP esclusa');
sok(TpsSmm::brandCode('66666', 'Campagna generica senza codice', $cfg) === null, 'senza codice esclusa');
sok(TpsSmm::brandCode(null, '', $cfg) === null, 'nome vuoto escluso');
try {
    TpsSmm::config(['access_token' => str_repeat('t', 40), 'ad_account_id' => '2531625047584248',
        'page_id' => '1383042241763774', 'campaign_map' => ['11111' => 'fb-autoconsumo']]);
    sok(false, 'mappa con codice FVP deve essere rifiutata');
} catch (InvalidArgumentException) { /* atteso */ }

// --- coda lead: idempotenza, provenienza, cifratura
$fields = ['azienda' => 'Studio Prova', 'nome_cognome' => 'Mario Rossi',
    'email' => 'mario@example.it', 'telefono' => '+39 333 1234567',
    'messaggio' => 'Vorrei la scheda Google Maps', 'servizio' => 'google-maps'];
$prov = ['utm_source' => 'facebook', 'utm_medium' => 'cpc', 'utm_campaign' => 'trasys-pmi-siti',
    'campaign_id' => '22222', 'adset_id' => '90001', 'ad_id' => '90002', 'landing_page' => '/servizi-offerti/'];
[$id1, $new1] = $smm->enqueue('sito_form', 'ext-1', $fields, $prov, '2026-12-20 10:00:00');
[$id2, $new2] = $smm->enqueue('sito_form', 'ext-1', $fields, $prov, '2026-12-20 10:05:00');
sok($new1 && !$new2 && $id1 === $id2, 'enqueue idempotente source+external_id');
$raw = (string)$db->query('SELECT payload_cipher FROM twc_p_tps_smm_leads WHERE id=' . $id1)->fetchColumn();
sok(!str_contains($raw, 'Mario') && !str_contains($raw, 'mario@example.it'), 'payload cifrato a riposo');
$leads = $smm->leads(10);
sok(count($leads) === 1 && $leads[0]['fields']['nome_cognome'] === 'Mario Rossi', 'payload decifrato in pannello');
sok($leads[0]['campaign_id'] === '22222' && $leads[0]['ad_id'] === '90002'
    && $leads[0]['utm_campaign'] === 'trasys-pmi-siti'
    && $leads[0]['landing_page'] === '/servizi-offerti/', 'provenienza conservata');

// --- stati: transizioni e tappe
$smm->setStatus($id1, 'contattato', '2026-12-20 11:00:00');
$smm->setStatus($id1, 'qualificato', '2026-12-20 12:00:00');
$smm->setStatus($id1, 'appuntamento', '2026-12-21 09:00:00');
try {
    $smm->setStatus($id1, 'nuovo');
    sok(false, 'ritorno a nuovo deve essere rifiutato');
} catch (InvalidArgumentException) { /* atteso */ }
try {
    $smm->setStatus($id1, 'stato-inventato');
    sok(false, 'stato inventato deve essere rifiutato');
} catch (InvalidArgumentException) { /* atteso */ }

// --- sync Meta simulata: campagne brand + FVP, metriche, lead nativi
$get = static function (string $url): array {
    if (str_contains($url, '/campaigns')) {
        return ['data' => [
            ['id' => '22222', 'name' => 'PMI Bergamo [trasys-pmi-siti]', 'status' => 'PAUSED',
                'effective_status' => 'PAUSED', 'daily_budget' => '1000'],
            ['id' => '55555', 'name' => 'Bergamo energivore [fb-autoconsumo-ads]', 'status' => 'ACTIVE',
                'effective_status' => 'ACTIVE', 'daily_budget' => '2000'],
            ['id' => '66666', 'name' => 'Senza codice', 'status' => 'ACTIVE', 'effective_status' => 'ACTIVE'],
        ]];
    }
    if (str_contains($url, '/insights')) {
        return ['data' => [
            ['date_start' => '2026-12-20', 'campaign_id' => '22222', 'campaign_name' => 'PMI [trasys-pmi-siti]',
                'adset_id' => '90001', 'ad_id' => '90002', 'impressions' => 1000, 'reach' => 800,
                'clicks' => 50, 'spend' => '25.50',
                'actions' => [['action_type' => 'lead', 'value' => 3],
                    ['action_type' => 'onsite_conversion.lead_grouped', 'value' => 2]]],
            ['date_start' => '2026-12-20', 'campaign_id' => '55555', 'campaign_name' => 'FVP',
                'adset_id' => '1', 'ad_id' => '2', 'impressions' => 9999, 'reach' => 9999,
                'clicks' => 999, 'spend' => '999.00', 'actions' => [['action_type' => 'lead', 'value' => 99]]],
        ]];
    }
    if (str_contains($url, '/leadgen_forms')) {
        return ['data' => [['id' => '77777', 'status' => 'ACTIVE']]];
    }
    if (str_contains($url, '/leads')) {
        return ['data' => [
            ['id' => '10001', 'created_time' => '2026-12-20T09:00:00+0000', 'campaign_id' => '22222',
                'campaign_name' => 'PMI [trasys-pmi-siti]', 'adset_id' => '90001', 'ad_id' => '90002',
                'field_data' => [
                    ['name' => 'company_name', 'values' => ['Trattoria Prova']],
                    ['name' => 'full_name', 'values' => ['Luca Bianchi']],
                    ['name' => 'phone_number', 'values' => ['+393331234567']],
                    ['name' => 'email', 'values' => ['luca@example.it']],
                ]],
            ['id' => '10002', 'created_time' => '2026-12-20T09:10:00+0000', 'campaign_id' => '55555',
                'campaign_name' => 'Bergamo energivore [fb-autoconsumo-ads]',
                'field_data' => [
                    ['name' => 'full_name', 'values' => ['Lead Fotovoltaico']],
                    ['name' => 'phone_number', 'values' => ['+393339999999']],
                ]],
            ['id' => '10003', 'created_time' => '2026-12-20T09:20:00+0000', 'campaign_id' => '22222',
                'campaign_name' => 'PMI [trasys-pmi-siti]',
                'field_data' => [['name' => 'full_name', 'values' => ['Senza Recapiti']]]],
        ]];
    }
    return ['currency' => 'EUR', 'timezone_name' => 'Europe/Rome', 'account_status' => 1];
};
$meta = new TpsSmmMeta($smm, $cfg);
$stats = $meta->sync($get, '2026-12-20 15:00:00');
sok($stats['campaigns'] === 1 && $stats['campaigns_filtered'] === 2, 'sync: solo campagne brand');
sok($stats['metric_rows'] === 1, 'sync: metriche solo brand');
sok($stats['leads_imported'] === 1 && $stats['leads_filtered'] === 1 && $stats['leads_rejected'] === 1,
    'sync: lead brand importato, FVP filtrato, invalido scartato');
$stats2 = $meta->sync($get, '2026-12-20 16:00:00');
sok($stats2['leads_imported'] === 0 && $stats2['leads_duplicate'] === 1, 'sync ripetuta senza doppioni');
sok((int)$db->query('SELECT COUNT(*) FROM twc_p_tps_smm_leads')->fetchColumn() === 2, 'coda: 1 sito + 1 Meta');
sok((int)$db->query("SELECT COUNT(*) FROM twc_p_tps_smm_campaigns WHERE campaign_id='55555'")->fetchColumn() === 0,
    'campagna FVP mai registrata');

// --- KPI periodo
$kpi = $smm->kpi('2026-12-20', '2026-12-20');
sok($kpi['spend_cents'] === 2550 && $kpi['clicks'] === 50 && $kpi['meta_leads'] === 2,
    'KPI metriche brand (lead grouped, non somma)');
sok($kpi['leads'] === 2 && $kpi['qualified'] === 1 && $kpi['appointments'] === 1, 'KPI coda e tappe');
sok($kpi['cpl_cents'] === 1275 && $kpi['cost_qualified_cents'] === 2550, 'CPL e costo qualificato');

// --- retention lead chiusi oltre 24 mesi
[$idOld] = $smm->enqueue('sito_form', 'ext-old', $fields, [], '2024-01-01 10:00:00');
$smm->setStatus($idOld, 'perso', '2024-01-02 10:00:00');
sok($smm->purgeClosed('2026-12-20 00:00:00') === 1, 'retention elimina chiuso oltre 24 mesi');
sok((int)$db->query('SELECT COUNT(*) FROM twc_p_tps_smm_leads')->fetchColumn() === 2, 'retention non tocca aperti/recenti');

echo "TPS SMM: OK\n";
