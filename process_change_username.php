<?php
// Start de sessie
session_start();

// Controleer of de gebruiker is ingelogd, zo niet, stuur dan door naar de login pagina
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// Include database configuratie
require_once "db.php";

// Definieer variabelen en initialiseer met lege waarden
$new_username = $current_password_username = "";
$new_username_err = $current_password_username_err = "";

// Verwerk formuliergegevens wanneer het formulier wordt ingediend
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Valideer nieuwe gebruikersnaam
    if(empty(trim($_POST["new_username"]))){
        $new_username_err = "Voer een nieuwe gebruikersnaam in.";
    } else {
        $new_username = trim($_POST["new_username"]);
        // Controleer of de nieuwe gebruikersnaam al bestaat
        if($new_username != $_SESSION["username"]) { // Only check if username is actually changing
            $sql = "SELECT id FROM users WHERE username = ?";
            if($stmt = $mysqli->prepare($sql)){
                $stmt->bind_param("s", $param_username);
                $param_username = $new_username;
                if($stmt->execute()){
                    $stmt->store_result();
                    if($stmt->num_rows == 1){
                        $new_username_err = "Deze gebruikersnaam is al in gebruik.";
                    }
                }
                $stmt->close();
            }
        }
    }

    // Valideer huidige wachtwoord
    if(empty(trim($_POST["current_password_username"]))){
        $current_password_username_err = "Voer uw huidige wachtwoord in.";
    } else{
        $current_password_username = trim($_POST["current_password_username"]);
    }

    // Controleer op invoerfouten voordat de database wordt bijgewerkt
    if(empty($new_username_err) && empty($current_password_username_err)){
        // Haal het gehashte wachtwoord van de gebruiker op
        $sql = "SELECT password FROM users WHERE id = ?";
        if($stmt = $mysqli->prepare($sql)){
            $stmt->bind_param("i", $param_id);
            $param_id = $_SESSION["id"];
            if($stmt->execute()){
                $stmt->store_result();
                if($stmt->num_rows == 1){
                    $stmt->bind_result($hashed_password);
                    if($stmt->fetch()){
                        if(password_verify($current_password_username, $hashed_password)){
                            // Huidig wachtwoord is correct, update gebruikersnaam
                            $sql_update = "UPDATE users SET username = ? WHERE id = ?";
                            if($stmt_update = $mysqli->prepare($sql_update)){
                                $stmt_update->bind_param("si", $param_new_username, $param_id_update);
                                $param_new_username = $new_username;
                                $param_id_update = $_SESSION["id"];
                                if($stmt_update->execute()){
                                    // Update sessie gebruikersnaam
                                    $_SESSION["username"] = $new_username;
                                    $_SESSION["success_message"] = "Gebruikersnaam succesvol gewijzigd.";
                                    header("location: profile.php");
                                    exit;
                                } else{
                                    $_SESSION["error_message"] = "Er is iets fout gegaan bij het wijzigen van de gebruikersnaam. Probeer het opnieuw.";
                                }
                                $stmt_update->close();
                            }
                        } else{
                            $current_password_username_err = "Het opgegeven wachtwoord is onjuist.";
                            $_SESSION["error_message"] = "Huidig wachtwoord is onjuist.";
                        }
                    }
                }
            }
            $stmt->close();
        }
    }
    // Als er fouten zijn, sla ze op in de sessie en stuur terug
    if(!empty($new_username_err) || !empty($current_password_username_err)){
        $_SESSION["error_message"] = "Fout bij het wijzigen van gebruikersnaam: ";
        if(!empty($new_username_err)) $_SESSION["error_message"] .= $new_username_err . " ";
        if(!empty($current_password_username_err)) $_SESSION["error_message"] .= $current_password_username_err;
    }
}

// Stuur altijd terug naar profielpagina als er geen redirect is geweest
header("location: profile.php");
exit;
?> 