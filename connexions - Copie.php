<?php


session_start(); // Démarrer la session pour accéder aux variables de session
include('connexion.php');




try {
    $conn = new PDO("mysql:host=$host;dbname=$bd", $user, $pwd);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Échec de connexion à la base de données : " . $e->getMessage());
}


if (isset($_POST['validate'])) {
    if (!empty($_POST['emailsup']) && !empty($_POST['mtpsuper'])) {
        $Nom_Admin = htmlspecialchars($_POST['emailsup']);
        $Motspss_Admin = $_POST['mtpsuper'];

        try {
            // Vérifier d'abord si l'utilisateur est un super administrateur
            var_dump($conn);
            exit;

            $req = $connexion->prepare("SELECT idsuperadm, mtpsuper, nomprsup FROM superadm WHERE emailsup = ?");
            $req->execute([$Nom_Admin]);
            $row = $req->fetch(PDO::FETCH_ASSOC);

            if ($row && $Motspss_Admin == $row['mtpsuper']) {
                // Utilisateur est un super administrateur
                $_SESSION['idsuperadm'] = $row['idsuperadm'];
                $_SESSION['nomprsup'] = $row['nomprsup']; // Stocker le nom de l'utilisateur dans la session
                header('Location: mise_a_jour_super.php');
                exit();
            } else {
                // Vérifier si l'utilisateur est un administrateur simple
                $req = $connexion->prepare("SELECT idadmin, mtpadmin, nompradmin FROM administrateur WHERE emailadm = ?");
                $req->execute([$Nom_Admin]);
                $row = $req->fetch(PDO::FETCH_ASSOC);

                if ($row && $Motspss_Admin == $row['mtpadmin']) {
                    // Utilisateur est un administrateur simple
                    $_SESSION['idadmin'] = $row['idadmin'];
                    $_SESSION['nompradmin'] = $row['nompradmin']; // Stocker le nom de l'utilisateur dans la session
                    header('Location: mise_a_jour_admin.php');
                    exit();
                } else {
                    // Mot de passe ou nom d'utilisateur incorrect
                    $message = "<div class='alert alert-danger'>Nom d'utilisateur ou mot de passe incorrect</div>";
                }
            }
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Erreur lors de la connexion : " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Veuillez remplir tous les champs</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: linear-gradient(to right, #ff7e5f, #feb47b, #ffcc33);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        .welcome-message {
            margin-bottom: 2rem;
        }
        h2 {
            color: rgb(39, 10, 137);
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }
        input[type="email"], input[type="password"], input[type="text"] {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: rgba(220, 82, 12, 0.28);
            color: black;
            padding: 0.75rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            width: 100%;
        }
        button:hover {
            background-color: rgba(201, 44, 50, 0.65);
        }
        .forgot-password {
            margin-top: 1rem;
            color: rgb(147, 132, 236);
            text-decoration: none;
            font-size: 0.9rem;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
        .error-message {
            color: red;
            margin-top: 1rem;
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-message">
            <p>Bienvenue !! Veuillez vous connecter pour accéder à votre espace.</p>
        </div>
        <?php if (isset($message)) echo $message; ?>
        <div class="login-container">
            <h2>Connexion</h2>
            <form action="" method="post">
                <label for="email">Email</label>
                <input type="email" id="email" name="emailsup" required>
                <label for="password">Mot de passe</label>
                <div class="password-container">
                    <input type="password" id="password" name="mtpsuper" required>
                    <span class="toggle-password" onclick="togglePasswordVisibility()"><i class="fas fa-eye"></i></span>
                </div>
                <button type="submit" name="validate">Se connecter</button>
                <br/>
                <br/>
                <a href="mot_de_passe_oublie.php" class="forgot-password">Mot de passe oublié ?</a>
            </form>
        </div>
    </div>
    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            var toggleIcon = document.querySelector(".toggle-password i");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>
