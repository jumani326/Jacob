<?php
include 'config/config.php';
include 'config/pdoconfig.php';

header('Content-Type: application/json');

if(isset($_GET['term'])) {
    $search = $_GET['term'];
    
    try {
        $stmt = $DB_con->prepare("SELECT item_id, item_code, item_name, item_quantity, item_price 
                                 FROM tbl_items 
                                 WHERE item_code LIKE :search 
                                 OR item_name LIKE :search 
                                 LIMIT 10");
                                 
        $stmt->execute(['search' => '%'.$search.'%']);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $data = array();        <?php
        <?php
        include 'config/config.php';
        include 'config/pdoconfig.php';
        
        header('Content-Type: application/json');
        
        // Vérification de la session
        session_start();
        if (!isset($_SESSION['user_session'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Session non valide']);
            exit;
        }
        
        // Validation de la requête
        if (!isset($_GET['term']) || empty(trim($_GET['term']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Paramètre de recherche manquant']);
            exit;
        }
        
        $search = trim($_GET['term']);
        // Validation de la longueur minimum
        if (strlen($search) < 2) {
            http_response_code(400);
            echo json_encode(['error' => 'Le terme de recherche doit contenir au moins 2 caractères']);
            exit;
        }
        
        try {
            // Amélioration de la requête avec plus d'informations
            $stmt = $DB_con->prepare("SELECT 
                item_id, 
                item_code, 
                item_name, 
                item_quantity, 
                item_price,
                item_category,
                item_status
            FROM tbl_items 
            WHERE (item_code LIKE :search 
            OR item_name LIKE :search)
            AND item_status = 'active'
            ORDER BY 
                CASE 
                    WHEN item_code = :exact THEN 1
                    WHEN item_code LIKE :start THEN 2
                    ELSE 3
                END,
                item_name ASC 
            LIMIT 10");
            
            $stmt->execute([
                'search' => '%' . $search . '%',
                'exact' => $search,
                'start' => $search . '%'
            ]);
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($results)) {
                echo json_encode([
                    'error' => 'Aucun résultat trouvé',
                    'empty' => true
                ]);
                exit;
            }
            
            $data = array();
            foreach($results as $row) {
                // Formatage du prix avec 2 décimales
                $formattedPrice = number_format($row['item_price'], 2, '.', ',');
                
                // Ajout d'informations sur le stock
                $stockStatus = '';
                if ($row['item_quantity'] <= 0) {
                    $stockStatus = 'rupture';
                } elseif ($row['item_quantity'] <= 5) {
                    $stockStatus = 'faible';
                }
                
                $data[] = array(
                    'id' => $row['item_id'],
                    'value' => $row['item_name'],
                    'label' => $row['item_code'] . ' - ' . $row['item_name'],
                    'price' => $formattedPrice,
                    'code' => $row['item_code'],
                    'quantity' => $row['item_quantity'],
                    'category' => $row['item_category'],
                    'stockStatus' => $stockStatus
                );
            }
            
            echo json_encode([
                'success' => true,
                'data' => $data,
                'count' => count($data)
            ]);
            
        } catch(PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            // Log l'erreur dans un fichier
            error_log("Database Error in search_items.php: " . $e->getMessage());
        }        // Ajouter à la fin du script, juste avant la dernière balise </script>
        $(document).on('keydown', function(e) {
            // Alt + N : Nouvelle facture
            if (e.altKey && e.keyCode === 78) {
                e.preventDefault();
                window.location.href = 'generate_invoice.php';
            }
            
            // Alt + P : Focus sur le champ de paiement
            if (e.altKey && e.keyCode === 80) {
                e.preventDefault();
                $('#cash_tendered').focus();
            }
            
            // Echap : Fermer le modal
            if (e.keyCode === 27) {
                $('#cash_out').modal('hide');
            }
        });
        foreach($results as $row) {
            $data[] = array(
                'id' => $row['item_id'],
                'value' => $row['item_name'],
                'label' => $row['item_code'] . ' - ' . $row['item_name'],
                'price' => $row['item_price'],
                'code' => $row['item_code'],
                'quantity' => $row['item_quantity']
            );
        }
        
        echo json_encode($data);
    } catch(PDOException $e) {
        echo json_encode(array('error' => 'Database error: ' . $e->getMessage()));
    }
}
?>
