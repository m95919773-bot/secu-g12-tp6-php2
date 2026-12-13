<?php
// dataJson.php : affiche le JSON qui encode $persons, $lignes et $points 

session_start();                                      
// Récupération des données partagées en session
$persons = $_SESSION["persons"] ?? [];
$lignes  = count($persons);                           
// Total des points avec une boucle
$points = 0;
foreach ($persons as $person) { $points += $person["points"]; }

// Encodage JSON des 3 variables : clés data, lignes, points 
$json = json_encode(["data" => $persons, "lignes" => $lignes, "points" => $points]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>dataJson</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">

    <p class="json"><?= htmlspecialchars($json) ?></p>
    <div class="actions"><a class="btn btn-blue" href="index.php">Retour</a></div>
  </div>
</body>
</html>
