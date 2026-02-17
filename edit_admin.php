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
</head>
<body>
    <h1>Modifier l'administrateur</h1>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $admin['idadmin']; ?>">
        <label for="nompradmin">Nom et Prénom:</label>
        <input type="text" id="nompradmin" name="nompradmin" value="<?php echo $admin['nompradmin']; ?>" required><br>
        <label for="emailadm">Email:</label>
        <input type="email" id="emailadm" name="emailadm" value="<?php echo $admin['emailadm']; ?>" required><br>
        <label for="contactadmin">Contact:</label>
        <input type="text" id="contactadmin" name="contactadmin" value="<?php echo $admin['contactadmin']; ?>" required><br>
        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
