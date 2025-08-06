<?php
require_once 'includes/db.php';

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = $_POST['nom'] ?? null;
        $prenom = $_POST['prenom'] ?? null;
        $email = $_POST['email'] ?? null;
        $age = $_POST['age'] ?? null;
        $numero = $_POST['numero'] ?? null;
        $niveau = $_POST['niveau'] ?? null;
        $parent_id = $_POST['parent_matricule'] ?? null;
        $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);

        if ($nom && $prenom && $email && $age && $numero && $niveau && $parent_id) {
            // Vérifier que le parent existe
            $check = $pdo->prepare("SELECT id FROM parent WHERE id = ?");
            $check->execute([$parent_id]);
            if ($check->rowCount() === 0) {
                echo "❌ Matricule du parent invalide.";
                exit;
            }

            $sql = "INSERT INTO user (nom, prenom, email, age, numero, mdp, niveau, parent_id) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $prenom, $email, $age, $numero, $mdp, $niveau, $parent_id]);

            echo "✅ Inscription réussie !";
        } else {
            echo "⚠️ Veuillez remplir tous les champs.";
        }
    }

} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire d'inscription</title>
    <style>   body {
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
        }</style>
</head>
<body>
<form method="POST">
    <!-- Champ matricule (id du parent) -->
    <label for="parent_matricule">Matricule du parent :</label>
    <input type="number" id="parent_matricule" name="parent_matricule" required>

    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" required>

    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" required>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required>

    <label for="age">Âge :</label>
    <input type="number" id="age" name="age" required>

    <label for="numero">Numéro :</label>
    <input type="tel" id="numero" name="numero" required>

    <label for="mdp">Mot de passe :</label>
    <input type="password" id="mdp" name="mdp" required>

    <label for="niveau">Classe :</label>
    <select id="niveau" name="niveau" required>
        <option value="">-- Sélectionner une classe --</option>
        <option value="6e">6e</option>
        <option value="5e">5e</option>
        <option value="4e">4e</option>
        <option value="3e">3e</option>
        <option value="2nde">2nde</option>
        <option value="1ère">1ère</option>
        <option value="Terminale">Terminale</option>
        <option value="L1">L1</option>
        <option value="L2">L2</option>
        <option value="L3">L3</option>
        <option value="M1">M1</option>
        <option value="M2">M2</option>
    </select>

    <button type="submit">S'inscrire</button>
</form>
    
</body>
</html>