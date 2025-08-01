
<?php
session_start();
require_once 'config/pdoconfig.php';
require_once 'library/cashiering_lib.php';

// Définir la durée de vie de la session (30 minutes)
$session_timeout = 1800;

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['Cas_id'])) {
    echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter']);
    exit;
}

// Vérifier si la session n'a pas expiré
if (!isset($_SESSION['last_activity']) || (time() - $_SESSION['last_activity'] > $session_timeout)) {
    session_unset();
    session_destroy();
    echo json_encode(['success' => false, 'message' => 'Session expirée. Veuillez vous reconnecter.']);
    exit;
}

// Mettre à jour le temps de dernière activité
$_SESSION['last_activity'] = time();

// Créer l'instance de la classe get_item
$pdo = new get_item($DB_con);

if (isset($_POST['add'])) {
    try {
        $barcode = $_POST['barcode'];
        $invoice = $_POST['invoice_number'];
        $quantity = $_POST['quantity'];

        $product = $pdo->get_product($barcode);

        if ($product && is_array($product)) {
            extract($product);

            if ($item_quantity < $quantity) {
                echo json_encode(['success' => false, 'message' => 'Stock insuffisant']);
                exit;
            }

            $total_amount = $item_price * $quantity;
            $prevat = $total_amount * 0.12;
            $vat = round($prevat, 2);
            $t_price = $total_amount + $vat;
            $total_price = round($t_price, 2);

            $result = $pdo->insert_invoice_detail($invoice, $item_id, $quantity, $item_price, $total_amount, $vat, $total_price);
            if ($result) {
                $update_result = $pdo->update_stock_out_item_quantity($item_id, $quantity);
                if ($update_result) {
                    $_SESSION['last_activity'] = time(); // Update last activity time
                    echo json_encode(['success' => true, 'message' => 'Produit ajouté avec succès']);
                    exit;
                }
            }
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout du produit']);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
            exit;
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}
?>
