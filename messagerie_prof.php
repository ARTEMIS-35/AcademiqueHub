<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['prof_id'])) exit("Connectez-vous.");
$prof_id = $_SESSION['prof_id'];

// Envoi du message
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['destinataire_id'], $_POST['destinataire_type'], $_POST['message'])) {
    $stmt = $pdo->prepare("
        INSERT INTO messagerie_prof (expediteur_id, expediteur_type, destinataire_id, destinataire_type, message)
        VALUES (?, 'prof', ?, ?, ?)
    ");
    $stmt->execute([$prof_id, $_POST['destinataire_id'], $_POST['destinataire_type'], $_POST['message']]);
    exit("Message envoyé.");
}

// Récupération des messages avec une personne
if (isset($_GET['load_messages'], $_GET['id'], $_GET['type'])) {
    $stmt = $pdo->prepare("
        SELECT * FROM messagerie_generale
        WHERE 
            (expediteur_id = :me AND expediteur_type = 'prof' AND destinataire_id = :them AND destinataire_type = :them_type)
            OR 
            (expediteur_id = :them AND expediteur_type = :them_type AND destinataire_id = :me AND destinataire_type = 'prof')
        ORDER BY date_envoi
    ");
    $stmt->execute([
        'me' => $prof_id,
        'them' => $_GET['id'],
        'them_type' => $_GET['type']
    ]);
    echo json_encode($stmt->fetchAll());
    exit;
}

// Récupération des utilisateurs (élèves, parents, profs sauf soi)
$eleves = $pdo->query("SELECT id, nom, prenom FROM user")->fetchAll(PDO::FETCH_ASSOC);
$parents = $pdo->query("SELECT id, nom, prenom FROM parent")->fetchAll(PDO::FETCH_ASSOC);
$profs = $pdo->prepare("SELECT id, nom, prenom FROM prof WHERE id != ?");
$profs->execute([$prof_id]);
$profs = $profs->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Messagerie Professeur</title>
  <style>
    body { display: flex; font-family: Arial; margin: 0; height: 100vh; }
    .users { width: 25%; background: #eee; padding: 20px; overflow-y: auto; }
    .users div { cursor: pointer; padding: 10px; border-bottom: 1px solid #ccc; }
    .users div:hover { background: #ddd; }
    .chat { flex: 1; display: flex; flex-direction: column; padding: 20px; background: #f5f5f5; }
    .messages { flex: 1; overflow-y: auto; background: #fff; padding: 10px; border-radius: 10px; margin-bottom: 10px; }
    .message { padding: 8px 12px; margin: 5px 0; border-radius: 10px; max-width: 70%; }
    .sent { background: #DCF8C6; margin-left: auto; }
    .received { background: #E4E6EB; margin-right: auto; }
    form { display: flex; gap: 10px; }
    textarea { flex: 1; border-radius: 5px; padding: 8px; resize: none; }
    button { background: #007BFF; color: white; padding: 8px 16px; border: none; border-radius: 5px; }
  </style>
</head>
<body>
  <div class="users">
    <h3>👨‍🎓 Élèves</h3>
    <?php foreach ($eleves as $e): ?>
      <div onclick="choisir(<?= $e['id'] ?>, 'user', '<?= htmlspecialchars($e['prenom'].' '.$e['nom']) ?>')">
        <?= htmlspecialchars($e['prenom'].' '.$e['nom']) ?>
      </div>
    <?php endforeach; ?>
    <h3>👨‍👩‍👧 Parents</h3>
    <?php foreach ($parents as $p): ?>
      <div onclick="choisir(<?= $p['id'] ?>, 'parent', '<?= htmlspecialchars($p['prenom'].' '.$p['nom']) ?>')">
        <?= htmlspecialchars($p['prenom'].' '.$p['nom']) ?>
      </div>
    <?php endforeach; ?>
    <h3>👨‍🏫 Profs</h3>
    <?php foreach ($profs as $pr): ?>
      <div onclick="choisir(<?= $pr['id'] ?>, 'prof', '<?= htmlspecialchars($pr['prenom'].' '.$pr['nom']) ?>')">
        <?= htmlspecialchars($pr['prenom'].' '.$pr['nom']) ?>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="chat">
    <h3 id="nomInterlocuteur">Sélectionnez un utilisateur</h3>
    <div class="messages" id="messages"></div>

    <form id="formMessage" style="display:none">
      <input type="hidden" name="destinataire_id" id="destinataire_id">
      <input type="hidden" name="destinataire_type" id="destinataire_type">
      <textarea name="message" placeholder="Votre message..." required></textarea>
      <button type="submit">Envoyer</button>
    </form>
  </div>

  <script>
    let dest_id = null, dest_type = null;
    const messagesDiv = document.getElementById("messages");
    const form = document.getElementById("formMessage");
    const nomInterlocuteur = document.getElementById("nomInterlocuteur");

    function choisir(id, type, nom) {
      dest_id = id;
      dest_type = type;
      document.getElementById("destinataire_id").value = id;
      document.getElementById("destinataire_type").value = type;
      nomInterlocuteur.textContent = `💬 Discussion avec ${nom}`;
      form.style.display = 'flex';
      chargerMessages();
    }

    function chargerMessages() {
      if (!dest_id || !dest_type) return;
      fetch(`?load_messages=1&id=${dest_id}&type=${dest_type}`)
        .then(res => res.json())
        .then(data => {
          messagesDiv.innerHTML = '';
          data.forEach(msg => {
            const div = document.createElement('div');
            div.className = 'message ' + (msg.expediteur_type === 'prof' ? 'sent' : 'received');
                         div.textContent = msg.message;
            messagesDiv.appendChild(div);
          });
          messagesDiv.scrollTop = messagesDiv.scrollHeight;
        });
    }

    form.addEventListener("submit", e => {
      e.preventDefault();
      const data = new FormData(form);
      fetch("", { method: "POST", body: data })
        .then(() => {
          form.message.value = "";
          chargerMessages();
        });
    });

    setInterval(chargerMessages, 4000);
  </script>
</body>
</html>
