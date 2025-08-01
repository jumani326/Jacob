<?php
session_start();

// Définir la durée de vie de la session (30 minutes)
$session_timeout = 1800; // 30 minutes en secondes

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['Cas_id'])) {
    header("Location: index.php");
    exit;
}

// Vérifier si le temps de dernière activité est défini et valide
if (!isset($_SESSION['last_activity']) || (time() - $_SESSION['last_activity'] > $session_timeout)) {
    session_unset();
    session_destroy();
    header("Location: index.php?error=expired");
    exit;
}

// Mettre à jour le temps de dernière activité
$_SESSION['last_activity'] = time();

// Récupérer les informations du caissier
$Cas_id = $_SESSION['Cas_id'];
$cas_name = $_SESSION['cas_name'];
?>
