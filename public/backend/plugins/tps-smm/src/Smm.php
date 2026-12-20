<?php
declare(strict_types=1);
/**
 * TPS SMM (Trasys) — dashboard campagne e coda lead, variante ibrida ridotta.
 *
 * Riusa il modello del tps-smm di Fotovoltaico Pro (sync Meta in sola lettura,
 * import lead idempotente, KPI spesa/lead/CPL) con due differenze obbligatorie:
 *  1. FILTRO BRAND: l'account pubblicitario è unico e condiviso con Fotovoltaico
 *     Pro. Entrano solo campagne Trasys (codice [trasys-…] nel nome, codice
 *     trasys-* in mappa o allowlist di configurazione). Le campagne FVP non
 *     vengono mai importate, né in metriche né in lead.
 *  2. CODA LEAD PROPRIA progettata per convergere sul master Trasys-Italy/upakk
 *     (tps-crm/tps-social-ads, S2/C2): fonte + external_id idempotenti, UTM e
 *     ID campagna/inserzione conservati, payload personale cifrato (secretbox
 *     con chiave derivata dall'istanza), stati minimi di pipeline.
 *
 * Nessuna scrittura verso Meta, nessuna spesa: la dashboard legge e registra.
 * Il token vive solo nel file privato meta-smm.json (0600, fuori webroot),
 * mai nel database, in chat, nel repo o nei log.
 */
final class TpsSmm
{
    /** Stati della coda lead (pipeline minima, allineabile alle fasi tps-crm). */
    public const STATES = [
        'nuovo' => 'Nuovo',
        'contattato' => 'Contattato',
        'qualificato' => 'Qualificato',
        'appuntamento' => 'Appuntamento',
        'preventivo' => 'Preventivo',
        'contratto' => 'Contratto',
        'perso' => 'Perso',
    ];

    /** Fonti lead: chiavi stabili per la convergenza su tps-crm (source). */
    public const SOURCES = [
        'sito_form' => 'Modulo contatti sito',
        'meta_native' => 'Modulo nativo Meta',
    ];

    /** Codici campagna Fotovoltaico Pro: mai importarli su Trasys. */
    public const FOREIGN_CODES = [
        'li-bolletta', 'fb-autoconsumo', 'ig-tetto',
        'li-bolletta-ads', 'fb-autoconsumo-ads', 'ig-tetto-ads',
    ];

    /** @param callable(string):string $table nome tabella del plugin */
    public function __construct(public readonly PDO $pdo, private readonly mixed $table, private readonly string $key) {}

