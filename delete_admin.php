<?php
session_start();
$db = new PDO('mysql:host="95.216.77.109";dbname=mtolci_banks', 'mtolci_user1', '15012844Da@');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $stmt = $db->prepare("DELETE FROM administrateur WHERE idadmin = ?");
    $stmt->execute([$id]);
    echo 'success';
} else {
    echo 'error';
}
?>
