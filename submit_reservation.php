<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: loginUtilisateur.php");
    exit;
}

try {
    $connection = new PDO('mysql:host=localhost;dbname=projreservation;', "root", "");
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les données du formulaire
    $idUtilisateur = $_SESSION['id_utilisateur'];
    $idSalle = filter_input(INPUT_POST, 'id_salle', FILTER_VALIDATE_INT);
    $dateDebut = filter_input(INPUT_POST, 'date_debut', FILTER_SANITIZE_STRING);
    $dateFin = filter_input(INPUT_POST, 'date_fin', FILTER_SANITIZE_STRING);

    // Vérification des données
    if (!$idSalle || !$dateDebut || !$dateFin) {
        throw new Exception("Données invalides.");
    }

    // Vérifier que la salle n'est pas déjà réservée pour la période donnée
    $checkQuery = $connection->prepare("
        SELECT COUNT(*) AS total
        FROM reservation
        WHERE id_salle = :id_salle
          AND (
              (date_debut <= :date_fin AND date_fin >= :date_debut)
          )
    ");
    $checkQuery->execute([
        ':id_salle' => $idSalle,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
    ]);
    $result = $checkQuery->fetch(PDO::FETCH_ASSOC);

    if ($result['total'] > 0) {
        throw new Exception("La salle est déjà réservée pour cette période.");
    }

    // Insérer la réservation
    $insertQuery = $connection->prepare("
        INSERT INTO reservation (id_utilisateur, id_salle, date_debut, date_fin)
        VALUES (:id_utilisateur, :id_salle, :date_debut, :date_fin)
    ");
    $insertQuery->execute([
        ':id_utilisateur' => $idUtilisateur,
        ':id_salle' => $idSalle,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
    ]);

    echo "Réservation effectuée avec succès.";
    header("Location: reservation.php");
    exit;
} catch (Exception $e) {
    echo "<p>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
