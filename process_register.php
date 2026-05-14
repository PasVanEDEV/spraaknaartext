<?php
// Include database configuratie
require_once "db.php";

// Definieer variabelen en initialiseer met lege waarden
$username = $password = $confirm_password = "";
$username_err = $password_err = $confirm_password_err = "";

// Verwerk formuliergegevens wanneer het formulier wordt ingediend
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Valideer gebruikersnaam
    if(empty(trim($_POST["username"]))){
        $username_err = "Voer een gebruikersnaam in.";
    } else{
        // Controleer of gebruikersnaam al bestaat
        $sql = "SELECT id FROM users WHERE username = ?";
        
        if($stmt = $mysqli->prepare($sql)){
            // Koppel variabelen aan de prepared statement als parameters
            $stmt->bind_param("s", $param_username);
            
            // Stel parameters in
            $param_username = trim($_POST["username"]);
            
            // Probeer de prepared statement uit te voeren
            if($stmt->execute()){
                $stmt->store_result();
                
                if($stmt->num_rows == 1){
                    $username_err = "Deze gebruikersnaam is al in gebruik.";
                } else{
                    $username = trim($_POST["username"]);
                }
            } else{
                echo "Oeps! Er ging iets mis. Probeer het later opnieuw.";
            }

            // Sluit statement
            $stmt->close();
        }
    }
    
    // Valideer wachtwoord
    if(empty(trim($_POST["password"]))){
        $password_err = "Voer een wachtwoord in.";     
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Wachtwoord moet minimaal 6 tekens bevatten.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Valideer bevestig wachtwoord
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Bevestig het wachtwoord.";
    } else{
        if(empty($password_err) && ($password != trim($_POST["confirm_password"]))){
            $confirm_password_err = "Wachtwoorden komen niet overeen.";
        }
    }
    
    // Controleer op invoerfouten voordat de gebruiker in de database wordt ingevoegd
    if(empty($username_err) && empty($password_err) && empty($confirm_password_err)){
        
        // Bereid een INSERT statement voor
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
         
        if($stmt = $mysqli->prepare($sql)){
            // Koppel variabelen aan de prepared statement als parameters
            $stmt->bind_param("ss", $param_username, $param_password);
            
            // Stel parameters in
            $param_username = $username;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // Maak een password hash
            
            // Probeer de prepared statement uit te voeren
            if($stmt->execute()){
                header("location: login.php");
            } else{
                echo "Er ging iets mis. Probeer het later opnieuw.";
            }

            // Sluit statement
            $stmt->close();
        }
    }
    
    // Sluit de verbinding
    $mysqli->close();
} 