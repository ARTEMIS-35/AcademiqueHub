<?php
session_start();

// Connexion à la base
require_once 'includes/db.php';


// Vérification si le prof est connecté
if (!isset($_SESSION['prof_id'])) {
    die("Accès non autorisé.");
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = $_POST['titre'];
    $matiere_id = $_POST['matière_id'];
    $niveau = $_POST['niveau'];
    $trimestre = $_POST['trimestre'];
    $duree = $_POST['duree'];
    $prof_id = $_SESSION['prof_id'];
    $total = (int) $_POST['total_questions'];

    // Insertion du quiz
    $stmt = $pdo->prepare("INSERT INTO quiz (titre, matière_id, niveau, trimestre, duree, prof_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$titre, $matiere_id, $niveau, $trimestre, $duree, $prof_id]);
    $quiz_id = $pdo->lastInsertId();

    // Insertion des questions
    for ($i = 1; $i <= $total; $i++) {
        $question = $_POST["question_$i"];
        $a = $_POST["a_$i"];
        $b = $_POST["b_$i"];
        $c = $_POST["c_$i"];
        $d = $_POST["d_$i"];
        $reponse = $_POST["reponse_$i"];

        $stmt = $pdo->prepare("INSERT INTO question (quiz_id, question, a, b, c, d, bonne_reponse) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$quiz_id, $question, $a, $b, $c, $d, $reponse]);
    }

    echo "<script>alert('✅ Quiz enregistré avec succès !'); window.location.href='quiz_creator.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Créer un Quiz</title>
  <style>
    body { font-family: Arial; padding: 20px; background: #f5f5f5; }
    form { background: white; padding: 20px; border-radius: 8px; max-width: 900px; margin: auto; }
    .question { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 5px; background: #fafafa; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input, select, textarea {
      width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; margin-top: 5px;
    }
    .btn { margin-top: 20px; padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .btn:hover { background: #218838; }
  </style>
  <script>
    let questionCount = 1;

    function ajouterQuestion() {
      questionCount++;
      const container = document.getElementById("questions");

      const div = document.createElement("div");
      div.className = "question";
      div.innerHTML = `
        <h4>Question ${questionCount}</h4>
        <label>Intitulé</label>
        <textarea name="question_${questionCount}" required></textarea>

        <label>Option A</label>
        <input type="text" name="a_${questionCount}" required>

        <label>Option B</label>
        <input type="text" name="b_${questionCount}" required>

        <label>Option C</label>
        <input type="text" name="c_${questionCount}" required>

        <label>Option D</label>
        <input type="text" name="d_${questionCount}" required>

        <label>Bonne réponse</label>
        <select name="reponse_${questionCount}" required>
          <option value="">-- Choisir --</option>
          <option value="A">A</option>
          <option value="B">B</option>
          <option value="C">C</option>
          <option value="D">D</option>
        </select>
      `;
      container.appendChild(div);

      document.getElementById("total_questions").value = questionCount;
    }
  </script>
</head>
<body>

<h2>🧪 Création d'un Quiz</h2>

<form method="POST">
  <label>Titre du Quiz</label>
  <input type="text" name="titre" required>

  <label>Matière</label>
  <select name="matière_id" required>
    <?php
    $matières = $pdo->query("SELECT id, nom FROM matière")->fetchAll();
    foreach ($matières as $m) {
        echo "<option value='{$m['id']}'>" . htmlspecialchars($m['nom']) . "</option>";
    }
    ?>
  </select>

  <label>Niveau concerné</label>
  <select name="niveau" required>
    <option value="6e">6e</option>
    <option value="5e">5e</option>
    <option value="4e">4e</option>
    <option value="3e">3e</option>
    <option value="2nd">2nd</option>
    <option value="1ere">1ère</option>
    <option value="Terminale">Terminale</option>
  </select>

  <label>Trimestre</label>
  <select name="trimestre" required>
    <option value="1">1er</option>
    <option value="2">2e</option>
    <option value="3">3e</option>
  </select>

  <label>⏱ Durée (minutes)</label>
  <input type="number" name="duree" min="1" required>

  <input type="hidden" id="total_questions" name="total_questions" value="1">

  <div id="questions">
    <div class="question">
      <h4>Question 1</h4>
      <label>Intitulé</label>
      <textarea name="question_1" required></textarea>

      <label>Option A</label>
      <input type="text" name="a_1" required>

      <label>Option B</label>
      <input type="text" name="b_1" required>

      <label>Option C</label>
      <input type="text" name="c_1" required>

      <label>Option D</label>
      <input type="text" name="d_1" required>

      <label>Bonne réponse</label>
      <select name="reponse_1" required>
        <option value="">-- Choisir --</option>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
        <option value="D">D</option>
      </select>
    </div>
  </div>

  <button type="button" onclick="ajouterQuestion()">➕ Ajouter une autre question</button><br>
  <button class="btn" type="submit">✅ Enregistrer le quiz</button>
</form>

</body>
</html>
