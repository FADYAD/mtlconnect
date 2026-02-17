<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #f4f4f9;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(to right,rgb(203, 116, 17), #2575fc);
            color: white;
            padding: 1em;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        header h2 {
            text-align: center;
            width: 100%;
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
            gap: 30px; /* Augmenter l'espace entre les onglets */
            margin-top: 10px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 1em;
            transition: color 0.3s, background-color 0.3s;
            padding: 10px 15px; /* Ajouter un padding pour une meilleure apparence */
            border-radius: 5px; /* Ajouter des coins arrondis */
        }

        .nav-links a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.2); /* Ajouter une couleur de fond au survol */
        }

        main {
            width: 90%;
            max-width: 600px;
            margin: 20px auto;
            flex: 1;
        }

        form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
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

        @media (max-width: 768px) {
            header h3 {
                font-size: 1.5em;
            }

            .form-group label {
                font-size: 1em;
            }

            .form-group input {
                font-size: 1em;
            }

            button {
                font-size: 1em;
            }
        }

        @media (max-width: 480px) {
            header h3 {
                font-size: 1.2em;
            }

            .form-group label {
                font-size: 0.9em;
            }

            .form-group input {
                font-size: 0.9em;
            }

            button {
                font-size: 0.9em;
            }
        }

        .bouton {
            border-radius: 5px;
            background-color: green;
        }
    </style>
</head>
<body>
<header>
<div class="profile">
            <i class="bi bi-person-circle profile-icon"></i>
            <span id="user-name"><?php echo isset($_SESSION['nomprsup']) ? $_SESSION['nomprsup'] : 'Nom'; ?></span>
        </div>
        <h2>FORMULAIRE D'AJOUT DES ADMINISTRATEURS</h2>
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
        <form method="POST">
            <div class="form-group">
                <label for="nom">Nom et prenom(s) Admin</label>
                <input type="text" id="nompren_admin" name="nompradmin" maxlength="60" required>
            </div>
            <div class="form-group">
                <label for="email">Email Admin</label>
                <input type="email" id="email_admin" name="emailadm" maxlength="35" required>
            </div>
            <div class="form-group">
                <label for="contact">Contact Admin</label>
                <input type="tel" id="number" name="contactadmin" maxlength="10" required>
            </div>
            <div class="form-group">
                <label for="mot_de_passe">Mot de Passe Admin</label>
                <input type="password" id="motdepasse_admin" name="mtpadmin" maxlength="10" required>
            </div>
            <center><button type="submit" class="bouton" name="valider">Valider</center>
        </form>
    </main>

    <?php
    if (isset($_POST["valider"])) {
        $nc = $_POST["nompradmin"];
        $nmc = $_POST["emailadm"];
        $ctc = $_POST["contactadmin"];
        $prc = $_POST["mtpadmin"];

        // Hacher le mot de passe
        $mot_de_passe = "votre_mot_de_passe";
        $hashed_password = password_hash($mot_de_passe, PASSWORD_BCRYPT);
        echo $hashed_password;

        include('connexion.php');

        // Vérifier si l'email existe déjà dans la base de données
        $verif_email = $cnx->prepare("SELECT COUNT(*) FROM administrateur WHERE emailadm = :nmc");
        $verif_email->execute(array("nmc" => $nmc));
        $email_existe = $verif_email->fetchColumn();

        // Vérifier si le numéro de téléphone existe déjà dans la base de données
        $verif_contact = $cnx->prepare("SELECT COUNT(*) FROM administrateur WHERE contactadmin = :ctc");
        $verif_contact->execute(array("ctc" => $ctc));
        $contact_existe = $verif_contact->fetchColumn();

        if ($email_existe > 0 || $contact_existe > 0) {
            echo '<script> swal("", "Email ou numéro de téléphone déjà existant", "error");</script>';
        } else {
            $requete = $cnx->prepare("INSERT INTO administrateur (nompradmin, emailadm, contactadmin, mtpadmin) VALUES (:nc, :nmc, :ctc, :prc)");
            $requete->execute(array("nc" => $nc, "nmc" => $nmc, "ctc" => $ctc, "prc" => $hashed_password)) or die(print_r($requete->errorInfo()));
            $result = $cnx->errorCode();
            if ($result == '00000') { // '00000' signifie qu'il n'y a pas d'erreur
                echo '<script> swal("", "Enregistrement effectué avec succès", "success");</script>';
            } else {
                echo '<script> swal("", "Échec de l\'enregistrement", "error");</script>';
            }
        }
    }
    ?>

</body>
</html>
