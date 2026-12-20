<?php
declare(strict_types=1);
/**
 * TPS SMM (Trasys) — entrypoint del TPS Plugin Runtime.
 *  Pannello operativo, sezione "Social": dashboard KPI campagne brand Trasys
 *  e coda lead (modulo contatti sito + moduli nativi Meta) con stati.
 *  Pannello tecnico, sezione "SMM Meta": stato configurazione privata e sync.
 *  Cron del Core: sync Meta oraria in sola lettura (se configurata) e
 *  retention giornaliera dei lead chiusi oltre 24 mesi.
 *  Installato spento: si attiva dal pannello tecnico (Plugin) dopo backup.
 *  A plugin spento la coda lead non registra: l'email del modulo contatti
 *  resta il canale garantito in ogni caso.
 */
foreach (['TpsSmm' => 'Smm.php', 'TpsSmmMeta' => 'Meta.php'] as $class => $file) {
    if (!class_exists($class, false)) require_once __DIR__ . '/' . $file;
}
if (!function_exists('tpsSmmDashboard')) require_once __DIR__ . '/Panels.php';

return static function (TwcPluginApi $tps): void {
    $tps->migrate(1, static fn(PDO $db) => TpsSmm::migrate1($db, fn(string $n) => $tps->table($n)));

    $smm = static function () use ($tps): TpsSmm {
        static $instance = null;
        return $instance ??= new TpsSmm(
            $tps->db(),
            fn(string $n) => $tps->table($n),
            $tps->secretKey('lead-payload')
        );
    };
    // File privato del token: cartella privata di produzione (trasys-private/production/)
    // oppure cartella dati del plugin. Mai nel webroot, mai nel repo.
    $configDirs = static function () use ($tps): array {
        $data = $tps->dataDir();
        return [dirname($data, 2), $data];
    };
    $config = static function () use ($configDirs): ?array {
        return TpsSmm::configFromDirs($configDirs());
    };
    $runSync = static function () use ($smm, $config, $tps): string {
        $cfg = $config();
        if ($cfg === null) return 'File privato meta-smm.json assente: sincronizzazione non eseguita.';
        $stats = (new TpsSmmMeta($smm(), $cfg))->sync(TpsSmmMeta::httpGet($cfg['access_token']));
        if ($stats['leads_imported'] > 0) {
            try {
                $tps->mail('info@trasys.it', 'Nuovi lead Meta in coda SMM Trasys',
                    "La sincronizzazione Meta ha importato " . $stats['leads_imported']
                    . " nuovi lead dai moduli nativi nella coda SMM del pannello operativo (sezione Social).\n"
                    . "Nessun dato personale in questa email: i recapiti sono solo nel pannello autorizzato.\n");
            } catch (Throwable) { /* notifica best-effort: i lead sono già in coda */ }
        }
        return 'Sincronizzazione Meta completata: campagne brand ' . $stats['campaigns']
            . ' (escluse ' . $stats['campaigns_filtered'] . '), righe metriche ' . $stats['metric_rows']
            . ', lead importati ' . $stats['leads_imported'] . ', duplicati ' . $stats['leads_duplicate']
            . ', scartati ' . $stats['leads_rejected'] . ', filtrati brand ' . $stats['leads_filtered'] . '.';
    };

    // ------------------------------------------------------------ pannello operativo
    $tps->opSection('social', 'SMM — campagne e lead', static function (array $q, array $user) use ($smm, $config): string {
        $configured = false;
        try { $configured = $config() !== null; } catch (Throwable) { $configured = false; }
        return tpsSmmDashboard($smm(), $q, $user, $configured);
    });
    $tps->opAction('p_smm_lead_status', ['crm.manage'], static function (array $post, array $files, array $user) use ($smm): array {
        $id = filter_var($post['lead_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) return ['notice' => 'Lead non valido.'];
        try {
            $smm()->setStatus((int)$id, (string)($post['status'] ?? ''));
            return ['notice' => 'Stato lead aggiornato.'];
        } catch (InvalidArgumentException $e) {
            return ['notice' => $e->getMessage()];
        }
    });
    $tps->opAction('p_smm_sync', ['ads.draft', 'crm.manage'], static function (array $post, array $files, array $user) use ($runSync): array {
        try {
            return ['notice' => $runSync()];
        } catch (Throwable $e) {
            return ['notice' => 'Sincronizzazione non riuscita: ' . mb_substr($e->getMessage(), 0, 200)];
        }
    });

    // ------------------------------------------------------------ pannello tecnico
    $tps->section('smm', 'SMM Meta', 'smm.configure', static function () use ($smm, $config): string {
        $configured = false;
        $error = null;
        try { $configured = $config() !== null; }
        catch (Throwable $e) { $error = mb_substr($e->getMessage(), 0, 200); }
        return tpsSmmTechnical($smm(), $configured, $error);
    });
    $tps->action('smm_sync_now', 'smm.configure', static function (array $post) use ($runSync): string {
        try {
            return $runSync();
        } catch (Throwable $e) {
            return 'Sincronizzazione non riuscita: ' . mb_substr($e->getMessage(), 0, 200);
        }
    }, reauth: true);

    // ------------------------------------------------------------ lavori automatici (cron unico del Core)
    $tps->cron('meta-sync', 'hourly', static function () use ($runSync, $config): void {
        if ($config() === null) return; // non configurato: nessun errore, coda sito attiva
        $runSync();
    });
    $tps->cron('lead-retention', 'daily', static function () use ($smm): void {
        $smm()->purgeClosed();
    });

    // ------------------------------------------------------------ servizio per altri plugin / convergenza master
    // Contratto stabile per la futura convergenza su tps-crm (source/external_id):
    // chiunque accodi un lead passa da qui, con la stessa idempotenza.
    $tps->service('smm.lead.enqueue', static fn() => static function (
        string $source, string $externalId, array $fields, array $provenance = []
    ) use ($smm): array {
        [$id, $new] = $smm()->enqueue($source, $externalId, $fields, $provenance);
        return ['id' => $id, 'new' => $new];
    });
    $tps->service('smm.summary', static fn() => static function (int $days = 30) use ($smm): array {
        [, $from, $to] = tpsSmmPeriod(['periodo' => $days]);
        return $smm()->kpi($from, $to);
    });
};
