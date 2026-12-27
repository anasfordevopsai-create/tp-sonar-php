<?php
// Code volontairement mauvais, uniquement pour le TP : ne jamais réutiliser.

function chercherUtilisateur()
{
    $password = "motdepasse123";            // mot de passe en dur
    $inutilisee = 42;                       // variable inutilisée

    $db = mysqli_connect("localhost", "root", $password, "demo");
    $id = $_GET["id"];

    echo "Recherche de " . $id;             // faille XSS
    return mysqli_query($db, "SELECT * FROM users WHERE id = " . $id); // injection SQL
}
