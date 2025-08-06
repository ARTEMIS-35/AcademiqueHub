<?php
session_start();
require_once 'includes/db.php';


// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
  echo "Veuillez vous connecter.";
  exit();
}

// On récupère le niveau de l'élève connecté
$stmt = $pdo->prepare("SELECT niveau FROM user WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
  echo "Utilisateur non trouvé.";
  exit();
}

$niveau = $user['niveau'];

// Requête pour les exercices du même niveau
$stmtExos = $pdo->prepare("SELECT * FROM exercice WHERE niveau = ? ORDER BY date_creation DESC");
$stmtExos->execute([$niveau]);
$exercices = $stmtExos->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Exercices disponibles</title>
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
      border-left: 6px solid #27ae60;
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
      color: #27ae60;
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
      color: #2980b9;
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
  <h1>Exercices disponibles pour le niveau <?= htmlspecialchars($niveau) ?></h1>

  <?php foreach ($exercices as $exo): ?>
    <div class="card">
      <h2><?= htmlspecialchars($exo['titre']) ?> - <?= htmlspecialchars($exo['niveau']) ?></h2>
      <p><strong>Description :</strong> <?= nl2br(htmlspecialchars($exo['description'])) ?></p>
      <details>
        <summary>📖 Lire l'exercice</summary>
        <p><?= nl2br(htmlspecialchars($exo['contenu'])) ?></p>
      </details>
      <p><small>Ajouté le <?= $exo['date_creation'] ?></small></p>
    </div>
  <?php endforeach; ?>
  <?php if (empty($exercices)): ?>
  <p style="text-align: center;">Aucun exercice disponible pour ton niveau pour le moment.</p>
<?php endif; ?>

</body>
</html>
