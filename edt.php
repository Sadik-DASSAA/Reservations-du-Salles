<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une salle</title>
    <style>
        form {
            margin: 20px;
        }
        input, button {
            margin: 5px 0;
            padding: 5px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <?php
    try {
        // Connexion à la base de données
        $connection = new PDO("mysql:host=localhost;dbname=projreservation;", "root", "");
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Vérification si un ID est passé en paramètre
        if (isset($_GET['id'])) {
            $query = $connection->prepare("SELECT * FROM salle WHERE id = ?");
            $query->execute([$_GET['id']]);
            $salle = $query->fetch(PDO::FETCH_ASSOC);

            if (!$salle) {
                echo "<p>Salle introuvable !</p>";
                exit;
            }
        }

        // Gestion de la mise à jour lorsque le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
            $nom = htmlspecialchars($_POST['Nom']);
            $capacite = intval($_POST['Capacité']);
            $id = intval($_POST['id']);

            $updateQuery = $connection->prepare("UPDATE salle SET nom_salle = ?, capacité = ? WHERE id = ?");
            $updateQuery->execute([$nom, $capacite, $id]);

            echo "<script>alert('Salle mise à jour avec succès!');</script>";
            echo "<script>window.location.href = 'salle.php';</script>";
        }
    } catch (Exception $e) {
        echo "<p>Erreur : " . $e->getMessage() . "</p>";
    }
    ?>
    <form method="POST">
        <!-- Champ caché pour l'ID de la salle -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($salle['id']); ?>">

        <label for="Nom">Nom :</label>
        <input type="text" id="Nom" name="Nom" value="<?= htmlspecialchars($salle['nom_salle']); ?>" required><br>

        <label for="Capacité">Capacité :</label>
        <input type="number" id="Capacité" name="Capacité" value="<?= htmlspecialchars($salle['capacité']); ?>" required><br>

        <button type="submit" name="update">Mettre à jour</button>
        <button type="button" onclick="window.location.href='salle.php'">Annuler</button>
    </form>
</body>
</html>
