<?php
session_start();
require_once 'config/pdoconfig.php';
require_once 'library/cashiering_lib.php';

// Vérifier la connexion à la base de données
if (!isset($DB_con)) {
    die("La connexion à la base de données a échoué");
}

try {
    // Création d'une nouvelle instance
    $pdo = new get_item($DB_con);

    // Requête pour obtenir le dernier numéro de facture
    $query = "SELECT invoice_number FROM invoice ORDER BY transaction_id DESC LIMIT 1";
    $stmt = $DB_con->prepare($query);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $last_number = intval($row['invoice_number']);
        $new_number = str_pad($last_number + 1, 10, '0', STR_PAD_LEFT);
    } else {
        $new_number = '0000000001';
    }
    
    // Redirection vers sales.php avec le nouveau numéro
    header('Location: sales.php?invoice=' . $new_number);
    exit();
    
} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}
?>
