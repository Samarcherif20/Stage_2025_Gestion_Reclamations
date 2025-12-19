<?php
require_once('../controllers/reclamationController.php');
session_start();

<<<<<<< HEAD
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
=======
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
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
