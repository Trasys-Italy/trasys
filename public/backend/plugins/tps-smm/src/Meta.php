<?php
declare(strict_types=1);
/**
 * TPS SMM (Trasys) — sincronizzazione Meta in sola lettura.
 *
 * Legge campagne, metriche giornaliere e lead dei moduli nativi della Pagina
 * Trasys tramite Graph/Marketing API. Nessuna scrittura verso Meta.
 * Filtro brand (TpsSmm::brandCode) applicato a campagne, metriche e lead:
 * l'account pubblicitario è condiviso con Fotovoltaico Pro e le sue campagne
 * non devono mai entrare in questa dashboard.
 *
 * Il token arriva dal file privato meta-smm.json, viaggia solo nell'header
 * Authorization e non finisce in URL, database o log. Gli errori sono
 * sanificati (codice HTTP + codice Meta, mai il messaggio grezzo con dati).
 */
final class TpsSmmMeta
{
    public function __construct(private readonly TpsSmm $smm, private readonly array $config) {}

    /** Importo Meta in valuta (es. "12.34") -> centesimi interi. */
    public static function moneyCents(mixed $value): int
    {
        if (is_int($value)) return $value * 100;
        if (!is_string($value) && !is_float($value)) return 0;
        $text = trim((string)$value);
        if (!preg_match('/^\d+(?:\.\d{1,4})?$/D', $text)) return 0;
        [$units, $decimals] = array_pad(explode('.', $text, 2), 2, '');
        return (int)$units * 100 + (int)str_pad(substr($decimals, 0, 2), 2, '0')
            + ((int)substr($decimals . '00', 2, 1) >= 5 ? 1 : 0);
    }

    /**
     * Lead dichiarati da Meta nelle azioni Insights. Meta espone lo stesso
     * evento con più nomi: si prende il primo disponibile, mai la somma.
     */
    public static function leadActions(mixed $actions): int
    {
        if (!is_array($actions)) return 0;
        $found = [];
        foreach ($actions as $action) {
            if (is_array($action) && is_string($action['action_type'] ?? null)) {
                $found[$action['action_type']] = max(0, (int)($action['value'] ?? 0));
            }
        }
        foreach (['onsite_conversion.lead_grouped', 'lead', 'offsite_conversion.fb_pixel_lead'] as $type) {
            if (isset($found[$type])) return $found[$type];
        }
        return 0;
    }

    /**
     * Converte field_data di un lead nativo Meta nei campi della coda Trasys.
     * Riconosce i nomi standard Meta e le domande personalizzate in italiano.
     */
    public static function leadFields(array $fieldData): array
    {
        $aliases = [
            'azienda' => ['company_name', 'company', 'azienda', 'ragione_sociale', 'nome_azienda', 'azienda_o_studio', 'studio'],
            'nome_cognome' => ['full_name', 'nome_e_cognome', 'nome', 'referente', 'first_name'],
            'email' => ['email', 'e_mail', 'email_aziendale'],
            'telefono' => ['phone_number', 'phone', 'telefono', 'cellulare', 'numero_di_telefono'],
            'citta' => ['city', 'comune', 'citta', 'città'],
            'messaggio' => ['message', 'messaggio', 'richiesta', 'come_possiamo_aiutarti', 'indicaci_brevemente_come_possiamo_aiutarti'],
            'servizio' => ['servizio', 'servizio_di_interesse', 'interesse'],
            'tipo_cliente' => ['tipo_cliente', 'tipologia', 'settore', 'categoria'],
        ];
        $values = [];
        foreach ($fieldData as $field) {
            if (!is_array($field) || !is_string($field['name'] ?? null)) continue;
            $name = strtolower(trim($field['name']));
            $raw = $field['values'][0] ?? null;
            if (is_string($raw) && trim($raw) !== '') $values[$name] = trim($raw);
        }
        $input = [];
        foreach ($aliases as $target => $names) {
            foreach ($names as $name) {
                if (isset($values[$name])) { $input[$target] = mb_substr($values[$name], 0, $target === 'messaggio' ? 3000 : 200); break; }
            }
        }
        return $input;
    }

