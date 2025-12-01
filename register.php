<?php
include 'fonction.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Créer un compte</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h2>Veuillez créer un compte</h2>
        <form method="post" action="fonction.php">
            <div class="form-row">
                <label>Nom complet :</label>
                <input type="text" name="nomComplet" required>
            </div>
            <div class="form-row">
                <label>Username :</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-row">
                <label>Email :</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-row">
                <label>Mot de passe :</label>
                <input type="password" name="motDePasse" required>
            </div>
            <div class="btn-container">
                <input type="submit" name="register" value="S'enregistrer" class="btn-green" />
            </div>
        </form>
        <?php afficherMessage(); ?>
    </div>
</body>
</html>
