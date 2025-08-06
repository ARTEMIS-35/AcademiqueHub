<?php
require_once 'includes/db.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = $_POST['titre'] ?? '';
        $niveau = $_POST['niveau'] ?? '';
        $description = $_POST['description'] ?? '';
        $contenu = $_POST['contenu'] ?? '';

        if ($titre && $niveau && $contenu) {
            $stmt = $pdo->prepare("INSERT INTO exercice (titre, niveau, description, contenu) VALUES (?, ?, ?, ?)");
            $stmt->execute([$titre, $niveau, $description, $contenu]);

            echo "✅ Exercice enregistré avec succès.";
        } else {
            echo "⚠️ Veuillez remplir tous les champs requis.";
        }
    }

} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>

<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Créer un exercice</title>
  <link rel="stylesheet" href="styledashboard.css" />
  <style>
    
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
  <h1>Créer un nouvel exercice</h1>

  <button class="add">➕ Ajouter un exercice</button>

  <form method="POST">
    <label for="titre">Titre de l'exercice :</label>
    <input type="text" id="titre" name="titre" required />

    <label for="niveau">Niveau :</label>
    <select id="niveau" name="niveau">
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

    <label for="description">Description :</label>
    <textarea id="description" name="description" rows="4"></textarea>

    <label for="contenu">Contenu de l'exercice :</label>
    <textarea id="contenu" name="contenu" rows="10"></textarea>

    <button type="submit">Enregistrer</button>
  </form>
 
</body>
</html>