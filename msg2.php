<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) exit("Connectez-vous.");
$user_id = $_SESSION['user_id'];

// Envoi du message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'], $_POST['destinataire_id'])) {
    $stmt = $pdo->prepare("INSERT INTO messagerie (expediteur_id, destinataire_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $_POST['destinataire_id'], $_POST['message']]);
    exit("Message envoyé");
}

// Récupérer les messages
if (isset($_GET['load_messages']) && isset($_GET['destinataire_id'])) {
    // Marquer comme lus tous les messages reçus de cet interlocuteur
    $mark = $pdo->prepare("UPDATE messagerie SET lu = 1 WHERE destinataire_id = ? AND expediteur_id = ? AND lu = 0");
    $mark->execute([$user_id, $_GET['destinataire_id']]);

    $stmt = $pdo->prepare("
        SELECT m.*, u.nom, u.prenom FROM messagerie m
        JOIN user u ON m.expediteur_id = u.id
        WHERE (m.expediteur_id = ? AND m.destinataire_id = ?)
           OR (m.expediteur_id = ? AND m.destinataire_id = ?)
        ORDER BY m.date_envoi ASC
    ");
    $stmt->execute([$user_id, $_GET['destinataire_id'], $_GET['destinataire_id'], $user_id]);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($stmt->fetchAll());
    exit;
}

// Récupérer tous les utilisateurs (sauf soi-même)
$stmt = $pdo->prepare("SELECT id, nom, prenom FROM user WHERE id != ?");
$stmt->execute([$user_id]);
$utilisateurs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <script>
  const currentUserId = <?= json_encode($user_id) ?>;
  </script>
  <meta charset="UTF-8">
  <title>Messagerie</title>
  <style>
    body { display: flex; font-family: Arial; margin: 0; height: 100vh; }
    .users { width: 25%; background: #eee; padding: 20px; overflow-y: auto; }
    .users div { cursor: pointer; padding: 10px; border-bottom: 1px solid #ccc; }
    .users div:hover { background: #ddd; }
    .chat { flex: 1; display: flex; flex-direction: column; padding: 20px; background: #f5f5f5; }
    .messages { flex: 1; overflow-y: auto; background: #fff; padding: 10px; border-radius: 10px; margin-bottom: 10px; }
    .message { position: relative; padding: 8px 12px; margin: 5px 0; border-radius: 10px; max-width: 70%; }
    .sent { background: #DCF8C6; margin-left: auto; }
    .received { background: #E4E6EB; margin-right: auto; }
    .sent.read::after { content: '✓✓'; font-size: 12px; color: #0b5; position: absolute; bottom: 4px; right: 8px; }
    form { display: flex; gap: 10px; }
    textarea { flex: 1; border-radius: 5px; padding: 8px; resize: none; }
    button { background: #007BFF; color: white; padding: 8px 16px; border: none; border-radius: 5px; }
  </style>
</head>
<body>
  <div class="users">
    <h3>👥 Utilisateurs</h3>
    <?php foreach ($utilisateurs as $user): ?>
      <div onclick="choisirDestinataire(<?= $user['id'] ?>, '<?= $user['nom'] . ' ' . $user['prenom'] ?>')">
        <?= htmlspecialchars($user['nom']) . ' ' . htmlspecialchars($user['prenom']) ?>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="chat">
    <h3 id="nomInterlocuteur">Sélectionnez un utilisateur</h3>
    <div class="messages" id="messages"></div>

    <form id="formMessage" style="display:none">
      <input type="hidden" name="destinataire_id" id="destinataire_id">
      <textarea name="message" placeholder="Votre message..." required></textarea>
      <button type="submit">Envoyer</button>
    </form>
  </div>

  <script>
    let destinataireId = null;
    const messagesDiv = document.getElementById("messages");
    const form = document.getElementById("formMessage");
    const formDestId = document.getElementById("destinataire_id");
    const nomInterlocuteur = document.getElementById("nomInterlocuteur");

    function choisirDestinataire(id, nom) {
      destinataireId = id;
      nomInterlocuteur.textContent = `💬 Discussion avec ${nom}`;
      formDestId.value = id;
      form.style.display = 'flex';
      loadMessages();
    }

    function loadMessages() {
      if (!destinataireId) return;
      fetch(`?load_messages=1&destinataire_id=${destinataireId}`)
        .then(res => res.json())
        .then(data => {
          messagesDiv.innerHTML = '';
          data.forEach(msg => {
            const div = document.createElement('div');
            const isSent = (parseInt(msg.expediteur_id, 10) === parseInt(currentUserId, 10));
            div.className = 'message ' + (isSent ? 'sent' : 'received') + (isSent && parseInt(msg.lu, 10) === 1 ? ' read' : '');
            div.textContent = msg.message;
            messagesDiv.appendChild(div);
          });
          messagesDiv.scrollTop = messagesDiv.scrollHeight;
        });
    }

    document.getElementById("formMessage").addEventListener("submit", e => {
      e.preventDefault();
      const formData = new FormData(form);
      fetch("", { method: "POST", body: formData })
        .then(() => {
          form.message.value = "";
          loadMessages();
        });
    });

    setInterval(loadMessages, 3000);
  </script>
</body>
</html>
