<?php
session_start();

include('connexion.php'); // si ce fichier contient d'autres configurations

// Connexion à la base de données
$host = "localhost";
$user = "mtolci_user1";
$pwd = "didds@2025";
$bd = "banks";

try {
    $cnx = new PDO("mysql:host=$host;dbname=$bd;charset=utf8", $user, $pwd);
    $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Échec de connexion à la base de données : " . $e->getMessage());
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['nomprsup']) && !isset($_SESSION['nompradmin'])) {
    header("Location: connexions.php");
    exit();
}

// Ajouter un flashInfo
if (isset($_POST['add-flashinfo']) && !empty($_POST['flashinfo-text'])) {
    $text = $_POST['flashinfo-text'];
    $sql = "INSERT INTO informations (flashinfo) VALUES (?)";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$text]);
}

// Mettre à jour le texte du flashInfo
if (isset($_POST['update-flashinfo']) && !empty($_POST['flashinfo-text']) && isset($_POST['flashinfo-id'])) {
    $text = $_POST['flashinfo-text'];
    $id = $_POST['flashinfo-id'];
    $sql = "UPDATE informations SET flashinfo = ? WHERE idinfo = ?";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$text, $id]);
}

// Ajouter une actualité
if (isset($_POST['news-title'], $_POST['news-content'], $_FILES['news-image'])) {
    $title = $_POST['news-title'];
    $content = $_POST['news-content'];

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["news-image"]["name"]);
    move_uploaded_file($_FILES["news-image"]["tmp_name"], $target_file);

    $sql = "INSERT INTO evenement (titre, images, lien) VALUES (?, ?, ?)";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$title, $target_file, $content]);
}

// Mettre à jour une actualité
if (isset($_POST['update-news-id'], $_POST['update-news-title'], $_POST['update-news-content'], $_FILES['update-news-image'])) {
    $id = $_POST['update-news-id'];
    $title = $_POST['update-news-title'];
    $content = $_POST['update-news-content'];

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["update-news-image"]["name"]);
    move_uploaded_file($_FILES["update-news-image"]["tmp_name"], $target_file);

    $sql = "UPDATE evenement SET titre = ?, images = ?, lien = ? WHERE ideven = ?";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$title, $target_file, $content, $id]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Mise à Jour admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:0; background-color: #f4f4f9; display:flex; flex-direction:column; min-height:100vh;}
        header { background: linear-gradient(to right, #6a11cb, #2575fc); color: white; padding: 1em; display:flex; flex-direction:column; align-items:center; }
        .profile { display:flex; align-items:center; margin-bottom:10px;}
        .profile-icon { font-size:2.5em; color:white; margin-right:10px; }
        #user-name { font-size:1em; color:white; }
        main { width:90%; max-width:800px; margin:20px auto; flex:1; }
        section { margin-bottom:20px; }
        textarea, input { width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px; }
        button { padding:10px 20px; background-color:#0a3d62; color:white; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background-color:#0056b3; }
        #news-container .news-item { border:1px solid #ccc; padding:10px; margin-bottom:10px; border-radius:5px; background:#fff; box-shadow:0 2px 4px rgba(0,0,0,0.1);}
        #news-container .news-item img { max-width:100%; height:auto; border-radius:5px; }
        footer { background:white; padding:15px 20px; text-align:center; font-size:14px; color:black;}
        .nav-links { display:flex; gap:30px; margin-top:10px;}
        .nav-links a { color:white; text-decoration:none; padding:10px 15px; border-radius:5px;}
        .nav-links a:hover { background-color: rgba(255,255,255,0.2); }
    </style>
</head>
<body>
<header>
    <div class="profile">
        <i class="bi bi-person-circle profile-icon"></i>
        <span id="user-name"><?php echo isset($_SESSION['nompradmin']) ? $_SESSION['nompradmin'] : (isset($_SESSION['nomprsup']) ? $_SESSION['nomprsup'] : 'Nom'); ?></span>
    </div>
    <h2>MISE A JOUR DES INFORMATIONS DE MTL-CONNECT</h2>
    <div class="nav-links">
        <a href="mise_a_jour_admin.php">Accueil</a>
        <a href="liste_mise_a_jour_admin.php">Mise a jour</a>
        <a href="deconnexion.php">Déconnexion</a>
    </div>
</header>

<main>
    <section id="add-flashinfo">
        <h2>Ajouter un flashInfo</h2>
        <form method="post">
            <textarea name="flashinfo-text" placeholder="Entrez le texte du flashInfo"></textarea>
            <button type="submit" name="add-flashinfo">Ajouter le flashInfo</button>
        </form>
    </section>

    <section id="news">
        <h2>Ajouter une actualité</h2>
        <div id="news-container"></div>
        <form id="news-form" method="post" enctype="multipart/form-data">
            <input type="text" name="news-title" placeholder="Titre de l'actualité" required>
            <input type="file" name="news-image" accept="image/*" required>
            <textarea name="news-content" placeholder="Lien ou description de l'actualité" required></textarea>
            <button type="submit">Ajouter une Actualité</button>
        </form>
    </section>
</main>

<footer>
    &copy; 2025 CONNECT-MTL. Tous droits réservés. Contact: didds@tourisme.gouv.ci
</footer>

</body>
</html>
