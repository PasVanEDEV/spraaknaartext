<?php
// Start de sessie
session_start();

// Reset alle sessievariabelen
$_SESSION = array();

// Vernietig de sessie
session_destroy();

// Stuur de gebruiker door naar de login pagina
header("location: login.php");
exit;
?> 