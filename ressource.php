<?php
require_once 'includes/db.php';


// Requête pour récupérer toutes les ressources avec nom du prof
$sql = "SELECT r.*, p.nom AS nom_prof
        FROM ressources_prof r
        JOIN prof p ON r.prof_id = p.id
        ORDER BY r.id DESC";
$ressources = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ressources des professeurs</title>
  <style>
    body { font-family: Arial; padding: 20px; background: #f0f2f5; }
    .ressources { display: flex; flex-wrap: wrap; gap: 20px; }
    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      width: 300px;
      overflow: hidden;
    }
    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .card-content {
      padding: 15px;
    }
    .card h3 {
      margin: 0 0 10px;
      font-size: 1.2em;
    }
    .card p {
      margin: 5px 0;
      font-size: 0.9em;
    }
    .prix {
      font-weight: bold;
      color: #28a745;
    }
  </style>
</head>
<body>

<h2>📘 Ressources proposées par les professeurs</h2>

<div class="ressources">
  <?php foreach ($ressources as $r): ?>
    <div class="card">
      <img src="<?= htmlspecialchars($r['img']) ?>" alt="Image">
      <div class="card-content">
        <h3><?= htmlspecialchars($r['titre']) ?></h3>
        <p><strong>Prof :</strong> <?= htmlspecialchars($r['nom_prof']) ?></p>
        <p><strong>Niveau :</strong> <?= htmlspecialchars($r['niveau']) ?></p>
        <p><?= nl2br(htmlspecialchars($r['description'])) ?></p>
        <p class="prix">Prix : <?= number_format($r['prix'], 0, ',', ' ') ?> FCFA</p>
      </div>
    </div>
  <?php endforeach; ?>
</div>

</body>
</html>
