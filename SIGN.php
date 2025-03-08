<?php
try {
    if (isset($_POST['save'])) {
        // Connexion à la base de données
        $connection = new PDO('mysql:host=localhost;dbname=projreservation;', "root", "");

        // Préparation de la requête pour insérer les données dans la table 'personne'
        $query = $connection->prepare("INSERT INTO personne (nom, prenom, adresse, email, date_naissance, telephone, mdp_utilisateur) VALUES (?, ?, ?, ?, ?, ?, ?)");

        // Liaison des valeurs des champs du formulaire à la requête SQL
        $query->bindValue(1, $_POST['nom']);
        $query->bindValue(2, $_POST['prenom']);
        $query->bindValue(3, $_POST['adresse']);
        $query->bindValue(4, $_POST['email']);
        $query->bindValue(5, $_POST['date_naissance']);
        $query->bindValue(6, $_POST['telephone']);
        $query->bindValue(7, $_POST['mdp_utilisateur']);

        // Exécution de la requête
        $query->execute();
        echo "<script>alert('Registration réussie!')</script>";
    }
} catch (Exception $th) {
    echo "<script>alert('Error: " . $th->getMessage() . "');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Style général pour la page de SIGN.php */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: black;
            color: white;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        /* Image de fond */
        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRitF_YbVNR0ZRyUQ0KLxgPInknMuaDhW9WPw&s') no-repeat center center fixed;
            background-size: cover;
            z-index: -1;
        }

        /* Style pour la barre de navigation */
        nav {
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 10px 20px;
            background-color: rgba(0, 0, 0, 0.7);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            position: fixed;
            top: 0;
            z-index: 1000; /* S'assurer que la barre est toujours au-dessus */
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 1rem;
            padding: 5px 10px;
            border-radius: 5px;
        }

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        /* Style pour le conteneur du formulaire */
        .form-container {
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Garder l'alignement en haut de la page */
            height: 100vh; /* Prend toute la hauteur de la fenêtre */
            margin-top: 80px; /* Espacement entre la barre de navigation et le formulaire */
        }

        /* Style du formulaire */
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            width: 500px; /* Largeur du formulaire à 50% */
            background-color: rgba(0, 0, 0, 0.7); /* Fond semi-transparent */
            border-radius: 10px;
            padding: 70px;
            box-shadow: 0 0 20px 5px rgba(255, 255, 255, 0.2); /* Ombre légère */
        }

        form h1 {
            font-size: 2rem;
            color: white;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        form input, form button {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid white;
            border-radius: 5px;
            background-color: transparent;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        form input::placeholder {
            color: rgba(255, 255, 255, 0.7); /* Placeholder en blanc transparent */
        }

        form input:focus {
            border-color: #00d4ff;
            box-shadow: 0 0 5px #00d4ff;
        }

        form button {
            background-color: #00d4ff;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        form button:hover {
            background-color: #007aa3;
            box-shadow: 0 0 10px #007aa3;
        }
    </style>
</head>
<body>

    <!-- Barre de navigation -->
    <nav>
        <span class="menu">
            <a href="index.php">Acceuil</a>
        </span>
        <span class="sig">
            <a href="choise.php">LOGIN</a>
            <a href="SIGN.php">SIGN UP</a>
        </span>
    </nav>

    <!-- Image de fond -->
    <div class="background"></div>

    <!-- Conteneur du formulaire pour centrer -->
    <div class="form-container">
        <!-- Formulaire d'inscription -->
        <form method="POST">
            <h1>SIGN UP</h1>
            <input type="text" name="nom" placeholder="Entrer votre nom" required>
            <input type="text" name="prenom" placeholder="Entrer votre prénom" required>
            <input type="text" name="adresse" placeholder="Entrer votre adresse" required>
            <input type="email" name="email" placeholder="Entrer votre email" required>
            <input type="date" name="date_naissance" required>
            <input type="tel" name="telephone" placeholder="Entrer votre numéro de téléphone" required>
            <input type="password" name="mdp_utilisateur" placeholder="Entrer votre mot de passe" required>
            <input type="password" name="mdp_confirmation" placeholder="Confirmer votre mot de passe" required>
            <button name="save" type="submit">Envoyer</button>
        </form>
    </div>

</body>
</html>
