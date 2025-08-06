<?php
session_start();
require_once 'includes/db.php';
// Vérifie que le prof est connecté
if (!isset($_SESSION['prof_id'])) {
    header("Location: loginprof.php");
    exit;
}

$prenom = htmlspecialchars($_SESSION['prenom']);
$nom = htmlspecialchars($_SESSION['nom']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #eef2f3;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #007bff;
      color: white;
      padding: 15px 20px;
    }
    main {
      padding: 30px;
      
      
    }
    .card {
      background-color: white;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .card h3 {
      margin-top: 0;
    }
    a.button {
      display: inline-block;
      padding: 10px 15px;
      background-color: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    a.button:hover {
      background-color: #0056b3;
    }
    .logout {
      float: right;
      color: white;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>

<header>
  Bienvenue, <?= htmlspecialchars($prenom . " " . $nom) ?> !
  <a href="deconnexion.php" class="logout">Déconnexion</a>
</header>

<main>
  <div class="card">
    <h3>Suivi des élèves</h3>
    <a href="pro.php" class="button">Voir le suivi</a>
  </div>

   <div class="card">
    <h3>Quizz</h3>
    <a href="quizz_prof.php" class="button">Envoyer un message</a>
  </div>

 <div class="card">
    <h3>Ajouter les notes</h3>
    <a href="ajoutnote.php" class="button">Créer un exercice</a>
  </div>
   <div class="card">
    <h3>ajouter les moyennes</h3>
    <a href="moyenne.php" class="button">Créer un exercice</a>
  </div>
  <div class="card">
    <h3>Créer un exercice</h3>
    <a href="exercice.php" class="button">Créer un exercice</a>
  </div>

  <div class="card">
    <h3>Ajouter un cours</h3>
    <a href="cours.php" class="button">Ajouter un cours</a>
  </div>

  <div class="card">
    <h3>Ajouter absence</h3>
    <a href="absence.php" class="button">Envoyer un message</a>
  </div>

  <div class="card">
    <h3>Ajouter ressources</h3>
    <a href="ajoutressource.php" class="button">Envoyer un message</a>
  </div>

  <div class="card">
    <h3>Messagerie</h3>
    <a href="messagerie_prof.php" class="button">Envoyer un message</a>
  </div>

</main>

</body>
</html>