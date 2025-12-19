<?php
include_once('../../Backend/controllers/reclamationController.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idR'])) {
    $idR = $_POST['idR'];

    $controller = new ReclamationController();
    $description = $controller->getReclamationDescriptionById($idR);
    echo $description;
} else {
<<<<<<< HEAD
    echo "Réclamation non trouvée.";
=======
    echo "Reclamation not found or invalid request.";
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
}
?>
