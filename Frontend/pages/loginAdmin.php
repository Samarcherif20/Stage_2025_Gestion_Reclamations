<?php
include_once('../../Backend/database/config.php');
session_start();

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
            $admin = $stmt->fetch();

            if ($admin['is_deleted'] == 1) {
                $emailError = "Ce compte administrateur a été supprimé. Accès refusé.";
            } elseif (strpos(strtolower($admin['fonction']), 'admin') === false) {
                $passwordError = "Accès refusé. Seuls les administrateurs peuvent se connecter ici.";
            } elseif (password_verify($mot_de_passe, $admin['mot_de_passe'])) {
                $_SESSION['adminId'] = $admin['idE'];
                $_SESSION['admin_name'] = $admin['nom'] . ' ' . $admin['prenom'];
                $_SESSION['isAdmin'] = true;
                
                $sqlUpdate = "UPDATE employés SET login_count = login_count + 1 WHERE idE = ?";
                $stmtUpdate = $pdo->prepare($sqlUpdate);
                $stmtUpdate->execute([$admin['idE']]);

                header('Location: acceuilAdmin.php');
                exit();
            } else {
                $passwordError = "Mot de passe incorrect !";
            }
        } else {
            $emailError = "Aucun compte administrateur trouvé avec cet email !";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Système de Réclamation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/stylee.css">

</head>
<body>
    <div class="login-wrapper">
        <div class="image-side">
            <img src="../images/admin.png" alt="Admin Illustration">
        </div>
        
        <div class="form-side">
            <div class="login-container">
                <h1><i class="fas fa-user-shield"></i> Connexion Administrateur</h1>
                
                <div class="security-alert">
                    <i class="fas fa-exclamation-triangle"></i> Zone sécurisée. Accès strictement réservé au personnel autorisé.
                </div>
                
                <form class="login-form" method="post" action="loginAdmin.php">
                    <div class="input-group">
                        <label for="email">Email Administrateur</label>
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="admin@entreprise.com"  value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        <?php if (!empty($emailError)) : ?>
                            <p class="error-message"><i class="fas fa-exclamation-circle"></i> <?= $emailError ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="input-group">
                        <label for="mot_de_passe">Mot de passe</label>
                        <i class="fas fa-key"></i>
                        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required>
                        <?php if (!empty($passwordError)) : ?>
                            <p class="error-message"><i class="fas fa-exclamation-circle"></i> <?= $passwordError ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="remember-me">
                    <label class="remember-me">
                            <input type="checkbox" name="remember" id="rememberMe"> Se souvenir de moi
                        </label>
                    </div>
                    
                    <button type="submit">
                        <i class="fas fa-sign-in-alt"></i> Accés Admin
                    </button>
                    
                    <div class="forgot-password">
                        <a href="../../forgetPassword.php"><i class="fas fa-question-circle"></i> Mot de passe oublié ?</a>
                    </div>
                    <hr>
                </form>
                
                <div class="employee-redirect">
                    <p>Vous êtes employé ? <a href="loginEmploye.php"><i class="fas fa-user-tie"></i> Connectez-vous ici</a></p>
                </div>
                
                <div class="activity-notice">
                    <i class="fas fa-shield-alt"></i> Toutes les activités administratives sont journalisées.
                </div>
            </div>
        </div>
    </div>
    <?php if (isset($_SESSION['isAdmin'])): ?>
        <script>
            sessionStorage.clear(); /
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