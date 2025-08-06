 <?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Élève</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #4CAF50;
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
      background-color: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    a.button:hover {
      background-color: #388e3c;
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
  <a href="loginuser.php" class="logout">Déconnexion</a>
</header>

<main>
  <div class="card">
    <h3>Voir mes notes</h3>
    <a href="note.php" class="button">Mes notes</a>
  </div>

  <div class="card">
    <h3>Voir les cours</h3>
    <a href="notifcours.php" class="button">Cours disponibles</a>
  </div>

    <div class="card">
    <h3>Quizz</h3>
    <a href="quizz_user.php" class="button">Cours disponibles</a>
  </div>

  <div class="card">
    <h3>Voir les exercices</h3>
    <a href="notifexercice.php" class="button">Exercices</a>
  </div>

  <div class="card">
    <h3>Contacter un professeur</h3>
    <a href="msg2.php" class="button">Messagerie</a>
  </div>

</main>

</body>
</html>
