<?php
// addPerson.php : ajoute une personne dans le tableau $persons

// Démarrer la session pour accéder au tableau partagé 
session_start();

// Récupération des données envoyées par POST 
// Condition : on traite seulement si le formulaire a été envoyé 
if ($_SERVER["REQUEST_METHOD"] === "POST") {          
    $nom    = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $points = (float)$_POST["points"];               

    // Ajouter une nouvelle ligne à la fin du tableau associatif 
    $_SESSION["persons"][] = ["nom" => $nom, "prenom" => $prenom, "points" => $points];
}

// Redirection vers index.php (énoncé TP6, slide 8)
header("Location: index.php");
exit;