    public function t(string $name): string { return ($this->table)($name); }
    public function mysql(): bool { return $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql'; }

    /** Migrazione 1: campagne, metriche giornaliere, coda lead, stato sync. */
    public static function migrate1(PDO $db, callable $table): void
    {
        $my = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $id = $my ? 'BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        $end = $my ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin' : '';
        $sql = [
            'campaigns' => 'campaign_id VARCHAR(32) NOT NULL PRIMARY KEY, name VARCHAR(255) NOT NULL,'
                . " status VARCHAR(32) NOT NULL DEFAULT '', effective_status VARCHAR(32) NOT NULL DEFAULT '',"
                . ' site_code VARCHAR(64) NULL, daily_budget_cents BIGINT NULL, lifetime_budget_cents BIGINT NULL,'
                . " currency CHAR(3) NOT NULL DEFAULT 'EUR', updated_at DATETIME NOT NULL",
            'daily' => 'day DATE NOT NULL, campaign_id VARCHAR(32) NOT NULL,'
                . " adset_id VARCHAR(32) NOT NULL DEFAULT '', ad_id VARCHAR(32) NOT NULL DEFAULT '',"
                . " campaign_name VARCHAR(255) NOT NULL DEFAULT '', adset_name VARCHAR(255) NOT NULL DEFAULT '',"
                . " ad_name VARCHAR(255) NOT NULL DEFAULT '', impressions BIGINT NOT NULL DEFAULT 0,"
                . ' reach BIGINT NOT NULL DEFAULT 0, clicks BIGINT NOT NULL DEFAULT 0,'
                . ' spend_cents BIGINT NOT NULL DEFAULT 0, meta_leads INT NOT NULL DEFAULT 0,'
                . " currency CHAR(3) NOT NULL DEFAULT 'EUR', updated_at DATETIME NOT NULL,"
                . ' PRIMARY KEY (day, campaign_id, adset_id, ad_id)',
            // Coda lead: dati personali solo cifrati in payload_cipher; in chiaro
            // solo fonte, external_id, stato, servizio e provenienza campagna.
            'leads' => "id $id, uuid CHAR(36) NOT NULL, source VARCHAR(30) NOT NULL, external_id VARCHAR(120) NOT NULL,"
                . " status VARCHAR(20) NOT NULL DEFAULT 'nuovo', servizio VARCHAR(40) NOT NULL DEFAULT '',"
                . ' payload_cipher TEXT NOT NULL, fingerprint CHAR(64) NOT NULL DEFAULT \'\','
                . " campaign_id VARCHAR(32) NOT NULL DEFAULT '', adset_id VARCHAR(32) NOT NULL DEFAULT '',"
                . " ad_id VARCHAR(32) NOT NULL DEFAULT '', form_id VARCHAR(32) NOT NULL DEFAULT '',"
                . " utm_source VARCHAR(120) NOT NULL DEFAULT '', utm_medium VARCHAR(120) NOT NULL DEFAULT '',"
                . " utm_campaign VARCHAR(160) NOT NULL DEFAULT '', utm_content VARCHAR(160) NOT NULL DEFAULT '',"
                . " utm_term VARCHAR(160) NOT NULL DEFAULT '', landing_page VARCHAR(200) NOT NULL DEFAULT '',"
                . ' created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL,'
                . ' contacted_at DATETIME NULL, qualified_at DATETIME NULL, appointment_at DATETIME NULL,'
                . ' quote_at DATETIME NULL, contract_at DATETIME NULL, closed_at DATETIME NULL',
            'sync' => 'id INT NOT NULL PRIMARY KEY, last_attempt DATETIME NULL, last_success DATETIME NULL,'
                . " status VARCHAR(16) NOT NULL DEFAULT 'never', error VARCHAR(160) NULL,"
                . ' campaigns INT NOT NULL DEFAULT 0, metric_rows INT NOT NULL DEFAULT 0,'
                . ' leads_imported INT NOT NULL DEFAULT 0, leads_duplicate INT NOT NULL DEFAULT 0,'
                . ' leads_rejected INT NOT NULL DEFAULT 0, leads_filtered INT NOT NULL DEFAULT 0,'
                . ' campaigns_filtered INT NOT NULL DEFAULT 0',
        ];
        foreach ($sql as $name => $cols) $db->exec('CREATE TABLE IF NOT EXISTS ' . $table($name) . " ($cols)$end");
        $idx = [
            ['leads', 'u1', 'uuid', true],
            ['leads', 'x1', 'source, external_id', true],
            ['leads', 's1', 'status, created_at', false],
            ['daily', 'c1', 'campaign_id, day', false],
        ];
        foreach ($idx as [$name, $suffix, $cols, $unique]) {
            $t = $table($name);
            try {
                $db->exec(($unique ? 'CREATE UNIQUE INDEX ' : 'CREATE INDEX ')
                    . ($my ? '' : 'IF NOT EXISTS ') . "{$t}_{$suffix} ON $t ($cols)");
            } catch (PDOException) { /* indice già presente (MySQL non ha IF NOT EXISTS) */ }
        }
    }

    /**
     * Filtro brand obbligatorio. Una campagna è Trasys solo se:
     *  - il suo ID è in campaign_map con codice trasys-*; oppure
     *  - il nome contiene un codice [trasys-…] (convenzione nomi) o inizia
     *    per trasys-; oppure
     *  - il nome contiene un codice in allowlist brand_codes (trasys-*).
     * I codici Fotovoltaico Pro sono sempre esclusi, anche se in allowlist.
     * Ritorna il codice sito Trasys o null se la campagna non è del brand.
     */
    public static function brandCode(?string $campaignId, ?string $name, array $config): ?string
    {
        $map = is_array($config['campaign_map'] ?? null) ? $config['campaign_map'] : [];
        if ($campaignId !== null && isset($map[$campaignId]) && is_string($map[$campaignId])) {
            return self::validBrandCode($map[$campaignId]) ? $map[$campaignId] : null;
        }
        $hay = strtolower(trim((string)$name));
        if ($hay === '') return null;
        foreach (self::FOREIGN_CODES as $foreign) {
            if (str_contains($hay, $foreign)) return null;
        }
        if (preg_match('/\[(trasys-[a-z0-9][a-z0-9-]{1,60})\]/', $hay, $m)) return $m[1];
        if (preg_match('/^(trasys-[a-z0-9][a-z0-9-]{1,60})\b/', $hay, $m)) return $m[1];
        foreach ((array)($config['brand_codes'] ?? []) as $code) {
            if (is_string($code) && self::validBrandCode($code) && str_contains($hay, $code)) return $code;
        }
        return null;
    }

    public static function validBrandCode(string $code): bool
    {
        return (bool)preg_match('/^trasys-[a-z0-9][a-z0-9-]{1,60}$/D', $code)
            && !in_array($code, self::FOREIGN_CODES, true);
    }

    /**
     * Valida la configurazione privata meta-smm.json. Restituisce solo i campi
     * attesi; il token non viene mai restituito a viste o log.
     * Formato: access_token, ad_account_id, page_id, privacy_notice (opzionale),
     * graph_version (opzionale), sync_days (opzionale), campaign_map
     * {id campagna Meta: codice trasys-*}, brand_codes (opzionale),
     * form_ids (opzionale), app_secret (opzionale).
     */
    public static function config(array $raw): array
    {
        $token = $raw['access_token'] ?? '';
        $account = preg_replace('/^act_/', '', (string)($raw['ad_account_id'] ?? ''));
        $page = (string)($raw['page_id'] ?? '');
        $notice = (string)($raw['privacy_notice'] ?? 'privacy-2026-12-20');
        $version = (string)($raw['graph_version'] ?? 'v25.0');
        $days = filter_var($raw['sync_days'] ?? 90, FILTER_VALIDATE_INT);
        if (!is_string($token) || !preg_match('/^[A-Za-z0-9._~+\/-]{20,512}$/D', $token)
            || !preg_match('/^\d{5,32}$/D', (string)$account)
            || !preg_match('/^\d{5,32}$/D', $page)
            || !preg_match('/^[A-Za-z0-9._:-]{1,64}$/D', $notice)
            || !preg_match('/^v\d{1,3}\.\d{1,3}$/D', $version)
            || $days === false || $days < 1 || $days > 365) {
            throw new InvalidArgumentException('Configurazione Meta SMM non valida.');
        }
        $map = [];
        foreach ((array)($raw['campaign_map'] ?? []) as $id => $code) {
            if (!preg_match('/^\d{5,32}$/D', (string)$id) || !is_string($code) || !self::validBrandCode($code)) {
                throw new InvalidArgumentException('Mappa campagne Meta SMM non valida (codici solo trasys-*).');
            }
            $map[(string)$id] = $code;
        }
        $codes = [];
        foreach ((array)($raw['brand_codes'] ?? []) as $code) {
            if (!is_string($code) || !self::validBrandCode($code)) {
                throw new InvalidArgumentException('Codici brand Meta SMM non validi (solo trasys-*).');
            }
            $codes[] = $code;
        }
        $forms = [];
        foreach ((array)($raw['form_ids'] ?? []) as $form) {
            if (!preg_match('/^\d{5,32}$/D', (string)$form)) {
                throw new InvalidArgumentException('Moduli Meta SMM non validi.');
            }
            $forms[] = (string)$form;
        }
        $secret = $raw['app_secret'] ?? null;
        if ($secret !== null && (!is_string($secret) || !preg_match('/^[A-Za-z0-9]{16,128}$/D', $secret))) {
            throw new InvalidArgumentException('Configurazione Meta SMM non valida.');
        }
        return [
            'access_token' => $token, 'app_secret' => $secret,
            'ad_account_id' => (string)$account, 'page_id' => $page,
            'privacy_notice' => $notice, 'graph_version' => $version, 'sync_days' => $days,
            'campaign_map' => $map, 'brand_codes' => $codes, 'form_ids' => $forms,
        ];
    }

    /** Legge e valida meta-smm.json dalla prima cartella che lo contiene; null se assente. */
    public static function configFromDirs(array $dirs): ?array
    {
        foreach ($dirs as $dir) {
            if (!is_string($dir) || $dir === '') continue;
            $file = rtrim($dir, '/') . '/meta-smm.json';
            if (!is_file($file) || is_link($file)) continue;
            $raw = json_decode((string)file_get_contents($file), true);
            if (!is_array($raw)) throw new InvalidArgumentException('File privato meta-smm.json non è JSON valido.');
            return self::config($raw);
        }
        return null;
    }

    public function sealPayload(array $payload): string
    {
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        return base64_encode($nonce . sodium_crypto_secretbox($json, $nonce, $this->key));
    }

    public function openPayload(string $cipher): array
    {
        $raw = base64_decode($cipher, true);
        if ($raw === false || strlen($raw) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) return [];
        $plain = sodium_crypto_secretbox_open(
            substr($raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
            substr($raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
            $this->key
        );
        if ($plain === false) return [];
        $data = json_decode($plain, true);
        return is_array($data) ? $data : [];
    }

    /**
     * Accoda un lead in modo idempotente: stessa (source, external_id) = stesso
     * lead, nessun doppione (retry del form, webhook/sync ripetuti).
     * $fields: dati personali (cifrati). $prov: provenienza in chiaro.
     * Ritorna [id, nuovo?].
     */
    public function enqueue(string $source, string $externalId, array $fields, array $prov, ?string $createdAt = null): array
    {
        if (!isset(self::SOURCES[$source])) throw new InvalidArgumentException('Fonte lead non valida.');
        $externalId = mb_substr(trim($externalId), 0, 120);
        if ($externalId === '') throw new InvalidArgumentException('External ID lead mancante.');
        $now = $createdAt ?? gmdate('Y-m-d H:i:s');
        $uuid = self::uuid();
        $fingerprint = hash_hmac('sha256', strtolower(trim((string)($fields['email'] ?? '')))
            . '|' . preg_replace('/\D+/', '', (string)($fields['telefono'] ?? '')), $this->key);
        $row = [
            'uuid' => $uuid, 'source' => $source, 'external_id' => $externalId,
            'status' => 'nuovo',
            'servizio' => mb_substr((string)($fields['servizio'] ?? ''), 0, 40),
            'payload_cipher' => $this->sealPayload($fields),
            'fingerprint' => $fingerprint,
            'campaign_id' => self::digits($prov['campaign_id'] ?? ''),
            'adset_id' => self::digits($prov['adset_id'] ?? ''),
            'ad_id' => self::digits($prov['ad_id'] ?? ''),
            'form_id' => self::digits($prov['form_id'] ?? ''),
            'utm_source' => mb_substr((string)($prov['utm_source'] ?? ''), 0, 120),
            'utm_medium' => mb_substr((string)($prov['utm_medium'] ?? ''), 0, 120),
            'utm_campaign' => mb_substr((string)($prov['utm_campaign'] ?? ''), 0, 160),
            'utm_content' => mb_substr((string)($prov['utm_content'] ?? ''), 0, 160),
            'utm_term' => mb_substr((string)($prov['utm_term'] ?? ''), 0, 160),
            'landing_page' => mb_substr((string)($prov['landing_page'] ?? ''), 0, 200),
            'created_at' => $now, 'updated_at' => $now,
        ];
        $t = $this->t('leads');
        $q = ($this->mysql() ? 'INSERT IGNORE INTO ' : 'INSERT OR IGNORE INTO ') . $t
            . ' (' . implode(',', array_keys($row)) . ') VALUES ('
            . implode(',', array_fill(0, count($row), '?')) . ')';
        $stmt = $this->pdo->prepare($q);
        $stmt->execute(array_values($row));
        if ($stmt->rowCount() > 0) return [(int)$this->pdo->lastInsertId(), true];
        $sel = $this->pdo->prepare("SELECT id FROM $t WHERE source=? AND external_id=?");
        $sel->execute([$source, $externalId]);
        return [(int)$sel->fetchColumn(), false];
    }

    private static function digits(mixed $v): string
    {
        $v = (string)$v;
        return preg_match('/^\d{1,32}$/D', $v) ? $v : '';
    }

    public static function uuid(): string
    {
        $b = random_bytes(16);
        $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
        $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($b), 4));
    }

    /**
     * Cambia stato con transizioni sensate: avanti lungo la pipeline, perso da
     * qualsiasi stato non finale, riapertura perso→contattato. Contratto è finale.
     * Registra il primo istante di ogni tappa (qualificato/appuntamento/…).
     */
    public function setStatus(int $id, string $status, ?string $now = null): void
    {
        if (!isset(self::STATES[$status])) throw new InvalidArgumentException('Stato lead non valido.');
        $t = $this->t('leads');
        $sel = $this->pdo->prepare("SELECT status FROM $t WHERE id=?");
        $sel->execute([$id]);
        $from = $sel->fetchColumn();
        if ($from === false) throw new InvalidArgumentException('Lead non trovato.');
        $from = (string)$from;
        if ($from === $status) return;
        $order = array_keys(self::STATES);
        $allowed = false;
        if ($status === 'perso' && $from !== 'contratto') $allowed = true;
        if ($from === 'perso' && $status === 'contattato') $allowed = true;
        if ($from !== 'perso' && $status !== 'perso'
            && array_search($status, $order, true) > array_search($from, $order, true)) $allowed = true;
        if (!$allowed) throw new InvalidArgumentException('Transizione di stato non consentita: ' . $from . ' → ' . $status . '.');
        $now ??= gmdate('Y-m-d H:i:s');
        $stamp = [
            'contattato' => 'contacted_at', 'qualificato' => 'qualified_at',
            'appuntamento' => 'appointment_at', 'preventivo' => 'quote_at',
            'contratto' => 'contract_at',
        ][$status] ?? null;
        $sets = 'status=?, updated_at=?';
        $params = [$status, $now];
        if ($stamp !== null) { $sets .= ", $stamp=COALESCE($stamp, ?)"; $params[] = $now; }
        if (in_array($status, ['contratto', 'perso'], true)) { $sets .= ', closed_at=?'; $params[] = $now; }
        if ($from === 'perso') $sets .= ', closed_at=NULL';
        $params[] = $id;
        $this->pdo->prepare("UPDATE $t SET $sets WHERE id=?")->execute($params);
    }

    /** @return list<array<string,mixed>> lead recenti con payload decifrato (solo pannello autorizzato). */
    public function leads(int $limit = 100, ?string $status = null): array
    {
        $t = $this->t('leads');
        $sql = "SELECT * FROM $t";
        $params = [];
        if ($status !== null && isset(self::STATES[$status])) { $sql .= ' WHERE status=?'; $params[] = $status; }
        $sql .= ' ORDER BY created_at DESC, id DESC LIMIT ' . max(1, min(500, $limit));
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $out = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $row['fields'] = $this->openPayload((string)$row['payload_cipher']);
            unset($row['payload_cipher']);
            $out[] = $row;
        }
        return $out;
    }

