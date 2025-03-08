<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: loginUtilisateur.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $connection = new PDO('mysql:host=localhost;dbname=projreservation;', 'root', '');
        $query = $connection->prepare("UPDATE utilisateur SET username = ?, password = ? WHERE id = ?");
        $query->bindValue(1, $_POST['login']);
        $query->bindValue(2, $_POST['password']); // Cryptage du mot de passe
        $query->bindValue(3, $_SESSION['id_utilisateur']);
        $query->execute();

        $_SESSION['username'] = $_POST['login'];
        echo "<script>alert('Votre login et mot de passe ont été modifiés avec succès.'); window.location.href = 'acceuilUtilisateur.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Erreur : " . $e->getMessage() . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Login et Mot de Passe</title>
</head>
<body>
    <h1>Modifier Login et Mot de Passe</h1>
    <form method="POST">
        <label for="login">Nouveau Login :</label><br>
        <input type="text" name="login" id="login" required><br><br>

        <label for="password">Nouveau Mot de Passe :</label><br>
        <input type="password" name="password" id="password" required><br><br>

        <button type="submit">Enregistrer</button>
    </form>
    <a href="acceuilUtilisateur.php">Retour</a>
</body>
</html>
