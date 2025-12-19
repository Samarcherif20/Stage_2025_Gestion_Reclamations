<?php
session_start();
include_once('../../Backend/database/config.php');
include_once('../../Backend/controllers/EmployeController.php');

if (!isset($_SESSION['userId'])) {
<<<<<<< HEAD
    header("Location: loginEmploye.php");
=======
    header("Location: ../../index.php");
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    exit();
}

$controller = new EmployeController();
$userId = $_SESSION['userId'];
$employee = $controller->getEmployeeDetails($userId);

if (!$employee) {
<<<<<<< HEAD
    echo "<script>alert('Détailles employé non trouvé !');</script>";
=======
    echo "<script>alert('Employee details not found!');</script>";
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    exit();
}

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new_password'])) {
    $newPassword = $_POST['new_password'];
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    try {
        $query = "UPDATE employés SET mot_de_passe = ? WHERE idE = ?";
        $stmt = $controller->pdo->prepare($query);
        $stmt->execute([$hashedPassword, $userId]);
                $successMessage = 'Mot de passe modifié avec succès!';
    } catch (Exception $e) {
        $errorMessage = 'Erreur lors de la mise à jour du mot de passe: ' . htmlspecialchars($e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> kiwi Softwares - Profil </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<<<<<<< HEAD
    <link href="../css/admin.css" rel="stylesheet">
=======
    <link href="../css/Employee.css" rel="stylesheet">
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</head>
<body class="body">
<div class="sidebar">
    <div class="logo">
        <img src="../images/LOGO.png" alt="Logo">
    </div> 

    <!-- Reclamation Section (default loaded) -->
    <a href="acceuilEmployee.php" id="reclamationLink">
        <i class="fas fa-exclamation-circle"></i>  Réclamations
    </a>

    <!-- Profile Section -->
    <a href="profileEmployee.php" id="profileLink">
        <i class="fas fa-user"></i> Profil
    </a>
    
    <!-- Logout Section -->
    <a href="javascript:void(0);" onclick="confirmLogout()">
        <i class="fas fa-sign-out-alt"></i> Déconnexion
    </a>
</div>

<<<<<<< HEAD
<div class="main">
    <div class="total-icon">
        <i class="bi bi-clock"></i>
        <div class="reclamation-count" title="Total de vos connexions">
            <?php echo htmlspecialchars($employee['login_count']); ?>
        </div>
    </div>
    
=======

<div class="main">
     
     <div class="total-icon">
            <i class="bi bi-clock"></i>
            <div class="reclamation-count"  title="Total de vos connexions"><?php echo htmlspecialchars($employee['login_count']); ?></div>
        </div>
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    <div class="profile-container">
        <div class="profile-header">
            <i class="bi bi-person-circle profile-icon"></i>
            <h1>Bienvenue, <?php echo htmlspecialchars($employee['prenom']); ?> !</h1>
        </div>

<<<<<<< HEAD
        <!-- Alert Container (should be right after header) -->
        <div class="alert-container">
=======
        <div class="profile-body">
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong><?php echo $successMessage; ?></strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            <?php if (!empty($errorMessage)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><?php echo $errorMessage; ?></strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
<<<<<<< HEAD
        </div>

        <!-- Single profile-body container (you had two nested) -->
        <div class="profile-body">
=======
            
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-person"></i></label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($employee['nom']); ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-envelope"></i></label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($employee['email']); ?>" readonly>
                </div>
            </div>
<<<<<<< HEAD
            
=======
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-telephone"></i></label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($employee['telephone']); ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-briefcase"></i></label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($employee['fonction']); ?>" readonly>
                </div>
            </div>
<<<<<<< HEAD
            
=======
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-calendar"></i></label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($employee['date_affectation']); ?>" readonly>
            </div>
<<<<<<< HEAD
            
=======
           
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            <div class="password-section">
                <form method="POST">
                    <label class="form-label"><i class="bi bi-key"></i></label>
                    <div class="password-toggle">
                        <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Entrez votre nouveau mot de passe" required>
                        <i class="bi bi-eye-slash" id="togglePassword"></i>
                    </div>
                    <button type="submit" class="btn btn-update mt-3 w-100">Mettre à jour le mot de passe</button>
                </form>
            </div>
<<<<<<< HEAD
        </div>
        
=======
        
        </div>

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        <div class="profile-footer">
            &copy; <?php echo date('Y'); ?> Kiwi Software. Tous droits réservés.
        </div>
    </div>
<<<<<<< HEAD
</div>

<script src="../js/script.js"></script>
=======

</div>
    <!-- Password Visibilitité -->
    <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('new_password');

    togglePassword.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });
</script>

<!-- Sidebar Active Link  -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const sidebarLinks = document.querySelectorAll(".sidebar a");
    const currentUrl = window.location.pathname;
    
    // Highlight link based on the current URL
    sidebarLinks.forEach(link => {
        if (link.href.includes(currentUrl)) {
            link.classList.add("active");
        } else {
            link.classList.remove("active");
        }
    });

    // Set active link from localStorage (if any)
    const activeLinkId = localStorage.getItem('activeLink');
    if (activeLinkId) {
        document.getElementById(activeLinkId).classList.add('active');
    }

    // Add event listener to save active link in localStorage
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            localStorage.setItem('activeLink', link.id);
        });
    });
});
</script>

<script>
    function confirmLogout() {
        if (confirm("Etes-vous sûr de vouloir vous déconnecter ?")) {
            window.location.href = "../../index.php";
        }
    }
</script>
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014

</body>
</html>
