<?php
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
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
