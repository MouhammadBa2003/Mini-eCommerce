<?php
require_once("fonction.php");

$resultats = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mot = $_POST['recherche'] ?? '';

    if (!empty($mot)) {
        $stmt = $conn->prepare("SELECT * FROM produits WHERE nom LIKE ?");
        $stmt->execute(["%$mot%"]);
        $resultats = $stmt->fetchAll();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rechercher un produit</title>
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
        <a href="rechercher.php" class="active">Rechercher un produit</a>
        <a href="ajouter.php">Ajouter un produit</a>
    </div>
    <div class="nav-right">
        <a href="fonction.php?action=logout" class="btn-red">Déconnexion</a>
    </div>
</div>

<main class="main-content">
    <div class="search-container">
        <form method="POST" class="search-form">
            <label for="recherche">Entrez un mot de recherche</label>
            <input type="text" id="recherche" name="recherche" required>
            <button type="submit" class="btn-green">Afficher</button>
        </form>
    </div>

    <div class="product-container">
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <?php if (!empty($resultats)): ?>
                <?php foreach ($resultats as $row): ?>
                    <div class="product-card">
                        <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['nom']) ?>">
                        <h3><?= htmlspecialchars($row['nom']) ?></h3>
                        <p><?= htmlspecialchars($row['prix']) ?>$</p>
                        <span><?= htmlspecialchars($row['categorie']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center;">Aucun produit trouvé.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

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
</html>
