<?php
// Start de sessie
session_start();

// Controleer of de gebruiker al is ingelogd, zo ja, stuur dan door naar de welkomstpagina
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: index.php");
    exit;
}

// Include database configuratie
require_once "db.php";

// Definieer variabelen en initialiseer met lege waarden
$username = $password = "";
$username_err = $password_err = $login_err = "";

// Verwerk formuliergegevens wanneer het formulier wordt ingediend
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Controleer of de gebruikersnaam leeg is
    if(empty(trim($_POST["username"]))){
        $username_err = "Voer uw gebruikersnaam in.";
    } else{
        $username = trim($_POST["username"]);
    }
    
    // Controleer of het wachtwoord leeg is
    if(empty(trim($_POST["password"]))){
        $password_err = "Voer uw wachtwoord in.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Valideer inloggegevens
    if(empty($username_err) && empty($password_err)){
        // Bereid een SELECT statement voor
        $sql = "SELECT id, username, password, is_admin FROM users WHERE username = ?";
        
        if($stmt = $mysqli->prepare($sql)){
            // Koppel variabelen aan de prepared statement als parameters
            $stmt->bind_param("s", $param_username);
            
            // Stel parameters in
            $param_username = $username;
            
            // Probeer de prepared statement uit te voeren
            if($stmt->execute()){
                // Sla resultaat op
                $stmt->store_result();
                
                // Controleer of gebruikersnaam bestaat, zo ja, verifieer dan het wachtwoord
                if($stmt->num_rows == 1){
                    $stmt->bind_result($id, $username, $hashed_password, $is_admin);
                    if($stmt->fetch()){
                        if(password_verify($password, $hashed_password)){
                            // Wachtwoord is correct, start een nieuwe sessie
                            session_start();
                            
                            // Sla gegevens op in sessievariabelen
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            $_SESSION["is_admin"] = $is_admin;
                            
                            // Stuur gebruiker door naar de welkomstpagina
                            header("location: index.php");
                        } else{
                            // Wachtwoord is niet geldig, toon een algemene foutmelding
                            $login_err = "Ongeldige gebruikersnaam of wachtwoord.";
                        }
                    }
                } else{
                    // Gebruikersnaam bestaat niet, toon een algemene foutmelding
                    $login_err = "Ongeldige gebruikersnaam of wachtwoord.";
                }
            }
            // Sluit statement
            $stmt->close();
        }
    }
    
    // Sluit de verbinding
    $mysqli->close();
} 