# Portale LAN PHP

Piccolo portale PHP per rete interna con accesso tramite utente/password, profili e dashboard con moduli visibili in base ai ruoli.

## Credenziali demo

| Utente | Password | Ruoli |
| --- | --- | --- |
| `admin` | `password` | `admin` |
| `operatore` | `password` | `operatore` |
| `viewer` | `password` | `viewer` |

## Avvio locale

Con PHP installato:

```powershell
php -S 0.0.0.0:8080
```

Poi aprire `http://localhost:8080`.

Per renderlo disponibile in LAN, aprire dal PC client:

```text
http://IP_DEL_SERVER:8080
```

## Configurazione

Utenti e moduli sono definiti in `config.php`.

Per generare un nuovo hash password:

```powershell
php -r "echo password_hash('nuova-password', PASSWORD_DEFAULT);"
```

Poi sostituire il valore `password_hash` dell'utente interessato.

Ogni modulo ha:

- `id`: identificativo usato per i controlli di accesso.
- `title`: nome mostrato nella dashboard.
- `description`: descrizione breve.
- `icon`: icona disponibile in `includes/layout.php`.
- `url`: pagina da aprire.
- `roles`: profili autorizzati.

## Struttura

- `index.php`: login.
- `dashboard.php`: elenco funzioni disponibili.
- `logout.php`: uscita.
- `includes/auth.php`: sessione, login e autorizzazioni.
- `includes/layout.php`: layout e icone.
- `pages/`: pagine dei moduli.
- `assets/styles.css`: stile dell'interfaccia.
