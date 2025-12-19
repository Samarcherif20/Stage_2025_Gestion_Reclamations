<?php
<<<<<<< HEAD
session_start();
include_once(__DIR__ . '/Backend/database/config.php');

$message = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='alert alert-soft-danger' role='alert'>
                      <i class='fas fa-exclamation-circle me-2'></i>
                      Adresse email invalide. Veuillez entrer une adresse valide.
                    </div>";
    } else {
        try {
            $connexion = new Connexion();
            $pdo = $connexion->pdo;
            
            $sql = "SELECT fonction FROM employés WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // Détection du rôle admin
                $isAdmin = (strpos(strtolower($user['fonction']), 'admin') !== false);
                $_SESSION['reset_user_role'] = $isAdmin ? 'admin' : 'employee';
                //creation du token
                $token = bin2hex(random_bytes(32));
                $token_hash = hash("sha256", $token);
                $expiry = date("Y-m-d H:i:s", time() + 1800);
                
                $sql = "UPDATE employés SET token = ?, token_expirey = ? WHERE email = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$token_hash, $expiry, $email]);

                if ($stmt->rowCount() > 0) {
                    $mail = require __DIR__ . "/mailer.php";
                    $mail->setFrom("support@kiwisoftwares.net", "Kiwi Softwares");
                    $mail->addAddress($email);
                    $mail->Subject = "Reinitialisation de mot de passe";
                    
                    $reset_link = "https://".$_SERVER['HTTP_HOST']."/gestion_reclamation/reset_password.php?token=$token";
                    
                    if ($isAdmin) {
                        $reset_link .= "&role=admin";
                    }

                    $mail->isHTML(true);
                    $mail->Body = "
                        <div style='font-family:'Poppins',sans-serif;max-width:600px;padding:30px;color:#555;'>
                            <div style='text-align:center;margin-bottom:30px;'>
                                <h2 style='color:#8db385;font-weight:400;font-size:1.8rem;'>Réinitialisation de mot de passe</h2>
                                <p style='color:#888;font-size:1.1rem;'>Vous avez demandé à réinitialiser votre mot de passe</p>
                            </div>
                            <div style='background:#f9f9f9;padding:30px;border-radius:14px;text-align:center;'>
                                <a href='$reset_link' style='background:#8db385;color:white;padding:16px 40px;border-radius:50px;text-decoration:none;display:inline-block;font-weight:400;margin:20px 0;border:1px solid #7ca374;font-size:1.1rem;'>
                                    Réinitialiser mon mot de passe
                                </a>
                                <p style='color:#999;font-size:15px;'>Ce lien expirera dans 30 minutes</p>
                            </div>
                            <div style='text-align:center;margin-top:35px;color:#999;font-size:15px;'>
                                <p>Si vous n'avez pas fait cette demande, veuillez ignorer cet email</p>
                            </div>
                        </div>
                    ";
                    
                    if ($mail->send()) {
                        $message = "<div class='alert alert-success' role='alert'>
                                      <i class='fas fa-check-circle me-2'></i>
                                      Lien envoyé à $email. Vérifiez votre boîte de réception.
                                    </div>";
                        $email = "";
                    } else {
                        $message = "<div class='alert alert-danger' role='alert'>
                                      <i class='fas fa-times-circle me-2'></i>
                                      Échec de l'envoi. Veuillez réessayer.
                                    </div>";
                    }
                }
            } else {
                $message = "<div class='alert alert-soft-info' role='alert'>
                              <i class='fas fa-info-circle me-2'></i>
                              Si cet email existe, vous recevrez un lien sous peu.
                            </div>";
            }
        } catch (Exception $e) {
            $message = "<div class='alert alert-soft-danger' role='alert'>
                          <i class='fas fa-exclamation-triangle me-2'></i>
                          Une erreur technique est survenue.
                        </div>";
        }
=======
include_once(__DIR__ . '/Backend/database/config.php');