    /**
     * KPI periodo [from, to] (date Y-m-d, fuso Europe/Rome per le metriche Meta):
     * spesa/impressioni/clic/lead Meta dalle metriche filtrate per brand;
     * lead di coda creati nel periodo e tappe raggiunte. Costi unitari null
     * se il denominatore è zero. Reach sommata: sovrastima dichiarata.
     */
    public function kpi(string $from, string $to): array
    {
        $d = $this->t('daily');
        $stmt = $this->pdo->prepare("SELECT COALESCE(SUM(spend_cents),0) spend, COALESCE(SUM(impressions),0) impressions,"
            . " COALESCE(SUM(reach),0) reach, COALESCE(SUM(clicks),0) clicks, COALESCE(SUM(meta_leads),0) meta_leads"
            . " FROM $d WHERE day BETWEEN ? AND ?");
        $stmt->execute([$from, $to]);
        $m = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $l = $this->t('leads');
        $stmt = $this->pdo->prepare("SELECT COUNT(*) leads,"
            . ' SUM(CASE WHEN qualified_at IS NOT NULL THEN 1 ELSE 0 END) qualified,'
            . ' SUM(CASE WHEN appointment_at IS NOT NULL THEN 1 ELSE 0 END) appointments,'
            . ' SUM(CASE WHEN quote_at IS NOT NULL THEN 1 ELSE 0 END) quotes,'
            . ' SUM(CASE WHEN contract_at IS NOT NULL THEN 1 ELSE 0 END) contracts'
            . " FROM $l WHERE DATE(created_at) BETWEEN ? AND ?");
        $stmt->execute([$from, $to]);
        $q = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $spend = (int)($m['spend'] ?? 0);
        $leads = (int)($q['leads'] ?? 0);
        $qualified = (int)($q['qualified'] ?? 0);
        $appointments = (int)($q['appointments'] ?? 0);
        return [
            'spend_cents' => $spend,
            'impressions' => (int)($m['impressions'] ?? 0),
            'reach' => (int)($m['reach'] ?? 0),
            'clicks' => (int)($m['clicks'] ?? 0),
            'meta_leads' => (int)($m['meta_leads'] ?? 0),
            'leads' => $leads,
            'qualified' => $qualified,
            'appointments' => $appointments,
            'quotes' => (int)($q['quotes'] ?? 0),
            'contracts' => (int)($q['contracts'] ?? 0),
            'cpl_cents' => $leads > 0 ? (int)round($spend / $leads) : null,
            'cost_qualified_cents' => $qualified > 0 ? (int)round($spend / $qualified) : null,
            'cost_appointment_cents' => $appointments > 0 ? (int)round($spend / $appointments) : null,
        ];
    }

