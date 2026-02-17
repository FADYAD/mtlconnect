<?php

session_start();

include ('connexion.php'); // Démarrer la session pour accéder aux variables de ses

// Connexion à la base de données

$host = "localhost";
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


// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['nomprsup'])) {
    header("Location: connexions.php");
    exit();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['nompradmin'])) {
    header("Location: connexions.php");
    exit();
}

// Ajouter un flashInfo
if (isset($_POST['add-flashinfo'])) {
    $text = $_POST['flashinfo-text'];
    $sql = "INSERT INTO informations (flashinfo) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$text]);
}

// Mettre à jour le texte du flashInfo
if (isset($_POST['update-flashinfo'])) {
    $text = $_POST['flashinfo-text'];
    $id = $_POST['flashinfo-id'];
    $sql = "UPDATE informations SET flashinfo = ? WHERE idinfo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$text, $id]);
}

// Ajouter une actualité
if (isset($_POST['news-title']) && isset($_FILES['news-image']) && isset($_POST['news-content'])) {
    $title = $_POST['news-title'];
    $content = $_POST['news-content'];

    // Gérer l'upload de l'image
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["news-image"]["name"]);

    $sql = "INSERT INTO evenement (titre, images, lien) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$title, $target_file, $content]);
}

// Mettre à jour une actualité
if (isset($_POST['update-news-id']) && isset($_POST['update-news-title']) && isset($_FILES['update-news-image']) && isset($_POST['update-news-content'])) {
    $id = $_POST['update-news-id'];
    $title = $_POST['update-news-title'];
    $content = $_POST['update-news-content'];

    // Gérer l'upload de l'image
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["update-news-image"]["name"]);
    move_uploaded_file($_FILES["update-news-image"]["tmp_name"], $target_file);

    $sql = "UPDATE evenement SET titre = ?, images = ?, lien = ? WHERE ideven = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$title, $target_file, $content, $id]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Mise à Jour admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f4f4f9;
        }

        header {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            padding: 1em;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

        header h2 {
            text-align: center;
            margin: 0;
        }

        main {
            width: 90%;
            max-width: 800px;
            margin: 20px auto;
            flex: 1;
        }

        section {
            margin-bottom: 20px;
        }

        textarea, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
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

        #news-container {
            margin-bottom: 20px;
        }

        .news-item {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .news-item img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }

        #counter {
            font-size: 2em;
            text-align: center;
            padding: 20px;
            border: 2px solid #4CAF50;
            border-radius: 5px;
            background-color: #e8f5e9;
            color: #4CAF50;
        }

        .buttonn {
            background-color: rgb(18, 20, 164);
            color: white;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .buttonn:hover {
            background-color: rgb(13, 69, 236);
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

        footer {
            background-color: white;
            padding: 15px 20px;
            text-align: center;
            font-size: 14px;
            color: black;
            width: 100%;
            box-shadow: 0 -4px 6px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: center;
            }

            .profile {
                margin-bottom: 10px;
            }

            h2 {
                font-size: 1.5em;
            }

            #counter {
                font-size: 1.5em;
            }
        }

        @media (max-width: 480px) {
            .profile-icon {
                font-size: 2em;
            }

            #user-name {
                font-size: 0.9em;
            }

            h2 {
                font-size: 1.2em;
            }

            #counter {
                font-size: 1.2em;
            }

            textarea, input {
                font-size: 0.9em;
            }

            button {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="profile">
            <i class="bi bi-person-circle profile-icon"></i>
            <span id="user-name"><?php echo isset($_SESSION['nompradmin']) ? $_SESSION['nompradmin'] : 'Nom'; ?></span>
        </div>
        <h2>MISE A JOUR DES INFORMATIONS DE MTL-CONNECT</h2>
        <div class="nav-links">
            <a href="mise_a_jour_admin.php">Accueil</a>
            <a href="liste_mise_a_jour_admin.php">Mise a jour</a>
            <a href="deconnexion.php">Déconnexion</a>
        </div>
    </header>
    <main>
        <section id="add-flashinfo">
            <h2>Ajouter un flashInfo</h2>
            <form method="post">
                <textarea id="flashinfo-text" name="flashinfo-text" placeholder="Entrez le texte du flashInfo"></textarea>
                <button type="submit" name="add-flashinfo">Ajouter le flashInfo</button>
            </form>
        </section>
        <section id="news">
            <h2>Modifier les actualités</h2>
            <div id="news-container">
                <!-- Les actualités seront ajoutées ici -->
            </div>
            <form id="news-form" method="post" enctype="multipart/form-data">
                <input type="text" id="news-title" name="news-title" placeholder="Titre de l'actualité" required>
                <input type="file" id="news-image" name="news-image" accept="image/*" required>
                <textarea id="news-content" name="news-content" placeholder="lien vers l'actualité" required></textarea>
                <button type="submit">Ajouter une Actualité</button>
            </form>
        </section>
    </main>
    <footer>
        &copy; 2025 CONNECT-MTL. Tous droits réservés. Pour tout besoin d'assistance veuillez nous contacter didds@tourisme.gouv.ci ou appelez au : 27-20-27-11-21
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const textInput = document.getElementById('text-input');
            const newsForm = document.getElementById('news-form');
            const newsContainer = document.getElementById('news-container');
            const counter = document.getElementById('counter');

            // Compteur de visiteurs
            let visitorCount = localStorage.getItem('visitorCount') || 0;
            visitorCount++;
            localStorage.setItem('visitorCount', visitorCount);
            counter.textContent = `${visitorCount} personnes ont visités ce site`;

            // Ajouter un texte
            window.addText = function() {
                const text = textInput.value;
                if (text) {
                    alert('Texte ajouté: ' + text);
                    textInput.value = '';
                }
            };

            // Ajouter une actualité
            newsForm.addEventListener('submit', function(event) {
                event.preventDefault();
                const title = document.getElementById('news-title').value;
                const image = document.getElementById('news-image').files[0];
                const content = document.getElementById('news-content').value;

                if (title && image && content) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const newsItem = document.createElement('div');
                        newsItem.classList.add('news-item');
                        newsItem.innerHTML = `
                            <h3>${title}</h3>
                            <img src="${e.target.result}" alt="${title}">
                            <p>${content}</p>
                        `;
                        newsContainer.appendChild(newsItem);
                        newsForm.reset();
                    };
                    reader.readAsDataURL(image);
                }
            });
        });
    </script>
</body>
</html>
