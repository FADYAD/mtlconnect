<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des administrateurs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(to right, rgb(203, 116, 17), #2575fc);
            color: white;
            padding: 1em;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 1000;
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

        .content {
            margin-top: 150px; /* Ajustez cette valeur en fonction de la hauteur de votre header */
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .search-sort-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 75%;
            margin-bottom: 20px;
        }

        .search-sort-bar input[type="text"] {
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 300px;
        }

        .search-sort-bar select {
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        table {
            width: 75%;
            border-collapse: collapse; /* Ajoutez cette ligne pour que les bordures se touchent */
            border: 1px solid black; /* Couleur de la bordure du tableau */
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid black; /* Couleur des bordures des cellules */
        }

        th {
            background-color: rgba(183, 179, 179, 0.5); /* Couleur de fond des en-têtes */
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .actions button {
            background-color: transparent;
            border: none;
            cursor: pointer;
        }

        .actions button.edit {
            color: #4CAF50;
        }

        .actions button.delete {
            color: #f44336;
        }
    </style>
</head>
<body>

<header>
<div class="profile">
            <i class="bi bi-person-circle profile-icon"></i>
            <span id="user-name"><?php echo isset($_SESSION['nomprsup']) ? $_SESSION['nomprsup'] : 'Nom'; ?></span>
        </div>
    <h2>Liste des administrateurs</h2>
    <div class="nav-links">
         <a href="mise_a_jour_super.php">Accueil</a>
            <a href="admin.php">Ajouter un admin</a>
            <a href="liste_admins.php">Liste des admins</a>
             <a href="liste_mise_a_jour.php">Mise a jour</a>
            <a href="statistiques.php">statistiques</a>
            <a href="deconnexion.php">Déconnexion</a>
    </div>
</header>
<br/>
<br/>
<br/>
<div class="content">
    <div class="search-sort-bar">
        <input type="text" id="searchInput" placeholder="Rechercher..." onkeyup="filterTable()">
        <select id="sortSelect" onchange="sortTable()">
            <option value="">Trier par</option>
            <option value="az">Nom (A-Z)</option>
            <option value="za">Nom (Z-A)</option>
        </select>
    </div>
    <table>
        <tr>
            <th>Nom et Prenom(s)</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Actions</th>
        </tr>
        <?php
try {
    $db = new PDO('mysql:host="95.216.77.109";dbname=mtolci_banks', 'mtolci_user1', '15012844Da@');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->query("SELECT * FROM administrateur ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr id='admin-" . $row['idadmin'] . "'>";
        echo "<td>" . htmlspecialchars($row['nompradmin']) . "</td>";
        echo "<td>" . htmlspecialchars($row['emailadm']) . "</td>";
        echo "<td>" . htmlspecialchars($row['contactadmin']) . "</td>";
        echo "<td class='actions'>";
        echo "<button class='edit' onclick='editAdmin(" . $row['idadmin'] . ")'><i class='bi bi-pencil-square'></i></button>";
        echo "<button class='delete' onclick='deleteAdmin(" . $row['idadmin'] . ")'><i class='bi bi-trash'></i></button>";
        echo "</td>";
        echo "</tr>";
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>

    </table>
</div>

<script>

    function deleteAdmin(id) {
        // Ajoutez ici le code pour supprimer l'administrateur
        if (confirm('Êtes-vous sûr de vouloir supprimer cet administrateur?')) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'delete_admin.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    if (xhr.responseText == 'success') {
                        document.getElementById('admin-' + id).remove();
                    } else {
                        alert('Erreur lors de la suppression de l\'administrateur.');
                    }
                }
            };
            xhr.send('id=' + id);
        }
    }

    function filterTable() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.querySelector("table");
        tr = table.getElementsByTagName("tr");

        for (i = 1; i < tr.length; i++) {
            tr[i].style.display = "none";
            td = tr[i].getElementsByTagName("td");
            for (var j = 0; j < td.length; j++) {
                if (td[j]) {
                    txtValue = td[j].textContent || td[j].innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                        break;
                    }
                }
            }
        }
    }

    function sortTable() {
        var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
        table = document.querySelector("table");
        switching = true;
        dir = "asc";

        var select = document.getElementById("sortSelect");
        var sortType = select.value;

        while (switching) {
            switching = false;
            rows = table.rows;
            for (i = 1; i < (rows.length - 1); i++) {
                shouldSwitch = false;
                x = rows[i].getElementsByTagName("TD")[0];
                y = rows[i + 1].getElementsByTagName("TD")[0];
                if (dir == "asc") {
                    if (sortType == "az" && x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
                        shouldSwitch = true;
                        break;
                    } else if (sortType == "za" && x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
                        shouldSwitch = true;
                        break;
                    }
                }
            }
            if (shouldSwitch) {
                rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                switching = true;
                switchcount++;
            } else {
                if (switchcount == 0 && dir == "asc") {
                    dir = "desc";
                    switching = true;
                }
            }
        }
    }

    function editAdmin(id) {
    window.location.href = 'edit_admin.php?id=' + id;
}

</script>

</body>
</html>
