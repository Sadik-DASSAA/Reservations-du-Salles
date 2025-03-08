<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* Style général pour la page */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('https://media.istockphoto.com/id/1399490449/fr/photo/universit%C3%A9-de-classe-vide-ou-collage-de-retour-%C3%A0-l%C3%A9cole-illustration-3d.jpg?s=612x612&w=0&k=20&c=FoS4ML16JAZBewvlRk-r7M6l63O44spX2Wi5Rd--9_s=') no-repeat center center fixed;
            background-size: cover; /* Ajuste l'image de fond pour couvrir toute la page */
            color: white;
            height: 100vh; /* Hauteur de la fenêtre */
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        /* Style des boutons */
        button {
            padding: 15px 30px;
            font-size: 1.2rem;
            color: white;
            background-color: #00d4ff; /* Couleur bleu clair comme dans la page précédente */
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px;
            width: 200px;
            text-align: center;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        /* Style des liens à l'intérieur des boutons */
        button a {
            text-decoration: none;
            color: white;
        }

        /* Effet au survol des boutons */
        button:hover {
            background-color: #007aa3; /* Changer la couleur du bouton au survol */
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



    <button><a href="loginUtilisateur.php">Utilisateur</a></button>
    <button><a href="loginAdmin.php">Admin</a></button>
</body>
</html>
