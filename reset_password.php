<?php
include_once(__DIR__ . '/Backend/database/config.php');

<<<<<<< HEAD
$token = $_GET['token'] ?? '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST["token"]; 
    $email = $_POST["email"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    if (empty($new_password) || empty($confirm_password)) {
        $error = "Veuillez remplir tous les champs.";
    } elseif (strlen($new_password) < 8) {
        $error = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        $token_hash = hash("sha256", $token);

        $connexion = new Connexion();
        $pdo = $connexion->pdo;

        $sql = "SELECT * FROM employés WHERE token = ? AND email = ? AND token_expirey > NOW()";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$token_hash, $email]);

        $user = $stmt->fetch();

        if (!$user) {
            $error = "Le lien de réinitialisation est invalide ou a expiré. Veuillez faire une nouvelle demande.";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $sql = "UPDATE employés SET mot_de_passe = ?, token = NULL, token_expirey = NULL WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$hashed_password, $email]);

            if ($stmt->rowCount() > 0) {
                $success = "Votre mot de passe a été réinitialisé avec succès!";
                // Determine redirect URL based on user type
                $redirect_url = (strpos(strtolower($user['fonction']), 'admin') !== false) 
                    ? 'Frontend/pages/loginAdmin.php' 
                    : 'Frontend/pages/loginEmploye.php';
                
            
            } else {
                $error = "Une erreur inattendue s'est produite. Veuillez réessayer.";
            }
        }
    }
} else {
    if (empty($token)) {
        $error = "Lien de réinitialisation invalide. Veuillez vérifier votre email.";
        echo "<script>
            alert('".addslashes($error)."');
            window.location.href = 'forgot_password.php';
        </script>";
        exit;
    }

    $token_hash = hash("sha256", $token);
    $connexion = new Connexion();
    $pdo = $connexion->pdo;

    $sql = "SELECT * FROM employés WHERE token = ? AND token_expirey > NOW()";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token_hash]);

    $user = $stmt->fetch();

    if (!$user) {
        $error = "Ce lien de réinitialisation a expiré. Veuillez faire une nouvelle demande.";
        echo "<script>
            alert('".addslashes($error)."');
            window.location.href = 'forgot_password.php';
        </script>";
        exit;
    }
=======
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
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Kiwi Softwares - Réinitialiser le mot de passe</title>
=======
    <title> Kiwi Softwares - Réinitialiser le mot de passe</title>
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(to right, #a9dfa1 0%, #b9f8a5 100%);
            font-family: 'Arial', sans-serif;
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .container {
            max-width: 500px;
            margin-top: 130px;
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .card-body {
            padding: 40px;
            background-color: #ffffff;
            border-radius: 15px;
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        h2 {
            color: rgb(116, 172, 107);
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .form-label {
            font-weight: 500;
            color: #4a4a4a;
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .form-control {
            border-radius: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            font-size: 16px;
            padding-left: 20px;
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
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
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .btn-custom:hover {
            background-color: #8bcf84;
            transform: scale(1.05);
        }
<<<<<<< HEAD
        .input-group {
            margin-bottom: 20px;
        }
=======

        .input-group {
            margin-bottom: 20px;
        }

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .input-group-text {
            background-color: #a9dfa1;
            color: white;
            border-radius: 20px;
            border: none;
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .footer-text {
            text-align: center;
            margin-top: 30px;
            color: #4a4a4a;
            font-size: 14px;
        }
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        .footer-text a {
            color: rgb(43, 46, 201);
            text-decoration: underline;
        }
<<<<<<< HEAD
        .alert-custom {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .password-rules {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 5px;
=======

        .footer-text a:hover {
            text-decoration: underline;
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        }
    </style>
</head>
<body>
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h2>Réinitialiser le mot de passe</h2>
<<<<<<< HEAD
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?php echo $success; ?>
                        <p class="mb-0">Redirection en cours...</p>
                    </div>
                <?php endif; ?>
                
                <?php if (!$success): ?>
                    <p class="text-center text-muted mb-4">Veuillez saisir un nouveau mot de passe sécurisé pour votre compte.</p>

                    <form method="POST">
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
                            <div class="password-rules">
                                Minimum 8 caractères, incluant chiffres et lettres
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmez le mot de passe</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('confirm_password')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-custom">
                            <i class="bi bi-key-fill me-2"></i>Réinitialiser le mot de passe
                        </button>
                    </form>
                <?php endif; ?>

                <div class="footer-text">
                <p>Retour à 
    <?php 
    // Determine back link based on user type if available
    if (isset($user['fonction'])) {
        $isAdmin = (strpos(strtolower($user['fonction']), 'admin')) !== false;
        echo $isAdmin 
            ? '<a href="Frontend/pages/loginAdmin.php">connexion admin</a>' 
            : '<a href="Frontend/pages/loginEmploye.php">connexion employé</a>';
    } else {
        echo '<a href="index.php">connexion</a>';
    }
    ?>
</p>
=======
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
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
                </div>
            </div>
        </div>
    </div>

<<<<<<< HEAD
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            if (field.type === "password") {
                field.type = "text";
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                field.type = "password";
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
        
        // Add password strength indicator
        document.getElementById('new_password').addEventListener('input', function() {
            // You can add password strength logic here if needed
        });
    </script>
</body>
</html>
=======
    <script>
        // Toggle password visibility
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            field.type = field.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
