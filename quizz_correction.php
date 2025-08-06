<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) die("Non connecté");

$user_id = $_SESSION['user_id'];
$quiz_id = $_POST['quiz_id'];

$quiz = $pdo->prepare("SELECT * FROM quiz WHERE id = ?");
$quiz->execute([$quiz_id]);
$quizInfo = $quiz->fetch();

$questions = $pdo->prepare("SELECT id, bonne_reponse FROM question WHERE quiz_id = ?");
$questions->execute([$quiz_id]);
$questions = $questions->fetchAll();

$note = 0;
$total = count($questions);

foreach ($questions as $q) {
    $qid = $q['id'];
    $reponseUser = $_POST["q$qid"] ?? '';
    if (strtoupper($reponseUser) === strtoupper($q['bonne_reponse'])) {
        $note++;
    }
}

$noteFinale = ($note / $total) * 20;

// Insérer la note dans la base
$stmt = $pdo->prepare("INSERT INTO note (user_id, matière_id, note, type, trimestre) VALUES (?, ?, ?, 'interro', ?, NOW())");
$stmt->execute([$user_id, $quizInfo['matière_id'], $noteFinale, $quizInfo['trimestre']]);

echo "✅ Quiz terminé ! Votre note : " . round($noteFinale, 2) . " / 20";
?>
