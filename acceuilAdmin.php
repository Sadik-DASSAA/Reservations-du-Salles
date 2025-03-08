<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginAdmin.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: loginAdmin.php");
    exit;
}
?>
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
    height: 60px; /* Augmenter la hauteur pour mieux afficher les éléments */
    background-color: #333; /* Couleur de fond de la barre */
    color: white;
    padding: 0 20px;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
}

/* Style des éléments à l'intérieur de la barre */
nav .menu {
    width: 55%;
    display: flex;
    justify-content: space-between;
}

nav .nav {
    display: flex;
    align-items: center;
    justify-content: flex-end;
}

/* Style des liens de navigation */
nav a {
    color: white;
    text-decoration: none;
    font-size: 1rem;
    padding: 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

nav a:hover {
    background-color: rgba(255, 255, 255, 0.3);
}

/* Positionnement de l'image */
img {
    margin-left: 2.5%;
    margin-top: 20px;
    width: auto;
    height: auto;
    max-width: 95%;
    max-height: 95vh;
    display: block;
}

/* Section des options admin */
.admin-options {
    border: 2px solid black;
    display: flex;
    flex-direction: column;
    height: 100px;
    margin-bottom: 50px;
}

.admin-options a {
    margin: 0;
    padding: 10px;
    width: 100%;
    text-align: center;
    background-color: #f4f4f4;
    border-bottom: 1px solid black;
}

.admin-options a:hover {
    background-color: #ddd;
}

/* Formulaire de connexion */
form {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 20px;
}

/* Style des champs de formulaire */
input {
    margin: 10px;
    padding: 5px;
    font-size: 16px;
    border-radius: 5px;
    outline: none;
    border: 1px solid #ccc;
    transition: border-color 0.3s ease;
}

/* Bouton de soumission */
.btn {
    margin: 10px;
    padding: 7px 10px;
    background-color: #4CAF50;
    color: white;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease-in-out;
    outline: none;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2), 0 6px 20px rgba(0, 0, 0, 0.19);
}

.btn:hover {
    background-color: #45a049;
}

/* Style pour le bouton du menu */
#toggleButton {
    font-size: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: none;
    border: none;
}

/* Style de la navigation admin cachée */
.admin-options {
    display: none;
    position: absolute;
    top: 60px; /* Positionne sous la barre de navigation */
    right: 0;
    width: 200px;
    background-color: white;
    border: 1px solid #ccc;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    z-index: 999;
}

/* Section pour le bouton fermer */
#fermer {
    background-color: red;
    color: white;
    border: none;
    padding: 10px;
    text-align: center;
    cursor: pointer;
}

/* Pour l'affichage du contenu sous la barre */
body {
    margin-top: 80px; /* Décalage du contenu sous la barre de navigation */
    padding: 0;
    font-family: Arial, sans-serif;
}

    </style>
</head>

<body>
    <nav>
        <span class="menu">
            <a style="text-decoration: underline;" href="acceuilAdmin.php">Accueil</a>
            <a href="salle.php">Salles</a>
            <a href="planingAdmin.php">Planing</a>
        </span>
        <div style="float:right;" class="nav">
            <article style="float:right;">
                <button id="toggleButton"><ion-icon name="reorder-three-outline"></ion-icon></button>
            </article>
        </div>
    </nav>
    <div style="float:right;" class="nav1">
        <span class="admin-options" style="display:none">
            <a style="margin:0px;border: 1px solid black; width:100%; height:100%; display:flex;align-items:center;justify-content:center;" href="update_admin.php">Changer le login et le mot de passe</a>
            <a style="margin:0px;border: 1px solid black; width:100%; height:100%;display:flex;align-items:center;justify-content:center;" href="logout.php">Déconnexion</a>
            <button id="fermer" style="margin:0px;border:1px solid black;background:none; width:100%; height:100%;display:flex;align-items:center;justify-content:center;" onclick="afficher()">X</button>
        </span>

    </div>
    <script>
        // Sélectionner le bouton et l'élément <span>
        const toggleButton = document.getElementById('toggleButton');
        const fermeButton = document.getElementById('fermer');
        const adminOptions = document.querySelector('.admin-options');

        // Ajouter un événement au clic sur le bouton
        toggleButton.addEventListener('click', () => {
            // Alterner la visibilité de l'élément <span>
            if (adminOptions.style.display === 'none') {
                adminOptions.style.display = 'flex';
                toggleButton.style.display = 'none';
                fermeButton.style.display = 'block';
            } else {
                adminOptions.style.display = 'none';
                fermeButton.style.display = 'flex';
            }
        });

        function afficher() {
            const toggleButton = document.getElementById('toggleButton');
            const fermeButton = document.getElementById('fermer');
            const adminOptions = document.querySelector('.admin-options');
            adminOptions.style.display = 'none';
            toggleButton.style.display = 'block';
            fermeButton.style.display = 'none';
        }
    </script>
        <img src="./img/imagecopy.png" alt="salleImg">
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>