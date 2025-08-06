<?php
// Connexion à la base de données
require_once 'includes/db.php';

$message = ''; // 🔹 On initialise la variable message

try {
    

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom     = $_POST['nom'] ?? null;
        $prenom  = $_POST['prenom'] ?? null;
        $email   = $_POST['email'] ?? null;
        $numero  = $_POST['numero'] ?? null;
        $mdp     = $_POST['mdp'] ?? null;
        $niveau  = $_POST['niveau'] ?? null;
        $matière = $_POST['matière'] ?? null;

        if ($nom && $prenom && $email && $numero && $mdp && $niveau && $matière) {
            $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);

            $sql = "INSERT INTO prof (nom, prenom, email, numero, mdp, niveau, matière) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $prenom, $email, $numero, $mdpHash, $niveau, $matière]);

            $parentId = $pdo->lastInsertId();

            $message = "✅ Pof inscrit avec succès. ID du prof: <strong>$parentId</strong>";
        } else {
            $message = "⚠️ Veuillez remplir tous les champs.";
        }
    }

} catch (PDOException $e) {
    $message = "❌ Erreur : " . $e->getMessage();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Parent</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 20px;
        }
        form {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input {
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
            cursor: pointer;
        }
        .message {
            width: 400px;
            margin: 10px auto;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Formulaire d'inscription Professeur</h2>

<?php if ($message): ?>
    <div class="message <?= $parent_id ? 'success' : 'error' ?>">
        <?= $message ?>
    </div>
<?php endif; ?>

<form method="POST">
  <label>Nom :</label><input type="text" name="nom" required><br>
  <label>Prénom :</label><input type="text" name="prenom" required><br>
  <label>Email :</label><input type="email" name="email" required><br>
  <label>Numéro :</label><input type="tel" name="numero" required><br>
  <label>Matière :</label><input type="matière" name="matière" required><br>
  <label>Niveau :</label><input type="niveau" name="niveau" required><br>
  <label>Mot de passe :</label><input type="password" name="mdp" required><br>
  <button type="submit">Créer le parent</button>
</form>


    <button type="submit">S'inscrire</button>
</form>

</body>
</html>
