<?php
// Connexion à la base de données
require_once 'includes/db.php';


try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Récupération des données du formulaire
        $user_id = $_POST['user_id'] ?? null;
        $matière_id = $_POST['matière_id'] ?? null;
        $note = $_POST['note'] ?? null;
        $moyenne = $_POST['moyenne'] ?? null;
        $trimestre = $_POST['trimestre'] ?? null;
        $type = $_POST['type'] ?? null;
        $date = $_POST['date'] ?? null;

        // Vérification des données obligatoires
        if ($user_id && $matière_id && $note !== null && $moyenne !== null && $trimestre && $type && $date) {
            $sql = "INSERT INTO moyenne (user_id, matière_id, note, moyenne, trimestre, type, date) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id, $matière_id, $note, $moyenne, $trimestre, $type, $date]);

            echo "✅ Moyenne enregistrée avec succès.";
        } else {
            echo "⚠️ Veuillez remplir tous les champs.";
        }
    }

} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajout de Moyenne</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
    }
    form {
      background: #fff;
      padding: 20px;
      margin: 50px auto;
      border-radius: 10px;
      width: 400px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
    }
    input, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      margin-top: 15px;
      width: 100%;
      padding: 10px;
      background-color: #4CAF50;
      color: white;
      border: none;
      font-size: 16px;
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <form method="POST">
    <h2>Ajouter une Moyenne</h2>

    <label for="user_id">ID Élève :</label>
    <input type="number" name="user_id" id="user_id" required>

    <label for="matière_id">ID Matière :</label>
    <input type="number" name="matière_id" id="matière_id" required>

    <label for="note">Note /20 :</label>
    <input type="number" step="0.01" name="note" id="note" required>

    <label for="moyenne">Valeur Coefficient :</label>
    <input type="number" step="0.01" name="moyenne" id="moyenne" required>

    <label for="trimestre">Trimestre :</label>
    <select name="trimestre" id="trimestre" required>
      <option value="">-- Choisir --</option>
      <option value="1">1</option>
      <option value="2">2</option>
      <option value="3">3</option>
    </select>

    <label for="type">Type de contrôle :</label>
    <select name="type" id="type" required>
      <option value="">-- Choisir --</option>
      <option value="interro">Interro</option>
      <option value="devoirs">Devoirs</option>
      <option value="exam">Exam</option>
    </select>

    <label for="date">Année académique :</label>
    <input type="text" name="date" id="date" placeholder="Ex: jj/mm/AA " required>

    <button type="submit">Enregistrer la Moyenne</button>
  </form>

</body>
</html>
