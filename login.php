<?php
include 'fonction.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h2>Veuillez vous connecter</h2>
        <form method="post" action="fonction.php">
            <div class="form-row">
                <label>Nom d'utilisateur :</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-row">
                <label>Mot de passe :</label>
                <input type="password" name="motDePasse" required>
            </div>
            <div class="btn-container">
                <input type="submit" name="login" value="Se connecter" class="btn-green" />
                <a href="register.php" class="btn-blue">Créer un compte</a>
            </div>
        </form>
        <?php afficherMessage(); ?>
    </div>
</body>
</html>
