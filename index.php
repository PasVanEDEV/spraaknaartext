<?php
// Start de sessie
session_start();

// Controleer of de gebruiker is ingelogd, zo niet, stuur dan door naar de login pagina
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spraak naar Tekst</title>
    <link rel="icon" href="microphone.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <p class="logout-link"><a href="profile.php"><i class="fas fa-user-circle"></i></a><a href="logout.php"><i class="fas fa-right-from-bracket"></i></a></p>
    <div class="container">
        <h1>Spraak naar Tekst</h1>
        <div id="statusBar" class="status"></div>
        <button id="startButton" class="btn">
            <i class="fas fa-microphone"></i>
            <span>Start Opname</span>
        </button>
        <div class="result-container">
            <div id="result" class="result"></div>
        </div>
        <div class="button-group">
            <button id="copyButton" class="btn secondary">
                <i class="far fa-copy"></i>
                <span>Kopieer</span>
            </button>
            <button id="downloadButton" class="btn secondary">
                <i class="fas fa-download"></i>
                <span>Download TXT</span>
            </button>
            <button id="clearButton" class="btn secondary">
                <i class="fas fa-trash"></i>
                <span>Verwijder Tekst</span>
            </button>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
