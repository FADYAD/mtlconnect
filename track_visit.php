<?php
// Connexion à la base de données

session_start();

include ('connexion.php');

// Connexion à la base de données

$host = "95.216.77.109";
$user = "mtolci_user1";
$pwd = "didds@2025";
$bd = "mtolci_banks";



try {
    $cnx = new PDO('mysql:host=' . $host . ';dbname=' . $bd, $user, $pwd);
    $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Activer les exceptions pour les erreurs PDO
    // echo "Connexion réussie";
} catch (PDOException $e) {
    die("Échec de connexion à la base de données : " . $e->getMessage());
}

// Récupérer les informations de la visite
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$page_url = $_SERVER['REQUEST_URI'];

// Préparer et exécuter la requête SQL
$sql = "INSERT INTO visiteurs (ip_address, user_agent, page_url) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $ip_address, $user_agent, $page_url);
$stmt->execute();

// Fermer la connexion
$stmt->close();
$conn->close();
?>
