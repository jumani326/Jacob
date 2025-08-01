<?php require 'includes/config.php';
	if (isset($_POST['cash_out'])) {
		$invoice_number = $_POST['invoice_number'];
		$total_amount_p = $_POST['total_payment'];
		$methode = $_POST['payment_method'];
		
		// Initialiser les variables
		$amount_paid = 0;
		$cash_change = 0;
		$Cas_id = isset($_SESSION['Cas_id']) ? $_SESSION['Cas_id'] : 1; // ID du caissier connecté
		
		// Gérer les différentes méthodes de paiement
		if ($methode === 'cash') {
			$amount_paid = $_POST['cash_tendered'];
			$cash_change = $_POST['change'];
		} else {
			// Pour les paiements mobiles (WAAFI, D-Money, CacPAY)
			$amount_paid = $total_amount_p; // Le montant payé est égal au montant total
			$cash_change = 0; // Pas de monnaie pour les paiements électroniques
		}

		// Mettre à jour la fonction pour inclure les nouvelles informations
		if ($pdo->invoice_success($invoice_number, $total_amount_p, $amount_paid, $cash_change, $Cas_id, $methode)) {
			header('location: index.php');
		}
	}
?>