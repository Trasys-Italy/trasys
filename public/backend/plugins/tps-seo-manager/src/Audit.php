<?php
declare(strict_types=1);
/** Audit giornaliero: solo aggregati e destinatario AT verificato nel Core. */
final class TpsSeoAudit
{
    public const TZ = 'Europe/Rome';
    public function __construct(private readonly TpsSeoManager $m) {}

    public function recipient(): string
    {
        try { $to = trim((string)$this->m->db->one('SELECT email FROM twc_admin WHERE id=1')); }
        catch (Throwable) { return ''; }
        return filter_var($to, FILTER_VALIDATE_EMAIL) && !preg_match('/[\r\n]/', $to) ? $to : '';
    }

    public static function day(DateTimeImmutable $now): string
    {
        return $now->setTimezone(new DateTimeZone(self::TZ))->modify('-1 day')->format('Y-m-d');
    }

    public function enabled(): bool
    {
        $to = $this->recipient();
        return $to !== '' && ($this->m->readJson('audit-config.json')['recipient'] ?? '') === $to;
    }

    public function configure(bool $enabled, string $confirmed): void
    {
        $to = $this->recipient();
        if ($enabled && ($to === '' || $confirmed !== $to)) throw new RuntimeException('Destinatario cambiato o non valido: verificare nuovamente l’anteprima.');
        $this->m->writeJson('audit-config.json', $enabled ? ['recipient' => $to, 'confirmed_at' => gmdate('c')] : []);
        if ($this->enabled() !== $enabled) throw new RuntimeException('Impossibile salvare la configurazione audit.');
    }

    /** Testo completo dell'email (il Core ha un limite di 8000 caratteri). */
    public function report(string $day, array $refresh = []): array
    {
        $m = $this->m; $r = new TpsSeoReport($m->db); $host = $m->settings()['host'];
        $t = $r->trafficTotals($day, $day); $http = $r->httpTotals($day, $day);
        $subject = "$host - Audit SEO, Analytics e salute del sito - $day";
        $lines = ["Audit giornaliero di $host", "Periodo: $day (00:00-23:59, Europe/Rome).", '', 'ANALYTICS — log del server'];
        if ($m->settings()['timezone'] !== self::TZ) $lines[] = 'Attenzione: fuso dei dati Analytics diverso da Europe/Rome: verificare le impostazioni del log.';
        $lines[] = "Visitatori unici: {$t['visitors']} | Pagine viste: {$t['views']} | Ingressi: {$t['entries']} | Da motori: {$t['search']}";
        $lines[] = $http['scanned_at'] ? "Richieste HTTP totali: {$http['requests']} | Bot: {$http['bots']} | Backend: {$http['backend']} | Errori 4xx/5xx: {$http['errors']}" : 'Richieste HTTP totali: dati non ancora importati.';
        $lines[] = 'Sottocategorie HTTP sovrapposte; non rappresentano visitatori. Copertura dal: ' . ($http['first'] ?? 'non disponibile') . '; ultima lettura: ' . ($http['scanned_at'] ?? 'mai') . ($http['pending'] ? ' (importazione incompleta)' : '') . '.';
        if (!$http['scanned_at'] || !$http['first'] || $http['first'] > $day || $http['pending']) $lines[] = 'Attenzione: log parziali o non disponibili; zero non equivale necessariamente ad assenza di traffico.';
        $small = static fn($v): string => mb_substr(trim(preg_replace('/\s+/u', ' ', (string)$v) ?? ''), 0, 130);
        foreach (['Canali' => $r->channels($day, $day), 'Dispositivi' => $r->dims('device', $day, $day), 'Lingue' => $r->dims('lang', $day, $day)] as $label => $rows) {
            $lines[] = $label . ': ' . (implode('; ', array_map(fn($x) => $small($x['channel'] ?? $x['val']) . ' ' . $x['views'], $rows)) ?: 'nessun dato');
        }
        foreach (['Pagine più viste' => $r->topPages($day, $day, 5), 'Crawler' => array_slice($r->bots($day, $day), 0, 8), 'Pagine 404' => $r->notFound($day, $day, 5)] as $label => $rows) {
            $lines[] = $label . ': ' . (implode('; ', array_map(fn($x) => $small($x['path'] ?? $x['bot']) . ' ' . ($x['views'] ?? $x['hits']), $rows)) ?: 'nessun dato');
        }
        $lines[] = ''; $lines[] = 'SEO — visibilità nei motori';
        $g = $r->gscDaily($day, $day)[$day] ?? null;
        $lines[] = $g ? "Google Search Console ($day): clic {$g['clicks']}, impressioni {$g['impressions']}, posizione media " . round($g['position'], 1) . ($g['impressions'] ? ', CTR ' . round(100*$g['clicks']/$g['impressions'], 2) . '%' : '') : 'Google Search Console: dati del giorno non disponibili (ultimo giorno: ' . ($r->gscLastDay() ?? 'nessuno') . '). I dati Google possono arrivare in ritardo.';
        $b = $r->bingDaily($day, $day)[$day] ?? null;
        $lines[] = $b ? "Bing ($day): clic {$b['clicks']}, impressioni {$b['impressions']}." : 'Bing: dati del giorno non disponibili.';
        $idx = $r->indexStatus();
        $lines[] = $idx ? 'Indicizzazione (ultima fotografia disponibile): ' . count(array_filter($idx, fn($i) => $i['verdict'] === 'PASS')) . '/' . count($idx) . ' URL con esito PASS; ultimo controllo UTC ' . max(array_column($idx, 'checked_at')) . '.' : 'Indicizzazione: non disponibile.';
        $in = $m->readJson('indexnow-state.json');
        $lines[] = 'IndexNow: ultimo invio ' . ($in['sent_at'] ?? 'non disponibile') . '.';
        foreach (['mobile','desktop'] as $device) {
            $psi = array_values(array_filter($r->psiLatest($device), fn($p) => rtrim((string)$p['url'], '/') === rtrim($m->base(), '/')));
            $p = $psi[0] ?? null;
            $lines[] = $p ? "PageSpeed home $device (ultima misura UTC {$p['run_at']}): prestazioni {$p['perf']}/100, SEO {$p['seo']}/100, accessibilità {$p['a11y']}/100, LCP {$p['lcp']} ms, CLS {$p['cls']}." : "PageSpeed home $device: non disponibile.";
        }
        $lines[] = ''; $lines[] = 'SALUTE DEL SITO — fotografia del controllo';
        $h = $m->readJson('health.json');
        if ($h) {
            $score = TpsSeoReport::healthScore($h);
            $lines[] = "Controllo UTC {$h['checked_at']} — punteggio {$score['score']}/100, pagine {$h['pages']}, errori {$score['errors']}, avvisi {$score['warnings']}.";
            foreach ($h['counts'] ?? [] as $code => $n) $lines[] = '- ' . (TpsSeoHealth::LABELS[$code][0] ?? $code) . ": $n";
        } else $lines[] = 'Nessun controllo disponibile.';
        $lines[] = ''; $lines[] = 'STATO FONTI';
        foreach (['log','health','gsc','bing','inspect','indexnow','psi'] as $j) {
            $last = $r->runs(1,$j)[0] ?? null;
            $lines[] = $j . ': ' . ($last ? ((int)$last['ok'] ? 'OK' : 'ERRORE') . ' (UTC ' . $last['started_at'] . ')' : 'mai eseguito') . (isset($refresh[$j]) ? ' — ' . $refresh[$j] : '');
        }
        $lines[] = ''; $lines[] = 'Dettagli completi: ' . $m->base() . '/backend/?section=p-tps-seo-manager-analytics';
        $lines[] = 'SEO e salute: ' . $m->base() . '/backend/?section=p-tps-seo-manager-seo';
        return ['subject' => $subject, 'body' => implode("\n", $lines)];
    }

