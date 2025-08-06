<?php
session_start();

require_once 'includes/db.php';

if (!isset($_SESSION['parent_id'])) die("Accès refusé.");
$parent_id = $_SESSION['parent_id'];

// Récupération des enfants du parent
$stmt = $pdo->prepare("SELECT * FROM user WHERE parent_id = ?");
$stmt->execute([$parent_id]);
$enfants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sélection de l’enfant actif (par défaut le premier)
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
  <title>Interface Parent</title>
  <style>
    body { display: flex; font-family: Arial; margin: 0; background: #f4f4f4; }
    .contenu { flex: 1; padding: 20px; }
    .colonne-droite {
      width: 300px;
      background: #fff;
      border-left: 1px solid #ddd;
      padding: 20px;
      box-shadow: -2px 0 5px rgba(0,0,0,0.05);
    }
    .carte { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 10px; }
    select {
      padding: 6px;
      margin-bottom: 10px;
      width: 100%;
    }
  </style>
</head>
<body>

<div class="contenu">
  <h2>📆 Calendrier scolaire (prochainement ici)</h2>
  <!-- Ici tu ajouteras le calendrier plus tard -->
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
      <!-- Tu peux ajouter classe, date de naissance, etc. -->
    </div>
  <?php else: ?>
    <p>Aucun enfant trouvé.</p>
  <?php endif; ?>
</div>

</body>
</html>
