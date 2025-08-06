
<?php
// Connexion BDD
require_once 'includes/db.php';

// Récupération des profs pour le <select>
$profs = $pdo->query("SELECT id, nom FROM prof")->fetchAll(PDO::FETCH_ASSOC);

// Traitement formulaire
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $niveau = $_POST['niveau'] ?? '';
    $prof_id = $_POST['prof_id'] ?? 0;
    $prix = $_POST['prix'] ?? 0;
    $img = "";

    // Upload image
    if (!empty($_FILES['img']['name'])) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir);
        $filename = basename($_FILES['img']['name']);
        $target_file = $upload_dir . time() . "_" . $filename;
        if (move_uploaded_file($_FILES['img']['tmp_name'], $target_file)) {
            $img = $target_file;
        } else {
            $message = "❌ Échec de l’upload de l’image.";
        }
    }

    // Insertion BDD
    if ($titre && $description && $niveau && $prof_id && $img) {
        $stmt = $pdo->prepare("INSERT INTO ressources_prof (titre, img, description, niveau, prof_id, prix) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $img, $description, $niveau, $prof_id, $prix]);
        $message = "✅ Ressource ajoutée avec succès !";
    } else {
        $message = "⚠️ Tous les champs sont requis.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter une ressource</title>
  <style>
    body { font-family: Arial; padding: 20px; background: #f5f5f5; }
    form { background: white; padding: 20px; border-radius: 10px; max-width: 500px; margin: auto; }
    input, textarea, select { width: 100%; padding: 10px; margin: 10px 0; }
    button { padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 6px; }
  </style>
</head>
<body>

<h2>📁 Ajouter une ressource professeur</h2>

<?php if ($message): ?>
  <p><strong><?= htmlspecialchars($message) ?></strong></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label>Titre :</label>
  <input type="text" name="titre" required>

  <label>Image :</label>
  <input type="file" name="img" accept="image/*" required>

  <label>Description :</label>
  <textarea name="description" required></textarea>

  <label>Niveau :</label>
  <select name="niveau" required>
    <option value="6e">6e</option>
    <option value="5e">5e</option>
    <option value="4e">4e</option>
    <option value="3e">3e</option>
    <option value="2nd">2nd</option>
    <option value="1ere">1ere</option>
    <option value="Terminale">Terminale</option>
      <option value="L1">L1</option>
    <option value="L2">L2</option>
    <option value="L3">L3</option>
    <option value="M1">M1</option>
    <option value="M2">M2</option>
  </select>

  <label>Professeur :</label>
  <select name="prof_id" required>
    <?php foreach ($profs as $prof): ?>
      <option value="<?= $prof['id'] ?>"><?= htmlspecialchars($prof['nom']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Prix (en FCFA) :</label>
  <input type="number" name="prix" min="0" required>

  <button type="submit">Ajouter</button>
</form>

</body>
</html>
