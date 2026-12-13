<?php
// formAdd.php : formulaire d'ajout 
// Pas besoin de session ici : le formulaire envoie ses données en POST vers addPerson.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter une personne</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <!-- Envoi avec POST vers addPerson.php  -->
    <form action="addPerson.php" method="POST">
      <label for="nom">Nom:</label>
      <input type="text" name="nom" id="nom" required><br>

      <label for="prenom">Prénom:</label>
      <input type="text" name="prenom" id="prenom" required><br>

      <label for="points">Points:</label>
      <input type="number" step="any" name="points" id="points" required><br>

      <button type="submit" class="btn btn-blue">Ajouter</button>
      <!-- Annuler : retour à index.php sans rien envoyer -->
      <a class="btn btn-blue" href="index.php">Annuler</a>
    </form>
  </div>
</body>
</html>
