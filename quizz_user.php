<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) die("Non connecté");
$user_id = $_SESSION['user_id'];

$quiz_id = $_GET['quiz_id'];
$quiz = $pdo->prepare("SELECT duree FROM quiz WHERE id = ?");
$quiz->execute([$quiz_id]);
$quizInfo = $quiz->fetch();

$duree_minutes = (int)$quizInfo['duree'];


$questions = $pdo->prepare("SELECT * FROM question WHERE quiz_id = ?");
$questions->execute([$quiz_id]);
$questions = $questions->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($quizInfo['titre']) ?></title>
  <style>
    body { font-family: Arial; padding: 20px; }
    .question { margin-bottom: 20px; }
  </style>
</head>
<body>
  <h2><?= htmlspecialchars($quizInfo['titre']) ?> (Durée : <?= $quizInfo['duree'] ?> min)</h2>
  <h3>⏱️ Temps restant : <span id="timer" style="color:red; font-weight:bold;"></span></h3>


  <form action="corriger_quiz.php" method="post">
    <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">

    <?php foreach ($questions as $q): ?>
      <div class="question">
        <p><strong><?= htmlspecialchars($q['intitule']) ?></strong></p>
        <?php foreach (['a', 'b', 'c', 'd'] as $opt): ?>
          <label>
            <input type="radio" name="q<?= $q['id'] ?>" value="<?= strtoupper($opt) ?>" required>
            <?= htmlspecialchars($q[$opt]) ?>
          </label><br>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <button type="submit">Soumettre le quiz</button>
  </form>

  <script>
  let tempsRestant = <?= $duree_minutes ?> * 60; // Durée du quiz en secondes

  function formatTime(seconds) {
    const min = Math.floor(seconds / 60);
    const sec = seconds % 60;
    return `${min.toString().padStart(2, '0')} : ${sec.toString().padStart(2, '0')}`;
  }

  function startTimer() {
    const timer = document.getElementById("timer");

    const interval = setInterval(() => {
      if (tempsRestant <= 0) {
        clearInterval(interval);
        alert("⏰ Temps écoulé !");
        document.querySelector("form").submit();
      } else {
        timer.textContent = formatTime(tempsRestant);
        tempsRestant--;
      }
    }, 1000);
  }

  window.onload = startTimer;
</script>

</body>
</html>
