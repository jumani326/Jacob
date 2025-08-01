<?php
session_start();
include('config/config.php');

// Hachage des mots de passe si le bouton est cliqué
if (isset($_POST['hash_passwords'])) {
    // Récupérer les utilisateurs avec des mots de passe non hachés
    $query = "SELECT admin_id, admin_password FROM t_admin";
    $result = $mysqli->query($query);

    // Parcourir les résultats et hacher chaque mot de passe
    while ($row = $result->fetch_assoc()) {
        $admin_id = $row['admin_id'];
        $plain_password = $row['admin_password'];

        // Appliquer le hachage sha1(md5())
        $hashed_password = sha1(md5($plain_password));

        // Mettre à jour le mot de passe haché dans la base de données
        $update_query = "UPDATE t_admin SET admin_password = ? WHERE admin_id = ?";
        $stmt = $mysqli->prepare($update_query);
        $stmt->bind_param('ss', $hashed_password, $admin_id);
        $stmt->execute();
    }

    // Message de succès
    $success = "Tous les mots de passe ont été hachés avec succès.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hashage des mots de passe</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Hachage des mots de passe</h4>
                        <p class="card-text">Cliquez sur le bouton ci-dessous pour hacher les mots de passe existants dans la base de données.</p>

                        <!-- Afficher un message de succès si le hachage a été effectué -->
                        <?php if (isset($success)) { ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo $success; ?>
                            </div>
                        <?php } ?>

                        <!-- Bouton pour déclencher le hachage -->
                        <form method="post" action="">
                            <button type="submit" name="hash_passwords" class="btn btn-primary">Hacher les mots de passe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
