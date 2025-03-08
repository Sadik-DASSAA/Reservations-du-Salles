<?php
try {
    $connection = new PDO("mysql:host=localhost;dbname=projreservation;", "root", "");
    $query = $connection->prepare("DELETE  FROM salle WHERE id=?");
    $query->bindValue(1,$_REQUEST['id']);
    $query->execute();
    echo 'salle supprimer avec succes';
} catch (exception $e) {
    echo $e->getMessage();
}
header("location:salle.php");

?>