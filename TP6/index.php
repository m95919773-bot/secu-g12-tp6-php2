<?php


// Démarrer la session AVANT toute balise html 
session_start();

// Déclaration du tableau associatif $persons 
// Attributs : nom, prenom, points. Déclaré ici UNE SEULE FOIS : ensuite il vit dans la session.
if (!isset($_SESSION["persons"])) {                       // condition (voir cours PHP, slide 67)
    $_SESSION["persons"] = [                              // stockage en session (cours PHP, slides 118-125)
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}
// On récupère le tableau depuis la session : les autres pages (add/delete) peuvent le modifier
$persons = $_SESSION["persons"];

// Nombre de lignes : fonction count 
$lignes = count($persons);

// Total des points : boucle foreach
$points = 0;
foreach ($persons as $person) {
    $points += $person["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion Persons</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <table>
      <thead>
        <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th></tr>
      </thead>
      <tbody>
        <?php
        // PHP mélangé avec du HTML : une ligne <tr> par personne 
        // $i = numéro de la ligne, calculé dynamiquement (énoncé : colonne Numéro dynamique)
        foreach ($persons as $i => $person) { ?>
          <tr class="row">
            <td class="col_number"><?= $i + 1 ?></td>
            <td class="col_text"><?= htmlspecialchars($person["nom"]) ?></td>
            <td class="col_text"><?= htmlspecialchars($person["prenom"]) ?></td>
            <td class="col_number"><?= $person["points"] ?></td>
            <td class="col_chkbox"><input type="checkbox"></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <!-- Résumé : id="p1" = nombre de lignes, id="p3" = total des points  -->
    <div class="summary">
      <span id="p1"><?= $lignes ?> ligne(s)</span>
      <span id="p3">Total point(s)= <?= $points ?></span>
    </div>

    <!-- Boutons : chacun mène à une page du schéma (énoncé TP6, slides 8-10) -->
    <div class="actions">
      <a class="btn btn-console" href="dataJson.php">Console Tableau</a>
      <a class="btn btn-delete"  href="formDelete.php">Supprimer</a>
      <a class="btn btn-add"     href="formAdd.php">Ajouter</a>
    </div>
  </div>
</body>
</html>
