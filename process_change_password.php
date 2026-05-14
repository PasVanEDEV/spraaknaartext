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
$new_password = $confirm_new_password = $current_password_password = "";
$new_password_err = $confirm_new_password_err = $current_password_password_err = "";

// Verwerk formuliergegevens wanneer het formulier wordt ingediend
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Valideer nieuw wachtwoord
    if(empty(trim($_POST["new_password"]))){
        $new_password_err = "Voer een nieuw wachtwoord in.";
    } elseif(strlen(trim($_POST["new_password"])) < 6){
        $new_password_err = "Wachtwoord moet minimaal 6 tekens lang zijn.";
    } else{
        $new_password = trim($_POST["new_password"]);
    }

    // Valideer bevestiging nieuw wachtwoord
    if(empty(trim($_POST["confirm_new_password"]))){
        $confirm_new_password_err = "Bevestig het nieuwe wachtwoord.";
    } else{
        $confirm_new_password = trim($_POST["confirm_new_password"]);
        if(empty($new_password_err) && ($new_password != $confirm_new_password)){
            $confirm_new_password_err = "Wachtwoord komt niet overeen.";
        }
    }

    // Valideer huidig wachtwoord
    if(empty(trim($_POST["current_password_password"]))){
        $current_password_password_err = "Voer uw huidige wachtwoord in.";
    } else{
        $current_password_password = trim($_POST["current_password_password"]);
    }

    // Controleer op invoerfouten voordat de database wordt bijgewerkt
    if(empty($new_password_err) && empty($confirm_new_password_err) && empty($current_password_password_err)){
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
                        if(password_verify($current_password_password, $hashed_password)){
                            // Huidig wachtwoord is correct, update wachtwoord
                            $sql_update = "UPDATE users SET password = ? WHERE id = ?";
                            if($stmt_update = $mysqli->prepare($sql_update)){
                                $param_new_password = password_hash($new_password, PASSWORD_DEFAULT);
                                $stmt_update->bind_param("si", $param_new_password, $param_id_update);
                                $param_id_update = $_SESSION["id"];
                                if($stmt_update->execute()){
                                    $_SESSION["success_message"] = "Wachtwoord succesvol gewijzigd.";
                                    header("location: profile.php");
                                    exit;
                                } else{
                                    $_SESSION["error_message"] = "Er is iets fout gegaan bij het wijzigen van het wachtwoord. Probeer het opnieuw.";
                                }
                                $stmt_update->close();
                            }
                        } else{
                            $current_password_password_err = "Het opgegeven wachtwoord is onjuist.";
                            $_SESSION["error_message"] = "Huidig wachtwoord is onjuist.";
                        }
                    }
                }
            }
            $stmt->close();
        }
    }
    // Als er fouten zijn, sla ze op in de sessie en stuur terug
    if(!empty($new_password_err) || !empty($confirm_new_password_err) || !empty($current_password_password_err)){
        $_SESSION["error_message"] = "Fout bij het wijzigen van wachtwoord: ";
        if(!empty($new_password_err)) $_SESSION["error_message"] .= $new_password_err . " ";
        if(!empty($confirm_new_password_err)) $_SESSION["error_message"] .= $confirm_new_password_err . " ";
        if(!empty($current_password_password_err)) $_SESSION["error_message"] .= $current_password_password_err;
    }
}

// Stuur altijd terug naar profielpagina als er geen redirect is geweest
header("location: profile.php");
exit;
?> 