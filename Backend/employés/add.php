<?php
include_once('../controllers/employeController.php');
include_once('../models/employe.php');

$successMessage = "";
$errorMessage = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $date_affectation = trim($_POST['date_affectation']);
    $fonction = trim($_POST['fonction']);
    $mot_de_passe = trim($_POST['mot_de_passe']);
    
    if (empty($nom) || empty($prenom) || empty($telephone) || empty($email) || empty($date_affectation) || empty($fonction) || empty($mot_de_passe)) {
        $errorMessage = "Tous les champs sont requis";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Format d'Email invalide";
    } else {
        $employe = new Employe();
        $employe->setNom($nom);
        $employe->setPrenom($prenom);
        $employe->setTelephone($telephone);
        $employe->setEmail($email);
        $employe->setDateAffectation($date_affectation);
        $employe->setFonction($fonction);
        $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT); // Hacher le mot de passe
        $employe->setMotDePasse($hashed_password); 

        $controller = new EmployeController();
        $message = $controller->insert($employe);

        // Afficher le message (succès ou erreur)
<<<<<<< HEAD
        if ($message ==  "Employé ajouté avec succés") {
=======
        if ($message ===  "Employé ajouté avec succés") {
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            $successMessage = $message;
            $_POST = array();  //  effacer les champs de la  formulaire après succès
            header('location:../../Frontend/pages/manageEmployee.php');
        } else {
            $errorMessage = $message; 
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Software - Ajouter un employé</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../../Frontend/css/admin.css">
</head>
<body>
    <div class="container my-5">
        <h2>Ajouter un employé</h2>
<<<<<<< HEAD
        <!--  message erreur  -->
=======
        <!-- Display error message if fields are missing -->
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        <?php 
        if (!empty($errorMessage)) { 
            echo " 
           <div class='alert alert-warning alert-dismissible fade show' role='alert'> 
              <strong>$errorMessage</strong> 
              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button> 
           </div>"; 
        } 
        ?>
        <?php
         if (!empty($successMessage)) {
             echo "
            <div class='alert alert-success alert-dismissible fade show' role='alert'>
               <strong>$successMessage</strong> 
               <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button> 
            </div>"; 
        } 
        ?>

        <form action="add.php" method="POST">
            <div class="mb-3">
                <label for="nom_prenom" class="form-label">
                    <i class="bi bi-person"></i> 
                </label>
                <div class="row">
                    <div class="col">
                        <input type="text" id="nom" name="nom" class="form-control" placeholder="Nom" value="<?= isset($_POST['nom']) ? $_POST['nom'] : ''; ?>" required minlength="3">
                    </div>
                    <div class="col">
                        <input type="text" id="prenom" name="prenom" class="form-control" placeholder="Prénom" value="<?= isset($_POST['prenom']) ? $_POST['prenom'] : ''; ?>" required minlength="3">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="telephone" class="form-label">
                    <i class="bi bi-telephone"></i>
                </label>
                <input type="text" id="telephone" name="telephone" class="form-control" placeholder="Téléphone" value="<?= isset($_POST['telephone']) ? $_POST['telephone'] : ''; ?>" required maxlength="8" minlength="8" pattern="\d{8}">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="bi bi-envelope"></i>
                </label>
<<<<<<< HEAD
                <input type="email" id="email" name="email" class="form-control" placeholder="Email" value="<?= isset($_POST['email']) ? $_POST['email'] : ''; ?>" required pattern="^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$" title="S'il vous plait entrez une forme Email valide  gmail.com or yahoo.com.">
=======
                <input type="email" id="email" name="email" class="form-control" placeholder="Email" value="<?= isset($_POST['email']) ? $_POST['email'] : ''; ?>" required pattern="^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$" title="Please enter a valid email address from gmail.com or yahoo.com.">
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
                </div>

            <div class="mb-3">
                <label for="date_affectation" class="form-label">
                    <i class="bi bi-calendar"></i>
                </label>
                <input type="date" id="date_affectation" name="date_affectation" class="form-control" value="<?= isset($_POST['date_affectation']) ? $_POST['date_affectation'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="fonction" class="form-label">
                    <i class="bi bi-briefcase"></i>
                </label>
                <input type="text" id="fonction" name="fonction" class="form-control" placeholder="Fonction" value="<?= isset($_POST['fonction']) ? $_POST['fonction'] : ''; ?>" required minlength="2">
            </div>

            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">
                    <i class="bi bi-lock"></i>
                </label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" placeholder="Mot de passe" required minlength="8" minlength="12">
            </div>

            <div class="mb-3">
                <div class="row">
                    <div class="col-sm-6 d-grid">
                        <button type="submit" class="btn btn-success">Ajouter</button>
                    </div>
                    <div class="col-sm-6 d-grid">
                        <a class="btn btn-outline-success" href="../../Frontend/pages/manageEmployee.php" role="button">Annuler</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
