<?php
session_start();

include ('connexion.php');

// Connexion à la base de données

$host = "localhost";
$user = "mtolci_user1";
$pwd = "didds@2025";
$bd = "banks";



try {
    $cnx = new PDO('mysql:host=' . $host . ';dbname=' . $bd, $user, $pwd);
    $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Activer les exceptions pour les erreurs PDO
    // echo "Connexion réussie";
} catch (PDOException $e) {
    die("Échec de connexion à la base de données : " . $e->getMessage());
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['nomprsup'])) {
    header("Location: connexions.php");
    exit();
}

// Ajouter un flashInfo
if (isset($_POST['add-flashinfo'])) {
    $text = $_POST['flashinfo-text'];
    $sql = "INSERT INTO informations (flashinfo) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$text]);
}

// Mettre à jour le texte du flashInfo
if (isset($_POST['update-flashinfo'])) {
    $text = $_POST['flashinfo-text'];
    $id = $_POST['flashinfo-id'];
    $sql = "UPDATE informations SET flashinfo = ? WHERE idinfo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$text, $id]);
}

// Supprimer un flashInfo
if (isset($_GET['delete-flashinfo'])) {
    $id = $_GET['delete-flashinfo'];
    $sql = "DELETE FROM informations WHERE idinfos = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Supprimer un événement
if (isset($_GET['delete-event'])) {
    $id = $_GET['delete-event'];
    $sql = "DELETE FROM evenement WHERE ideven = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Récupérer les flashInfos
$sql = "SELECT * FROM informations";
$stmt = $conn->prepare($sql);
$stmt->execute();
$flashInfos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les événements
$sql = "SELECT * FROM evenement";
$stmt = $conn->prepare($sql);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Mise à Jour</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f4f4f9;
        }

        header {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            padding: 1em;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .profile {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .profile-icon {
            font-size: 2.5em;
            color: white;
            margin-right: 10px;
        }

        #user-name {
            font-size: 1em;
            color: white;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            margin-top: 10px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 1em;
            transition: color 0.3s, background-color 0.3s;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .nav-links a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.2);
        }

        main {
            width: 90%;
            max-width: 800px;
            margin: 20px auto;
            flex: 1;
        }

        section {
            margin-bottom: 20px;
        }

        textarea, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 10px 20px;
            background-color: #0a3d62;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        #news-container {
            margin-bottom: 20px;
        }

        .news-item {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .news-item img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .buttonn {
            background-color: rgb(18, 20, 164);
            color: white;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .buttonn:hover {
            background-color: rgb(13, 69, 236);
        }

        footer {
            background-color: white;
            padding: 15px 20px;
            text-align: center;
            font-size: 14px;
            color: black;
            width: 100%;
            box-shadow: 0 -4px 6px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: #007bff;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .actions i {
            font-size: 1.2em;
            margin-right: 10px;
            color: #007bff;
            cursor: pointer;
        }

        .actions i:hover {
            color: #0056b3;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            .profile {
                margin-bottom: 10px;
            }

            h2 {
                font-size: 1.5em;
            }

            #counter {
                font-size: 1.5em;
            }
        }

        @media (max-width: 480px) {
            .profile-icon {
                font-size: 2em;
            }

            #user-name {
                font-size: 0.9em;
            }

            h2 {
                font-size: 1.2em;
            }

            #counter {
                font-size: 1.2em;
            }

            textarea, input {
                font-size: 0.9em;
            }

            button {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="profile">
            <i class="bi bi-person-circle profile-icon"></i>
            <span id="user-name"><?php echo isset($_SESSION['nomprsup']) ? $_SESSION['nomprsup'] : 'Nom'; ?></span>
        </div>
        <h2>MISE A JOUR DES INFORMATIONS DE MTL-CONNECT</h2>
        <div class="nav-links">
            <a href="mise_a_jour_super.php">Accueil</a>
            <a href="admin.php">Ajouter un admin</a>
            <a href="liste_admins.php">Liste des admins</a>
            <a href="liste_mise_a_jour.php">Mise a jour</a>
            <a href="statistiques.php">statistiques</a>
            <a href="deconnexion.php">Déconnexion</a>
        </div>
    </header>
    <main>
        <section id="events-table">
            <h2>Liste des actualités</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Image</th>
                        <th>Lien</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo $event['ideven']; ?></td>
                        <td><?php echo $event['titre']; ?></td>
                        <td><img src="<?php echo $event['images']; ?>" alt="<?php echo $event['titre']; ?>" width="100"></td>
                        <td><?php echo $event['lien']; ?></td>
                        <td class="actions">
                            <a href="modifier_evenement.php?id=<?php echo $event['ideven']; ?>">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="?delete-event=<?php echo $event['ideven']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette entrée ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <section id="flashinfo-table">
            <h2>Liste des flashInfos</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Texte</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($flashInfos as $flashInfo): ?>
                    <tr>
                        <td><?php echo $flashInfo['idinfos']; ?></td>
                        <td><?php echo $flashInfo['flashinfo']; ?></td>
                        <td class="actions">
                            <a href="modifier_flashinfo.php?id=<?php echo $flashInfo['idinfos']; ?>">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="?delete-flashinfo=<?php echo $flashInfo['idinfos']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette entrée ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
