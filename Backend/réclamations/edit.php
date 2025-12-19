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
    echo '<script>alert("Erreur : ID de réclamation manquant.");</script>';
    exit;
}

$reclamation = $controller->getReclamationById($_GET['idR']);
if (!$reclamation) {
    echo '<script>alert("Aucune réclamation trouvée avec cet ID.");</script>';
    exit;
}
// recuperer l'employeé (auteur) associé 
$auteurId = $reclamation->getAuteur();

if ($auteurId == null) {
    $author_name = 'Anonyme';
    $author_email = ' '; 
} else {
    $employe = $employeeController->getById($auteurId);

    if ($employe) {
        $author_name = htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']);
        $author_email = htmlspecialchars($employe['email']);
        // If employee name is empty and it's "Anonyme", handle that case
        if (empty($employe['nom']) && $employe['prenom'] == 'Anonyme') {
            $author_name = 'Anonyme';
        }
    }
}

$isAdmin = isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] == true;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $objet = trim($_POST['objet']);
    $description = trim($_POST['description']);
    $priorite = $_POST['priorite'];
    $etat = $_POST['etat'];

    if (empty($objet) || empty($description) || empty($priorite) || empty($etat)) {
        $errorMessage = "Tous les champs sont requis";
        echo '<script>alert("' . $errorMessage . '");</script>';
    } else {
        $reclamation->setObjet($objet);
        $reclamation->setDescription($description);
        $reclamation->setPriorite($priorite);
        $reclamation->setEtat($etat);

        $result = $controller->update($reclamation);

        if ($result == "Réclamation modifiée avec succès") {
            if ($isAdmin) {
                echo '<script>window.location.href = "../../Frontend/pages/listReclamation.php";</script>';
            } else {
                echo '<script>window.location.href = "../../Frontend/pages/acceuilEmployee.php";</script>';
            }
            exit;
        } else {
            $errorMessage = $result;
            echo '<script>alert("' . $errorMessage . '");</script>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Software - Modifier Réclamation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../Frontend/css/Employee.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="reclamation-card">
            <div class="form-header">
                <h2 class="mb-3">Modifier la Réclamation</h2>
            </div>

            <form action="edit.php?idR=<?= htmlspecialchars($_GET['idR']); ?>" method="POST">
                <div class="row">
                    <!-- Objet -->
                    <div class="col-md-12 mb-4">
                        <label for="objet" class="form-label">Objet :</label>
                        <input type="text" id="objet" name="objet" class="form-control form-control-lg" value="<?= htmlspecialchars($reclamation->getObjet()); ?>" <?= $isAdmin ? 'disabled' : ''; ?> required>
                        <?php if ($isAdmin): ?>
                            <input type="hidden" name="objet" value="<?= htmlspecialchars($reclamation->getObjet()); ?>">
                        <?php endif; ?>
                    </div>

                    <!-- Description  -->
                    <div class="col-md-12 mb-4">
                        <label for="description" class="form-label">Description :</label>
                        <textarea id="description" name="description" class="form-control" rows="5" <?= $isAdmin ? 'disabled' : ''; ?> required><?= htmlspecialchars($reclamation->getDescription()); ?></textarea>
                        <?php if ($isAdmin): ?>
                            <input type="hidden" name="description" value="<?= htmlspecialchars($reclamation->getDescription()); ?>">
                        <?php endif; ?>
                    </div>

                    <!-- Employee  (Admin only) -->
                    <?php if ($isAdmin): ?>
                        <div class="col-md-12 mb-4">
                            <label for="employe" class="form-label">Auteur :</label>
                            <input type="text" id="employe" class="form-control" value="<?= $author_name; ?>" disabled>
                            <input type="hidden" name="employe" value="<?= htmlspecialchars($author_name); ?>">
                        </div>
                    <?php endif; ?>

                    <!-- Priorité  -->
                    <div class="col-md-6 mb-4">
                        <label for="priorite" class="form-label">Priorité :</label>
                        <select id="priorite" name="priorite" class="form-select" <?= $isAdmin ? 'disabled' : ''; ?> required>
                            <option value="Basse" <?= $reclamation->getPriorite() == 'Basse' ? 'selected' : ''; ?>>Basse</option>
                            <option value="Moyenne" <?= $reclamation->getPriorite() == 'Moyenne' ? 'selected' : ''; ?>>Moyenne</option>
                            <option value="Haute" <?= $reclamation->getPriorite() == 'Haute' ? 'selected' : ''; ?>>Haute</option>
                        </select>
                        <?php if ($isAdmin): ?>
                            <input type="hidden" name="priorite" value="<?= $reclamation->getPriorite(); ?>">
                        <?php endif; ?>
                    </div>

                    <!-- état  -->
                    <div class="col-md-6 mb-4">
                    <label for="etat" class="form-label">État :</label>
                    <select id="etat" name="etat" class="form-select" required>
                        <?php if ($isAdmin): ?>
                            <!-- Options d' admin -->
                            <option value="En cours" <?= $reclamation->getEtat() == 'En cours' ? 'selected' : ''; ?>>En cours</option>
                            <option value="Clôturée" <?= $reclamation->getEtat() == 'Clôturée' ? 'selected' : ''; ?>>Clôturée</option>
                        <?php else: ?>
                            <!-- Options de user -->
                            <option value="En attente" <?= $reclamation->getEtat() == 'En attente' ? 'selected' : ''; ?>>En attente</option>
                            <option value="Annulée" <?= $reclamation->getEtat() == 'Annulée' ? 'selected' : ''; ?>>Annulée</option>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Form buttons -->
                <div class="form-footer">
                    <div class="d-flex justify-content-between">
                        <a class="btn btn-outline-success" 
                           href="<?= $isAdmin ? '../../Frontend/pages/listReclamation.php' : '../../Frontend/pages/acceuilEmployee.php' ?>" 
                           role="button">
                           Annuler
                        </a>
                        <button type="submit" class="btn btn-success btn-submit">Mettre à jour</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
