# Changelog TPS SMM (Trasys)

## 0.1.0 — 20/12/2026
- Prima versione ibrida ridotta: dashboard KPI nella sezione operativa
  Social, sync Meta in sola lettura con filtro brand obbligatorio
  (account condiviso con Fotovoltaico Pro), coda lead idempotente
  (modulo contatti sito + moduli nativi Meta) con provenienza UTM/ID,
  payload cifrato, stati pipeline e retention 24 mesi.
- Installato spento; token solo nel file privato `meta-smm.json`.
- Convergenza prevista sul master `Trasys-Italy/upakk`
  (`tps-crm`/`tps-social-ads` S2/C2): scheda C12 in
  `docs/divergenze-core-master.md`.
