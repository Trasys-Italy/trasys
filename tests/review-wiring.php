<?php
declare(strict_types=1);
/** Collegamento della sezione Bozze da approvare nel pannello operativo (30/12/2026): azioni ammesse, niente staffManage, dati della sezione. */
function ok(bool $v, string $why): void { if (!$v) throw new RuntimeException('FAIL: ' . $why); }
$src = (string)file_get_contents(__DIR__ . '/../backend/operational-auth.php');
preg_match("/!in_array\\(\\\$act,\\[('logout'.*?)\\],true\\)\\)\\{http_response_code\\(403\\);exit\\('Operazione non autorizzata\\.'\\);\\}/s", $src, $m);
ok(isset($m[1]), 'elenco delle azioni ammesse trovato');
foreach (['review_approve', 'review_changes', 'review_key_generate', 'review_key_revoke', 'review_settings_save'] as $act) {
    ok(str_contains($m[1], "'$act'"), "azione ammessa: $act");
}
ok(!preg_match("/'review_[a-z_]+'[^;]*\\)\\)staffManage\\(/", $src), 'le azioni delle bozze non passano da staffManage');
ok(str_contains($src, '$reviewSettings=TpsContentReview::loadSettings($dir);') && str_contains($src, '$reviewRows=$review->pending();'), 'la sezione carica impostazioni e bozze');
ok(str_contains($src, "\$s['auto_approve']=(\$_POST['auto_approve']??'')==='1';"), 'interruttore auto-approvazione salvato');
echo "review-wiring: OK\n";
