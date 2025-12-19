<?php
require_once('../controllers/employeController.php');

<<<<<<< HEAD
session_start();

// Vérification de la connexion de l'administrateur
if (!isset($_SESSION['adminId'])) {
    $_SESSION['error_message'] = "Accès refusé : Vous devez être connecté en tant qu'administrateur.";
    header('Location: ../../Frontend/pages/loginAdmin.php');
    exit();
}

// Vérification de l'ID employé
if (!isset($_GET['idE'])) {
    $_SESSION['error_message'] = "Erreur : Identifiant de l'employé manquant.";
    header('Location: ../../Frontend/pages/manageEmployee.php');
    exit();
}

$employeCtr = new EmployeController();
$result = $employeCtr->delete($_GET['idE'], $_SESSION['adminId']);

// Gestion du résultat
if ($result) {
    $_SESSION['success_message'] = "L'employé a été supprimé avec succès.";
} else {
    $_SESSION['error_message'] = "Échec : Impossible de supprimer l'employé. Veuillez réessayer.";
}

header('Location: ../../Frontend/pages/manageEmployee.php');
exit();
?>
=======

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
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
