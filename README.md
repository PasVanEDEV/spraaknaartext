# Spraak naar Tekst Webapplicatie

Welkom bij de Spraak naar Tekst Webapplicatie! Deze applicatie stelt gebruikers in staat om gesproken tekst om te zetten naar geschreven tekst in real-time, met opties om de transcriptie te kopiëren en te downloaden. De applicatie bevat een gebruikersregistratie- en inlogsysteem, evenals een beheerdersgedeelte voor het beheren van gebruikers.

## Functies

*   Real-time spraak-naar-tekst transcriptie.
*   Kopieer en download transcripties als platte tekst.
*   Gebruikersregistratie en inlogsysteem.
*   Profielpagina voor ingelogde gebruikers, inclusief mogelijkheid om gebruikersnaam en wachtwoord te wijzigen.
*   Beheerdersgedeelte voor het toevoegen en verwijderen van gebruikers (vereist inloggen).
*   Georganiseerde bestandsstructuur met aparte mappen voor CSS- en JavaScript-bestanden.
*   Microfoon-favicon in browsertabblad.
*   Verbeterde foutafhandeling en gebruikersfeedback voor spraakherkenning.

## Installatiehandleiding

Volg deze stappen om de applicatie lokaal of op een hostingomgeving in te stellen.

### Vereisten

Zorg ervoor dat de volgende software is geïnstalleerd en geconfigureerd op uw server:

*   **Webserver**: Apache of Nginx
*   **PHP**: Versie 7.4 of hoger (met `mysqli` extensie ingeschakeld)
*   **Database**: MySQL of MariaDB

### 1. Database Setup

U moet een database en een `users` tabel aanmaken.

1.  **Maak een Database aan**: Log in bij uw MySQL/MariaDB-server (bijv. via phpMyAdmin) en maak een nieuwe database aan. Noteer de databasenaam, gebruikersnaam en wachtwoord.

2.  **Maak de `users` Tabel aan**: Voer de volgende SQL-query uit in uw nieuwe database om de `users` tabel aan te maken:

    ```sql
    CREATE TABLE users (
        id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        is_admin TINYINT(1) DEFAULT 0 NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
    ```

    **Belangrijk**: Om een gebruiker beheerder te maken, update handmatig de `is_admin` kolom naar `1` in de database voor die gebruiker.

### 2. Bestanden Plaatsen

1.  **Download de Applicatiebestanden**: Zorg ervoor dat u alle applicatiebestanden in uw bezit heeft.

2.  **Plaats de Bestanden**: Upload alle PHP-bestanden (`index.php`, `login.php`, `register.php`, `profile.php`, `logout.php`, `admin_users.php`, `db.php`, `process_login.php`, `process_register.php`, `process_admin_users.php`) naar de rootmap van uw webserver (bijv. `httpdocs` of `public_html`).

3.  **Maak `js` en `css` Mappen**: Maak twee nieuwe mappen aan in de rootmap van uw applicatie:
    *   `js/`
    *   `css/`

4.  **Verplaats JavaScript-bestanden**: Verplaats `script.js` naar de `js/` map.

5.  **Verplaats CSS-bestanden**: Verplaats `styles.css` naar de `css/` map.

6.  **Plaats Favicon**: Plaats het `microphone.ico` bestand (uw favicon) in de rootmap van uw applicatie.

### 3. Database Configuratie (`db.php`)

Open het bestand `db.php` in de rootmap van uw applicatie en bewerk de volgende regels met uw databasegegevens:

```php
<?php
define('DB_SERVER', 'uw_database_host'); // Meestal 'localhost'
define('DB_USERNAME', 'uw_database_gebruikersnaam');
define('DB_PASSWORD', 'uw_database_wachtwoord');
define('DB_NAME', 'uw_database_naam');

// Probeer verbinding te maken met MySQL database
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Controleer de verbinding
if($mysqli->connect_error){
    die("ERROR: Kon geen verbinding maken. " . $mysqli->connect_error);
}
?>
```

*   Vervang `uw_database_host` door de hostnaam van uw database (vaak `localhost`).
*   Vervang `uw_database_gebruikersnaam` door de gebruikersnaam van uw database.
*   Vervang `uw_database_wachtwoord` door het wachtwoord van uw database.
*   Vervang `uw_database_naam` door de naam van de database die u heeft aangemaakt.

### 4. Applicatie Toegang

Nadat u alle stappen heeft voltooid, kunt u de applicatie openen in uw webbrowser. Navigeer naar de URL waar u de bestanden heeft geplaatst:

`http://localhost/uw_project_map/` (voor lokale setup)

óf

`https://uwdomein.nl/uw_project_map/` (voor hostingomgeving)

U wordt automatisch doorgestuurd naar de inlogpagina. Gebruikers kunnen zich registreren via `register.php` en vervolgens inloggen.

## Gebruik

*   **Registreren**: Navigeer naar `register.php` om een nieuw gebruikersaccount aan te maken.
*   **Inloggen**: Gebruik uw gebruikersnaam en wachtwoord op `login.php` om toegang te krijgen tot de applicatie.
*   **Spraak naar Tekst**: Op de hoofd應用spagina (`index.php`) klikt u op "Start Opname" om de spraakherkenning te starten. De getranscribeerde tekst verschijnt in het tekstgebied.
*   **Kopiëren/Downloaden**: Gebruik de "Kopieer" of "Download TXT" knoppen om de transcriptie te beheren.
*   **Verwijder Tekst**: Gebruik de "Verwijder Tekst" knop om het transcriptieveld leeg te maken.
*   **Profiel**: Klik op het profielicoon rechtsboven om naar uw profielpagina te gaan. Hier kunt u uw gebruikersnaam en wachtwoord wijzigen.
*   **Gebruikers beheren**: Op de profielpagina staat een link "Gebruikers beheren" die u naar de beheerpagina leidt om gebruikers toe te voegen of te verwijderen. Deze functie is alleen beschikbaar voor gebruikers met beheerdersrechten. **Let op: U kunt uw eigen account niet verwijderen vanaf deze pagina.**
*   **Uitloggen**: Klik op het uitlogicoon rechtsboven om uit te loggen uit uw sessie.

---

Dit bestand is automatisch gegenereerd door een AI-assistent. Voor support of vragen, neem contact op met de ontwikkelaar. 