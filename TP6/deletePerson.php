<?php
// deletePerson.php : supprime la ligne dont le numéro (N°) est saisi 

session_start();                                      

if ($_SERVER["REQUEST_METHOD"] === "POST") {          
    // Le N° affiché commence à 1, alors que l'index du tableau commence à 0
    $index = (int)$_POST["id"] - 1;                   

    // On vérifie que la ligne existe (voir cours PHP, slides 65 et 67)
    if (array_key_exists($index, $_SESSION["persons"])) {
        // array_splice supprime la ligne ET renumérote le tableau 
        array_splice($_SESSION["persons"], $index, 1);
    }
}

// Redirection vers index.php (énoncé TP6, slide 9)
header("Location: index.php");
exit;
