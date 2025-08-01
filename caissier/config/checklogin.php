<?php
function check_login()
{
    // Vérifier si la session existe
    if (!isset($_SESSION['Cas_id']) || strlen($_SESSION['Cas_id']) == 0) {
        session_destroy();
        $host = $_SERVER['HTTP_HOST'];
        $uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $extra = "index.php";
        header("Location: http://$host$uri/$extra");
        exit;
    }

    // Vérifier le timeout de session (30 minutes)
    $timeout = 30 * 60; // 30 minutes en secondes
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        session_destroy();
        $host = $_SERVER['HTTP_HOST'];
        $uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $extra = "index.php";
        header("Location: http://$host$uri/$extra");
        exit;
    }

    // Mettre à jour le temps de dernière activité
    $_SESSION['last_activity'] = time();
}
?>
