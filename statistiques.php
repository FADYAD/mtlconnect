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
// Récupérer les statistiques des visiteurs
$sql = "SELECT * FROM visiteurs";
$result = $conn->query($sql);

// Récupérer les données pour le graphique
$sql_chart = "SELECT DATE(visit_time) as date, COUNT(*) as count FROM visiteurs GROUP BY DATE(visit_time)";
$result_chart = $conn->query($sql_chart);

$dates = [];
$counts = [];

if ($result_chart->num_rows > 0) {
    while($row = $result_chart->fetch_assoc()) {
        $dates[] = $row['date'];
        $counts[] = $row['count'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Statistiques des visiteurs</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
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

        .nav-links {
            display: flex;
            gap: 30px;
            margin-top: 10px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 1em;
            transition: color 0.3s, background-color 0.3s;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .nav-links a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.2);
        }
</style>
</head>
<body>
     <header>
        <div class="profile">
            <i class="bi bi-person-circle profile-icon"></i>
            <span id="user-name"><?php echo isset($_SESSION['nomprsup']) ? $_SESSION['nomprsup'] : 'Nom'; ?></span>
        </div>
        <h2>MISE A JOUR DES INFORMATIONS DE MTL-CONNECT</h2>
        <div class="nav-links">
            <a href="mise_a_jour_super.php">Accueil</a>
            <a href="admin.php">Ajouter un admin</a>
            <a href="liste_admins.php">Liste des admins</a>
             <a href="liste_mise_a_jour.php">Mise a jour</a>
            <a href="statistiques.php">statistiques</a>
            <a href="deconnexion.php">Deconnexion</a>
        </div>
    </header>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Statistiques des visiteurs</h1>
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="mb-0">Visites par jour</h2>
                    </div>
                    <div class="card-body">
                        <canvas id="visitsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">informations des visiteurs</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Adresse IP</th>
                                        <th>User Agent</th>
                                        <th>Page URL</th>
                                        <th>Heure de visite</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['id'] . "</td>";
                                            echo "<td>" . $row['ip_address'] . "</td>";
                                            echo "<td>" . $row['user_agent'] . "</td>";
                                            echo "<td>" . $row['page_url'] . "</td>";
                                            echo "<td>" . $row['visit_time'] . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center'>Aucun visiteur trouvé</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var ctx = document.getElementById('visitsChart').getContext('2d');
        var visitsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Nombre de visites',
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>

<?php
// Fermer la connexion
$conn->close();
?>
