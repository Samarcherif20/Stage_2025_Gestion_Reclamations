<?php
include_once('../controllers/reclamationController.php');
include_once('../models/reclamation.php');

$response = ['success' => false, 'message' => ''];

session_start(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $objet = htmlspecialchars($_POST['objet']);
    $description = htmlspecialchars($_POST['description']);
    $priorite = htmlspecialchars($_POST['priorite']);
    $etat = htmlspecialchars($_POST['etat']);
    $userId = $_SESSION['userId']; 

    if (empty($objet) || empty($description) || empty($priorite) || empty($etat)) {
        $response['message'] = 'Tous les champs sont requis';
    } else {
        // Create the reclamation object and insert it into the database
        $reclamation = new Reclamation();
        $reclamation->setObjet($objet);
        $reclamation->setDescription($description);
        $reclamation->setPriorite($priorite);
        $reclamation->setAuteur($userId); 
        $reclamation->setEtat($etat);

        $controller = new ReclamationController();
        $message = $controller->insert($reclamation);

        if ($message === "Réclamation ajoutée avec succès") {
            $response['success'] = true;
            $response['message'] = 'Réclamation ajoutée avec succès!';
        } else {
            $response['message'] = 'Erreur lors de l\'ajout de la réclamation.';
        }
    }

    // Send the response back to the client as JSON
    echo json_encode($response);
    exit();
}
?>
