<?php
// Démarrer la session
session_start();

// Détruire toutes les variables de session
$_SESSION = array();

// Si vous voulez détruire complètement la session, effacez également le cookie de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session
session_destroy();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déconnexion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header, footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 1rem 0;
        }

        header .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            padding: 0;
        }

        nav ul li {
            display: inline;
            margin: 0 1rem;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .confirmation-message {
            text-align: center;
        }

        .confirmation-message h1 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .confirmation-message p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .confirmation-message button {
            padding: 0.5rem 1rem;
            font-size: 1rem;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .confirmation-message button:hover {
            background-color: #0056b3;
        }

        footer ul {
            list-style: none;
            padding: 0;
        }

        footer ul li {
            display: inline;
            margin: 0 0.5rem;
        }

        footer ul li a {
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header>
        <!-- Contenu de l'en-tête -->
    </header>
    <main>
        <div class="confirmation-message">
            <h1>Déconnexion réussie</h1>
            <p>Vous avez été déconnecté avec succès. Merci de votre visite !</p>
            <button onclick="window.location.href='connexions.php'">Retour à la page de connexion</button>
        </div>
    </main>
    <footer>
        <p>&copy; 2025 Votre Site. Tous droits réservés.</p>
        <ul>
            <li><a href="politique_de_confidentialite.php">Politique de confidentialité</a></li>
            <li><a href="condition.php">Conditions d'utilisation</a></li>
        </ul>
    </footer>
</body>
</html>
