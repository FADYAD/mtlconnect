<?php
session_start();

try {
    $host = "localhost"; // ou localhost
    $dbName = "banks";
    $user = "mtolci_user1";
    $pwd = "didds@2025";

    $db = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8", $user, $pwd);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Échec de connexion à la base de données : " . $e->getMessage());
}

// Récupérer le flash info à modifier
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare("SELECT * FROM informations WHERE idinfos = ?");
    $stmt->execute([$id]);
    $flashInfo = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$flashInfo) {
        die("Flash info introuvable.");
    }
}

// Mettre à jour le flash info
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $flashinfo = $_POST['flashinfo'];

    $stmt = $db->prepare("UPDATE informations SET flashinfo = ? WHERE idinfos = ?");
    $stmt->execute([$flashinfo, $id]);

    header('Location: liste_mise_a_jour.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le flash info</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        .container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            max-width: 500px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }

        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #2980b9;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            color: #2980b9;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-edit"></i> Modifier le flash info</h1>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($flashInfo['idinfos']); ?>">
            <div class="form-group">
                <label for="flashinfo">Texte du flash info:</label>
                <textarea id="flashinfo" name="flashinfo" required><?php echo htmlspecialchars($flashInfo['flashinfo']); ?></textarea>
            </div>
            <button type="submit"><i class="fas fa-save"></i> Mettre à jour</button>
        </form>
        <a href="liste_mise_a_jour.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
    </div>
</body>
</html>
