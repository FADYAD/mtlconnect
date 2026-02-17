<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de Passe Réinitialisé</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* styles.css */
        body {
            font-family: Arial, sans-serif;
            background-image: linear-gradient(to right, #FFFFFF, #F5F5DC, #87CEEB); /* Dégradé de couleurs blanche, beige et vert ciel */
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
            max-width: 90%; /* Pour s'adapter aux petits écrans */
            text-align: center;
        }

        .welcome-message {
            margin-bottom: 2rem;
        }

        h2 {
            color: #2E8B57; /* Couleur verte */
            margin-bottom: 1rem;
        }

        p {
            color: #333;
            margin-bottom: 1rem;
        }

        .success-message {
            color: #2E8B57; /* Couleur verte */
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        a {
            background-color: #4CAF50; /* Couleur verte */
            color: #fff;
            padding: 0.75rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            width: 100%;
        }

        a:hover {
            background-color: #45a049; /* Couleur verte plus foncée */
        }

        /* Médias queries pour la responsivité */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            h2 {
                font-size: 1.5rem;
            }
            p {
                font-size: 0.9rem;
            }
            .success-message {
                font-size: 1rem;
            }
            a {
                padding: 0.6rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 1rem;
            }
            h2 {
                font-size: 1.2rem;
            }
            p {
                font-size: 0.8rem;
            }
            .success-message {
                font-size: 0.9rem;
            }
            a {
                padding: 0.5rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <center>
    <div class="container">
        <div class="welcome-message">
            <h2>Félicitations !!!</h2>
            <p class="success-message">Votre mot de passe a été réinitialisé avec succès.</p>
            <p>Connectez-vous!!</p>
           <center> <a href="connexions.php">Retour à la page de connexion</a></center>
        </div>
    </div>
    </center>
</body>
</html>
