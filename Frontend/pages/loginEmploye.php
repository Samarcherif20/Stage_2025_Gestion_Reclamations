<?php
session_start();
include_once('../../Backend/database/config.php');

$emailError = "";
$passwordError = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = trim($_POST['mot_de_passe']);

    if (empty($email)) {
        $emailError = "L'email est requis !";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Format d'email invalide !";
    }

    if (empty($mot_de_passe)) {
        $passwordError = "Le mot de passe est requis !";
    }

    if (empty($emailError) && empty($passwordError)) {
        $db = new Connexion();
        $pdo = $db->pdo;

        $sql = "SELECT idE, mot_de_passe, fonction, nom, prenom, is_deleted FROM employés WHERE email = ? LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $employe = $stmt->fetch();

            if ($employe['is_deleted'] == 1) {
                $emailError = "Ce compte a été supprimé. Veuillez contacter l'administrateur.";
            } elseif (strpos(strtolower($employe['fonction']), 'admin') !== false) {
                $passwordError = "Accès admin non autorisé ici. Veuillez utiliser la page de connexion admin.";
            } elseif (password_verify($mot_de_passe, $employe['mot_de_passe'])) {
                $_SESSION['userId'] = $employe['idE'];
                $_SESSION['user_name'] = $employe['nom'] . ' ' . $employe['prenom'];
                $_SESSION['isAdmin'] = false;

                // Incrémenter le compteur de connexion
                $sqlUpdate = "UPDATE employés SET login_count = login_count + 1 WHERE idE = ?";
                $stmtUpdate = $pdo->prepare($sqlUpdate);
                $stmtUpdate->execute([$employe['idE']]);

                header('Location: acceuilEmployee.php');
                exit();
            } else {
                $passwordError = "Mot de passe incorrect !";
            }
        } else {
            $emailError = "Aucun compte trouvé avec cet email !";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Softwares - Connexion Employé</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="animated-background">
        <div class="wrapper">
            <div class="login-container appear-from-right">
                <h2 class="login-header">
                    <i class="fas fa-user-tie"></i> Connexion Employé
                </h2>
                
                
                <form class="login-form" method="post" action="loginEmploye.php">
                    <!-- Email -->
                    <div class="input-wrapper">
                        <i class="icon fas fa-envelope"></i>
                        <input 
                            type="text" class="input-field" placeholder=" " id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        <label for="email" class="label">Email Employé </label>
                        <?php if (!empty($emailError)) : ?>
                            <p class="error-message"><i class="fas fa-exclamation-circle"></i> <?= $emailError ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Password -->
                    <div class="input-wrapper">
                        <i class="icon fas fa-key"></i>
                        <input 
                            type="password" class="input-field" placeholder=" " id="mot_de_passe" name="mot_de_passe">
                        <label for="mot_de_passe" class="label">Mot de passe</label>
                        <?php if (!empty($passwordError)) : ?>
                            <p class="error-message"><i class="fas fa-exclamation-circle"></i> <?= $passwordError ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="login-check">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="rememberMe"> Se souvenir de moi
                        </label>
                        <button type="submit" class="input-login">
                            <i class="fas fa-sign-in-alt"></i> Accés Employé
                        </button>
                        <a href="../../forgetPassword.php" class="forgot-password">
                            <i class="fas fa-question-circle"></i> Mot de passe oublié ?
                        </a>
                    </div>
                </form>
                
                <div class="admin-redirect">
                    <p>Vous êtes administrateur ? <a href="loginAdmin.php"><i class="fas fa-user-shield"></i> Connectez-vous ici</a></p>
                </div>
                <div class="activity-notice">
                    <i class="fas fa-shield-alt"></i> Accès employé seulement. Toutes les activités sont enregistrées.
                </div>
            </div>
        </div>
    </div>
    <?php if (isset($_SESSION['isAdmin'])): ?>
        <script>
            sessionStorage.clear(); 
            <?php 
            if ($_SESSION['isAdmin']) {
                echo "sessionStorage.setItem('isAdmin', 'true');";
            } else {
                echo "sessionStorage.setItem('isAdmin', 'false');";
            }
            ?>
        </script>
    <?php endif; ?>

</body>
</html>