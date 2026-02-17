<?php
// Connexion à la base de données

$host = "127.0.0.1";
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
?>
