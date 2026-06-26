# Nexdam Hair Salon

Web application per la gestione di un salone di parrucchieri, realizzata in **HTML/CSS, JavaScript e PHP** con database **MySQL**.

Progetto realizzato da **Nexdam Agency**.

## Funzionalità

- Sito pubblico responsive (Home, Servizi, Galleria, Contatti)
- Catalogo servizi e prezzi gestito da database
- Form di prenotazione online appuntamenti con validazione lato client e server
- Area amministrativa protetta da login per gestire le prenotazioni (conferma, annulla, elimina)

## Stack tecnico

- HTML5 / CSS3 (custom, responsive, no framework esterni)
- JavaScript vanilla
- PHP 8 con PDO
- MySQL

## Struttura del progetto

```
/
├── admin/              area amministrativa (login, dashboard, logout)
├── api/                endpoint PHP per gestione form (es. prenotazioni)
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── config/db.php       connessione al database
├── includes/           header.php e footer.php condivisi
├── sql/schema.sql       schema database + dati di esempio
├── uploads/            immagini caricate per la galleria
├── index.php
├── servizi.php
├── galleria.php
├── contatti.php
└── prenota.php
```

## Installazione (ambiente locale, es. XAMPP/MAMP)

1. Copiare il progetto nella cartella `htdocs` (o equivalente) del server Apache/PHP.
2. Creare il database eseguendo lo script `sql/schema.sql` (es. tramite phpMyAdmin o `mysql -u root -p < sql/schema.sql`).
3. Modificare le credenziali del database in `config/db.php` se necessario (default: `root` senza password).
4. Avviare il server e visitare `http://localhost/<cartella-progetto>/index.php`.

## Accesso area admin

URL: `/admin/login.php`

Credenziali di esempio (da cambiare in produzione):
- **Username:** `admin`
- **Password:** `admin123`

## Note di sicurezza

- Le password sono salvate con `password_hash` (bcrypt).
- Tutte le query al database usano prepared statement (PDO) per prevenire SQL injection.
- Tutti gli output HTML derivati da input utente passano per `htmlspecialchars`.
- Cambiare le credenziali di default e la configurazione del database prima di un deploy in produzione.
