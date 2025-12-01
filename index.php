<?php
session_start();
$page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$conn = new mysqli("localhost", "root", "", "commerce");
$result = $conn->query("SELECT * FROM produits");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="nav-logo">
        <img src="Osullivan.png" alt="Logo">
    </div>
    <div class="nav-menu">
        <a href="index.php" class="<?= ($page === 'index.php') ? 'active' : '' ?>">Afficher tous les produits</a>
        <a href="filtrer.php" class="<?= ($page == 'filtrer.php') ? 'active' : '' ?>">Afficher les produits filtrés</a>
        <a href="rechercher.php" class="<?= ($page == 'rechercher.php') ? 'active' : '' ?>">Rechercher un produit</a>
        <a href="ajouter.php" class="<?= ($page == 'ajouter.php') ? 'active' : '' ?>">Ajouter un produit</a>
    </div>
    <div class="nav-right">
        <a href="fonction.php?action=logout" class="btn-red">Déconnexion</a>
    </div>
</div>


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