    /** @return list<array<string,mixed>> campagne brand con totali periodo. */
    public function campaigns(string $from, string $to): array
    {
        $c = $this->t('campaigns');
        $d = $this->t('daily');
        $stmt = $this->pdo->prepare("SELECT c.campaign_id, c.name, c.site_code, c.effective_status,"
            . ' COALESCE(SUM(d.spend_cents),0) spend_cents, COALESCE(SUM(d.clicks),0) clicks,'
            . ' COALESCE(SUM(d.meta_leads),0) meta_leads'
            . " FROM $c c LEFT JOIN $d d ON d.campaign_id=c.campaign_id AND d.day BETWEEN ? AND ?"
            . ' GROUP BY c.campaign_id, c.name, c.site_code, c.effective_status ORDER BY spend_cents DESC');
        $stmt->execute([$from, $to]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function syncState(): ?array
    {
        $stmt = $this->pdo->query('SELECT * FROM ' . $this->t('sync') . ' WHERE id=1');
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        return is_array($row) ? $row : null;
    }

    /**
     * Retention: elimina i lead chiusi (contratto/perso) da oltre 24 mesi,
     * payload compreso. I lead aperti restano finché la richiesta è gestita.
     */
    public function purgeClosed(?string $now = null): int
    {
        $now ??= gmdate('Y-m-d H:i:s');
        $limit = gmdate('Y-m-d H:i:s', strtotime($now . ' UTC') - 730 * 86400);
        $stmt = $this->pdo->prepare('DELETE FROM ' . $this->t('leads')
            . " WHERE status IN ('contratto','perso') AND closed_at IS NOT NULL AND closed_at < ?");
        $stmt->execute([$limit]);
        return $stmt->rowCount();
    }
}
