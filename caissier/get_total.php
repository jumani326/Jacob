<?php
require 'includes/config.php';

if(isset($_POST['invoice_number'])) {
    $invoice = $_POST['invoice_number'];
    echo isset($invoice) ? $pdo->get_total_payment($invoice) : '0.00';
}
?>
