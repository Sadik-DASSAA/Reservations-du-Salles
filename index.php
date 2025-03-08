<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* Style global des liens */
        a {
            color: black;
            text-decoration: none;
        }

        /* Style de la barre de navigation */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 2px solid black;
            width: 100%;
            height: 60px;
            background-color: #333; /* Couleur de fond de la barre */
            color: white; /* Texte en blanc pour la barre de navigation */
            padding: 0 20px; /* Espacement à gauche et à droite */
            position: fixed; /* Fixer la barre en haut de la page */
            top: 0;
            left: 0;
            z-index: 1000; /* Assurez-vous que la barre est au-dessus du contenu */
        }

        /* Style des éléments de la barre de navigation */
        span {
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        /* Style de la section menu de la barre */
        .menu {
            width: 50%;
            display: flex;
            justify-content: space-around;
        }

        /* Style de la section des liens LOGIN et SIGN UP */
        .sig {
            width: 20%;
            display: flex;
            justify-content: space-around;
        }

        /* Style des liens à l'intérieur de la barre */
        nav a {
            color: white;
            text-decoration: none;
            font-size: 1rem;
            padding: 5px 10px;
            border-radius: 5px;
        }

        /* Effet de survol pour les liens */
        nav a:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        /* Espacement entre la barre et le contenu */
        body {
            margin-top: 0px 0px; /* Décalage du contenu sous la barre de navigation */
            padding: 0;
        }

        /* Style de l'image de fond sous la barre de navigation */
        .background-image {
            margin-top: 0px 0px;
            padding: 0;
            width: 100%;
            height: 100vh; /* L'image couvre toute la hauteur de la fenêtre */
            background: url(https://www.unicaen.fr/wp-content/uploads/2024/05/UNICAEN_amphi_Pierre_Daure_2.jpg) no-repeat center center fixed;
            display: flex;
            background-size: 100% 100% ; /* L'image couvre toute la zone disponible */
        }
        .back{
        
            Display:flex;
            Align-items:center;
            Justify-content:center;
            Width:100%;
            Height:100%;
            color: #cf7c00;
            font-size: 50px;
            Background-position:center;

        }

        footer{
        display: flex;
        flex-direction: row;
        justify-content: space-evenly;
        align-items: center;
        background-color: #ffca4b;
        font-family: "SpaceMono";
    }
    
footer a:hover
    {
        color: #88c0d0;
    }
    </style>
</head>
<body>

    <!-- Barre de navigation -->
    <nav>
        <span class="menu">
            <a href="index.php">ACCEUIL</a>
        </span>
        <span class="sig">
            <a href="choise.php">LOGIN</a>
            <a href="SIGN.php">SIGN UP</a>
        </span>
    </nav>
    

    <!-- Image d'arrière-plan sous la barre de navigation -->
    <div class="background-image">
        <!-- Vous pouvez ajouter du contenu ici si nécessaire -->
        <div class="back">
        <h1>BIENVENUE</h1>
        </div>
    </div>

    <footer>
    <h3>RESERVATION DES SALLES: DRISSI && DASSAA</h3>
    <h2><a href="https://github.com/SADIK-DASSAA">GitHub</a></h2>
</footer>

</body>
</html>
