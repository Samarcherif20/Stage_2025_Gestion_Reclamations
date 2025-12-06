<?php
require_once('../controllers/employeController.php');


if (!isset($_GET['idE'])) {
    echo '<script>alert("Erreur : L\'ID de l\'employé n\'est pas fourni.");</script>';
    header('Location: ../../Frontend/pages/manageEmployee.php');
    exit;
}

$employeCtr = new EmployeController();
$result = $employeCtr->delete($_GET['idE']);

if ($result) {
    echo '<script>alert("Employé supprimé avec succès !");</script>';
} else {
    echo '<script>alert("Erreur : Impossible de supprimer l\'employé.");</script>';
}

header('Location:../../Frontend/pages/manageEmployee.php');
exit;
?>
