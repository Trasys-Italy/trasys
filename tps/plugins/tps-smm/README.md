# TPS SMM — campagne e lead (Trasys)

Dashboard SMM ibrida ridotta per www.trasys.it, secondo il piano
`piano-smm-social-trasys-2026-12-20.md`: riuso del modello `tps-smm` di
Fotovoltaico Pro, progettata per convergere sul master `Trasys-Italy/upakk`
(`tps-crm` + `tps-social-ads`, fasi S2/C2), non come secondo sistema lead
permanente.

## Cosa fa

- **Sezione operativa «Social»** (login operativo + 2FA del Core): KPI 7/30/90
  giorni — spesa, impressioni, clic, lead Meta, lead in coda, costo per lead,
  qualificati, appuntamenti, preventivi, contratti e costi unitari — più
  tabella campagne e coda lead con cambio stato
  (nuovo → contattato → qualificato → appuntamento → preventivo → contratto,
  oppure perso).
- **Sync Meta in sola lettura** (cron orario del Core, nessun cron cPanel
  aggiuntivo): campagne, metriche giornaliere per inserzione e lead dei
  moduli nativi della Pagina Trasys. Nessuna scrittura verso Meta, nessuna
  spesa da qui.
- **Filtro brand obbligatorio**: l'account pubblicitario è unico e condiviso
  con Fotovoltaico Pro. Entrano solo campagne con codice `[trasys-…]` nel
  nome, codice `trasys-*` in `campaign_map` o in allowlist `brand_codes`.
  Campagne, metriche e lead di altri brand sono esclusi e conteggiati come
  filtrati.
- **Coda lead convergente**: fonte + `external_id` idempotenti (retry e sync
  ripetute non duplicano), UTM e ID campagna/gruppo/inserzione/modulo e
  pagina di atterraggio conservati, payload personale cifrato a riposo
  (chiave derivata dall'istanza), retention 24 mesi dalla chiusura.
  Il modulo contatti del sito accoda dopo l'invio email a info@trasys.it,
  che resta il canale garantito: se la coda fallisce, il modulo risponde
  comunque successo.

## Attivazione (titolare)

1. Pannello tecnico → Plugin: attivare **TPS SMM** (installato spento;
   backup prima dell'attivazione come da prassi Core). Da quel momento il
   modulo contatti registra anche in coda.
2. Copiare il file privato `meta-smm.json` (0600) in
   `trasys-private/production/` — mai in chat o nel repository:
   `access_token`, `ad_account_id`, `page_id` (Pagina Trasys), opzionali
   `campaign_map`, `brand_codes`, `form_ids`, `app_secret`, `sync_days`.
3. Nominare le campagne Trasys con codice `[trasys-…]` in Gestione
   inserzioni (preparate in pausa; attivazione e budget solo con
   approvazione del titolare).
4. Collaudo: lead di prova dal modulo, confronto totali con Gestione
   inserzioni, doppia sync senza doppioni.

## Limiti dichiarati

- La sync reale contro Meta non è mai riuscita (come su Fotovoltaico Pro):
  resta bloccata finché verifica azienda Trasys srl, pubblicazione app e
  accesso avanzato (`ads_read`, `leads_retrieval`, `pages_read_engagement`,
  `business_management`) non sono completati. Il codice è testato con Graph
  API simulata.
- KPI indicativi: reach sommata tra inserzioni (sovrastima); costi unitari
  = spesa Meta del periodo / lead entrati in coda nello stesso periodo.
- Non sostituisce Meta Business e non avvia pubblicità.
