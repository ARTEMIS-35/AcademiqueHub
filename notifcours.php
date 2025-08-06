<?php
session_start();
require_once 'includes/db.php';


// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
  echo "Veuillez vous connecter.";
  exit();
}

// Récupère le niveau de l'élève connecté depuis la base
$stmt = $pdo->prepare("SELECT niveau FROM user WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user || empty($user['niveau'])) {
  echo "Ton niveau n'est pas défini. Contacte l'administration.";
  exit();
}

$niveau = $user['niveau'];

// Requête des cours pour ce niveau
$stmtcours = $pdo->prepare("SELECT * FROM cours WHERE niveau = ? ORDER BY date_création DESC");
$stmtcours->execute([$niveau]);
$cours = $stmtcours->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Cours disponibles</title>
  <link rel="stylesheet" href="styledashboard.css">
  <style>
  body {
    font-family: "Segoe UI", sans-serif;
    background-color: #f8f9fa;
    padding: 20px;
    color: #333;
  }

  h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #2c3e50;
  }

  .card {
    background-color: #fff;
    border: 1px solid #ddd;
    border-left: 6px solid #2980b9;
    border-radius: 8px;
    margin-bottom: 25px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    transition: transform 0.2s ease;
  }

  .card:hover {
    transform: translateY(-2px);
  }

  .card h2 {
    color: #2980b9;
    font-size: 1.4em;
    margin-bottom: 10px;
  }

  .card p {
    font-size: 1em;
    line-height: 1.6;
  }

  details summary {
    font-weight: bold;
    cursor: pointer;
    margin-top: 15px;
    color: #34495e;
  }

  details[open] summary {
    color: #27ae60;
  }

  details p {
    margin-top: 10px;
    background-color: #ecf0f1;
    padding: 10px;
    border-radius: 5px;
  }

  small {
    display: block;
    margin-top: 15px;
    color: #999;
  }
  </style>
</head>
<body>
  <h1>Cours disponibles</h1>

  <?php if (!empty($cours)): ?>
    <?php foreach ($cours as $co): ?>
      <div class="card">
        <h2><?= htmlspecialchars($co['titre']) ?> - <?= htmlspecialchars($co['niveau']) ?></h2>
        <p><strong>Description :</strong> <?= nl2br(htmlspecialchars($co['description'])) ?></p>
        <details>
          <summary>📖 Lire le contenu</summary>
          <p><?= nl2br(htmlspecialchars($co['contenu'])) ?></p>
        </details>
        <p><small>Ajouté le <?= $co['date_création'] ?></small></p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p style="text-align: center;">Aucun cours disponible pour ton niveau pour le moment.</p>
  <?php endif; ?>

</body>
</html>
