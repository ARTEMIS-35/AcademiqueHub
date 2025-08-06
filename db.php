<?php
// Affiche les erreurs PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Paramètres de connexion
$host = 'sql308.infinityfree.com';
$dbname = 'if0_39634276_rev_dev'; // vérifie bien que c’est le bon nom
$username = 'if0_39634276';
$password = 'apb8F11MToo39gv';

// Connexion PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion réussie à la base de données via PDO.";
} catch (PDOException $e) {
    die("❌ Erreur de connexion PDO : " . $e->getMessage());
}
?>
