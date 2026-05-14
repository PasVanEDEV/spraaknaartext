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
$username = $password = "";
$username_err = $password_err = "";

// Verwerk formuliergegevens wanneer het formulier wordt ingediend (Gebruiker toevoegen)
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_user"])){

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
    
    // Controleer op invoerfouten voordat de gebruiker in de database wordt ingevoegd
    if(empty($username_err) && empty($password_err)){
        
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
                // Doorsturen naar deze pagina om de lijst te vernieuwen
                header("location: admin_users.php");
                exit;
            } else{
                echo "Er ging iets mis bij het toevoegen van de gebruiker. Probeer het later opnieuw.";
            }

            // Sluit statement
            $stmt->close();
        }
    }
}

// Verwerk gebruikersverwijdering
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_user"])){
    $id_to_delete = $_POST["user_id"];

    // Voorkom dat de ingelogde gebruiker zichzelf verwijdert
    if ($id_to_delete == $_SESSION["id"]) {
        echo "<script>alert('U kunt uw eigen account niet verwijderen!');</script>";
    } else {
        $sql = "DELETE FROM users WHERE id = ?";
        if($stmt = $mysqli->prepare($sql)){
            $stmt->bind_param("i", $id_to_delete);
            if($stmt->execute()){
                header("location: admin_users.php");
                exit;
            } else{
                echo "Er ging iets mis bij het verwijderen van de gebruiker. Probeer het later opnieuw.";
            }
            $stmt->close();
        }
    }
}

// Haal alle gebruikers op
$users = [];
$sql = "SELECT id, username FROM users";
if($result = $mysqli->query($sql)){
    while($row = $result->fetch_assoc()){
        $users[] = $row;
    }
    $result->free();
}

// Sluit de verbinding
$mysqli->close();
?> 