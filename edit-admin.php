<?php
session_start();
$db = new PDO('mysql:host="95.216.77.109";dbname=mtolci_banks', 'mtolci_user1', '15012844Da@');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare("SELECT * FROM administrateur WHERE idadmin = ?");
    $stmt->execute([$id]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nompradmin = $_POST['nompradmin'];
    $emailadm = $_POST['emailadm'];
    $contactadmin = $_POST['contactadmin'];

    $stmt = $db->prepare("UPDATE administrateur SET nompradmin = ?, emailadm = ?, contactadmin = ? WHERE idadmin = ?");
    $stmt->execute([$nompradmin, $emailadm, $contactadmin, $id]);

    header('Location: liste_admins.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'administrateur</title>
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
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 500px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 24px;
        }

        h1 i {
            margin-right: 10px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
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
            transition: background-color 0.3s, transform 0.2s;
        }

        button[type="submit"]:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: #2980b9;
            text-decoration: underline;
        }

        .back-link i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-user-edit"></i> Modifier l'administrateur</h1>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $admin['idadmin']; ?>">
            <div class="form-group">
                <label for="nompradmin">Nom et Prénom:</label>
                <input type="text" id="nompradmin" name="nompradmin" value="<?php echo $admin['nompradmin']; ?>" required>
            </div>
            <div class="form-group">
                <label for="emailadm">Email:</label>
                <input type="email" id="emailadm" name="emailadm" value="<?php echo $admin['emailadm']; ?>" required>
            </div>
            <div class="form-group">
                <label for="contactadmin">Contact:</label>
                <input type="text" id="contactadmin" name="contactadmin" value="<?php echo $admin['contactadmin']; ?>" required>
            </div>
            <button type="submit"><i class="fas fa-save"></i> Mettre à jour</button>
        </form>
        <a href="liste_admins.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
    </div>
</body>
</html>
