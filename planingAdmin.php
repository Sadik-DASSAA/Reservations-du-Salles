<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginAdmin.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: loginAdmin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        a {
            color: black;
            text-decoration: none;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 2px solid black;
            width: 100%;
            height: 40px;
        }

        span {
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .menu {
            width: 55%;
        }

        td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 50px;
        }

        form {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px;
        }

        input {
            margin: 10px;
            padding: 5px;
            font-size: 16px;
            border-radius: 5px;
            outline: none;
            border: 1px solid #ccc;
            transition: border-color 0.3s ease-in-out;
        }

        .btn {
            margin: 10px;
            padding: 7px 10px;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
            outline: none;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        #toggleButton {
            font-size: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: none;
            border: none;
        }

        .admin-options {
            border: 2px solid black;
            display: flex;
            flex-direction: column;
            height: 100px;
            border: 2px solid black;
            margin-bottom: 50px;
        }
    </style>
</head>

<body>
    <nav>
        <span class="menu">
            <a href="acceuilAdmin.php">Accueil</a>
            <a href="salle.php">Salles</a>
            <a style="text-decoration: underline;" href="planingAdmin.php">Planing</a>
        </span>
        <div style="float:right;" class="nav">
            <article style="float:right;">
                <button id="toggleButton"><ion-icon name="reorder-three-outline"></ion-icon></button>
            </article>
        </div>
    </nav>
    <div style="float:right;" class="nav1">
        <span class="admin-options" style="display:none">
            <a style="margin:0px;border: 1px solid black; width:100%; height:100%; display:flex;align-items:center;justify-content:center;" href="update_admin.php">Changer le login et le mot de passe</a>
            <a style="margin:0px;border: 1px solid black; width:100%; height:100%;display:flex;align-items:center;justify-content:center;" href="logout.php">Déconnexion</a>
            <button id="fermer" style="margin:0px;border:1px solid black;background:none; width:100%; height:100%;display:flex;align-items:center;justify-content:center;" onclick="afficher()">X</button>
        </span>

    </div>
    <script>
        // Sélectionner le bouton et l'élément <span>
        const toggleButton = document.getElementById('toggleButton');
        const fermeButton = document.getElementById('fermer');
        const adminOptions = document.querySelector('.admin-options');

        // Ajouter un événement au clic sur le bouton
        toggleButton.addEventListener('click', () => {
            // Alterner la visibilité de l'élément <span>
            if (adminOptions.style.display === 'none') {
                adminOptions.style.display = 'flex';
                toggleButton.style.display = 'none';
                fermeButton.style.display = 'block';
            } else {
                adminOptions.style.display = 'none';
                fermeButton.style.display = 'flex';
            }
        });

        function afficher() {
            const toggleButton = document.getElementById('toggleButton');
            const fermeButton = document.getElementById('fermer');
            const adminOptions = document.querySelector('.admin-options');
            adminOptions.style.display = 'none';
            toggleButton.style.display = 'block';
            fermeButton.style.display = 'none';
        }
    </script>
    <table border="2">
        <tr>
            <th>Id</th>
            <th>Date de debut</th>
            <th>Date de fin</th>
            <th>Conflit</th>
            <th>Id Salle</th>
            <th>Id Utilisateur</th>
        </tr>
        <?php
        try {
            $connection = new PDO('mysql:host=localhost;dbname=projreservation;', "root", "");
            $query = $connection->prepare("SELECT * FROM reservation");
            $query->execute();
            $reservation = $query->fetchAll();
            foreach ($reservation as $r) {
                echo '<tr><td>', $r['id'], '</td> <td>', $r['date_debut'], '</td> <td>', $r['date_fin'], '</td> <td>', $r['conflit'], '</td><td>', $r['id_salle'], '</td> <td>', $r['id_utilisateur'], '</td> </tr>';
            }
        } catch (Exception $e) {
            echo $e->getMessage();
        }
        ?>
    </table>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>