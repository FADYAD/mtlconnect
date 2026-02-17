<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de Passe Oublié</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* styles.css */
        body {
            font-family: Arial, sans-serif;
            background-image: linear-gradient(to right, #FFD580, #FF8C00); /* Dégradé de deux couleurs */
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
            color: #FFA500; /* Couleur orange */
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }

        input[type="email"], input[type="text"] {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background-color: #FFA500; /* Couleur orange */
            color: #fff;
            padding: 0.75rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            width: 100%;
        }

        button:hover {
            background-color: #e68a00; /* Couleur orange plus foncée */
        }

        .send-code-button {
            margin-top: -1rem;
            margin-bottom: 1rem;
            width: auto;
            padding: 0.5rem 1rem;
        }

        /* Médias queries pour la responsivité */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            h2 {
                font-size: 1.5rem;
            }
            label {
                font-size: 0.9rem;
            }
            input[type="email"], input[type="text"] {
                padding: 0.4rem;
                font-size: 0.9rem;
            }
            button {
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
            label {
                font-size: 0.8rem;
            }
            input[type="email"], input[type="text"] {
                padding: 0.3rem;
                font-size: 0.8rem;
            }
            button {
                padding: 0.5rem;
                font-size: 0.8rem;
            }
        }
    </style>
    <script>
        function sendResetCode() {
            const email = document.getElementById('email').value;
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                alert('Veuillez entrer une adresse email valide.');
                return;
            }

            // Envoie le code de réinitialisation à l'adresse email
            fetch('envoyer_code.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'email=' + encodeURIComponent(email),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Code de réinitialisation envoyé à votre adresse email.');
                } else {
                    alert('Erreur lors de l\'envoi du code. Veuillez réessayer.');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur s\'est produite. Veuillez réessayer plus tard.');
            });
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="welcome-message">
            <p>Veuillez entrer votre adresse email pour réinitialiser votre mot de passe.</p>
        </div>
        <div class="login-container">
            <h2>Mot de Passe Oublié</h2>
            <form action="reinitialiser_mot_de_passe.php" method="post">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                <button type="button" class="send-code-button" onclick="sendResetCode()">Envoyer le code</button>
                <label for="reset-code">Code de Réinitialisation</label>
                <input type="text" id="reset-code" name="reset-code" required>
                <button type="submit">Réinitialiser le mot de passe</button>
            </form>
        </div>
    </div>
</body>
</html>
