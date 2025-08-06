<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['parent_id'])) {
    header("Location: loginparent.php");
    exit();
}


$parent_id = $_SESSION['parent_id'];

// Récupérer les enfants du parent
$enfants = $pdo->prepare("SELECT * FROM user WHERE parent_id = ?");
$enfants->execute([$parent_id]);
$enfants = $enfants->fetchAll(PDO::FETCH_ASSOC);

// Déterminer l’enfant actif
$enfant_actif = $enfants[0] ?? null;
if (isset($_GET['enfant_id'])) {
    foreach ($enfants as $e) {
        if ($e['id'] == $_GET['enfant_id']) {
            $enfant_actif = $e;
            break;
        }
    }
}

// Récupérer les absences de l’enfant actif
$absences = [];
if ($enfant_actif) {
    $stmt = $pdo->prepare("SELECT * FROM absence WHERE user_id = ? ORDER BY date DESC");
    $stmt->execute([$enfant_actif['id']]);
    $absences = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Absences de l'élève</title>
  <style>
    body { font-family: Arial; background: #f2f2f2; padding: 20px; }
    h2 { color: #333; }
    .carte { background: #fff; padding: 20px; border-radius: 10px; max-width: 800px; margin: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
    th { background: #4CAF50; color: white; }
    select { padding: 5px; }
  </style>
</head>
<body>

<div class="carte">
  <h2>📅 Absences de votre enfant</h2>

  <form method="get">
    <label for="enfant_id">Choisir un enfant :</label>
    <select name="enfant_id" onchange="this.form.submit()">
      <?php foreach ($enfants as $e): ?>
        <option value="<?= $e['id'] ?>" <?= $enfant_actif && $e['id'] == $enfant_actif['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($e['prenom'] . " " . $e['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <?php if ($enfant_actif): ?>
    <h3>Absences de <?= htmlspecialchars($enfant_actif['prenom']) ?></h3>
    <?php if ($absences): ?>
      <table>
        <tr>
          <th>Date</th>
          <th>Début</th>
          <th>Fin</th>
          <th>Motif</th>
          <th>Justifiée</th>
        </tr>
        <?php foreach ($absences as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['date']) ?></td>
            <td><?= htmlspecialchars($a['heure_debut']) ?></td>
            <td><?= htmlspecialchars($a['heure_fin']) ?></td>
            <td><?= htmlspecialchars($a['motif']) ?></td>
            <td><?= $a['justifie'] ? '✅' : '❌' ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p>Aucune absence enregistrée.</p>
    <?php endif; ?>
  <?php else: ?>
    <p>Aucun enfant lié à ce compte.</p>
  <?php endif; ?>
</div>

</body>
</html>
