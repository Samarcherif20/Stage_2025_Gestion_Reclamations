<?php
require_once('../controllers/reclamationController.php');
session_start();

// Vérification de l'ID de réclamation
if (!isset($_GET['idR'])) {
    $_SESSION['error_message'] = "Erreur : ID de réclamation non fourni";
    header('Location: ../../Frontend/pages/acceuilAdmin.php');
    exit();
}

$idR = $_GET['idR'];
$reclamationCtr = new ReclamationController();

// Vérification du rôle de l'utilisateur
if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] == true) {
    $resultMessage = $reclamationCtr->delete($idR);
    
    if ($resultMessage == "Réclamation supprimée avec succès") {
        $_SESSION['success_message'] = "La réclamation a été supprimée avec succès";
    } else {
        $_SESSION['error_message'] = "Échec de la suppression : " . $resultMessage;
    }
    header('Location: ../../Frontend/pages/listReclamation.php');
} else {
    // Action pour les employés normaux
    $resultMessage = $reclamationCtr->changeEtatToAnnulee($idR);
    
    if ($resultMessage == 'Réclamation annulée avec succès') {
        $_SESSION['success_message'] = "La réclamation a été annulée avec succès";
    } else {
        $_SESSION['error_message'] = "Échec de l'annulation : " . $resultMessage;
    }
    header('Location: ../../Frontend/pages/acceuilEmployee.php');
}
exit();
?>