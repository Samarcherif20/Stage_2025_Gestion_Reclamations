<?php
require_once('../controllers/reclamationController.php');
session_start();

if (!isset($_GET['idR'])) {
    echo '<script>alert("Error: Reclamation ID is not provided.");</script>';
    header('Location: ../../Frontend/pages/acceuilAdmin.php');
    exit;
}

$idR = $_GET['idR'];

$reclamationCtr = new ReclamationController();

// Check if the user is an admin or not
if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] == true) {
    $resultMessage = $reclamationCtr->delete($idR);
    if ($resultMessage === "Réclamation supprimée avec succès") {
        header('Location: ../../Frontend/pages/listReclamation.php');
        exit;
    } else {
        echo '<script>alert("Erreur lors de la suppression de la réclamation.");</script>';
        header('Location: ../../Frontend/pages/listReclamation.php');
        exit;
    }
} else {
    $resultMessage = $reclamationCtr->changeEtatToAnnulee($idR);
    if ($resultMessage === 'Réclamation annulée avec succès') {
        header('Location: ../../Frontend/pages/acceuilEmployee.php');
        exit;
    } else {
        echo '<script>alert("Erreur lors de l\'annulation de la réclamation.");</script>';
        header('Location: ../../Frontend/pages/acceuilEmployee.php');
        exit;
    }
}
?>