$message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $token = bin2hex(random_bytes(16)); 
    $token_hash = hash("sha256", $token); 
    $expiry = date("Y-m-d H:i:s", time() + 60 * 30); 

    $connexion = new Connexion();
    $pdo = $connexion->pdo;

    $sql = "UPDATE employés SET token = ?, token_expirey = ? WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token_hash, $expiry, $email]);

    if ($stmt->rowCount() > 0) {
        $mail = require __DIR__ . "/mailer.php";
        $mail->setFrom("your_email@gmail.com");
        $mail->addAddress($email);
        $mail->Subject = "Password Reset";
        $mail->Body = "Click <a href='http://localhost/gestion_reclamation/reset_password.php?token=$token'>here</a> to reset your password.";
        try {
            $mail->send();
            $message = "<div class='alert alert-success' role='alert'>Email de réinitialisation envoyé avec succès!</div>";
        } catch (Exception $e) {
            $message = "<div class='alert alert-danger' role='alert'>Échec de l'envoi de l'email : {$mail->ErrorInfo}</div>";
        }
    } else {
        $message = "<div class='alert alert-danger' role='alert'>Aucun email correspondant trouvé.</div>";
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Réinitialisation | Kiwi Softwares</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --soft-green: #8db385;
            --soft-green-light: #c8e0c4;
            --soft-green-lighter: #e8f3e6;
            --soft-gray: #f5f5f5;
            --soft-text: black;
            --soft-border: 1px solid rgba(0,0,0,0.05);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: white;
            color: var(--soft-text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            line-height: 1.6;
            font-size: 1rem;
        }
        
        .soft-container {
            max-width: 520px;
            width: 100%;
            margin: 0 auto;
            padding: 25px;
        }
        
        .soft-card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(10, 10, 10, 0.06);
            overflow: hidden;
            border: var(--soft-border);
        }
        
        .soft-header {
            background: var(--soft-green-lighter);
            padding: 40px 35px;
            text-align: center;
            border-bottom: var(--soft-border);
        }
        
        .soft-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: var(--soft-border);
            color: var(--soft-green);
            font-size: 32px;
        }
        
        .soft-title {
            font-size: 1.7rem;
            font-weight: 400;
            color: var(--soft-green);
            margin-bottom: 10px;
        }
        
        .soft-subtitle {
            font-size: 1.1rem;
            color: var(--soft-text);
            opacity: 0.8;
            font-weight: 300;
        }
        
        .soft-body {
            padding: 40px;
        }
        
        .soft-form-group {
            margin-bottom: 30px;
        }
        
        .soft-form-control {
            width: 100%;
            padding: 16px 20px;
            border: var(--soft-border);
            border-radius: 12px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            background-color: var(--soft-gray);
        }
        
        .soft-form-control:focus {
            border-color: var(--soft-green-light);
            box-shadow: 0 0 0 4px rgba(141, 179, 133, 0.1);
            outline: none;
            background-color: white;
        }
        
        .soft-btn {
            background: var(--soft-green);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 400;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .soft-btn:hover {
            background: #7ca374;
            transform: translateY(-2px);
        }
        
        .soft-btn:active {
            transform: translateY(0);
        }
        
        .soft-footer {
            text-align: center;
            margin-top: 30px;
            color: #888;
            font-size: 1rem;
        }
        
        .soft-footer a {
            color: var(--soft-green);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .soft-footer a:hover {
            text-decoration: underline;
        }
        
        .alert-soft-success {
            background-color: #f0f9eb;
            border-color: #d8efcc;
            color: #4a8f29;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 1rem;
        }
        
        .alert-soft-danger {
            background-color: #fdf0f0;
            border-color: #f8d7da;
            color: #b02a37;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 1rem;
        }
        
        .alert-soft-info {
            background-color: #e8f4f8;
            border-color: #d1e7f0;
            color: #0a6375;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 1rem;
        }
        
        @media (max-width: 576px) {
            .soft-body {
                padding: 30px;
            }
            
            .soft-header {
                padding: 30px 25px;
            }
            
            .soft-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="soft-container">
        <div class="soft-card">
            <div class="soft-header">
                <div class="soft-icon">
                    <i class="fas fa-key"></i>
                </div>
                <h1 class="soft-title">Kiwi Softwares</h1>
                <p class="soft-subtitle">Réinitialisation de mot de passe</p>
            </div>
            
            <div class="soft-body">
                <?php if ($message): ?>
                    <?php echo $message; ?>
                <?php endif; ?>
                
                <p class="text-center mb-4" style="color: var(--soft-text); opacity: 0.8; font-size: 1.1rem;">
                    Entrez votre adresse email pour recevoir un lien de réinitialisation.
                </p>
                
                <form method="POST">
                    <div class="soft-form-group">
                        <input type="email" class="soft-form-control" name="email" placeholder="votre@email.com" required value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                    
                    <button type="submit" class="soft-btn">
                        <i class="fas fa-paper-plane me-2"></i> Envoyer le lien
                    </button>
                </form>
                
                <div class="soft-footer">
                <p>Retour à 
                    <?php
                    // Vérification de l'URL précédente
                    $referer = $_SERVER['HTTP_REFERER'] ?? '';
                    
                    // Détection si l'utilisateur vient de la page admin
                    $isAdminPage = (strpos($referer, 'loginAdmin') !== false) || (strpos($referer, 'admin') !== false);
                    echo $isAdminPage 
                        ? '<a href="Frontend/pages/loginAdmin.php">la page de connexion admin</a>'
                        : '<a href="Frontend/pages/loginEmploye.php">la page de connexion employé</a>';
                    ?>
                </p>
            </div>
        </div>
     </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
=======
    <title> kiwi Softwares - Mot de passe oublié</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 500px;
            margin-top: 130px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 40px;
            background-color: #ffffff;
            border-radius: 15px;
        }

        h2 {
            color:rgb(116, 172, 107);
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 500;
            color:rgb(36, 33, 33);
        }

        .form-control {
            border-radius: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            font-size: 16px;
            padding-left: 20px;
        }

        .btn-custom {
            background-color: #a9dfa1;
            color: white;
            font-weight: bold;
            padding: 12px;
            border-radius: 25px;
            width: 100%;
            border: none;
            transition: all 0.3s;
        }

        .btn-custom:hover {
            background-color: #8bcf84;
            transform: scale(1.05);
            color:black;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group-text {
            background-color: #a9dfa1;
            color: white;
            border-radius: 20px;
            border: none;
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            color: #4a4a4a;
            font-size: 14px;
        }

        .footer-text a {
            color:rgb(43, 46, 201);
            text-decoration:underline;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="card">
            <div class="card-body">
                <h2>Mot de passe oublié</h2>
                <p class="text-center text-muted mb-4">Entrez votre adresse email pour recevoir un lien de réinitialisation.</p>

                <!-- Display message if available -->
                <?php if ($message): ?>
                    <?php echo $message; ?>
                <?php endif; ?>

                <form action="forgetPassword.php" method="POST">
                    <div class="input-group">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Entrez votre email" required>
                    </div>

                    <button type="submit" class="btn-custom">Envoyer le lien de réinitialisation</button>
                </form>

                <div class="footer-text">
                    <p>Retour à <a href="index.php">connexion</a></p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
