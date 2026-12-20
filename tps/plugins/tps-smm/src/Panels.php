<?php
declare(strict_types=1);
/**
 * TPS SMM (Trasys) — viste pannello.
 * Sezione operativa "Social" (dashboard KPI + coda lead, login operativo + 2FA
 * del Core) e sezione tecnica "SMM Meta" (configurazione e sync manuale).
 * Tutti i valori sono escapati; i dati personali dei lead si vedono solo qui,
 * a utenti con i permessi della sezione.
 */

function tpsSmmE(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function tpsSmmEuro(?int $cents): string
{
    return $cents === null ? '—' : number_format($cents / 100, 2, ',', '.') . ' €';
}

function tpsSmmNum(int $n): string
{
    return number_format($n, 0, ',', '.');
}

/** Periodo KPI da query (?periodo=7|30|90), date Europe/Rome. */
function tpsSmmPeriod(array $query): array
{
    $days = in_array((int)($query['periodo'] ?? 30), [7, 30, 90], true) ? (int)$query['periodo'] : 30;
    $to = new DateTimeImmutable('now', new DateTimeZone('Europe/Rome'));
    $from = $to->modify('-' . ($days - 1) . ' days');
    return [$days, $from->format('Y-m-d'), $to->format('Y-m-d')];
}

function tpsSmmDashboard(TpsSmm $smm, array $query, array $user, bool $configured): string
{
    [$days, $from, $to] = tpsSmmPeriod($query);
    $kpi = $smm->kpi($from, $to);
    $sync = $smm->syncState();
    $h = '<section class="panel"><h2>SMM — campagne e lead Trasys</h2>';
    $h .= '<p>Ultimi ' . $days . ' giorni (' . tpsSmmE($from) . ' → ' . tpsSmmE($to) . '). '
        . 'Solo campagne con codice <code>[trasys-…]</code>: l\'account pubblicitario è condiviso con '
        . 'Fotovoltaico Pro e le sue campagne sono escluse dal filtro brand. KPI indicativi: '
        . 'la reach è sommata tra inserzioni (sovrastima) e i costi unitari dividono la spesa '
        . 'Meta del periodo per i lead entrati in coda nello stesso periodo.</p>';
    $h .= '<p>';
    foreach ([7, 30, 90] as $d) {
        $h .= '<a href="./?section=social&amp;periodo=' . $d . '">'
            . ($d === $days ? '<strong>' . $d . ' giorni</strong>' : $d . ' giorni') . '</a> ';
    }
    $h .= '</p>';
    if (!$configured) {
        $h .= '<p role="status"><strong>Collegamento Meta non configurato:</strong> manca il file privato '
            . '<code>meta-smm.json</code>. La coda lead del modulo contatti funziona comunque; '
            . 'spesa e metriche restano a zero finché il titolare non copia il file privato '
            . 'e Meta non sblocca verifica azienda/pubblicazione app.</p>';
    } elseif ($sync === null || ($sync['status'] ?? '') === 'never') {
        $h .= '<p role="status">Prima sincronizzazione Meta non ancora eseguita (cron orario del Core o pulsante sotto).</p>';
    } elseif (($sync['status'] ?? '') === 'error') {
        $h .= '<p role="alert"><strong>Ultima sincronizzazione Meta non riuscita</strong> ('
            . tpsSmmE($sync['last_attempt'] ?? '') . ' UTC): ' . tpsSmmE($sync['error'] ?? '')
            . '. Finché Meta non sblocca verifica azienda e pubblicazione app, la sync reale resta bloccata.</p>';
    } else {
        $h .= '<p role="status">Ultima sincronizzazione Meta riuscita: '
            . tpsSmmE($sync['last_success'] ?? '') . ' UTC · campagne brand '
            . tpsSmmNum((int)($sync['campaigns'] ?? 0)) . ' (escluse '
            . tpsSmmNum((int)($sync['campaigns_filtered'] ?? 0)) . ' di altri brand).</p>';
    }
    $cards = [
        'Spesa Meta' => tpsSmmEuro($kpi['spend_cents']),
        'Impressioni' => tpsSmmNum($kpi['impressions']),
        'Clic' => tpsSmmNum($kpi['clicks']),
        'Lead Meta (Insights)' => tpsSmmNum($kpi['meta_leads']),
        'Lead in coda' => tpsSmmNum($kpi['leads']),
        'Costo per lead' => tpsSmmEuro($kpi['cpl_cents']),
        'Qualificati' => tpsSmmNum($kpi['qualified']),
        'Costo per qualificato' => tpsSmmEuro($kpi['cost_qualified_cents']),
        'Appuntamenti' => tpsSmmNum($kpi['appointments']),
        'Costo per appuntamento' => tpsSmmEuro($kpi['cost_appointment_cents']),
        'Preventivi' => tpsSmmNum($kpi['quotes']),
        'Contratti' => tpsSmmNum($kpi['contracts']),
    ];
    $h .= '<table><tbody>';
    foreach ($cards as $label => $value) {
        $h .= '<tr><th scope="row">' . tpsSmmE($label) . '</th><td>' . tpsSmmE($value) . '</td></tr>';
    }
    $h .= '</tbody></table>';
    if ($configured && ($user['can'] ?? null) && ($user['can']('ads.draft') || $user['can']('crm.manage'))) {
        $h .= '<form method="post"><input type="hidden" name="csrf" value="' . tpsSmmE($user['csrf'] ?? '') . '">'
            . '<input type="hidden" name="section" value="social">'
            . '<input type="hidden" name="action" value="p_smm_sync">'
            . '<button type="submit">Sincronizza ora (sola lettura)</button></form>';
    }
    $h .= '</section>';

    $campaigns = $smm->campaigns($from, $to);
    $h .= '<section class="panel"><h2>Campagne Trasys nel periodo</h2>';
    if ($campaigns === []) {
        $h .= '<p class="empty">Nessuna campagna brand sincronizzata. Le campagne vanno nominate con codice '
            . '<code>[trasys-…]</code> in Gestione inserzioni per entrare in dashboard.</p>';
    } else {
        $h .= '<table><thead><tr><th>Campagna</th><th>Codice</th><th>Stato</th><th>Spesa</th><th>Clic</th><th>Lead Meta</th></tr></thead><tbody>';
        foreach ($campaigns as $c) {
            $h .= '<tr><td>' . tpsSmmE($c['name']) . '</td><td>' . tpsSmmE($c['site_code'] ?? '') . '</td><td>'
                . tpsSmmE($c['effective_status'] ?? '') . '</td><td>' . tpsSmmEuro((int)$c['spend_cents'])
                . '</td><td>' . tpsSmmNum((int)$c['clicks']) . '</td><td>' . tpsSmmNum((int)$c['meta_leads'])
                . '</td></tr>';
        }
        $h .= '</tbody></table>';
    }
    $h .= '</section>';

    $h .= tpsSmmLeadQueue($smm, $user);
    return $h;
}

function tpsSmmLeadQueue(TpsSmm $smm, array $user): string
{
    $leads = $smm->leads(100);
    $canManage = ($user['can'] ?? null) && $user['can']('crm.manage');
    $h = '<section class="panel"><h2>Coda lead</h2>'
        . '<p>Richieste dal modulo contatti del sito e dai moduli nativi Meta, con provenienza campagna. '
        . 'L\'email a info@trasys.it resta il canale garantito; qui si registra l\'esito per il costo per '
        . 'lead qualificato. Dati personali cifrati a riposo, visibili solo in questa sezione.</p>';
    if ($leads === []) {
        return $h . '<p class="empty">Nessun lead in coda.</p></section>';
    }
    $h .= '<table><thead><tr><th>Data (UTC)</th><th>Richiedente</th><th>Recapiti</th><th>Servizio</th>'
        . '<th>Fonte / provenienza</th><th>Stato</th>' . ($canManage ? '<th>Aggiorna</th>' : '') . '</tr></thead><tbody>';
    foreach ($leads as $lead) {
        $f = is_array($lead['fields'] ?? null) ? $lead['fields'] : [];
        $who = trim((string)($f['nome_cognome'] ?? ''));
        $company = trim((string)($f['azienda'] ?? ''));
        $prov = [];
        if (($lead['utm_campaign'] ?? '') !== '') $prov[] = 'campagna ' . $lead['utm_campaign'];
        if (($lead['campaign_id'] ?? '') !== '') $prov[] = 'ID campagna ' . $lead['campaign_id'];
        if (($lead['ad_id'] ?? '') !== '') $prov[] = 'ID inserzione ' . $lead['ad_id'];
        if (($lead['utm_source'] ?? '') !== '') $prov[] = $lead['utm_source'] . '/' . ($lead['utm_medium'] ?? '');
        if (($lead['landing_page'] ?? '') !== '') $prov[] = 'atterraggio ' . $lead['landing_page'];
        $h .= '<tr><td>' . tpsSmmE($lead['created_at']) . '</td>'
            . '<td>' . tpsSmmE($who) . ($company !== '' ? '<br>' . tpsSmmE($company) : '')
            . (($f['messaggio'] ?? '') !== '' ? '<br><em>' . tpsSmmE(mb_substr((string)$f['messaggio'], 0, 240)) . '</em>' : '')
            . '</td>'
            . '<td>' . tpsSmmE($f['telefono'] ?? '') . '<br>' . tpsSmmE($f['email'] ?? '') . '</td>'
            . '<td>' . tpsSmmE($lead['servizio'] ?? '') . '</td>'
            . '<td>' . tpsSmmE(TpsSmm::SOURCES[$lead['source']] ?? $lead['source'])
            . ($prov !== [] ? '<br>' . tpsSmmE(implode(' · ', $prov)) : '') . '</td>'
            . '<td>' . tpsSmmE(TpsSmm::STATES[$lead['status']] ?? $lead['status']) . '</td>';
        if ($canManage) {
            $h .= '<td><form method="post"><input type="hidden" name="csrf" value="' . tpsSmmE($user['csrf'] ?? '') . '">'
                . '<input type="hidden" name="section" value="social">'
                . '<input type="hidden" name="action" value="p_smm_lead_status">'
                . '<input type="hidden" name="lead_id" value="' . (int)$lead['id'] . '">'
                . '<label class="sr-only" for="smm-st-' . (int)$lead['id'] . '">Nuovo stato</label>'
                . '<select id="smm-st-' . (int)$lead['id'] . '" name="status">';
            foreach (TpsSmm::STATES as $key => $label) {
                $h .= '<option value="' . tpsSmmE($key) . '"' . ($key === $lead['status'] ? ' selected' : '')
                    . '>' . tpsSmmE($label) . '</option>';
            }
            $h .= '</select> <button type="submit">Salva</button></form></td>';
        }
        $h .= '</tr>';
    }
    return $h . '</tbody></table></section>';
}

function tpsSmmTechnical(TpsSmm $smm, bool $configured, ?string $configError): string
{
    $sync = $smm->syncState();
    $h = '<section class="panel"><h2>SMM Meta — configurazione</h2>'
        . '<p>Dashboard campagne/lead in sola lettura. Nessuna scrittura verso Meta, nessuna spesa da qui: '
        . 'le campagne si preparano in Gestione inserzioni, in pausa, e si attivano solo con approvazione del titolare.</p>'
        . '<h3>File privato del token</h3>'
        . '<p>Il titolare copia <code>meta-smm.json</code> (permessi 0600) nella cartella privata di produzione '
        . '(<code>trasys-private/production/</code>), mai in chat o nel repository. Campi: '
        . '<code>access_token</code>, <code>ad_account_id</code>, <code>page_id</code> (Pagina Trasys), '
        . 'opzionali <code>campaign_map</code> (ID campagna → codice <code>trasys-*</code>), '
        . '<code>brand_codes</code>, <code>form_ids</code>, <code>app_secret</code>, <code>sync_days</code>.</p>'
        . '<h3>Filtro brand obbligatorio</h3>'
        . '<p>Account pubblicitario unico condiviso con Fotovoltaico Pro: entrano solo campagne con codice '
        . '<code>[trasys-…]</code> nel nome, codice <code>trasys-*</code> in mappa o allowlist. '
        . 'Tutto il resto è escluso da metriche e lead.</p>';
    if ($configError !== null) {
        $h .= '<p role="alert"><strong>Configurazione non valida:</strong> ' . tpsSmmE($configError) . '</p>';
    } elseif (!$configured) {
        $h .= '<p role="status">File privato non ancora presente: sync Meta inattiva, coda lead del sito attiva.</p>';
    } else {
        $h .= '<p role="status">File privato presente e valido (token non mostrato).</p>';
    }
    if ($sync !== null) {
        $h .= '<p>Ultimo tentativo: ' . tpsSmmE($sync['last_attempt'] ?? '—') . ' UTC · stato '
            . tpsSmmE($sync['status'] ?? '') . ' · ultimo successo: ' . tpsSmmE($sync['last_success'] ?? '—')
            . ' UTC' . (($sync['error'] ?? '') !== '' && $sync['error'] !== null
                ? ' · errore: ' . tpsSmmE($sync['error']) : '') . '</p>';
    }
    $h .= '<p>La sincronizzazione gira con il cron orario del Core (nessun cron cPanel aggiuntivo) '
        . 'e resta bloccata lato Meta finché azienda non verificata e app non pubblicata con accesso avanzato.</p>'
        . '</section>';
    return $h;
}
