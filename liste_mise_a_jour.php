<?php
session_start();

$host = "127.0.0.1"; // WAMP local
//$port = 3307;         // ton port MariaDB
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
if (!isset($_SESSION['nomprsup'])) {
    header("Location: connexions.php");
    exit();
}

// Ajouter un flashInfo
if (isset($_POST['add-flashinfo'])) {
    $text = $_POST['flashinfo-text'];
    $sql = "INSERT INTO informations (flashinfo) VALUES (?)";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$text]);
}

// Mettre à jour le texte du flashInfo
if (isset($_POST['update-flashinfo'])) {
    $text = $_POST['flashinfo-text'];
    $id = $_POST['flashinfo-id'];
    $sql = "UPDATE informations SET flashinfo = ? WHERE idinfos = ?";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$text, $id]);
}

// Supprimer un flashInfo
if (isset($_GET['delete-flashinfo'])) {
    $id = $_GET['delete-flashinfo'];
    $sql = "DELETE FROM informations WHERE idinfos = ?";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$id]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Supprimer un événement
if (isset($_GET['delete-event'])) {
    $id = $_GET['delete-event'];
    $sql = "DELETE FROM evenement WHERE ideven = ?";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$id]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Récupérer les flashInfos
$sql = "SELECT * FROM informations";
$stmt = $cnx->prepare($sql);
$stmt->execute();
$flashInfos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les événements
$sql = "SELECT * FROM evenement";
$stmt = $cnx->prepare($sql);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
