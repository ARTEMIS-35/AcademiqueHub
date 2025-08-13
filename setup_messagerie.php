<?php
require_once __DIR__ . '/includes/db.php';

try {
    // Création de la table si elle n'existe pas
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS messagerie (
            id INT AUTO_INCREMENT PRIMARY KEY,
            expediteur_id INT NOT NULL,
            destinataire_id INT NOT NULL,
            message TEXT NOT NULL,
            date_envoi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            lu TINYINT(1) NOT NULL DEFAULT 0,
            INDEX idx_conversation (expediteur_id, destinataire_id, date_envoi),
            INDEX idx_dest_non_lu (destinataire_id, lu)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    // Helpers
    $columnExists = function (PDO $pdo, string $table, string $column): bool {
        $sql = "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$table, $column]);
        return (int)$stmt->fetchColumn() > 0;
    };

    $indexExists = function (PDO $pdo, string $table, string $indexName): bool {
        $sql = "SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$table, $indexName]);
        return (int)$stmt->fetchColumn() > 0;
    };

    // Ajouter les colonnes manquantes si besoin
    if (!$columnExists($pdo, 'messagerie', 'date_envoi')) {
        $pdo->exec("ALTER TABLE messagerie ADD COLUMN date_envoi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER message");
    }
    if (!$columnExists($pdo, 'messagerie', 'lu')) {
        $pdo->exec("ALTER TABLE messagerie ADD COLUMN lu TINYINT(1) NOT NULL DEFAULT 0 AFTER date_envoi");
    }

    // Ajouter les index manquants si besoin
    if (!$indexExists($pdo, 'messagerie', 'idx_conversation')) {
        $pdo->exec("ALTER TABLE messagerie ADD INDEX idx_conversation (expediteur_id, destinataire_id, date_envoi)");
    }
    if (!$indexExists($pdo, 'messagerie', 'idx_dest_non_lu')) {
        $pdo->exec("ALTER TABLE messagerie ADD INDEX idx_dest_non_lu (destinataire_id, lu)");
    }

    echo "OK: Table messagerie prête.";
} catch (Throwable $e) {
    http_response_code(500);
    echo "Erreur setup_messagerie: " . $e->getMessage();
}