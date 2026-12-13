<?php
// formDelete.php : formulaire de suppression 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Supprimer une personne</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <!-- Envoi avec POST vers deletePerson.php  -->
    <form action="deletePerson.php" method="POST">
      <label for="id">ID:</label>
      <input type="number" min="1" name="id" id="id" required><br>

      <button type="submit" class="btn btn-blue">Supprimer</button>
      <a class="btn btn-blue" href="index.php">Annuler</a>
    </form>
  </div>
</body>
</html>
