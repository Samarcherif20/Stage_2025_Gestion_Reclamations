<?php
include_once('Backend/database/config.php');
session_start();

$emailError = "";
$passwordError = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = trim($_POST['mot_de_passe']);

    if (empty($email)) {
        $emailError = "Email is required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format!";
    }

    if (empty($mot_de_passe)) {
        $passwordError = "Password is required!";
    }

    if (empty($emailError) && empty($passwordError)) {
       
        $db = new Connexion();
        $pdo = $db->pdo;

        $sql = "SELECT idE, mot_de_passe, fonction, nom, prenom FROM employés WHERE email = ? LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $employe = $stmt->fetch();

            if (password_verify($mot_de_passe, $employe['mot_de_passe'])) {
                $_SESSION['userId'] = $employe['idE'];
                $_SESSION['user_name'] = $employe['nom'] . ' ' . $employe['prenom'];
                // Increment the login count
        $sqlUpdate = "UPDATE employés SET login_count = login_count + 1 WHERE idE = ?";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute([$employe['idE']]);

                if (strpos(strtolower($employe['fonction']), 'admin') !== false) {
                    $_SESSION['isAdmin'] = true;
                    header('Location: Frontend/pages/acceuilAdmin.php');
                    exit();
                } else {
                    $_SESSION['isAdmin'] = false;
                    header('Location: Frontend/pages/acceuilEmployee.php');
                    exit();
                }
            } else {
                $passwordError = "Incorrect password!";
            }
        } else {
            $emailError = "No account found with this email!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Softwares - Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="Frontend/css/style.css">
</head>
<body>
    <div class="animated-background">
        <div class="wrapper">
            <div class="login-wrapper appear-from-right">
                <h2 class="login-header">Login</h2>
                <form class="login-form" method="post" action="index.php">
                    <!-- Email  -->
                    <div class="input-wrapper">
                        <i class="icon fas fa-user"></i>
                        <input 
                            type="text" class="input-field" placeholder=" " id="email" name="email" 
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" >
                        <label for="email" class="label">Email</label>
                        <?php if (!empty($emailError)) : ?>
                            <p class="error-message"><?= $emailError ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Password  -->
                    <div class="input-wrapper">
                        <i class="icon fas fa-lock"></i>
                        <input 
                            type="password" class="input-field" placeholder=" " id="mot_de_passe" name="mot_de_passe" >
                        <label for="mot_de_passe" class="label">Password</label>
                        <?php if (!empty($passwordError)) : ?>
                            <p class="error-message"><?= $passwordError ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="login-check">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="rememberMe"> Remember me
                        </label>
                        <button type="submit" class="input-login">Log In</button>
                        <a href="forgetPassword.php" class="forgot-password">Forgot Password?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
