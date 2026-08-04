# Praksa Backend CRUD

Ovaj projekt je osnovna PHP CRUD aplikacija za upravljanje podacima o kompanijama. Omogućava dodavanje, prikaz, uređivanje i brisanje zapisa u MySQL bazi podataka.

## Korištene tehnologije

- PHP 8+
- MySQL / MariaDB
- PDO za siguran rad s bazom podataka
- HTML i CSS za jednostavno korisničko sučelje

## Upute za pokretanje

1. Pokreni MySQL ili MariaDB server.
2. Importiraj datoteku `database.sql` u MySQL bazu podataka.
3. Provjeri postavke veze u `config.php` i po potrebi prilagodi:
   - `db_host`
   - `db_port`
   - `db_name`
   - `db_user`
   - `db_pass`
4. Otvori terminal u mapi projekta i pokreni lokalni PHP server:

   ```bash
   php -S localhost:8000
   ```

5. U pregledniku otvori:

   ```text
   http://localhost:8000/index.php
   ```

## Struktura projekta

- `index.php` — prikaz svih zapisa iz tablice `companies`
- `create.php` — forma i skripta za dodavanje novog zapisa
- `edit.php` — forma i skripta za uređivanje postojećeg zapisa
- `delete.php` — skripta za brisanje zapisa
- `config.php` — konfiguracija baze i inicijalizacija PDO veze
- `database.sql` — SQL skripta za kreiranje baze i tablice

## Struktura baze podataka

Baza: `kompanijaDB`

Tablica: `companies`

Polja:

- `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `company_name` VARCHAR(255) NOT NULL
- `company_email` VARCHAR(255) NULL
- `company_address` VARCHAR(255) NULL
- `company_phone` VARCHAR(100) NULL
- `company_website` VARCHAR(255) NULL
- `company_description` TEXT NULL
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP

## Napomena

Ako se pojavi greška pri povezivanju, provjeri da li je MySQL server pokrenut i da su postavke u `config.php` ispravne.