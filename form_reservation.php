<?php
if (!isset($_GET['salle_id'])) {
    die("ID de la salle manquant.");
}

$salle_id = intval($_GET['salle_id']); // Récupérer l'ID de la salle depuis l'URL
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver une salle</title>
</head>
<body>
    <h1>Réserver la salle #<?php echo $salle_id; ?></h1>
    <form action="submit_reservation.php" method="POST">
    <label for="date_debut">Date de début :</label>
    <input type="datetime-local" id="date_debut" name="date_debut" required>

    <label for="date_fin">Date de fin :</label>
    <input type="datetime-local" id="date_fin" name="date_fin" required>

    <input type="hidden" name="id_salle" value="<?php echo htmlspecialchars($_GET['salle_id']); ?>">
    <input type="hidden" name="id_utilisateur" value="<?php echo htmlspecialchars($id_utilisateur); ?>">


    <button type="submit">Réserver</button>
    
</form>

</body>
</html>
