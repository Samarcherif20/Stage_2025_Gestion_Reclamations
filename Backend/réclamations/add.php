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
<<<<<<< HEAD
        // Creation du reclamation et l'inserer
=======
        // Create the reclamation object and insert it into the database
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        $reclamation = new Reclamation();
        $reclamation->setObjet($objet);
        $reclamation->setDescription($description);
        $reclamation->setPriorite($priorite);
        $reclamation->setAuteur($userId); 
        $reclamation->setEtat($etat);

        $controller = new ReclamationController();
        $message = $controller->insert($reclamation);

<<<<<<< HEAD
        if ($message == "Réclamation ajoutée avec succès") {
=======
        if ($message === "Réclamation ajoutée avec succès") {
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            $response['success'] = true;
            $response['message'] = 'Réclamation ajoutée avec succès!';
        } else {
            $response['message'] = 'Erreur lors de l\'ajout de la réclamation.';
        }
    }

<<<<<<< HEAD
=======
    // Send the response back to the client as JSON
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    echo json_encode($response);
    exit();
}
?>
