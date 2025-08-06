<?php
// Connexion à la base de données
require_once 'includes/db.php';


try {


    // Traitement du formulaire
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = $_POST['nom'] ?? null;
        $niveau = $_POST['niveau'] ?? null;
        $prof_id = $_POST['prof_id'] ?? null;

        if ($nom && $niveau && $prof_id) {
            // Vérifie si le professeur existe
            $checkProf = $pdo->prepare("SELECT id FROM prof WHERE id = ?");
            $checkProf->execute([$prof_id]);

            if ($checkProf->fetch()) {
                // Insérer la matière
                $sql = "INSERT INTO matière (nom, niveau, prof_id) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nom, $niveau, $prof_id]);
                $message = "✅ Matière ajoutée avec succès !";
            } else {
                $message = "❌ Aucun professeur trouvé avec l'ID $prof_id.";
            }
        } else {
            $message = "⚠️ Tous les champs sont obligatoires.";
        }
    }

} catch (PDOException $e) {
    $message = "❌ Erreur de connexion ou d'exécution : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Matière</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f4; padding: 20px; }
        form {
            background-color: #fff; padding: 20px; border-radius: 10px;
            width: 400px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select {
            width: 100%; padding: 8px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            margin-top: 15px; width: 100%; padding: 10px;
            background-color: #28a745; color: white; border: none; font-size: 16px;
            border-radius: 5px;
        }
        .msg { text-align: center; margin-bottom: 10px; font-weight: bold; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Ajouter une matière</h2>

<?php if (isset($message)) echo "<div class='msg'>$message</div>"; ?>

<form method="POST">
    <label for="nom">Nom de la matière :</label>
    <input type="text" id="nom" name="nom" required>

    <label for="niveau">Niveau :</label>
    <select id="niveau" name="niveau" required>
        <option value="">-- Sélectionner --</option>
        <option value="6e">6e</option>
        <option value="5e">5e</option>
        <option value="4e">4e</option>
        <option value="3e">3e</option>
        <option value="2nde">2nde</option>
        <option value="1ère">1ère</option>
        <option value="Tle">Tle</option>
    </select>

    <label for="prof_id">ID du professeur :</label>
    <input type="number" id="prof_id" name="prof_id" required>

    <button type="submit">Ajouter</button>
</form>

</body>
</html>
