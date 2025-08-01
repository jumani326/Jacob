<?php
session_start();
require_once 'config/pdoconfig.php';

$error = '';
$success = '';

// Traitement du formulaire d'email
if(isset($_POST['request_reset'])) {
    $email = trim($_POST['email']);
    
    try {
        $stmt = $DB_con->prepare("SELECT * FROM caissier WHERE Cas_email = :email");
        $stmt->execute(array(':email' => $email));
        $caissier = $stmt->fetch(PDO::FETCH_ASSOC);

        if($caissier && isset($caissier['code']) && !empty($caissier['code'])) {
            $success = "Veuillez entrer votre code secret personnel pour réinitialiser votre mot de passe";
        } else {
            $error = "Aucun compte trouvé avec cet email ou code secret non défini";
        }
    } catch(PDOException $e) {
        $error = "Erreur: " . $e->getMessage();
    }
}

// Traitement du formulaire de réinitialisation
if(isset($_POST['reset_password'])) {
    $email = trim($_POST['email']);
    $code = trim($_POST['code']);
    $new_password = trim($_POST['Cas_password']); // Changé pour correspondre au nom du champ du formulaire
    $confirm_password = trim($_POST['confirm_password']);
    
    if($new_password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas";
    } else {
        try {
            // D'abord vérifier si l'utilisateur existe avec cet email et ce code
            $stmt = $DB_con->prepare("SELECT * FROM caissier WHERE Cas_email = :email AND code = :code");
            $stmt->execute(array(':email' => $email, ':code' => $code));
            $caissier = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($caissier) {
                // Mettre à jour le mot de passe
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update = $DB_con->prepare("UPDATE caissier SET Cas_password = :password WHERE Cas_id = :id");
                $update->execute(array(':password' => $hashed_password, ':id' => $caissier['Cas_id']));
                
                // Enregistrer dans la session que le mot de passe a été réinitialisé
                $_SESSION['password_reset'] = true;
                $success = "Votre mot de passe a été réinitialisé avec succès";
                header("refresh:2;url=index.php");
            } else {
                // Débogage détaillé
                $debug_stmt = $DB_con->prepare("SELECT code FROM caissier WHERE Cas_email = :email");
                $debug_stmt->execute(array(':email' => $email));
                $debug_result = $debug_stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$debug_result) {
                    $error = "Aucun compte trouvé avec cet email";
                } else {
                    // Afficher les valeurs pour le débogage
                    $error = "Débogage: <br>" .
                            "Code fourni: '" . htmlspecialchars($code) . "' (longueur: " . strlen($code) . ")<br>" .
                            "Code en BD: '" . htmlspecialchars($debug_result['code']) . "' (longueur: " . strlen($debug_result['code']) . ")'";
                    
                    // Vérifier les espaces
                    if (trim($code) === trim($debug_result['code'])) {
                        $error .= "<br>Les codes sont identiques après trim()";
                    }
                }
            }
        } catch(PDOException $e) {
            $error = "Erreur: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réinitialisation du mot de passe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            background-color: white;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header img {
            width: 120px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="./assets/img/logo.png" alt="Logo" class="mb-4">
                <h2 class="text-primary mb-4">Réinitialisation du mot de passe</h2>
            </div>
            
            <?php if($error): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <?php if($success): ?>
            <div class="alert alert-success" role="alert">
                <?php echo $success; ?>
            </div>
            <?php endif; ?>

            <?php if(!isset($_POST['request_reset']) || $error): ?>
            <!-- Étape 1: Demande de réinitialisation -->
            <form method="POST" action="" class="mb-4">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2zm13 2.383-4.758 2.855L15 11.114v-5.73zm-.034 6.878L9.271 8.82 8 9.583 6.728 8.82l-5.694 3.44A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.739zM1 11.114l4.758-2.876L1 5.383v5.73z"/>
                            </svg>
                        </span>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>
                <button type="submit" name="request_reset" class="btn btn-primary w-100">
                    Continuer la réinitialisation
                </button>
            </form>
            <?php endif; ?>

            <?php if(isset($_POST['request_reset']) && !$error): ?>
            <!-- Étape 2: Réinitialisation du mot de passe -->
            <form method="POST" action="">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <div class="mb-3">
                    <label for="code" class="form-label">Code secret personnel</label>
                    <input type="text" class="form-control" id="code" name="code" required 
                           placeholder="Entrez votre code secret personnel">
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">Nouveau mot de passe</label>
                    <input type="password" class="form-control" id="Cas_password" name="Cas_password" required minlength="6">
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                <button type="submit" name="reset_password" class="btn btn-primary w-100">
                    Réinitialiser le mot de passe
                </button>
            </form>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="index.php" class="text-decoration-none">Retour à la connexion</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
