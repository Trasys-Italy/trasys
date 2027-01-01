<?php
// Identità pubblica del progetto (nessun segreto). Percorsi privati, credenziali DB, chiavi e token stanno SOLO
// nella cartella privata fuori dal webroot: <home>/<private_dir>/<ambiente>/config.php (vedi config.example.php).
return [
 'project' => 'Trasys',
 'langs' => 'it', // lingue pubblicate: hreflang attesi dal controllo di salute del SEO Manager
 // Moduli di questo sito collegati all'AntiSpam (facoltativo, senza = tutti): gli altri servizi non si possono accendere dal pannello.
 'antispam_services' => ['login', 'password_recovery', 'registration', 'contact', 'newsletter'],
 'slug' => 'trasys',
 'owner' => 'Trasys S.r.l.',
 'domain' => 'trasys.it',
 'version' => '0.1.0',
 'session_prefix' => 'TRS',
 'private_dir' => 'trasys-private',
 // Sezioni spostate (vecchia => nuova): i collegamenti interni degli articoli si correggono da soli (content-body.php).
 'moved_sections' => ['guide' => 'blog'],
 // Trasys non usa lo staging (decisione del titolare, 17/12/2026): il Core gira solo in produzione.
 'environments' => [
  'staging' => [
   'host' => 'staging.trasys.it',
   'enabled' => false,
   'db_name_pattern' => '/^[a-z0-9]+_trs_stage$/D',
  ],
  'production' => [
   'host' => 'www.trasys.it',
   'enabled' => true,
   'db_name_pattern' => '/^[a-z0-9]+_trs_prod$/D',
   // Sezioni di e-commerce del Core non usate da Trasys.
   'sections_off' => ['commerce', 'logistics', 'products', 'stock'],
  ],
 ],
];