    /** Validazione minima lead nativo: referente e un recapito (telefono o email). */
    public static function leadValid(array $fields): bool
    {
        $name = trim((string)($fields['nome_cognome'] ?? ''));
        $phone = preg_replace('/\D+/', '', (string)($fields['telefono'] ?? ''));
        $email = trim((string)($fields['email'] ?? ''));
        return mb_strlen($name) >= 2
            && (strlen((string)$phone) >= 6 || (bool)filter_var($email, FILTER_VALIDATE_EMAIL));
    }

    private function url(string $path, array $query = []): string
    {
        $url = 'https://graph.facebook.com/' . $this->config['graph_version'] . '/' . ltrim($path, '/');
        if (!empty($this->config['app_secret'])) {
            $query['appsecret_proof'] = hash_hmac('sha256', $this->config['access_token'], $this->config['app_secret']);
        }
        return $query === [] ? $url : $url . '?' . http_build_query($query);
    }

    /** GET Graph con token in header; errori sanificati senza dati sensibili. */
    public static function httpGet(string $token): callable
    {
        return static function (string $url) use ($token): array {
            if (!str_starts_with($url, 'https://graph.facebook.com/')) {
                throw new RuntimeException('URL Meta non consentito.');
            }
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_TIMEOUT => 25,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token, 'Accept: application/json'],
            ]);
            $body = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            curl_close($ch);
            $data = is_string($body) ? json_decode($body, true) : null;
            if ($code < 200 || $code >= 300 || !is_array($data)) {
                $metaCode = is_array($data) && isset($data['error']['code']) ? (int)$data['error']['code'] : 0;
                throw new RuntimeException('Meta HTTP ' . $code . ($metaCode > 0 ? ' codice ' . $metaCode : ''));
            }
            return $data;
        };
    }

    /** Segue la paginazione Graph API; $get riceve un URL completo. */
    public static function pages(callable $get, string $url, int $maxPages = 20): array
    {
        $rows = [];
        for ($page = 0; $page < $maxPages && $url !== ''; $page++) {
            $response = $get($url);
            if (!is_array($response) || !isset($response['data']) || !is_array($response['data'])) {
                throw new RuntimeException('Risposta Meta non valida.');
            }
            $rows = [...$rows, ...$response['data']];
            $next = $response['paging']['next'] ?? '';
            $url = is_string($next) && str_starts_with($next, 'https://graph.facebook.com/') ? $next : '';
        }
        return $rows;
    }

    /**
     * Sincronizzazione completa e idempotente: campagne brand, metriche
     * giornaliere brand, lead nativi dei moduli della Pagina Trasys.
     * Ritorna i contatori; gli errori sono registrati sanificati e rilanciati.
     */
    public function sync(callable $get, ?string $now = null): array
    {
        $db = $this->smm->pdo;
        $now ??= gmdate('Y-m-d H:i:s');
        $stats = ['campaigns' => 0, 'campaigns_filtered' => 0, 'metric_rows' => 0,
            'leads_imported' => 0, 'leads_duplicate' => 0, 'leads_rejected' => 0, 'leads_filtered' => 0];
        $syncT = $this->smm->t('sync');
        $upsertSync = $this->smm->mysql()
            ? "INSERT INTO $syncT (id, last_attempt, status, error) VALUES (1, ?, 'running', NULL)"
                . " ON DUPLICATE KEY UPDATE last_attempt=VALUES(last_attempt), status='running', error=NULL"
            : "INSERT INTO $syncT (id, last_attempt, status, error) VALUES (1, ?, 'running', NULL)"
                . " ON CONFLICT(id) DO UPDATE SET last_attempt=excluded.last_attempt, status='running', error=NULL";
        $db->prepare($upsertSync)->execute([$now]);
        try {
            $account = $get($this->url('act_' . $this->config['ad_account_id'], [
                'fields' => 'currency,timezone_name,account_status',
            ]));
            $currency = is_string($account['currency'] ?? null)
                && preg_match('/^[A-Z]{3}$/D', $account['currency']) ? $account['currency'] : 'EUR';

            // --- campagne: solo brand Trasys
            $campaigns = self::pages($get, $this->url('act_' . $this->config['ad_account_id'] . '/campaigns', [
                'fields' => 'id,name,status,effective_status,daily_budget,lifetime_budget',
                'limit' => 100,
            ]));
            $allowed = []; // campaign_id => [name, site_code]
            $campT = $this->smm->t('campaigns');
            $upsertCamp = $this->upsertSql($campT,
                ['campaign_id', 'name', 'status', 'effective_status', 'site_code',
                    'daily_budget_cents', 'lifetime_budget_cents', 'currency', 'updated_at'],
                ['campaign_id']);
            $stmtCamp = $db->prepare($upsertCamp);
            foreach ($campaigns as $campaign) {
                $id = (string)($campaign['id'] ?? '');
                if (!preg_match('/^\d{5,32}$/D', $id)) continue;
                $name = mb_substr((string)($campaign['name'] ?? ''), 0, 255);
                $code = TpsSmm::brandCode($id, $name, $this->config);
                if ($code === null) { $stats['campaigns_filtered']++; continue; }
                $allowed[$id] = [$name, $code];
                $budget = static fn(string $f): ?int => isset($campaign[$f])
                    && preg_match('/^\d+$/D', (string)$campaign[$f]) ? (int)$campaign[$f] : null;
                $stmtCamp->execute([$id, $name,
                    mb_substr((string)($campaign['status'] ?? ''), 0, 32),
                    mb_substr((string)($campaign['effective_status'] ?? ''), 0, 32),
                    $code, $budget('daily_budget'), $budget('lifetime_budget'), $currency, $now]);
                $stats['campaigns']++;
            }

            // --- metriche giornaliere: solo campagne brand
            $until = new DateTimeImmutable('now', new DateTimeZone('Europe/Rome'));
            $since = $until->modify('-' . ((int)$this->config['sync_days'] - 1) . ' days');
            $insights = self::pages($get, $this->url('act_' . $this->config['ad_account_id'] . '/insights', [
                'level' => 'ad', 'time_increment' => 1,
                'time_range' => json_encode(['since' => $since->format('Y-m-d'),
                    'until' => $until->format('Y-m-d')], JSON_THROW_ON_ERROR),
                'fields' => 'campaign_id,campaign_name,adset_id,adset_name,ad_id,ad_name,'
                    . 'impressions,reach,clicks,spend,actions',
                'limit' => 500,
            ]));
            $dailyT = $this->smm->t('daily');
            $stmtDaily = $db->prepare($this->upsertSql($dailyT,
                ['day', 'campaign_id', 'adset_id', 'ad_id', 'campaign_name', 'adset_name', 'ad_name',
                    'impressions', 'reach', 'clicks', 'spend_cents', 'meta_leads', 'currency', 'updated_at'],
                ['day', 'campaign_id', 'adset_id', 'ad_id']));
            foreach ($insights as $row) {
                $campaignId = (string)($row['campaign_id'] ?? '');
                $day = (string)($row['date_start'] ?? '');
                if (!isset($allowed[$campaignId]) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $day)) continue;
                $stmtDaily->execute([$day, $campaignId,
                    preg_match('/^\d{5,32}$/D', (string)($row['adset_id'] ?? '')) ? (string)$row['adset_id'] : '',
                    preg_match('/^\d{5,32}$/D', (string)($row['ad_id'] ?? '')) ? (string)$row['ad_id'] : '',
                    mb_substr((string)($row['campaign_name'] ?? ''), 0, 255),
                    mb_substr((string)($row['adset_name'] ?? ''), 0, 255),
                    mb_substr((string)($row['ad_name'] ?? ''), 0, 255),
                    max(0, (int)($row['impressions'] ?? 0)), max(0, (int)($row['reach'] ?? 0)),
                    max(0, (int)($row['clicks'] ?? 0)), self::moneyCents($row['spend'] ?? '0'),
                    self::leadActions($row['actions'] ?? []), $currency, $now]);
                $stats['metric_rows']++;
            }

            // --- lead nativi: moduli della Pagina Trasys, filtro brand sulla campagna
            $formIds = $this->config['form_ids'];
            if ($formIds === []) {
                foreach (self::pages($get, $this->url($this->config['page_id'] . '/leadgen_forms', [
                    'fields' => 'id,status', 'limit' => 100,
                ])) as $form) {
                    if (preg_match('/^\d{5,32}$/D', (string)($form['id'] ?? ''))) $formIds[] = (string)$form['id'];
                }
            }
            foreach ($formIds as $formId) {
                $leads = self::pages($get, $this->url($formId . '/leads', [
                    'fields' => 'id,created_time,field_data,ad_id,adset_id,campaign_id,campaign_name,form_id',
                    'limit' => 100,
                ]));
                foreach ($leads as $lead) {
                    $this->importLead($lead, $formId, $allowed, $stats);
                }
            }

            $db->prepare("UPDATE $syncT SET last_success=?, status='ok', error=NULL, campaigns=?,"
                . ' campaigns_filtered=?, metric_rows=?, leads_imported=?, leads_duplicate=?,'
                . ' leads_rejected=?, leads_filtered=? WHERE id=1')
                ->execute([$now, $stats['campaigns'], $stats['campaigns_filtered'], $stats['metric_rows'],
                    $stats['leads_imported'], $stats['leads_duplicate'], $stats['leads_rejected'],
                    $stats['leads_filtered']]);
            return $stats;
        } catch (Throwable $e) {
            $safe = $e instanceof InvalidArgumentException ? 'config' : mb_substr($e->getMessage(), 0, 140);
            try {
                $db->prepare("UPDATE $syncT SET status='error', error=? WHERE id=1")
                    ->execute([mb_substr($safe, 0, 160)]);
            } catch (Throwable) { /* registro sync non disponibile */ }
            throw $e;
        }
    }

    /** Importa un lead nativo nella coda; aggiorna $stats. Mai dati di altri brand. */
    private function importLead(array $lead, string $formId, array $allowed, array &$stats): void
    {
        $providerId = (string)($lead['id'] ?? '');
        if (!preg_match('/^\d{5,32}$/D', $providerId)) { $stats['leads_rejected']++; return; }
        $campaignId = preg_match('/^\d{5,32}$/D', (string)($lead['campaign_id'] ?? ''))
            ? (string)$lead['campaign_id'] : '';
        // Filtro brand: se la campagna è nota e non è Trasys, il lead non entra.
        // Senza campagna (modulo organico della Pagina Trasys) è del brand.
        if ($campaignId !== '' && !isset($allowed[$campaignId])
            && TpsSmm::brandCode($campaignId, (string)($lead['campaign_name'] ?? ''), $this->config) === null) {
            $stats['leads_filtered']++;
            return;
        }
        $created = null;
        try {
            $created = new DateTimeImmutable((string)($lead['created_time'] ?? ''));
            if ($created > new DateTimeImmutable('now')) $created = null;
        } catch (Throwable) {
            $created = null;
        }
        if ($created === null) { $stats['leads_rejected']++; return; }
        $fields = self::leadFields(is_array($lead['field_data'] ?? null) ? $lead['field_data'] : []);
        if (!self::leadValid($fields)) { $stats['leads_rejected']++; return; }
        $fields['privacy_notice'] = $this->config['privacy_notice'];
        $prov = [
            'campaign_id' => $campaignId,
            'adset_id' => (string)($lead['adset_id'] ?? ''),
            'ad_id' => (string)($lead['ad_id'] ?? ''),
            'form_id' => $formId,
            'utm_source' => 'meta', 'utm_medium' => 'lead_ads',
            'utm_campaign' => $allowed[$campaignId][1] ?? (string)($lead['campaign_name'] ?? ''),
        ];
        [, $new] = $this->smm->enqueue('meta_native', $providerId, $fields, $prov,
            $created->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'));
        $stats[$new ? 'leads_imported' : 'leads_duplicate']++;
    }

    /** INSERT ... ON DUPLICATE/CONFLICT UPDATE per MySQL e SQLite (test). */
    private function upsertSql(string $table, array $cols, array $keyCols): string
    {
        $update = array_values(array_diff($cols, $keyCols));
        $sql = "INSERT INTO $table (" . implode(',', $cols) . ') VALUES ('
            . implode(',', array_fill(0, count($cols), '?')) . ')';
        if ($this->smm->mysql()) {
            $sql .= ' ON DUPLICATE KEY UPDATE '
                . implode(',', array_map(static fn(string $c): string => "$c=VALUES($c)", $update));
        } else {
            $sql .= ' ON CONFLICT(' . implode(',', $keyCols) . ') DO UPDATE SET '
                . implode(',', array_map(static fn(string $c): string => "$c=excluded.$c", $update));
        }
        return $sql;
    }
}
