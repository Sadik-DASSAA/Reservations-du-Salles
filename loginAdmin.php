<?php
session_start();

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Connexion à la base de données
        $connection = new PDO('mysql:host=localhost;dbname=projreservation;', 'root', '');
        $query = $connection->prepare("SELECT * FROM admin WHERE login = ?");
        $query->bindValue(1, $_POST['login']);
        $query->execute();
        $user = $query->fetch(PDO::FETCH_ASSOC);

        // Débogage : afficher l'utilisateur récupéré
        // echo "<script>console.log('Utilisateur récupéré : " . json_encode($user) . "');</script>";

        // Si l'utilisateur est trouvé
        if ($user) {
            // Comparaison du mot de passe
            if ($_POST['password'] === $user['mdp_admin']) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_login'] = $user['login'];
                header("Location: salle.php");
                exit;
            } else {
                echo "<script>alert('Mot de passe incorrect');</script>";
            }
        } else {
            echo "<script>alert('Login incorrect');</script>";
        }

    } catch (Exception $e) {
        echo $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin</title>
    <style>
        /* Style général pour la page de connexion Admin */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRitF_YbVNR0ZRyUQ0KLxgPInknMuaDhW9WPw&s') no-repeat center center fixed;
            background-size: cover; /* L'image couvre toute la page */
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        /* Style pour le formulaire Admin */
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            background-color: rgba(0, 0, 0, 0.7); /* Fond semi-transparent */
            padding: 30px;
            border-radius: 10px; /* Coins arrondis */
            width: 300px;
            box-shadow: 0px 0px 20px 5px rgba(255, 255, 255, 0.2); /* Ombre légère */
        }

        /* Style du titre du formulaire */
        form h1 {
            font-size: 1.8rem;
            color: white;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: center; /* Centrer le titre */
        }

        /* Style des champs de saisie (input) */
        form input {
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

        /* Style des placeholders (texte grisé dans les champs de saisie) */
        form input::placeholder {
            color: rgba(255, 255, 255, 0.7); /* Placeholder en blanc transparent */
        }

        /* Effet au focus sur les champs de saisie */
        form input:focus {
            border-color: #00d4ff;
            box-shadow: 0 0 5px #00d4ff;
        }

        /* Style du bouton de soumission */
        form button {
            padding: 10px 20px;
            font-size: 1rem;
            color: white;
            background-color: #00d4ff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        /* Effet au survol du bouton */
        form button:hover {
            background-color: #007aa3;
            box-shadow: 0 0 10px #007aa3;
        }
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

    </style>
</head>
<body>
    <nav>
        <span class="menu">
            <a href="index.php">Acceuil</a>
        </span>
    </nav>

    <!-- Image de fond -->
    <div class="background"></div>


    <form method="POST">
        <h1>LOGIN-Admin</h1>
        <label for="login">Login-Admin :</label>
        <input type="text" name="login" id="login" required><br><br>

        <label for="password">PASSWORD :</label>
        <input type="password" name="password" id="password" required><br> <!-- Utiliser un champ de type password pour masquer le texte -->
        <button type="submit">Se Connecter</button>
    </form>
</body>
</html>
