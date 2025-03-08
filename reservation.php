<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: loginUtilisateur.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: loginUtilisateur.php");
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
        }

        form {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px;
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

        .salle-disponible {
            background-color: lightgreen;
            color: black;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
        }

        .salle-reservee {
            background-color: red;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
        }



        div {
            flex-direction: column;
            width: 30%;
            height: 170px;
        }

        section {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 90%;
            margin-inline: auto;
        }
        .nav{
            display: block;
            border: none;
            width: auto;
            height: auto;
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
    </style>
</head>

<body>
    <nav>
        <span class="menu">
            <a href="acceuilUtilisateur.php">Accueil</a>
            <a style="text-decoration: underline;" href="reservation.php">Reservation</a>
            <a  href="planing.php">Planing</a>
        </span>
        <div style="float:right;" class="nav">
            <article style="float:right;">
                <button id="toggleButton"><ion-icon name="reorder-three-outline"></ion-icon></button>
            </article>
        </div>
    </nav>
    <div style="float:right;" class="nav1">
        <span class="admin-options" style="display:none">
            <a style="margin:0px;border: 1px solid black; width:100%; height:100%; display:flex;align-items:center;justify-content:center;" href="update_utilisateur.php">Changer le login et le mot de passe</a>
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
<?php
try {
    $connection = new PDO('mysql:host=localhost;dbname=projreservation;', "root", "");
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Supprimer les réservations expirées
    $deleteQuery = $connection->prepare("DELETE FROM reservation WHERE date_fin < NOW()");
    $deleteQuery->execute();

    // Charger les salles et leurs réservations
    $query = $connection->prepare("
        SELECT salle.id AS salle_id, salle.nom_salle, reservation.date_debut, reservation.date_fin
        FROM salle
        LEFT JOIN reservation ON salle.id = reservation.id_salle
        ORDER BY salle.nom_salle
    ");
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_ASSOC);

    // Affichage des salles
    echo '<section>';
    foreach ($results as $row) {
        $estReservee = isset($row['date_debut']) && !empty($row['date_debut']);
        $classe = $estReservee ? "salle-reservee" : "salle-disponible";

        echo '<div class="' . $classe . '">';
        echo '<h4>' . htmlspecialchars($row['nom_salle']) . '</h4>';
        if ($estReservee) {
            echo '<p>Réservé du ' . htmlspecialchars($row['date_debut']) . ' au ' . htmlspecialchars($row['date_fin']) . '</p>';
        } else {
            echo '<p>Disponible</p>';
        }

        if (!$estReservee) {
            echo '<a href="form_reservation.php?salle_id=' . htmlspecialchars($row['salle_id']) . '">Réserver</a>';
        }
        echo '</div>';
    }
    echo '</section>';
} catch (Exception $e) {
    echo "<p>Erreur : " . $e->getMessage() . "</p>";
}
?>

    <!-- Formulaire dynamique de réservation -->
    <div id="reservationForm" style="display:none;">
        <form method="POST" action="submit_reservation.php">
            <h3>Réservez la salle</h3>
            Date de début : <input type="date" name="date_debut" required><br>
            Date de fin : <input type="date" name="date_fin" required><br>
            <input type="hidden" name="id_salle" id="id_salle">
            <input type="hidden" name="id_utilisateur" value="<?php echo $idUtilisateur; ?>"> <!-- ID utilisateur hardcodé, remplacez par le vrai ID utilisateur en cas de connexion -->
            <button type="submit">Réserver</button>
        </form>
    </div>

    <script>
        function showReservationForm(id) {
            document.getElementById('reservationForm').style.display = 'block';
            document.getElementById('id_salle').value = id; // Passer l'ID de la salle dans le formulaire
        }
    </script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>