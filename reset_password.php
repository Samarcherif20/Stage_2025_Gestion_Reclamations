<?php
include_once(__DIR__ . '/Backend/database/config.php');

// Get raw token from URL
$token = $_GET['token'];
$token_hash = hash("sha256", $token); // Hash the token to match the database

$connexion = new Connexion();
$pdo = $connexion->pdo;

// Verify token and expiry
$sql = "SELECT * FROM employés WHERE token = ? AND token_expirey > NOW()";
$stmt = $pdo->prepare($sql);
$stmt->execute([$token_hash]);

$user = $stmt->fetch();

if (!$user) {
    echo "<script>alert('Token invalide ou expiré.'); window.location.href = 'forgot_password.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Kiwi Softwares - Réinitialiser le mot de passe</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(to right, #a9dfa1 0%, #b9f8a5 100%);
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
            color: rgb(116, 172, 107);
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 500;
            color: #4a4a4a;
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
            color: rgb(43, 46, 201);
            text-decoration: underline;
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
                <h2>Réinitialiser le mot de passe</h2>
                <p class="text-center text-muted mb-4">Veuillez saisir un nouveau mot de passe pour votre compte.</p>

                <form action="process_reset.php" method="POST">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">

                    <div class="mb-3">
                        <label for="new_password" class="form-label">Nouveau mot de passe</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('new_password')">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirmez le mot de passe</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"  required>
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('confirm_password')">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-custom">Réinitialiser le mot de passe</button>
                </form>

                <div class="footer-text">
                    <p>Retour à <a href="index.php">connexion</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            field.type = field.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>