    /** Richiamato dal cron orario al minuto 00: invio solo alle 01 italiane, una volta per giorno. */
    public function send(DateTimeImmutable $now, callable $mail, bool $refresh = true): string
    {
        $local = $now->setTimezone(new DateTimeZone(self::TZ));
        if ($local->format('H') !== '01') return 'fuori orario';
        $lock = fopen($this->m->dataDir . '/audit-mail.lock', 'c');
        if (!$lock) throw new RuntimeException('lock audit non disponibile');
        try {
            if (!flock($lock, LOCK_EX | LOCK_NB)) return 'audit già in corso';
            if (!$this->enabled()) return 'audit non autorizzato o destinatario cambiato';
            $day = self::day($now);
            if (($this->m->readJson('audit-state.json')['day'] ?? '') === $day) return 'audit già tentato per ' . $day;
            $status = [];
            if ($refresh) foreach (['log','health','gsc','bing'] as $job) {
                try { $this->m->job($job); $status[$job] = 'aggiornato alle 01'; }
                catch (Throwable) { $status[$job] = 'aggiornamento fallito: dati eventualmente precedenti'; }
            }
            $report = $this->report($day, $status);
            $to = $this->recipient();
            if (!$this->enabled() || $to === '') return 'audit non autorizzato o destinatario cambiato';
            // Registrazione prima dell'invio: se SMTP ha accettato ma la risposta è persa, niente duplicati.
            // Only boolean outcomes and dates for the private monitoring job; no credentials or report content.
            $checks = [];
            foreach ($status as $job => $outcome) $checks[$job] = $outcome === 'aggiornato alle 01';
            try { $connected = $this->m->gsc() !== null; } catch (Throwable) { $connected = false; }
            try { $lastGsc = (new TpsSeoReport($this->m->db))->gscLastDay(); } catch (Throwable) { $lastGsc = null; }
            $state = ['day' => $day, 'status' => 'tentativo', 'at' => gmdate('c'),
                'checks' => $checks, 'gsc_connected' => $connected, 'gsc_last_day' => $lastGsc];
            $this->m->writeJson('audit-state.json', $state);
            if (($this->m->readJson('audit-state.json')['day'] ?? '') !== $day) throw new RuntimeException('stato audit non salvato');
            try { $mail($to, $report['subject'], $report['body']); }
            catch (Throwable) {
                $this->m->writeJson('audit-state.json', array_replace($state, ['status'=>'errore SMTP']));
                $this->m->db->logRun('audit', false, 'Invio SMTP non riuscito; nessun reinvio automatico.', $this->m->now());
                throw new RuntimeException('invio audit non riuscito');
            }
            $this->m->writeJson('audit-state.json', array_replace($state, ['status'=>'inviato']));
            $this->m->db->logRun('audit', true, 'Audit giornaliero ' . $day . ' accettato da SMTP.', $this->m->now());
            return 'audit inviato per ' . $day;
        } finally { fclose($lock); }
    }
}
