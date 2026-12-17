<?php
// ESEMPIO della configurazione privata. NON va nel repository né nel webroot.
// Copiare in <home>/trasys-private/production/config.php con permessi 0600 (cartelle 0700).
return [
 'environment' => 'production',
 'database' => [
  'name' => 'ACCOUNT_trs_prod',   // deve rispettare db_name_pattern in backend/site.php
  'user' => 'ACCOUNT_trs_prod',
  'password' => 'INSERISCI_PASSWORD_MYSQL',
  'host' => 'localhost',
  'port' => 3306,
 ],
];
