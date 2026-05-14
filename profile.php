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
    <title>Mijn Profiel</title>
    <link rel="icon" href="microphone.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .profile-container {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.2rem;
            color: var(--text-color);
        }
        .profile-container h2 {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .profile-container p {
            margin-bottom: 1rem;
        }
        .profile-container span {
            color: var(--primary-color);
            font-weight: 600;
        }
        .profile-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 2rem;
        }
        .profile-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            padding: 10px 20px;
            border: 1px solid var(--primary-color);
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .profile-links a:hover {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 8px rgba(67, 97, 238, 0.2);
        }
        .profile-links a.logout-btn {
            color: var(--danger-color);
            border-color: var(--danger-color);
        }
        .profile-links a.logout-btn:hover {
            background-color: var(--danger-color);
            color: white;
            box-shadow: 0 4px 8px rgba(239, 35, 60, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Mijn Profiel</h1>
        <div class="profile-container">
            <p>Welkom, <span><?php echo htmlspecialchars($_SESSION["username"]); ?></span>!</p>
            <p>Dit is je persoonlijke profielpagina.</p>
        </div>
        <?php
        if (isset($_SESSION["success_message"])) {
            echo '<div class="alert-success" style="color: green; text-align: center; margin-bottom: 1rem;">' . $_SESSION["success_message"] . '</div>';
            unset($_SESSION["success_message"]);
        }
        if (isset($_SESSION["error_message"])) {
            echo '<div class="alert-danger" style="color: red; text-align: center; margin-bottom: 1rem;">' . $_SESSION["error_message"] . '</div>';
            unset($_SESSION["error_message"]);
        }
        ?>
        <div class="profile-links">
            <a href="index.php">Terug naar de applicatie</a>
            <?php if(isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] == 1) { ?>
                <a href="admin_users.php">Gebruikers beheren</a>
            <?php } ?>
            <a href="logout.php" class="logout-btn">Uitloggen</a>
        </div>

        <div class="form-add-user" style="margin-top: 2rem;">
            <h2>Gebruikersnaam wijzigen</h2>
            <p>Vul een nieuwe gebruikersnaam in om uw gebruikersnaam te wijzigen.</p>
            <form action="process_change_username.php" method="post">
                <div class="form-group">
                    <label>Nieuwe gebruikersnaam</label>
                    <input type="text" name="new_username" class="form-control" value="<?php echo htmlspecialchars($_SESSION["username"]); ?>">
                    <span class="help-block">
                        <?php 
                            if(isset($_SESSION["username_change_error"])){
                                echo $_SESSION["username_change_error"];
                                unset($_SESSION["username_change_error"]);
                            }
                        ?>
                    </span>
                </div>
                <div class="form-group">
                    <label>Huidig wachtwoord (voor gebruikersnaam wijziging)</label>
                    <input type="password" name="current_password_username" class="form-control">
                    <span class="help-block">
                        <?php 
                            if(isset($_SESSION["current_password_username_error"])){
                                echo $_SESSION["current_password_username_error"];
                                unset($_SESSION["current_password_username_error"]);
                            }
                        ?>
                    </span>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn btn-submit" value="Gebruikersnaam wijzigen">
                </div>
            </form>
        </div>

        <div class="form-add-user" style="margin-top: 2rem;">
            <h2>Wachtwoord wijzigen</h2>
            <p>Vul een nieuw wachtwoord in om uw wachtwoord te wijzigen.</p>
            <form action="process_change_password.php" method="post">
                <div class="form-group">
                    <label>Nieuw wachtwoord</label>
                    <input type="password" name="new_password" class="form-control">
                    <span class="help-block">
                        <?php 
                            if(isset($_SESSION["new_password_error"])){
                                echo $_SESSION["new_password_error"];
                                unset($_SESSION["new_password_error"]);
                            }
                        ?>
                    </span>
                </div>
                <div class="form-group">
                    <label>Bevestig nieuw wachtwoord</label>
                    <input type="password" name="confirm_new_password" class="form-control">
                    <span class="help-block">
                        <?php 
                            if(isset($_SESSION["confirm_new_password_error"])){
                                echo $_SESSION["confirm_new_password_error"];
                                unset($_SESSION["confirm_new_password_error"]);
                            }
                        ?>
                    </span>
                </div>
                <div class="form-group">
                    <label>Huidig wachtwoord</label>
                    <input type="password" name="current_password_password" class="form-control">
                    <span class="help-block">
                        <?php 
                            if(isset($_SESSION["current_password_password_error"])){
                                echo $_SESSION["current_password_password_error"];
                                unset($_SESSION["current_password_password_error"]);
                            }
                        ?>
                    </span>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn btn-submit" value="Wachtwoord wijzigen">
                </div>
            </form>
        </div>
    </div>
</body>
</html> 