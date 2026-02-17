

<?php
//include('connexion.php');
session_start(); // Démarrer la session pour accéder aux variables de session
include('connexion.php');
//include 'track_visit.php';



try {
    $conn = new PDO("mysql:host=$host;dbname=$bd", $user, $pwd);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Échec de connexion à la base de données : " . $e->getMessage());
}

// Récupérer les informations de la table evenement
$sql = "SELECT images, titre, lien FROM evenement";
$stmt = $conn->query($sql);
$evenements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les flashinfos de la table informations

$sql = "SELECT flashinfo FROM informations";

$stmt = $conn->query($sql);


$flashinfos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONNECT-MTL | Portail</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: rgb(250, 188, 71);
            --secondary-color: #0a3d62;
            --accent-color: rgba(243, 157, 18, 0.21);
            --text-dark: #333333;
            --text-light: #ffffff;
            --bg-light: #f9f9f9;
            --card-bg: #ffffff;
            --border-color: #e0e0e0;
            --tab-color: rgba(76, 175, 79, 0.03);
            --scrollbar-color: #ffffff;
            --tab-hover-color: rgba(0, 255, 85, 0.17);
        }

        body {
    font-family: 'Inter', sans-serif;
    background-image: linear-gradient(to right, #FFFFFF, #F5F5DC,rgb(207, 244, 162)); /* Dégradé de couleurs blanches et beige */
    color: var(--text-dark);
    margin: 0;
    padding: 0;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

        /* Assurez-vous que le contenu principal n'est pas affecté par l'opacité */
        .main-content, .header, .welcome-header, .cards-grid, .tourism-section, footer {
            position: relative;
            z-index: 1;
        }

        /* Navigation sidebar */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 80px;
            background-color: antiquewhite;
            z-index: 1000;
            transition: width 0.3s;
            overflow-y: auto;
        }

        .header:hover {
            width: 240px;
        }

        .header .logo {
            padding: 20px 0;
            text-align: center;
            display: flex;
            background-color: white;
            flex-direction: column;
            align-items: center;
        }

        .header .logo img {
            max-width: 50px;
            height: auto;
            margin-bottom: 10px;
        }

        .header .logo .connect-text {
            font-size: 14px;
            color: orange;
            margin-top: 5px;
            display: none;
        }

        .header:hover .logo .connect-text {
            display: block;
        }

        .header .nav-link {
            padding: 15px 20px;
            color: black;
            display: flex;
            align-items: center;
            background-color: white;
            transition: background-color 0.3s;
            white-space: nowrap;
            position: relative;
        }

        .header .nav-link span {
            display: none;
        }

        .header:hover .nav-link span {
            display: inline;
        }

        .header .nav-link:hover {
            background-color: var(--tab-hover-color);
        }

        .header .nav-link i {
            font-size: 1.5rem;
            margin-right: 15px;
            width: 40px;
            text-align: center;
        }

        /* Submenu styles */
        .submenu {
            display: none;
            list-style: none;
            padding: 0;
            margin: 0;
            position: absolute;
            left: 240px;
            top: 0;
            background-color: var(--text-light);
            border: 1px solid var(--border-color);
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .submenu li {
            padding: 10px 20px;
        }

        .submenu li a {
            color: var(--text-dark);
            text-decoration: none;
            display: block;
        }

        .submenu li a:hover {
            background-color: var(--tab-hover-color);
        }

        .header .nav-link:hover .submenu {
            display: block;
        }

        /* Main content */
        .main-content {
            margin-left: 80px;
            padding: 20px;
            width: calc(100% - 80px);
        }

        /* Header */
        .welcome-header {
            background: linear-gradient(to right, orange, green);
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            text-align: center;
            color: var(--text-light);
        }

        /* Cards grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 101, 153, 0.1);
            border-radius: 50%;
            margin-bottom: 15px;
        }

        .card-icon i {
            font-size: 24px;
            color: var(--primary-color);
        }

        .card-title {
            font-weight: 600;
            margin-bottom: 0;
            color: green;
        }

        .card a {
            text-decoration: none;
            color: var(--text-dark);
        }

        /* Section titles */
        .section-title {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
        }

        /* Welcome section */
        .welcome-section {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
        }

        .welcome-image {
            flex: 0 0 25%;
            max-width: 25%;
            padding-right: 20px;
        }

        .welcome-image img {
            width: 100%;
            border-radius: 10px;
        }

        .welcome-content {
            flex: 0 0 75%;
            max-width: 75%;
        }

        .welcome-content h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .welcome-content ul {
            padding-left: 20px;
        }

        .welcome-content li {
            margin-bottom: 10px;
        }

        /* News section */
        .news-section {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .news-card {
            border-left: 3px solid var(--primary-color);
            padding: 15px;
            background-color: rgba(0, 101, 153, 0.05);
            border-radius: 0 5px 5px 0;
        }

        .news-card h5 {
            color: var(--primary-color);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .news-card p {
            margin-bottom: 5px;
            font-size: 14px;
        }

        .news-date {
            font-size: 12px;
            color: #666;
        }

        /* Footer */
        footer {
            background: linear-gradient(to right, orange, green);
            color: var(--text-light);
            padding: 15px 20px;
            text-align: center;
            font-size: 14px;
            position: fixed;
            bottom: 0;
            color: black;
            width: calc(100% - 80px);
            margin-left: 80px;
        }

        /* Email Dialog */
        .email-dialog-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 2000;
        }

        .email-dialog {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: var(--card-bg);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            z-index: 2001;
            width: 450px;
            max-width: 90%;
        }

        .email-dialog h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .email-dialog label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .email-dialog input,
        .email-dialog textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
        }

        .email-dialog button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }

        .email-dialog button[type="submit"] {
            background-color: var(--primary-color);
            color: var(--text-light);
        }

        .email-dialog button[type="button"] {
            background-color: #dc3545;
            color: var(--text-light);
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .welcome-image {
                flex: 0 0 35%;
                max-width: 35%;
            }

            .welcome-content {
                flex: 0 0 65%;
                max-width: 65%;
            }
        }

        @media (max-width: 768px) {
            .header {
                width: 60px;
            }

            .header:hover {
                width: 200px;
            }

            .main-content {
                margin-left: 60px;
                width: calc(100% - 60px);
            }

            footer {
                width: calc(100% - 60px);
                margin-left: 60px;
            }

            .welcome-section {
                flex-direction: column;
            }

            .welcome-image {
                flex: 0 0 100%;
                max-width: 100%;
                padding-right: 0;
                margin-bottom: 20px;
            }

            .welcome-content {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        @media (max-width: 576px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }

            .news-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Scrollbar styling */
        .header::-webkit-scrollbar {
            width: 12px;
        }

        .header::-webkit-scrollbar-track {
            background: var(--bg-light);
        }

        .header::-webkit-scrollbar-thumb {
            background-color: var(--scrollbar-color);
            border-radius: 10px;
            border: 3px solid var(--bg-light);
        }

        .header::-webkit-scrollbar-thumb:hover {
            background-color: var(--tab-color);
        }

        /* New section for tourism */
        .tourism-section {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
        }

        .tourism-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
        }

        .tourism-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .tourism-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }

        .tourism-card img {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .tourism-card h3 {
            color: var(--primary-color);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .tourism-card h6 {
            color: var(--primary-color);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .tourism-card p {
            font-size: 14px;
            color: var(--text-dark);
        }

        /* Styles pour gérer le débordement des sous-menus */
        .submenu {
            display: none;
            list-style: none;
            padding: 0;
            margin: 0;
            position: absolute;
            left: 240px;
            top: 0;
            background-color: var(--text-light);
            border: 1px solid var(--border-color);
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .submenu li {
            padding: 10px 20px;
            white-space: normal;
        }

        .submenu li a {
            color: var(--text-dark);
            text-decoration: none;
            display: block;
        }

        .submenu li a:hover {
            background-color: var(--tab-hover-color);
        }

        .header .nav-link:hover .submenu {
            display: block;
        }

        @media (max-width: 768px) {
            .submenu {
                left: auto;
                width: 100%;
                word-wrap: break-word;
                overflow-wrap: break-word;
            }
        }

        /* styles.css */
        .carousel {
            position: relative;
            width: 400px;
            height: 200px;
            overflow: hidden;
            border: 2px solid #ccc;
            border-radius: 10px;
        }

        .carousel-image {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 4s ease-in-out;
            object-fit: cover;
        }

        .carousel-image.active {
            opacity: 1;
        }

        .tourism-card .codeqr{
            width: 225px;
        }

        /* Style for the PDF download section */
        .pdf-download {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }

        .pdf-download h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .pdf-download p {
            font-size: 14px;
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .pdf-download a {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            background-color: var(--primary-color);
            color: var(--text-light);
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .pdf-download a:hover {
            background-color: var(--secondary-color);
        }

        .split-layout {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .split-layout .carousel-section {
            flex: 1;
        }

        .split-layout .whatsapp-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .whatsapp-section img {
            width: 200px;
            height: auto;
            max-width: 300px;
            margin-bottom: 10px;
        }

        .whatsapp-section h3 {
            margin-bottom: 10px;
        }

        .whatsapp-section p {
            margin-bottom: 10px;
        }

        /* News section */
        .news-section {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .news-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }

        .news-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: green;
        }

        .news-description {
            font-size: 14px;
            color: var(--text-dark);
        }
        span .flash{
            /*background-color:pink;*/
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

        /* Nouveau style pour le conteneur du flash info et du marquee */
        .flash-info-container {
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            border: 2px solid #ff6b6b;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .flash-info-container h6 {
            margin: 0;
            color: #d63031;
            font-weight: bold;
        }

        .flash-info-container marquee {
            color: #000;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Side Navigation -->
    <div class="header">
        <div class="logo">
            <img src="image-carousel/gouvernement.jpg" alt="Logo" style="border-radius: 10px;">
            <div class="connect-text">MTL-CONNECT</div>
        </div>
        <a href="http://www.tourisme.gouv.ci" class="nav-link" target="_blank">
            <i class="bi bi-filter-square"></i>
            <span>SITE INSTITUTIONNEL</span>
        </a>
        <a href="http://mysublimecotedivoire.com" class="nav-link" target="_blank">
            <i class="bi bi-award-fill"></i>
            <span>MY SUBLIME</span>
        </a>
        <a href="http://sitd.tourisme.gouv.ci" class="nav-link" target="_blank">
            <i class="bi bi-database"></i>
            <span>SITD</span>
        </a>
        <a href="http://bit.ly/gecmintour" class="nav-link" target="_blank">
            <i class="bi bi-archive"></i>
            <span>GEC</span>
        </a>
        <a href="http://prodmtourgedapp01.eastus.cloudapp.azure.com/Documind/" class="nav-link" target="_blank">
            <i class="bi bi-journal-text"></i>
            <span>GED</span>
        </a>
        <a href="http://mail.gouv.ci/owa" class="nav-link" target="_blank">
            <i class="bi bi-chat-square-dots"></i>
            <span>E- GOUV</span>
        </a>
        <a href="repertoire.html" class="nav-link" target="_blank">
            <i class="bi bi-folder2"></i>
            <span>REPERTOIRE</span>
        </a>
        <a href="https://www.facebook.com/share/1XHM3ZCddN/" class="nav-link" target="_blank">
            <i class="bi bi-facebook"></i>
            <span>PAGE FACEBOOK</span>
        </a>
        <a href="https://whatsapp.com/channel/0029VareYNT5fM5gfavPZl0f" class="nav-link" target="_blank">
            <i class="bi bi-whatsapp"></i>
            <span>CHAINE WHATSAPP</span>
        </a>
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=didds@tourisme.gouv.ci&su=Nouveau%20message&body=" class="nav-link" target="_blank">
            <i class="bi bi-envelope-fill"></i>
            <span>CONTACTEZ-NOUS</span>
        </a>
        <a href="connexions.php" class="nav-link" target="_blank">
            <i class="bi bi-person-circle"></i>
            <span>MISE A JOUR</span>
        </a>
    </div>
    <div class="welcome-header">
        <h1>Bienvenue sur MTL-CONNECT</h1>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->

        <!-- Quick Access Grid -->
        <?php if (!empty($flashinfos)): ?>
    <div class="flash-info-container">
        <h6><span><font color="red"><span class="flash">FLASH-INFOS</span></font></span></h6>
        <h6>
            <marquee id="flashInfo" scrollamount="5">
                <font color="black"><b>
                    <?php
                    $flashinfoCount = count($flashinfos);
                    $i = 0;
                    foreach ($flashinfos as $flashinfo):
                        echo htmlspecialchars($flashinfo['flashinfo'], ENT_QUOTES, 'UTF-8');
                        if (++$i < $flashinfoCount) echo ' / ';
                    endforeach;
                    ?>
                </b></font>
            </marquee>
        </h6>
    </div>
    <br/>
<?php endif; ?>
        <center><h4 class="section-title">Accédez aux outils et ressources numériques du ministère du Tourisme et des Loisirs.</h4></center>
        <br/>
        <br/>
        <div class="cards-grid">
            <div class="card" onclick="navigateToUrl('http://www.tourisme.gouv.ci')">
                <div class="card-icon">
                    <i class="bi bi-globe"></i>
                </div>
                <h5 class="card-title">SITE INSTITUTIONNEL</h5>
                <br/>
                <font color="black"><span>Présente notre organisation, ses valeurs et ses missions.</span></font>
            </div>
            <div class="card" onclick="navigateToUrl('http://mysublimecotedivoire.com')">
                <div class="card-icon">
                    <i class="bi bi-award"></i>
                </div>
                <h5 class="card-title">MY SUBLIME</h5>
                <br/>
                <font color="black"><span>Site promotionnel et de valorisation du potentiel touristique et de loisirs</span></font>
            </div>
            <div class="card" onclick="navigateToUrl('http://sitd.tourisme.gouv.ci')">
                <div class="card-icon">
                    <i class="bi bi-database"></i>
                </div>
                <h5 class="card-title">SITD</h5>
                <br/>
                <font color="black"><span>Base de données digitale d'informations touristiques et des loisirs</span></font>
            </div>
            <div class="card" onclick="navigateToUrl('http://bit.ly/gecmintour')">
                <div class="card-icon">
                    <i class="bi bi-archive"></i>
                </div>
                <h5 class="card-title">GECMINTOUR</h5>
                <br/>
                <font color="black"><span>Gestion Électronique des Courriers</span></font>
            </div>
            <div class="card" onclick="navigateToUrl('http://prodmtourgedapp01.eastus.cloudapp.azure.com/Documind/')">
                <div class="card-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <h5 class="card-title">GED</h5>
                <br/>
                <font color="black"><span>Gestion Électronique des Documents</span></font>
            </div>
            <div class="card" onclick="navigateToUrl('http://mail.gouv.ci/owa')">
                <div class="card-icon">
                    <i class="bi bi-chat-square-dots"></i>
                </div>
                <h5 class="card-title">E-GOUV</h5>
                <br/>
                <font color="black"><span>Messagerie professionnelle</span></font>
            </div>
            <div class="card" onclick="navigateToUrl('https://reunion.mtol.ci/connexion.php')">
                <div class="card-icon">
                    <i class="bi bi-easel"></i>
                </div>
                <h5 class="card-title">REUNION MTL</h5>
                <br/>
                <font color="black"><span>Solution digitale de gestion des listes de présences</span></font>
            </div>
            <div class="card" onclick="navigateToUrl('https://hr.mtol.ci')">
                <div class="card-icon">
                    <i class="bi bi-house-door"></i>
                </div>
                <h5 class="card-title">CONGES MTL</h5>
                <br/>
                <font color="black"><span>Solution digitale de gestion des congés</span></font>
            </div>
        </div>

        <!-- New Section for Tourism -->
        <br/>
        <br/>
        <div class="split-layout">
            <div class="carousel-section">
                <div class="welcome-content">
                    <br/>
                    <h3><p style="color:green;">Laissez vous captiver par la decouverte de notre sublime pays. </p></h3>
                </div>
                <div class="carousel">
                    <img src="image-carousel/istockphoto-90994505-612x612.jpg" alt="Image 1" class="carousel-image">
                    <img src="image-carousel/istockphoto-96009903-612x612.jpg" alt="Image 2" class="carousel-image">
                    <img src="image-carousel/istockphoto-108161589-612x612.jpg" alt="Image 3" class="carousel-image">
                    <img src="image-carousel/istockphoto-172220612-612x612.jpg" alt="Image 4" class="carousel-image">
                    <img src="image-carousel/istockphoto-178979755-612x612.jpg" alt="Image 5" class="carousel-image">
                    <img src="image-carousel/istockphoto-469857802-612x612.jpg" alt="Image 6" class="carousel-image">
                    <img src="image-carousel/istockphoto-482455561-612x612.jpg" alt="Image 7" class="carousel-image">
                    <img src="image-carousel/istockphoto-491895841-612x612.jpg" alt="Image 8" class="carousel-image">
                    <img src="image-carousel/istockphoto-509468711-612x612 (1).jpg" alt="Image 9" class="carousel-image">
                    <img src="image-carousel/istockphoto-500144105-612x612.jpg" alt="Image 10" class="carousel-image">
                    <img src="image-carousel/istockphoto-541991162-612x612.jpg" alt="Image 11" class="carousel-image">
                    <img src="image-carousel/istockphoto-650070598-612x612.jpg" alt="Image 12" class="carousel-image">
                    <img src="image-carousel/istockphoto-691479400-612x612.jpg" alt="Image 13" class="carousel-image">
                    <img src="image-carousel/istockphoto-902945382-612x612.jpg" alt="Image 14" class="carousel-image">
                    <img src="image-carousel/istockphoto-1245982230-612x612.jpg" alt="Image 15" class="carousel-image">
                    <img src="image-carousel/istockphoto-1245983035-612x612.jpg" alt="Image 16" class="carousel-image">
                    <img src="image-carousel/istockphoto-1272810801-612x612.jpg" alt="Image 17" class="carousel-image">
                    <img src="image-carousel/istockphoto-1272875854-612x612.jpg" alt="Image 18" class="carousel-image">
                    <img src="image-carousel/istockphoto-1321158125-612x612.jpg" alt="Image 19" class="carousel-image">
                    <img src="image-carousel/istockphoto-1321203546-612x612.jpg" alt="Image 20" class="carousel-image">
                    <img src="image-carousel/istockphoto-1321340676-612x612.jpg" alt="Image 21" class="carousel-image">
                    <img src="image-carousel/istockphoto-1323330687-612x612.jpg" alt="Image 22" class="carousel-image">
                    <img src="image-carousel/istockphoto-1323375786-612x612.jpg" alt="Image 23" class="carousel-image">
                    <img src="image-carousel/istockphoto-1324249800-612x612.jpg" alt="Image 24" class="carousel-image">
                    <img src="image-carousel/istockphoto-1325256754-612x612.jpg" alt="Image 25" class="carousel-image">
                    <img src="image-carousel/istockphoto-1325449005-612x612.jpg" alt="Image 26" class="carousel-image">
                    <img src="image-carousel/istockphoto-1326302083-612x612.jpg" alt="Image 27" class="carousel-image">
                    <img src="image-carousel/istockphoto-1326827920-612x612.jpg" alt="Image 28" class="carousel-image">
                    <img src="image-carousel/istockphoto-1350493838-612x612.jpg" alt="Image 29" class="carousel-image">
                    <img src="image-carousel/istockphoto-1388397087-612x612.jpg" alt="Image 30" class="carousel-image">
                    <img src="image-carousel/istockphoto-1427012973-612x612.jpg" alt="Image 31" class="carousel-image">
                    <img src="image-carousel/istockphoto-1471457261-612x612.jpg" alt="Image 32" class="carousel-image">
                    <img src="image-carousel/istockphoto-1478784405-612x612.jpg" alt="Image 33" class="carousel-image">
                    <img src="image-carousel/istockphoto-1482206168-612x612.jpg" alt="Image 34" class="carousel-image">
                    <img src="image-carousel/istockphoto-1713525496-612x612.jpg" alt="Image 35" class="carousel-image">
                    <img src="image-carousel/istockphoto-1774779430-640x640.jpg" alt="Image 36" class="carousel-image">
                    <img src="image-carousel/istockphoto-2148367003-612x612.jpg" alt="Image 37" class="carousel-image">
                    <img src="image-carousel/istockphoto-2148367005-612x612.jpg" alt="Image 38" class="carousel-image">
                    <img src="image-carousel/istockphoto-2148367018-612x612.jpg" alt="Image 39" class="carousel-image">
                    <img src="image-carousel/istockphoto-2148367025-612x612.jpg" alt="Image 40" class="carousel-image">
                    <img src="image-carousel/istockphoto-2159050193-640x640.jpg" alt="Image 41" class="carousel-image">
                    <img src="image-carousel/istockphoto-2164471920-612x612.jpg" alt="Image 42" class="carousel-image">
                    <img src="image-carousel/istockphoto-2167527219-612x612.jpg" alt="Image 43" class="carousel-image">
                    <img src="image-carousel/450793702_1014982530633001_1981020136753909987_n.jpg" alt="Image 44" class="carousel-image">
                    <img src="image-carousel/images.jpeg" alt="Image 45" class="carousel-image">
                    <img src="image-carousel/istockphoto-1324249800-612x612.jpg" alt="Image 46" class="carousel-image">
                    <img src="image-carousel/istockphoto-996286304-612x612.jpg" alt="Image 47" class="carousel-image">
                    <img src="image-carousel/istockphoto-1869806175-612x612.jpg" alt="Image 48" class="carousel-image">
                    <img src="image-carousel/istockphoto-646369274-612x612.jpg" alt="Image 49" class="carousel-image">
                    <img src="image-carousel/pont-de-lianes.jpg" alt="Image 50" class="carousel-image">
                </div>
            </div>
            <div class="whatsapp-section">
                <img src="image-carousel/chaine whatsapp.jpg" class="codeqr">
                <h3>Scannez pour vous connecter</h3>
                <center> <p>Immergez-vous dans une expérience professionnelle via notre canal de diffusion d'informations!!</p></center>
            </div>
        </div>
        <br/>
        <!-- New Cards for News -->
        <br/>
        <br/>
        <h2>Restez informé des actualités du ministère</h2>
        <br/>
        <div class="news-section">
            <div class="news-section">
                <div class="news-grid">
                    <div class="tourism-card" onclick="navigateToUrl('https://www.tourisme.gouv.ci/accueil/actualites/cooperation-touristique-vers-un-partenariat-gagnant-gagnant-ivoiro-thailandais/158')">
			

                        <img src="info/1.jpeg" alt="Actualité 1">
                        <h6>Coopération touristique : Vers un partenariat gagnant-gagnant ivoiro-thaïlandais</h6>
                    </div>
                    <div class="tourism-card" onclick="navigateToUrl('https://www.tourisme.gouv.ci/accueil/actualites/-1/157')">
                        <img src="info/2.png" alt="Actualité 2">
                        <h6>𝐏𝐍𝐃 𝟐𝟎𝟐𝟔-𝟐𝟎𝟑𝟎 : 𝐔𝐧𝐞 𝐫𝐞́𝐮𝐧𝐢𝐨𝐧 𝐜𝐥𝐞́ 𝐩𝐨𝐮𝐫 𝐥𝐞 𝐭𝐨𝐮𝐫𝐢𝐬𝐦𝐞 𝐞𝐭 𝐥𝐞𝐬 𝐥𝐨𝐢𝐬𝐢𝐫𝐬</h6>
                    </div>
                    <div class="tourism-card" onclick="navigateToUrl('https://www.tourisme.gouv.ci/accueil/actualites/etablissements-de-tourisme-et-de-loisirs-loperation-de-fermeture-des-hors-la-loi-a-debute/156')">
                        <img src="info/3.png" alt="Actualité 3">
                        <h6>Etablissements de Tourisme et de Loisirs: L’opération de fermeture des hors-la-loi a débuté !</h6>
                    </div>
                </div>
            </div>
            <div class="news-grid">
                <?php foreach ($evenements as $evenement): ?>
                    <div class="tourism-card" onclick="navigateToUrl('<?php echo htmlspecialchars($evenement['lien']); ?>')">
                        <img src="<?php echo htmlspecialchars($evenement['images']); ?>" alt="<?php echo htmlspecialchars($evenement['titre']); ?>">
                        <h6><?php echo htmlspecialchars($evenement['titre']); ?></h6>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- PDF Download Section -->
        <br/>
        <br/>
        <div class="pdf-download">
            <p>Voici les documents PDF à télécharger :</p>
            <a href="listes-des-pieces-autorisations-colonies.pdf" download>Télécharger le PDF des pièces pour les autorisations de colonies</a>
            <a href="code-tourisme.pdf" download>Télécharger le PDF du Code du Tourisme</a>
            <a href="loi-n-2014-139-du-24-mars-2014-6462239bb22b4836562004.pdf" download>Télécharger le PDF de la loi-n-2014-139-du-24-mars-2014 PORTANT CODE DU TOURISME</a>
        </div>
    </div>
    <br/>
    <br/>
    <br/>
    <!-- Footer -->
    <footer>
        &copy; 2023 CONNECT-MTL. Tous droits réservés. Pour tout besoin d'assistance veuillez nous contacter didds@tourisme.gouv.ci ou appelez au : 27-20-27-11-21
        <br/>
        <ul>
            <li><a href="politique_de_confidentialite.php">Politique de confidentialité</a></li>
            <li><a href="condition.php">Conditions d'utilisation</a></li>
        </ul>
    </footer>

    <script>
        function navigateToUrl(url) {
            window.open(url, '_blank');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const repertoireLink = document.querySelector('.repertoire-link');
            const submenu = repertoireLink.querySelector('.submenu');

            repertoireLink.addEventListener('click', function(event) {
                event.preventDefault();
                submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', function(event) {
                if (!repertoireLink.contains(event.target)) {
                    submenu.style.display = 'none';
                }
            });
        });
    </script>

    <script>
        // script.js
        document.addEventListener("DOMContentLoaded", function() {
            const images = document.querySelectorAll('.carousel-image');
            let currentIndex = 0;

            function showNextImage() {
                images[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % images.length;
                images[currentIndex].classList.add('active');
            }

            setInterval(showNextImage, 6000); // Change l'image toutes les 6 secondes
            images[currentIndex].classList.add('active'); // Affiche la première image au chargement
        });
    </script>

    <script>
        // Ajoutez cet événement pour contrôler le marquee
        document.getElementById('flashInfo').addEventListener('mouseover', function() {
            this.stop();
        });

        document.getElementById('flashInfo').addEventListener('mouseout', function() {
            this.start();
        });
    </script>
</body>
</html>
