<?php
try {
    $connection = new PDO('mysql:host=localhost;dbname=projreservation;', "root", "");
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Supprimer les réservations expirées
    $deleteQuery = $connection->prepare("DELETE FROM reservation WHERE date_fin < NOW()");
    $deleteQuery->execute();

    echo "Réservations expirées supprimées avec succès.";
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
