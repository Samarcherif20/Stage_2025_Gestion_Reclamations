<?php
session_start();
require_once('../controllers/reclamationController.php');
require_once('../models/reclamation.php');
require_once('../models/employe.php'); 
require_once('../controllers/employeController.php');

$controller = new ReclamationController();
$employeeController = new EmployeController();
$errorMessage = "";

if (!isset($_GET['idR'])) {
    echo '<script>alert("Error: Reclamation ID is not provided.");</script>';
    exit;
}

$reclamation = $controller->getReclamationById($_GET['idR']);
if (!$reclamation) {
    echo '<script>alert("No reclamation found with this ID.");</script>';
    exit;
}

$employe = $employeeController->getById($reclamation->getAuteur());
if (!$employe) {
    echo '<script>alert("Error: Employe not found.");</script>';
    exit;
}

$isAdmin = isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] == true;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reclamation->setObjet($_POST['objet']);
    $reclamation->setDescription($_POST['description']);
    $reclamation->setPriorite($_POST['priorite']);
    $reclamation->setEtat($_POST['etat']);
    
    if (empty($reclamation->getObjet()) || empty($reclamation->getDescription()) || empty($reclamation->getPriorite()) || empty($reclamation->getEtat())) {
        $errorMessage = "Tous les champs sont requis";
    } else {
        $result = $controller->update($reclamation);
        
        if ($result === "Réclamation modifiée avec succès") {
            if ($isAdmin) {
                header('Location: ../../Frontend/pages/listReclamation.php');
            } else {
                header('Location: ../../Frontend/pages/acceuilEmployee.php');
            }
            exit;
        } else {
            $errorMessage = $result;
            if ($isAdmin) {
                header('Location: ../../Frontend/pages/listReclamation.php');
            } else {
                header('Location: ../../Frontend/pages/acceuilEmployee.php');
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kiwi Software - Modifier Réclamation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link href="../../Frontend/css/Employee.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container my-5">
        <h2>Modifier la Réclamation</h2>

        <?php if (!empty($errorMessage)) : ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong><?= $errorMessage; ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <form action="edit.php?idR=<?= $_GET['idR'] ?>" method="POST">
            
            <div class="mb-3">
                <label for="objet" class="form-label">Objet :</label>
                <input type="text" id="objet" name="objet" class="form-control" value="<?= htmlspecialchars($reclamation->getObjet()); ?>" <?= $isAdmin ? 'disabled' : ''; ?> required>
                <?php if ($isAdmin): ?>
                    <input type="hidden" name="objet" value="<?= htmlspecialchars($reclamation->getObjet()); ?>">
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description :</label>
                <textarea id="description" name="description" class="form-control" <?= $isAdmin ? 'disabled' : ''; ?> required><?= htmlspecialchars($reclamation->getDescription()); ?></textarea>
                <?php if ($isAdmin): ?>
                    <input type="hidden" name="description" value="<?= htmlspecialchars($reclamation->getDescription()); ?>">
                <?php endif; ?>
            </div>

            <?php if ($isAdmin): ?>
                <div class="mb-3">
                    <label for="employe" class="form-label">Auteur :</label>
                    <input type="text" id="employe" name="employe" class="form-control" 
                           value="<?= htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']); ?>" disabled>
                    <input type="hidden" name="employe" value="<?= htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']); ?>">
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label for="priorite" class="form-label">Priorité :</label>
                <select id="priorite" name="priorite" class="form-control" <?= $isAdmin ? 'disabled' : ''; ?> required>
                    <option value="Basse" <?= $reclamation->getPriorite() == 'Basse' ? 'selected' : ''; ?>>Basse</option>
                    <option value="Moyenne" <?= $reclamation->getPriorite() == 'Moyenne' ? 'selected' : ''; ?>>Moyenne</option>
                    <option value="Haute" <?= $reclamation->getPriorite() == 'Haute' ? 'selected' : ''; ?>>Haute</option>
                </select>
                <?php if ($isAdmin): ?>
                    <input type="hidden" name="priorite" value="<?= htmlspecialchars($reclamation->getPriorite()); ?>">
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="etat" class="form-label">État :</label>
                <select id="etat" name="etat" class="form-control" required>
                    <?php if ($isAdmin): ?>
                        <!-- Options visibilité admin -->
                        <option value="En cours" <?= $reclamation->getEtat() == 'En cours' ? 'selected' : ''; ?>>En cours</option>
                        <option value="Clôturée" <?= $reclamation->getEtat() == 'Clôturée' ? 'selected' : ''; ?>>Clôturée</option>
                    <?php else: ?>
                        <!-- Options visibilité user -->
                        <option value="En attente" <?= $reclamation->getEtat() == 'En attente' ? 'selected' : ''; ?>>En attente</option>
                        <option value="Annulée" <?= $reclamation->getEtat() == 'Annulée' ? 'selected' : ''; ?>>Annulée</option>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Form buttons -->
            <div class="mb-3">
                <div class="row">
                    <div class="col-sm-6 d-grid">
                        <button type="submit" class="btn btn-success">Mettre à jour</button>
                    </div>
                    <div class="col-sm-6 d-grid">
                    <a class="btn btn-outline-success" 
   href="<?= $isAdmin ? '../../Frontend/pages/listReclamation.php' : '../../Frontend/pages/acceuilEmployee.php' ?>" role="button">Annuler</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
