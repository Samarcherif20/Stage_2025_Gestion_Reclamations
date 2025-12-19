<?php
require_once('../controllers/employeController.php');

$errorMessage = "";
$successMessage = "";

if (!isset($_GET['idE'])) {
    echo '<script>alert("Erreur : L\'ID de l\'employé n\'est pas fourni.");</script>';
    exit; 
}
$employeCtr = new EmployeController();

$res = $employeCtr->getById($_GET['idE']);

if (!$res) {
    echo '<script>alert("Aucun employé trouvé avec cet ID.");</script>';
    exit; 
}
$employee = $res;

// Vérifier si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Créer une instance du modèle Employe et définir ses propriétés
    $employe = new Employe();
    $employe->setIdE($_POST['idE']);
    $employe->setNom($_POST['nom']);
    $employe->setPrenom($_POST['prenom']);
    $employe->setTelephone($_POST['telephone']);
    $employe->setEmail($_POST['email']);
    $employe->setDateAffectation($_POST['date_affectation']);
    $employe->setFonction($_POST['fonction']);

    if (empty($employe->getNom()) || empty($employe->getPrenom()) || empty($employe->getTelephone()) || 
        empty($employe->getEmail()) || empty($employe->getDateAffectation()) || empty($employe->getFonction())) {
        $errorMessage = "Tous les champs sont requis .";
    } else {
        $result = $employeCtr->update($employe);
<<<<<<< HEAD
        if ($result == "Employé modifié avec succès") {
=======
        if ($result === "Employé modifié avec succès") {
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            $successMessage = "Employé modifié avec succès!";
            header('location:../../Frontend/pages/manageEmployee.php');
            exit;
        } else {
            $errorMessage = "Erreur lors de la mise à jour de l'employé.";
        }}
        
        
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>kiwi Softwares - Modifier un employé</title>
=======
    <title>Edit Employee</title>
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../Frontend/css/admin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container my-5">
        <h2>Modifier l'employé</h2>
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
        <form action="edit.php?idE=<?= $employee['idE']; ?>" method="POST">
        <!-- Champ caché pour envoyer idE pour la mise à jour -->
        <input type="hidden" name="idE" value="<?= $employee['idE']; ?>">

        <div class="mb-3">
            <label for="nom" class="form-label">
                <i class="bi bi-person"></i>
            </label>
            <div class="row">
                <div class="col">
                    <input type="text" id="nom" name="nom" class="form-control" placeholder="Nom" value="<?= $employee['nom']; ?>" required minlength="3">
                </div>
                <div class="col">
                    <input type="text" id="prenom" name="prenom" class="form-control" placeholder="Prénom" value="<?= $employee['prenom']; ?>" required minlength="3">
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">
                <i class="bi bi-telephone"></i> 
            </label>
            <input type="text" id="telephone" name="telephone" class="form-control" value="<?= $employee['telephone']; ?>" required  maxlength="8" minlength="8" pattern="^\d{8}$" >
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">
                <i class="bi bi-envelope"></i> 
            </label>
<<<<<<< HEAD
            <input type="email" id="email" name="email" class="form-control" value="<?= $employee['email']; ?>" required pattern="^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$" title="S'il vous plait entrez une forme Email valide  gmail.com or yahoo.com.">
=======
            <input type="email" id="email" name="email" class="form-control" value="<?= $employee['email']; ?>" required pattern="^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com)$" title="L'email doit être dans le format : exemple@gmail.com ou exemple@yahoo.com">
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        </div>

        <div class="mb-3">
            <label for="date_affectation" class="form-label">
                <i class="bi bi-calendar"></i> 
            </label>
            <input type="date" id="date_affectation" name="date_affectation" class="form-control" value="<?= $employee['date_affectation']; ?>" disabled>
            
            <input type="hidden" name="date_affectation" value="<?= $employee['date_affectation']; ?>">
        </div>

        <div class="mb-3">
            <label for="fonction" class="form-label">
                <i class="bi bi-briefcase"></i> 
            </label>
            <input type="text" id="fonction" name="fonction" class="form-control" value="<?= $employee['fonction']; ?>" required minlength="2">
        </div>

        <div class="mb-3">
            <div class="row">
                <div class="col-sm-6 d-grid">
                    <button type="submit" class="btn btn-success">Mettre à jour</button>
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
