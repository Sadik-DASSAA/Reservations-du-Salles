<?php
session_start();

// Vérification si l'administrateur est connecté
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginAdmin.php");
    exit;
}

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: loginAdmin.php");
    exit;
}

// Gestion de l'ajout de salles
try {
    $connection = new PDO('mysql:host=localhost;dbname=projreservation;', "root", "");
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['save'])) {
        $nomSalle = trim($_POST['Nom']);
        $capaciteSalle = intval($_POST['Capacité']);

        // Validation des champs
        if (empty($nomSalle) || $capaciteSalle <= 0) {
            echo "<script>alert('Veuillez remplir tous les champs correctement.');</script>";
        } else {
            // Ajout de la salle dans la base de données
            $query = $connection->prepare("INSERT INTO salle (nom_salle, capacité, disponibilités) VALUES (:nom_salle, :capacite, 'Disponible')");
            $query->execute([
                ':nom_salle' => $nomSalle,
                ':capacite' => $capaciteSalle,
            ]);
            echo "<script>alert('Salle ajoutée avec succès !');</script>";
        }
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Salles</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f3f3f3;
            padding: 10px;
            border-bottom: 2px solid #ddd;
        }

        nav a {
            color: black;
            text-decoration: none;
            margin: 0 15px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        form {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px;
        }

        input {
            margin: 10px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #45a049;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        td a {
            text-decoration: none;
            color: red;
        }
    </style>
</head>

<body>
    <nav>
        <div>
            <a href="acceuilAdmin.php">Accueil</a>
            <a href="salle.php" style="font-weight: bold;">Salles</a>
            <a href="planingAdmin.php">Planing</a>
        </div>
        <a href="?logout=true">Déconnexion</a>
    </nav>

    <!-- Formulaire d'ajout de salle -->
    <form method="POST">
        <input type="text" name="Nom" placeholder="Nom de la salle" required>
        <input type="number" name="Capacité" placeholder="Capacité de la salle" required>
        <button class="btn" type="submit" name="save">Ajouter</button>
    </form>

    <!-- Affichage des salles -->
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Capacité</th>
            <th>Disponibilité</th>
            <th>Actions</th>
        </tr>
        <?php
        try {
            $query = $connection->prepare("SELECT * FROM salle");
            $query->execute();
            $salles = $query->fetchAll();

            foreach ($salles as $salle) {
                echo "<tr>
                    <td>{$salle['id']}</td>
                    <td>{$salle['nom_salle']}</td>
                    <td>{$salle['capacité']}</td>
                    <td>{$salle['disponibilités']}</td>
                    <td>
                        <a href='supp.php?id={$salle['id']}'>Supprimer</a> |
                        <a href='edt.php?id={$salle['id']}'>Modifier</a>
                    </td>
                </tr>";
            }
        } catch (PDOException $e) {
            echo "<tr><td colspan='5'>Erreur : " . $e->getMessage() . "</td></tr>";
        }
        ?>
    </table>
</body>

</html>
