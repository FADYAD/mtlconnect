<?php
session_start();

include ('connexion.php');

// Connexion à la base de données

$host = "95.216.77.109";
$user = "mtolci_user1";
$pwd = "15012844Da@";
$bd = "mtolci_banks";



try {
    $cnx = new PDO('mysql:host=' . $host . ';dbname=' . $bd, $user, $pwd);
    $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Activer les exceptions pour les erreurs PDO
    // echo "Connexion réussie";
} catch (PDOException $e) {
    die("Échec de connexion à la base de données : " . $e->getMessage());
}

if (isset($_POST['validate'])) {
    if (!empty($_POST['emailsup']) && !empty($_POST['mtpsuper'])) {
        $Nom_Admin = htmlspecialchars($_POST['emailsup']);
        $Motspss_Admin = $_POST['mtpsuper'];

        try {
            // Prépare la requete sql
            $req = $connexion->prepare("SELECT 	idsuperadm, mtpsuper FROM superadm WHERE emailsup = ?");
            $req->execute([$Nom_Admin]);
            $row = $req->fetch(PDO::FETCH_ASSOC);
            var_dump($row);
            if ($row && $row['mtpsuper'] == $Motspss_Admin) {
                // Mots de passe ou nom d'utlisateur correct
                $_SESSION['idsuperadm'] = $row['idsuperadm'];
                header('Location: mise_a_jour_super.php'); 
                exit();
            } else {
                // Mots de passe ou passe incorrecte
                $message = "<div class='alert alert-danger'>Nom d'utilisateur ou mot de passe incorrect</div>";
            }
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Erreur lors de la connexion : " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Veuillez remplir tous les champs</div>";
    }
}
error_reporting(E_ALL);
?>