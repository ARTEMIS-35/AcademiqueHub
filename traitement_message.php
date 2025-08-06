<?php
session_start();

// Connexion à la BDD
require_once 'includes/db.php';


// Vérifie que l’utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    die('Vous devez être connecté pour envoyer un message.');
}

// Récupère et sécurise les données envoyées
$expediteur_id = $_SESSION['user_id'];
$destinataire_id = isset($_POST['destinataire_id']) ? intval($_POST['destinataire_id']) : 0;
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($destinataire_id <= 0 || empty($message)) {
    die('Veuillez remplir tous les champs.');
}

// Prépare la requête pour insérer le message
$stmt = $pdo->prepare("INSERT INTO messagerie (expediteur_id, destinataire_id, message) VALUES (?, ?, ?)");
$result = $stmt->execute([$expediteur_id, $destinataire_id, $message]);

if ($result) {
    echo "Message envoyé avec succès !";
    // Tu peux rediriger vers une autre page si tu veux
    // header('Location: messages.php');
    // exit;
} else {
    echo "Erreur lors de l'envoi du message.";
}
?>
