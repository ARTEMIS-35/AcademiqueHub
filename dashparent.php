<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['parent_id'])) {
    header("Location: loginparent.php");
    exit();
}
require_once 'includes/db.php'; // Connexion centralisée
$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];

$parent_id = $_SESSION['parent_id'];

// Récupération des enfants du parent
$stmt = $pdo->prepare("SELECT * FROM user WHERE parent_id = ?");
$stmt->execute([$parent_id]);
$enfants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Enfant actif
$enfant_actif = $enfants[0] ?? null;
if (isset($_GET['enfant_id'])) {
    foreach ($enfants as $e) {
        if ($e['id'] == $_GET['enfant_id']) {
            $enfant_actif = $e;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord Parent</title>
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
      font-size: 18px;
    }
    .logout {
      float: right;
      color: white;
      text-decoration: none;
      font-weight: bold;
    }
    .container {
      display: flex;
      flex-direction: row;
    }
    .main-content {
      flex: 1;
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
      margin-top: 10px;
    }
    a.button:hover {
      background-color: #388e3c;
    }

    .colonne-droite {
      width: 300px;
      background: #fff;
      border-left: 1px solid #ddd;
      padding: 20px;
      box-shadow: -2px 0 5px rgba(0,0,0,0.05);
    }
    .carte {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 8px;
      margin-top: 10px;
    }
    select {
      padding: 6px;
      margin-top: 5px;
      width: 100%;
    }
  </style>
</head>
<body>

<header>
  Bienvenue, <?= htmlspecialchars($prenom . " " . $nom) ?> !
  <a href="loginparent.php" class="logout">Déconnexion</a>
</header>

<div class="container">
  <div class="main-content">
    <div class="card">
      <h3>📚 notes</h3>
      <a href="noteparent.php?enfant_id=<?= $enfant_actif['id'] ?>" class="button">Voir les notes</a>
    </div>

    <div class="card">
      <h3>📖 Cours disponibles</h3>
      <a href="notifcours.php?enfant_id=<?= $enfant_actif['id'] ?>" class="button">Accéder aux cours</a>
    </div>

    <div class="card">
      <h3>🗓️Absence</h3>
      <a href="absparent.php?enfant_id=<?= $enfant_actif['id'] ?>" class="button">Voir les absences</a>
    </div>

    <div class="card">
      <h3>📚Ressources</h3>
      <a href="ressource.php" class="button">voir</a>
    </div>

    <div class="card">
      <h3>💬 Messagerie</h3>
      <a href="messagerie_parent_prof.php" class="button">Contacter un professeur</a>
    </div>
  </div>

  <div class="colonne-droite">
    <h3>🧒 Infos de l'enfant</h3>

    <form method="get">
      <label for="enfant_id">Choisir un enfant :</label>
      <select name="enfant_id" onchange="this.form.submit()">
        <?php foreach ($enfants as $e): ?>
          <option value="<?= $e['id'] ?>" <?= $enfant_actif && $e['id'] == $enfant_actif['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($e['prenom']) ?> <?= htmlspecialchars($e['nom']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </form>

    <?php if ($enfant_actif): ?>
      <div class="carte">
        <strong>Nom :</strong> <?= htmlspecialchars($enfant_actif['nom']) ?><br>
        <strong>Prénom :</strong> <?= htmlspecialchars($enfant_actif['prenom']) ?><br>
        <strong>ID :</strong> <?= $enfant_actif['id'] ?><br>
        <!-- Ajoute ici d'autres infos : classe, date naissance... -->
      </div>
    <?php else: ?>
      <p>Aucun enfant trouvé.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
