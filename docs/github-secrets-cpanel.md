# Pubblicazione su cPanel: secrets e variabili GitHub

Il workflow **Pubblica sito (cPanel)** (`.github/workflows/deploy.yml`) costruisce il sito e lo carica sull'hosting con l'API di cPanel.
Non servono FTP né Git su cPanel. Le credenziali stanno **solo** nei GitHub Secrets, mai nel codice o in chat.

## 1. Crea il token API in cPanel
1. Entra in cPanel → **Sicurezza → Gestisci token API** (*Manage API Tokens*).
2. **Crea**: nome `github-trasys`, scadenza a scelta (consigliata), nessuna restrizione di funzioni se il pannello non la propone.
3. Copia il token **subito**: cPanel non lo mostra più.

## 2. Crea l'ambiente su GitHub
Apri <https://github.com/edomea/trasys/settings/environments/new>, nome **`cpanel-trasys`**, poi *Configure environment*.
Facoltativo: in *Deployment branches* scegli *Selected branches* → `main`.

## 3. Secrets dell'ambiente `cpanel-trasys` (*Environment secrets → Add secret*)
| Nome | Valore | Esempio |
|---|---|---|
| `CPANEL_HOST` | indirizzo del server cPanel, senza `https://` e senza porta | `server123.hosting.it` |
| `CPANEL_USER` | nome utente cPanel | `trasys` |
| `CPANEL_TOKEN` | token creato al punto 1 | — |

## 4. Variabili dell'ambiente (*Environment variables → Add variable*)
| Nome | Valore | Note |
|---|---|---|
| `STAGING_DOMAIN` | `staging.trasys.it` | se impostata, ogni push su `main` pubblica lo staging (con `noindex`) |
| `STAGING_DIR` | cartella del sottodominio nella home | di solito uguale al dominio: `staging.trasys.it` |
| `PRODUCTION_DOMAIN` | `www.trasys.it` | |
| `PRODUCTION_DIR` | `trasys.it` | trasys.it è un dominio aggiuntivo dell'account: la sua cartella è `~/trasys.it`, **non** `public_html` (verificato il 17/12/2026) |
| `PUBLIC_INSTAGRAM_URL`, `PUBLIC_FACEBOOK_URL`, `PUBLIC_TIKTOK_URL` | link ai profili | facoltative |

Il sottodominio `staging.trasys.it` va creato prima in cPanel (*Domini → Crea un nuovo dominio*, cartella `staging.trasys.it`), con certificato SSL (AutoSSL). Al 17/12/2026 non esiste ancora.

Per controllare il collegamento senza scrivere nulla: Actions → **Test collegamento cPanel** → *Run workflow*.

## 5. Come si pubblica
- **Staging**: automatico a ogni push su `main` (o da Actions → *Pubblica sito (cPanel)* → *Run workflow* → `staging`).
- **Produzione**: Actions → *Pubblica sito (cPanel)* → *Run workflow* → `produzione`, campo conferma `PUBBLICA`.
- Il workflow scrive `version.txt` con il commit e controlla che il sito risponda con quella versione.

## Note
- L'estrazione sovrascrive i file ma non cancella quelli vecchi: una pagina rimossa dal sito resta sul server finché non la si cancella dal File Manager.
- Il token dà accesso completo all'account cPanel: tienilo solo nei secrets e revocalo da cPanel se non serve più.
- Primo avvio non ancora collaudato: il workflow va provato sullo staging prima della produzione.
