<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$db   = 'commerce';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
    $conn = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

function afficherMessage() {
    if (isset($_SESSION['message'])) {
        echo "<p class='message'>" . $_SESSION['message'] . "</p>";
        unset($_SESSION['message']);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['register'])) {
        $nomComplet = $_POST['nomComplet'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $motDePasse = $_POST['motDePasse'];

        $stmt = $conn->prepare("INSERT INTO utilisateurs (nomComplet, username, email, motDePasse) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$nomComplet, $username, $email, $motDePasse])) {
            $_SESSION['message'] = "<span style='color: limegreen;'>Votre compte a été créé, vous pouvez maintenant vous <a href='login.php' style='color: violet;'>connecter</a>.</span>";
        } else {
            $_SESSION['message'] = "<span style='color: red;'>Erreur lors de la création du compte.</span>";
        }
        header("Location: register.php");
        exit;
    }

    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $motDePasse = $_POST['motDePasse'];

        $stmt = $conn->prepare("SELECT * FROM utilisateurs WHERE username = ? AND motDePasse = ?");
        $stmt->execute([$username, $motDePasse]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['message'] = "<span style='color: limegreen;'>Identifiants valides, vous pouvez accéder à <a href='index.php' style='color: violet;'>l'accueil</a></span>";
            header("Location: login.php");
            exit;
        } else {
            $_SESSION['message'] = "<span style='color: red;'>Nom d'utilisateur ou mot de passe invalide.</span>";
            header("Location: login.php");
            exit;
        }
    }
}
