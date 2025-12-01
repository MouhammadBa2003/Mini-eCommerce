<?php
session_start();
$page = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "commerce");

$tri = $_GET['tri'] ?? 'ASC';
$categorie = $_GET['categorie'] ?? '';

$sql = "SELECT * FROM produits";
$conditions = [];

if (!empty($categorie)) {
    $conditions[] = "categorie = '$categorie'";
}

if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY prix " . ($tri === 'DESC' ? 'DESC' : 'ASC');

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits filtrés</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-logo">
        <img src="Osullivan.png" alt="Logo">
    </div>
    <div class="nav-menu">
        <a href="index.php" class="<?= ($page === 'index.php') ? 'active' : '' ?>">Afficher tous les produits</a>
        <a href="filtrer.php" class="<?= ($page === 'filtrer.php') ? 'active' : '' ?>">Afficher les produits filtrés</a>
        <a href="rechercher.php" class="<?= ($page === 'rechercher.php') ? 'active' : '' ?>">Rechercher un produit</a>
        <a href="ajouter.php" class="<?= ($page === 'ajouter.php') ? 'active' : '' ?>">Ajouter un produit</a>
    </div>
    <div class="nav-right">
        <a href="fonction.php?action=logout" class="btn-red">Déconnexion</a>
    </div>
</div> 

<!-- Formulaire de filtrage directement sur la page -->
<form method="GET" action="filtrer.php" style="text-align: center; margin: 20px 0;">
    <label for="tri">Tri sur le prix&nbsp;
        <select name="tri" id="tri">
            <option value="ASC" <?= $tri === 'ASC' ? 'selected' : '' ?>>Croissant</option>
            <option value="DESC" <?= $tri === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
        </select>
    </label>

    <label for="categorie">Choisir une catégorie&nbsp;
        <select name="categorie" id="categorie">
            <option value="">-- Toutes --</option>
            <option value="Mode" <?= $categorie === 'Mode' ? 'selected' : '' ?>>Mode</option>
            <option value="Bijoux" <?= $categorie === 'Bijoux' ? 'selected' : '' ?>>Bijoux</option>
            <option value="Électronique" <?= $categorie === 'Électronique' ? 'selected' : '' ?>>Électronique</option>
        </select>
    </label>

    <input type="submit" value="Afficher" class="btn-green">
</form>

<div class="product-container">
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-card">
            <img src="<?= $row['image'] ?>" alt="<?= $row['nom'] ?>">
            <h3><?= $row['nom'] ?></h3>
            <p><?= $row['prix'] ?>$</p>
            <span><?= $row['categorie'] ?></span>
        </div>
    <?php endwhile; ?>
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
</html>