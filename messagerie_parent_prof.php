<?php
session_start();
require_once 'includes/db.php';


// Vérifie si parent ou prof connecté
$is_parent = isset($_SESSION['parent_id']);
$is_prof = isset($_SESSION['prof_id']);

if (!$is_parent && !$is_prof) {
    exit("Accès refusé.");
}

$mon_id = $is_parent ? $_SESSION['parent_id'] : $_SESSION['prof_id'];
$type_utilisateur = $is_parent ? 'parent' : 'prof';

// Envoi d’un message
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['destinataire_id'], $_POST['message'])) {
    $dest_id = $_POST['destinataire_id'];
    $contenu = trim($_POST['message']);

    if ($contenu) {
        if ($is_parent) {
            $stmt = $pdo->prepare("INSERT INTO messagerie_parent_prof (parent_id, prof_id, expediteur, message) VALUES (?, ?, 'parent', ?)");
            $stmt->execute([$mon_id, $dest_id, $contenu]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO messagerie_parent_prof (parent_id, prof_id, expediteur, message) VALUES (?, ?, 'prof', ?)");
            $stmt->execute([$dest_id, $mon_id, $contenu]);
        }
        exit("Message envoyé");
    }
}

// Récupération des messages avec un interlocuteur
if (isset($_GET['load_messages']) && isset($_GET['id'])) {
    $autre_id = $_GET['id'];

    $query = "
        SELECT * FROM messagerie_parent_prof
        WHERE 
          (parent_id = ? AND prof_id = ?)
        ORDER BY date_envoi ASC
    ";
    $stmt = $pdo->prepare($query);
    if ($is_parent) {
        $stmt->execute([$mon_id, $autre_id]);
    } else {
        $stmt->execute([$autre_id, $mon_id]);
    }
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// Liste des destinataires
if ($is_parent) {
    $destinataires = $pdo->query("SELECT id, nom, prenom FROM prof")->fetchAll();
} else {
    $destinataires = $pdo->query("SELECT id, nom, prenom FROM parent")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Messagerie <?= $is_parent ? "Parent-Prof" : "Prof-Parent" ?></title>
  <style>
    body { display: flex; font-family: Arial; height: 100vh; margin: 0; }
    .users { width: 25%; background: #eee; padding: 15px; overflow-y: auto; }
    .users div { padding: 10px; cursor: pointer; border-bottom: 1px solid #ccc; }
    .users div:hover { background: #ddd; }
    .chat { flex: 1; padding: 20px; display: flex; flex-direction: column; background: #f5f5f5; }
    .messages { flex: 1; background: white; padding: 10px; border-radius: 10px; overflow-y: auto; margin-bottom: 10px; }
    .message { padding: 8px; margin: 5px 0; border-radius: 10px; max-width: 60%; }
    .sent { background: #c8e6c9; margin-left: auto; }
    .received { background: #e0e0e0; margin-right: auto; }
    form { display: flex; gap: 10px; }
    textarea { flex: 1; resize: none; padding: 8px; border-radius: 5px; }
    button { padding: 8px 16px; border: none; border-radius: 5px; background: #007BFF; color: white; }
  </style>
</head>
<body>
  <div class="users">
    <h3>📋 Destinataires</h3>
    <?php foreach ($destinataires as $d): ?>
      <div onclick="choisir(<?= $d['id'] ?>, '<?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?>')">
        <?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="chat">
    <h3 id="interlocuteur">Sélectionnez un destinataire</h3>
    <div id="messages" class="messages"></div>

    <form id="formMessage" style="display:none;">
      <input type="hidden" id="destinataire_id" name="destinataire_id">
      <textarea name="message" required placeholder="Votre message..."></textarea>
      <button>Envoyer</button>
    </form>
  </div>

  <script>
    let destinataireId = null;
    const form = document.getElementById("formMessage");
    const messagesDiv = document.getElementById("messages");
    const destinataireInput = document.getElementById("destinataire_id");
    const interlocuteurNom = document.getElementById("interlocuteur");

    function choisir(id, nom) {
      destinataireId = id;
      destinataireInput.value = id;
      interlocuteurNom.textContent = "💬 Discussion avec " + nom;
      form.style.display = "flex";
      chargerMessages();
    }

    function chargerMessages() {
      if (!destinataireId) return;
      fetch("?load_messages=1&id=" + destinataireId)
        .then(res => res.json())
        .then(data => {
          messagesDiv.innerHTML = "";
          data.forEach(msg => {
            const div = document.createElement("div");
            div.className = "message " + (msg.expediteur === "<?= $type_utilisateur ?>" ? "sent" : "received");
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
