<?php
session_start();
require_once 'includes/db.php'; // Connexion à la base de données via $pdo

$message = "";

try {
    // Récupérer les élèves (table user)
    $users = $pdo->query("SELECT id, nom, prenom FROM user")->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user_id = $_POST['user_id'];
        $date = $_POST['date'];
        $heure_debut = $_POST['heure_debut'];
        $heure_fin = $_POST['heure_fin'];
        $motif = $_POST['motif'];
        $justifie = isset($_POST['justifie']) ? 1 : 0;

        $stmt = $pdo->prepare("INSERT INTO absence (user_id, date, heure_debut, heure_fin, motif, justifie) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $date, $heure_debut, $heure_fin, $motif, $justifie]);

        $message = "✅ Absence enregistrée avec succès.";
    }

} catch (PDOException $e) {
    $message = "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Enregistrer une absence</title>
  <style>
    body { font-family: Arial; background: #f5f5f5; padding: 30px; }
    form { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    label { display: block; margin-top: 15px; }
    input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; }
    button { margin-top: 20px; padding: 10px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .message { margin-top: 15px; font-weight: bold; color: green; }
  </style>
</head>
<body>

<h2>📝 Enregistrer une absence</h2>

<form method="POST">
  <label for="user_id">Élève :</label>
  <select name="user_id" required>
    <option value="">-- Sélectionner un élève --</option>
    <?php foreach ($users as $u): ?>
      <option value="<?= $u['id'] ?>">
        <?= htmlspecialchars($u['prenom'] . " " . $u['nom']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="date">Date :</label>
  <input type="date" name="date" required>

  <label for="heure_debut">Heure de début :</label>
  <input type="time" name="heure_debut" required>

  <label for="heure_fin">Heure de fin :</label>
  <input type="time" name="heure_fin" required>

  <label for="motif">Motif :</label>
  <textarea name="motif" rows="3" required></textarea>

  <label><input type="checkbox" name="justifie"> Absence justifiée</label>

  <button type="submit">Ajouter</button>

  <?php if (!empty($message)) : ?>
    <div class="message"><?= $message ?></div>
  <?php endif; ?>
</form>

</body>
</html>
