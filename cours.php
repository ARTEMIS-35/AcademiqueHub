<?php
// Connexion à la base de données
require_once 'includes/db.php';

// Traitement du formulaire
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = $_POST["titre"] ?? '';
    $niveau = $_POST["niveau"] ?? '';
    $description = $_POST["description"] ?? '';
    $contenu = $_POST["contenu"] ?? '';
    $prof_id = $_POST["prof_id"] ?? 0;
    $matière_id = $_POST["matière_id"] ?? 0;

    if ($titre && $niveau && $contenu && $prof_id && $matière_id) {
        $sql = "INSERT INTO cours (titre, niveau, description, contenu, prof_id, matière_id)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titre, $niveau, $description, $contenu, $prof_id, $matière_id]);
        $message = "✅ Cours ajouté avec succès.";
    } else {
        $message = "⚠️ Veuillez remplir tous les champs obligatoires.";
    }
}

// Récupération des matières pour le select
$matières = $pdo->query("SELECT id, nom FROM matière")->fetchAll(PDO::FETCH_ASSOC);

// Récupération des professeurs pour le select
$profs = $pdo->query("SELECT id, nom FROM prof")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Ajouter un cours</title>
<style>
    /* styledashboard.css */

body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #f0f4f8;
  margin: 0;
  padding: 0;
}

h1 {
  text-align: center;
  margin-top: 30px;
  color: #333;
}

form {
  background-color: #fff;
  max-width: 700px;
  margin: 40px auto;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

label {
  display: block;
  margin-top: 20px;
  font-weight: bold;
  color: #444;
}

input[type="text"],
select,
textarea {
  width: 100%;
  padding: 12px;
  margin-top: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 16px;
  box-sizing: border-box;
  background-color: #fdfdfd;
}

textarea {
  resize: vertical;
}

button {
  margin-top: 30px;
  padding: 12px 20px;
  font-size: 16px;
  background-color: #4CAF50;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #45a049;
}

p {
  text-align: center;
  color: green;
  font-weight: bold;
}

</style>
</head>
<body>
  <h1>Créer un nouveau cours</h1>

  <?php if ($message): ?>
    <p style="color: green;"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="post" action="">
    <label for="titre">Titre du cours :</label>
    <input type="text" id="titre" name="titre" required />

    <label for="niveau">Niveau :</label>
    <select id="niveau" name="niveau" required>
      <option value="">-- Sélectionner --</option>
      <option>6e</option>
      <option>5e</option>
      <option>4e</option>
      <option>3e</option>
      <option>2de</option>
      <option>1ere</option>
      <option>Tle</option>
      <option>L1</option>
      <option>L2</option>
      <option>L3</option>
    </select>

    <label for="matière_id">Matière :</label>
    <select id="matière_id" name="matière_id" required>
      <option value="">-- Choisir une matière --</option>
      <?php foreach ($matières as $matière): ?>
        <option value="<?= $matière['id'] ?>"><?= htmlspecialchars($matière['nom']) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="prof_id">Professeur :</label>
    <select id="prof_id" name="prof_id" required>
      <option value="">-- Choisir un professeur --</option>
      <?php foreach ($profs as $prof): ?>
        <option value="<?= $prof['id'] ?>"><?= htmlspecialchars($prof['nom']) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="description">Description :</label>
    <textarea id="description" name="description" rows="4"></textarea>

    <label for="contenu">Contenu du cours :</label>
    <textarea id="contenu" name="contenu" rows="10" required></textarea>

    <button type="submit">Enregistrer</button>
  </form>
</body>
</html>
