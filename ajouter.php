<?php
require_once("fonction.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $image = $_POST['image'];
    $categorie = $_POST['categorie'];

    $stmt = $conn->prepare("INSERT INTO produits (nom, prix, image, categorie) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nom, $prix, $image, $categorie]);

    $_SESSION['message'] = "<span style='color: limegreen;'>Produit ajouté avec succès.</span>";
    header("Location: ajouter.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter un produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="nav-logo">
        <img src="Osullivan.png" alt="Logo">
    </div>
    <div class="nav-menu">
        <a href="index.php">Afficher tous les produits</a>
        <a href="filtrer.php">Afficher les produits filtrés</a>
        <a href="rechercher.php">Rechercher un produit</a>
        <a href="ajouter.php" class="active">Ajouter un produit</a>
    </div>
    <div class="nav-right">
        <a href="fonction.php?action=logout" class="btn-red">Déconnexion</a>
    </div>
</div>

<div class="main-content">
    <div class="form-container">
        <div class="form-box">
            <form method="POST">
                <div class="form-row">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" id="nom" required>
                </div>
                <div class="form-row">
                    <label for="prix">Prix</label>
                    <input type="number" name="prix" id="prix" step="0.01" required>
                </div>
                <div class="form-row">
                    <label for="image">Image</label>
                    <input type="text" name="image" id="image" required>
                </div>
                <div class="form-row">
                    <label for="categorie">Choisir une catégorie</label>
                    <select name="categorie" id="categorie" required>
                        <option value="">-- Choisir --</option>
                        <option value="Mode">Mode</option>
                        <option value="Bijoux">Bijoux</option>
                        <option value="Électronique">Électronique</option>
                    </select>
                </div>
                <div class="btn-container">
                    <button type="submit" class="btn-green">Ajouter</button>
                </div>
                <?php afficherMessage(); ?>
            </form>
        </div>
    </div>
</div>

<footer>
    <p>© Collège O'Sullivan de Québec</p>
    <div class="socials">
        <img src="facebook.png" alt="fb">
        <img src="TikTok.png" alt="tiktok">
        <img src="youtube.jpeg" alt="yt">
        <img src="twitter.png" alt="tw">
        <img src="instagram.jpeg" alt="insta">
    </div>
</footer>

</body>